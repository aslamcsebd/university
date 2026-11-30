<x-app-layout>
    <x-slot name="title">Hostel Allocations</x-slot>
    <div x-data="{ open: {{ $errors->any() ? 'true' : 'false' }} }">
    <div class="flex items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Hostel Allocations</h1>
        @access('hostel.allocate')
        <button type="button" @click="open = !open"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Allocate Student
        </button>
        @endaccess
    </div>

    @access('hostel.allocate')
        <div x-show="open" x-cloak class="mb-6 rounded-xl border border-gray-200 bg-white p-5">
                @if($students->isEmpty())
                    <p class="text-sm text-gray-600">There are no active students to allocate.</p>
                @elseif($rooms->isEmpty())
                    <p class="text-sm text-gray-600">There are no hostel rooms with free beds.</p>
                @else
                    <form method="POST" action="{{ route('hostel.allocate') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                        @csrf
                        <input type="hidden" name="person_type" value="student">

                        <div class="lg:col-span-3">
                            <x-searchable-select id="hostel-student" :search-url="route('hostel.allocations', ['person_options' => 'student'])" name="person_id" label="Student" :options="$students" :selected="old('person_id')" required />
                            @error('person_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="hostel-room" class="mb-1 block text-sm font-medium text-gray-700">Room</label>
                            <select id="hostel-room" name="room_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                                <option value="">Choose a room</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" @selected(old('room_id') === $room->id)>
                                        {{ $room->hostel->name }} · {{ $room->room_number }} ({{ $room->capacity - $room->current_occupants }} free)
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="hostel-move-in-date" class="mb-1 block text-sm font-medium text-gray-700">Move-in date</label>
                            <input id="hostel-move-in-date" type="date" name="move_in_date" value="{{ old('move_in_date', now()->toDateString()) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            @error('move_in_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-start lg:pt-6">
                            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save Allocation</button>
                        </div>
                    </form>
                @endif
            </div>
    @endaccess

    <x-record-list :records="$allocations" :columns="['Room' => 'room.room_number', 'Student' => 'student.full_name', 'Person type' => 'person_type', 'Move in' => 'move_in_date', 'Move out' => 'move_out_date', 'Workflow status' => 'status']"
        :actions-view="\App\Support\PermissionCatalog::canVisit(auth()->user(), 'hostel.vacate') ? 'facilities.hostel-allocation-actions' : null" />
    </div>
</x-app-layout>
