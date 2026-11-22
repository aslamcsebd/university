<x-app-layout>
    <x-slot name="title">Students Report</x-slot>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Students Report</h1>
    <x-record-list :records="$students" :columns="['Student ID' => 'student_id', 'First name' => 'first_name', 'Last name' => 'last_name', 'Program' => 'program.name', 'Workflow status' => 'status']" />
</x-app-layout>
