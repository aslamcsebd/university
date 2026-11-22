<x-app-layout>
    <x-slot name="title">Hostel Allocations</x-slot>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Hostel Allocations</h1>
    <x-record-list :records="$allocations" :columns="['Room' => 'room.room_number', 'Person type' => 'person_type', 'Move in' => 'move_in_date', 'Move out' => 'move_out_date', 'Workflow status' => 'status']" />
</x-app-layout>
