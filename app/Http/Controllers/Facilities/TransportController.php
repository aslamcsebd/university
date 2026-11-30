<?php

namespace App\Http\Controllers\Facilities;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\Vehicle;
use App\Models\TransportRoute;
use App\Models\TransportStop;
use App\Models\TransportAllocation;
use App\Models\Student;
use App\Support\PermissionCatalog;
use App\Support\PersonOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransportController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['vehicles', 'routes'], true) ? $request->query('tab') : 'vehicles';

        $vehicles = $routes = null;
        $vehicleOptions = collect();
        if ($tab === 'vehicles') {
            $vehicles = Vehicle::withCount('routes')->latest()->orderByDesc('id')->get();
        } else {
            $routes = TransportRoute::with(['vehicle', 'stops'])->withCount('allocations')->latest()->orderByDesc('id')->get();
            $vehicleOptions = Vehicle::orderBy('plate_no')->get(['id', 'plate_no']);
        }

        return view('facilities.transport', compact('tab', 'vehicles', 'routes', 'vehicleOptions'));
    }

    public function storeVehicle(Request $request)
    {
        Vehicle::create($this->vehicleData($request));
        return back()->with('success', 'Vehicle added.');
    }

    public function updateVehicle(Request $request, Vehicle $vehicle)
    {
        $vehicle->update($this->vehicleData($request, $vehicle));
        return back()->with('success', 'Vehicle updated.');
    }

    public function destroyVehicle(Vehicle $vehicle)
    {
        DB::transaction(function () use ($vehicle) {
            $vehicle = Vehicle::lockForUpdate()->findOrFail($vehicle->id);
            if ($vehicle->routes()->withTrashed()->exists()) {
                throw ValidationException::withMessages(['vehicle' => 'This vehicle has route records. Set it inactive to retire it.']);
            }
            $vehicle->delete();
        }, 3);
        return back()->with('success', 'Vehicle deleted.');
    }

    private function vehicleData(Request $request, ?Vehicle $vehicle = null): array
    {
        $plate = Rule::unique('vehicles', 'plate_no');
        return $request->validate([
            'plate_no' => ['required', 'string', 'max:30', $vehicle ? $plate->ignore($vehicle) : $plate],
            'type'     => 'required|in:bus,van,car',
            'capacity' => 'required|integer|min:1',
            'model'    => 'nullable|string|max:100',
            'year'     => 'nullable|integer|min:1990|max:'.date('Y'),
        ]);
    }

    public function storeRoute(Request $request)
    {
        DB::transaction(function () use ($request) {
            TransportRoute::create($this->routeData($request));
        }, 3);
        return back()->with('success', 'Route created.');
    }

    public function updateRoute(Request $request, TransportRoute $route)
    {
        DB::transaction(function () use ($request, $route) {
            $data = $this->routeData($request);
            TransportRoute::lockForUpdate()->findOrFail($route->id)->update($data);
        }, 3);
        return back()->with('success', 'Route updated.');
    }

    public function destroyRoute(TransportRoute $route)
    {
        DB::transaction(function () use ($route) {
            $route = TransportRoute::lockForUpdate()->findOrFail($route->id);
            if ($route->allocations()->withTrashed()->exists() || $route->stops()->exists()) {
                throw ValidationException::withMessages(['route' => 'This route has allocations or pickup stops. Set it inactive to retire it.']);
            }
            $route->delete();
        }, 3);
        return back()->with('success', 'Route deleted.');
    }

    private function routeData(Request $request): array
    {
        $data = $request->validate([
            'vehicle_id'    => 'required|uuid',
            'name'          => 'required|string|max:255',
            'from_location' => 'nullable|string|max:255',
            'to_location'   => 'nullable|string|max:255',
            'fare'          => 'nullable|numeric|min:0',
        ]);
        if (! Vehicle::lockForUpdate()->find($data['vehicle_id'])) {
            throw ValidationException::withMessages(['vehicle_id' => 'Choose an existing vehicle.']);
        }
        $data['fare'] ??= 0;
        return $data;
    }

    public function storeStop(Request $request, TransportRoute $route)
    {
        $validated = $request->validate(['name' => 'required|string|max:255', 'pickup_time' => 'nullable|date_format:H:i']);
        DB::transaction(function () use ($route, $validated) {
            $route = TransportRoute::lockForUpdate()->findOrFail($route->id);
            $route->stops()->create($validated + ['order' => $route->stops()->withTrashed()->reorder()->max('order') + 1]);
        });
        return back()->with('success', 'Stop added.');
    }

    public function updateStop(Request $request, TransportRoute $route, TransportStop $stop)
    {
        $data = $request->validate(['name' => 'required|string|max:255', 'pickup_time' => 'nullable|date_format:H:i']);
        DB::transaction(function () use ($route, $stop, $data) {
            $route = TransportRoute::lockForUpdate()->findOrFail($route->id);
            $route->stops()->findOrFail($stop->id)->update($data);
        }, 3);
        return back()->with('success', 'Stop updated.');
    }

    public function destroyStop(TransportRoute $route, TransportStop $stop)
    {
        DB::transaction(function () use ($route, $stop) {
            $route = TransportRoute::lockForUpdate()->findOrFail($route->id);
            $stop = $route->stops()->findOrFail($stop->id);
            if ($route->allocations()->withTrashed()->where('stop_id', $stop->id)->exists()) {
                throw ValidationException::withMessages(['stop' => 'This stop has allocation records. Set it inactive to retire it.']);
            }
            $stop->delete();
        }, 3);
        return back()->with('success', 'Stop deleted.');
    }

    public function allocationsIndex(Request $request)
    {
        $activeStudents = Student::active()->where('is_active', true);
        $activeStaff = Staff::active();
        if ($request->has('person_options')) {
            $people = match ($request->query('person_options')) {
                'student' => $activeStudents,
                'staff' => $activeStaff,
                default => abort(404),
            };
            return PersonOptions::search($request, $people, 'transport.allocate');
        }

        $allocations = TransportAllocation::with(['route.vehicle', 'route.stops'])->latest()->orderByDesc('id')->paginate($this->adminRowsPerPage())->withQueryString();
        $currentCounts = TransportAllocation::whereNull('end_date')->where('is_active', true)
            ->selectRaw('person_type, count(*) as aggregate')->groupBy('person_type')->pluck('aggregate', 'person_type');
        $people = $allocations->getCollection()->groupBy('person_type');
        $students = Student::whereKey($people->get('student', collect())->pluck('person_id')->all())->get()->keyBy('id');
        $staffList = Staff::whereKey($people->get('staff', collect())->pluck('person_id')->all())->get()->keyBy('id');
        $activeRoutes = TransportRoute::where('is_active', true)->whereHas('vehicle', fn ($vehicle) => $vehicle->where('is_active', true));
        $routeCount = $activeRoutes->count();
        $allRoutes = $studentOptions = $staffOptions = collect();

        if (PermissionCatalog::canVisit($request->user(), 'transport.allocate')) {
            $allRoutes = $activeRoutes->with(['vehicle', 'stops' => fn ($stops) => $stops->where('status', 'active')])->orderBy('name')->get();
            $studentOptions = PersonOptions::initial($activeStudents, $request->old('person_id_student'));
            $staffOptions = PersonOptions::initial($activeStaff, $request->old('person_id_staff'));
        }

        return view('facilities.transport-allocations', compact(
            'allocations', 'currentCounts', 'routeCount', 'students', 'staffList', 'allRoutes', 'studentOptions', 'staffOptions',
        ));
    }

    public function allocate(Request $request)
    {
        if (! $request->filled('person_id')) {
            $request->merge(['person_id' => $request->input($request->input('person_type') === 'staff' ? 'person_id_staff' : 'person_id_student')]);
        }
        $validated = $request->validate([
            'route_id'    => 'required|uuid',
            'person_id'   => 'required|uuid',
            'person_type' => 'required|in:student,staff',
            'stop_id'    => 'nullable|uuid',
            'start_date'  => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $personQuery = $validated['person_type'] === 'student' ? Student::active()->where('is_active', true) : Staff::active();
            if (! $personQuery->lockForUpdate()->find($validated['person_id'])) {
                throw ValidationException::withMessages(['person_id' => 'Choose an active student or staff member.']);
            }

            $route = TransportRoute::where('is_active', true)->whereHas('vehicle', fn ($vehicle) => $vehicle->where('is_active', true))
                ->lockForUpdate()->find($validated['route_id']);
            if (! $route) {
                throw ValidationException::withMessages(['route_id' => 'Choose an active route with an active vehicle.']);
            }

            if (! empty($validated['stop_id']) && ! $route->stops()->where('status', 'active')->whereKey($validated['stop_id'])->exists()) {
                throw ValidationException::withMessages(['stop_id' => 'Choose an active stop on the selected route.']);
            }

            if (TransportAllocation::where('person_id', $validated['person_id'])->where('person_type', $validated['person_type'])->whereNull('end_date')->exists()) {
                throw ValidationException::withMessages(['person_id' => 'This person already has a transport allocation.']);
            }

            $route->allocations()->create($validated);
        }, 3);

        return back()->with('success','Transport allocated.');
    }

    public function deallocate(TransportAllocation $allocation)
    {
        $allocation->getConnection()->transaction(function () use ($allocation) {
            $allocation = TransportAllocation::lockForUpdate()->findOrFail($allocation->id);
            if (! $allocation->end_date) {
                $allocation->update(['is_active' => false, 'end_date' => now()]);
            }
        });
        return back()->with('success','Allocation removed.');
    }
}
