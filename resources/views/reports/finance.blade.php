<x-app-layout>
    <x-slot name="title">Finance Report</x-slot>
    <div class="flex items-center gap-3 mb-6">
        @access('reports.index')
        <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        @endaccess
        <h1 class="text-2xl font-bold text-gray-900">Finance Report</h1>
    </div>
    <h2 class="text-lg font-semibold text-gray-900 mb-3">Incomes</h2>
    <x-record-list :records="$incomes" :columns="['Title' => 'title', 'Category' => 'category.name', 'Amount' => 'amount', 'Date' => 'date']" />
    <h2 class="text-lg font-semibold text-gray-900 mt-6 mb-3">Expenses</h2>
    <x-record-list :records="$expenses" :columns="['Title' => 'title', 'Category' => 'category.name', 'Amount' => 'amount', 'Date' => 'date']" />
</x-app-layout>
