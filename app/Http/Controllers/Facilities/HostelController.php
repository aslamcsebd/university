<?php

namespace App\Http\Controllers\Facilities;

use App\Http\Controllers\Controller;
use App\Models\Hostel;
use App\Models\HostelRoom;
use App\Models\HostelRoomType;
use App\Models\HostelAllocation;
use App\Models\Campus;
use App\Models\Staff;
use App\Models\Student;
use App\Support\PermissionCatalog;
use App\Support\PersonOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HostelController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $this->adminRowsPerPage();
        $tab = $request->query('tab', 'hostels');
        abort_unless(in_array($tab, ['hostels', 'room-types'], true), 404);

        $hostels = $tab === 'hostels'
            ? Hostel::withCount('rooms')->with(['campus:id,name', 'warden:id,first_name,last_name'])->latest()->orderByDesc('id')->paginate($perPage)->withQueryString()
            : collect();
        $roomTypes = $tab === 'room-types'
            ? HostelRoomType::latest()->orderByDesc('id')->paginate($perPage, ['id', 'name', 'capacity', 'status'], 'room_types_page')->withQueryString()
            : collect();

        $actor = $request->user();
        $campuses = PermissionCatalog::canVisit($actor, 'hostel.store') || PermissionCatalog::canVisit($actor, 'hostel.update')
            ? Campus::where('is_active', true)->orderBy('name')->get(['id', 'name'])
            : collect();
        $wardens = PermissionCatalog::canVisit($actor, 'hostel.store') || PermissionCatalog::canVisit($actor, 'hostel.update')
            ? Staff::active()->orderBy('first_name')->get(['id', 'first_name', 'last_name'])
            : collect();

        return view('facilities.hostel', compact('hostels', 'campuses', 'roomTypes', 'wardens', 'tab'));
    }

    public function store(Request $request)
    {
        Hostel::create($this->hostelData($request));
        return back()->with('success', 'Hostel created.');
    }

    public function update(Request $request, Hostel $hostel)
    {
        $hostel->update($this->hostelData($request, $hostel));
        return back()->with('success', 'Hostel updated.');
    }

    public function destroy(Hostel $hostel)
    {
        DB::transaction(function () use ($hostel) {
            $hostel = Hostel::lockForUpdate()->findOrFail($hostel->id);
            if ($hostel->rooms()->withTrashed()->exists()) {
                throw ValidationException::withMessages(['hostel' => 'This hostel has room records. Set it inactive to close it.']);
            }
            $hostel->delete();
        }, 3);

        return back()->with('success', 'Hostel deleted.');
    }

    private function hostelData(Request $request, ?Hostel $hostel = null): array
    {
        $name = Rule::unique('hostels', 'name');
        return $request->validate([
            'name' => ['required', 'string', 'max:255', $hostel ? $name->ignore($hostel) : $name],
            'campus_id' => ['nullable', Rule::exists('campuses', 'id')->withoutTrashed()],
            'type' => 'required|in:male,female,mixed',
        ]);
    }

    public function roomsIndex(Hostel $hostel)
    {
        $rooms     = $hostel->rooms()->with('roomType')->latest()->orderByDesc('id')->paginate($this->adminRowsPerPage());
        $roomTypes = HostelRoomType::all();
        return view('facilities.hostel-rooms', compact('hostel','rooms','roomTypes'));
    }

    public function storeRoom(Request $request, Hostel $hostel)
    {
        DB::transaction(function () use ($request, $hostel) {
            $hostel = Hostel::lockForUpdate()->findOrFail($hostel->id);
            $data = $this->roomData($request, $hostel);
            $data['floor'] ??= 1;
            $hostel->rooms()->create($data);
        }, 3);
        return back()->with('success', 'Room added.');
    }

    public function updateRoom(Request $request, Hostel $hostel, HostelRoom $room)
    {
        DB::transaction(function () use ($request, $hostel, $room) {
            $hostel = Hostel::lockForUpdate()->findOrFail($hostel->id);
            $room = $hostel->rooms()->lockForUpdate()->findOrFail($room->id);
            $data = $this->roomData($request, $hostel, $room);
            if ($data['capacity'] < $room->current_occupants) {
                throw ValidationException::withMessages(['capacity' => 'Capacity cannot be less than the number of occupants.']);
            }
            if ($room->is_available || $room->current_occupants >= $room->capacity) {
                $data['is_available'] = $room->current_occupants < $data['capacity'];
            }
            $data['floor'] ??= $room->floor;
            $room->update($data);
        }, 3);
        return back()->with('success', 'Room updated.');
    }

    public function destroyRoom(Hostel $hostel, HostelRoom $room)
    {
        DB::transaction(function () use ($hostel, $room) {
            $room = $hostel->rooms()->lockForUpdate()->findOrFail($room->id);
            if ($room->current_occupants > 0 || $room->allocations()->withTrashed()->exists()) {
                throw ValidationException::withMessages(['room' => 'This room has occupancy records. Set it inactive to stop new allocations.']);
            }
            $room->delete();
        }, 3);
        return back()->with('success', 'Room deleted.');
    }

    private function roomData(Request $request, Hostel $hostel, ?HostelRoom $room = null): array
    {
        $number = Rule::unique('hostel_rooms', 'room_number')->where('hostel_id', $hostel->id)->withoutTrashed();
        $data = $request->validate([
            'room_number' => ['required', 'string', 'max:50', $room ? $number->ignore($room) : $number],
            'room_type_id' => 'nullable|uuid',
            'floor' => 'nullable|integer|min:0',
            'capacity' => 'required|integer|min:1',
        ]);
        if (! empty($data['room_type_id']) && ! HostelRoomType::lockForUpdate()->find($data['room_type_id'])) {
            throw ValidationException::withMessages(['room_type_id' => 'Choose an available room type.']);
        }
        return $data;
    }

    public function allocationsIndex(Request $request)
    {
        $activeStudents = Student::active()->where('is_active', true);
        if ($request->has('person_options')) {
            return PersonOptions::search($request, $activeStudents, 'hostel.allocate');
        }

        $allocations = HostelAllocation::with('room.hostel', 'student:id,first_name,last_name')
            ->latest()->orderByDesc('id')->paginate($this->adminRowsPerPage());
        $rooms = collect();
        $students = collect();

        if (PermissionCatalog::canVisit($request->user(), 'hostel.allocate')) {
            $rooms = HostelRoom::availableForAllocation()->with('hostel')->orderBy('room_number')->get();
            $students = PersonOptions::initial($activeStudents, $request->old('person_id'));
        }

        return view('facilities.hostel-allocations', compact('allocations', 'rooms', 'students'));
    }

    public function allocate(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|uuid',
            'person_id' => 'required|uuid',
            'person_type' => 'required|in:student,staff',
            'move_in_date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $personQuery = $validated['person_type'] === 'student'
                ? Student::active()->where('is_active', true)
                : Staff::active();

            // Lock the person before checking for duplicates across different rooms.
            $person = $personQuery->lockForUpdate()->find($validated['person_id']);
            if (! $person) {
                throw ValidationException::withMessages(['person_id' => 'Choose an active student or staff member.']);
            }

            $room = HostelRoom::availableForAllocation()->lockForUpdate()->find($validated['room_id']);
            if (! $room) {
                throw ValidationException::withMessages(['room_id' => 'This room is unavailable. Choose a room with a free bed.']);
            }

            $alreadyAllocated = HostelAllocation::where('person_id', $person->id)
                ->where('person_type', $validated['person_type'])->where('status', 'active')->exists();
            if ($alreadyAllocated) {
                throw ValidationException::withMessages(['person_id' => 'This person already has an active hostel allocation.']);
            }

            $room->allocations()->create($validated);
            $room->current_occupants++;
            $room->is_available = $room->current_occupants < $room->capacity;
            $room->save();
        }, 3);

        return to_route('hostel.allocations')->with('success', 'Hostel allocated.');
    }

    public function vacate(HostelAllocation $allocation)
    {
        DB::transaction(function () use ($allocation) {
            $room = $allocation->room()->lockForUpdate()->firstOrFail();
            $allocation = HostelAllocation::lockForUpdate()->findOrFail($allocation->id);
            if ($allocation->status !== 'active') {
                return;
            }

            $allocation->update(['status' => 'vacated', 'move_out_date' => now()]);
            $room->current_occupants = max(0, $room->current_occupants - 1);
            $room->is_available = $room->current_occupants < $room->capacity;
            $room->save();
        }, 3);

        return back()->with('success', 'Hostel vacated.');
    }

    public function storeRoomType(Request $request)
    {
        HostelRoomType::create($this->roomTypeData($request));
        return back()->with('success', 'Room type added.');
    }

    public function updateRoomType(Request $request, HostelRoomType $roomType)
    {
        $roomType->update($this->roomTypeData($request, $roomType));
        return back()->with('success', 'Room type updated.');
    }

    public function destroyRoomType(HostelRoomType $roomType)
    {
        DB::transaction(function () use ($roomType) {
            $roomType = HostelRoomType::lockForUpdate()->findOrFail($roomType->id);
            if (HostelRoom::withTrashed()->where('room_type_id', $roomType->id)->exists()) {
                throw ValidationException::withMessages(['room_type' => 'This type is assigned to room records.']);
            }
            $roomType->delete();
        }, 3);
        return back()->with('success', 'Room type deleted.');
    }

    private function roomTypeData(Request $request, ?HostelRoomType $roomType = null): array
    {
        $name = Rule::unique('hostel_room_types', 'name');
        return $request->validate([
            'name' => ['required', 'string', 'max:100', $roomType ? $name->ignore($roomType) : $name],
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);
    }
}
