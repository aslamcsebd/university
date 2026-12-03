<x-app-layout>
    <x-slot name="title">Overdue Fees</x-slot>
    <div class="mb-6"><h1 class="text-2xl font-bold text-gray-900">Overdue Fees</h1><p class="text-sm text-gray-500 mt-1">Pending fees past their due date</p></div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700"><tr><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Student</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Fee Type</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Amount</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Outstanding</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Due Date</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Days Overdue</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th><th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($assignments as $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3"><p class="font-medium text-gray-900">{{ $a->student?->full_name }}</p><p class="text-xs font-mono text-purple-600">{{ $a->student?->student_id }}</p></td>
                    <td class="px-5 py-3 text-gray-500">{{ $a->feeType?->name }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ number_format($a->net_amount,2) }}</td>
                    <td class="px-5 py-3 font-medium text-red-600">{{ number_format($a->outstanding,2) }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $a->due_date?->format('d M Y') }}</td>
                    <td class="px-5 py-3"><span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs">{{ $a->due_date?->diffInDays(now()) }} days</span></td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$a" /></td><td class="row-action-cell px-5 py-3 text-right">
                        @access('payments.create')
                        <x-row-action icon="payment" label="Collect" show-label data-record-form-dialog="Collect payment" href="{{ route('payments.create', ['assignment' => $a->id]) }}" />
                        @endaccess
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No overdue fees. 🎉</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($assignments->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $assignments->links() }}</div>@endif
    </div>
</x-app-layout>
