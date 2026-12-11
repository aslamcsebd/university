<x-app-layout>
    <x-slot name="title">Finance Overview</x-slot>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Income & Expense Overview</h1>
            <p class="text-sm text-gray-500 mt-1">This month's summary</p>
        </div>
        <div class="flex gap-4 text-sm">
            <div class="bg-green-50 border border-green-100 rounded-lg px-4 py-2 text-center">
                <div class="text-xs text-green-600 font-medium">Month Income</div>
                <div class="text-base font-bold text-green-700">{{ number_format($totalIncome, 2) }}</div>
            </div>
            <div class="bg-red-50 border border-red-100 rounded-lg px-4 py-2 text-center">
                <div class="text-xs text-red-600 font-medium">Month Expenses</div>
                <div class="text-base font-bold text-red-700">{{ number_format($totalExpense, 2) }}</div>
            </div>
        </div>
    </div>

    {{-- URL-driven tabs --}}
    <div class="mb-5 flex gap-1 border-b border-gray-200">
        <a href="{{ route('finance.overview', ['tab' => 'incomes']) }}"
           class="px-4 py-2 text-sm font-medium -mb-px border-b-2 {{ $tab === 'incomes' ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            Recent Incomes
        </a>
        <a href="{{ route('finance.overview', ['tab' => 'expenses']) }}"
           class="px-4 py-2 text-sm font-medium -mb-px border-b-2 {{ $tab === 'expenses' ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            Recent Expenses
        </a>
    </div>

    @if($tab === 'incomes')
        <section>
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-5 py-2 font-medium text-gray-600">Title</th>
                            <th class="text-left px-5 py-2 font-medium text-gray-600">Category</th>
                            <th class="text-right px-5 py-2 font-medium text-gray-600">Amount</th>
                            <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentIncomes as $i)
                            <tr>
                                <td class="px-5 py-2 text-gray-700">{{ $i->title }}</td>
                                <td class="px-5 py-2 text-gray-500">{{ $i->category?->name }}</td>
                                <td class="px-5 py-2 text-right font-medium text-green-700">{{ number_format($i->amount, 2) }}</td>
                                <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$i" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-6 text-center text-gray-400">No incomes yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <section>
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-5 py-2 font-medium text-gray-600">Title</th>
                            <th class="text-left px-5 py-2 font-medium text-gray-600">Category</th>
                            <th class="text-right px-5 py-2 font-medium text-gray-600">Amount</th>
                            <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentExpenses as $e)
                            <tr>
                                <td class="px-5 py-2 text-gray-700">{{ $e->title }}</td>
                                <td class="px-5 py-2 text-gray-500">{{ $e->category?->name }}</td>
                                <td class="px-5 py-2 text-right font-medium text-red-700">{{ number_format($e->amount, 2) }}</td>
                                <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$e" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-6 text-center text-gray-400">No expenses yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</x-app-layout>
