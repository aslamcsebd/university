<x-app-layout>
    <x-slot name="title">Hostel Rooms</x-slot>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Hostel Rooms · {{ $hostel->name }}</h1>
    @access('hostel.rooms.store')
        <details class="mb-6" @if(old('form_key') === 'room-add') open @endif>
            <summary class="inline-block cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add Room</summary>
            @include('facilities.hostel-room-form')
        </details>
    @endaccess
    <x-record-list :records="$rooms" :columns="['Room' => 'room_number', 'Type' => 'roomType.name', 'Capacity' => 'capacity', 'Occupants' => 'current_occupants']"
        :actions-view="\App\Support\PermissionCatalog::canVisit(auth()->user(), 'hostel.rooms.update') || \App\Support\PermissionCatalog::canVisit(auth()->user(), 'hostel.rooms.destroy') ? 'facilities.hostel-room-actions' : null"
        :action-data="compact('hostel', 'roomTypes')" />
</x-app-layout>
