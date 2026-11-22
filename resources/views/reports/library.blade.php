<x-app-layout>
    <x-slot name="title">Library Report</x-slot>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Library Report</h1>
    <x-record-list :records="$issues" :columns="['Book' => 'book.title', 'Member' => 'member.member_no', 'Due date' => 'due_date', 'Workflow status' => 'status']" />
</x-app-layout>
