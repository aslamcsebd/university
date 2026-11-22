<x-app-layout>
    <x-slot name="title">Hostel Rooms</x-slot>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Hostel Rooms</h1>
    <x-record-list :records="$rooms" :columns="['Room' => 'room_number', 'Type' => 'roomType.name', 'Capacity' => 'capacity', 'Occupants' => 'current_occupants']" />
</x-app-layout>
