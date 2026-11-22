<x-app-layout>
    <x-slot name="title">Fees Report</x-slot>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Fees Report</h1>
    <x-record-list :records="$payments" :columns="['Receipt' => 'receipt_no', 'Student' => 'student.full_name', 'Amount' => 'amount', 'Paid on' => 'paid_at']" />
</x-app-layout>
