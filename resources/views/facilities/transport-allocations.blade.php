<x-app-layout>
    <x-slot name="title">Transport Allocations</x-slot>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Transport Allocations</h1>
    <x-record-list :records="$allocations" :columns="['Route' => 'route.name', 'Person type' => 'person_type', 'Start' => 'start_date', 'End' => 'end_date']" />
</x-app-layout>
