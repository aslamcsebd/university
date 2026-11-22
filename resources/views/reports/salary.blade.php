<x-app-layout>
    <x-slot name="title">Salary Report</x-slot>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Salary Report</h1>
    <x-record-list :records="$payrolls" :columns="['Staff' => 'staff.full_name', 'Month' => 'month', 'Year' => 'year', 'Net salary' => 'net_salary', 'Workflow status' => 'status']" />
</x-app-layout>
