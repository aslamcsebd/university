<x-app-layout>
    <x-slot name="title">Fee Assignments</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Fee Assignments</h1><p class="text-sm text-gray-500 mt-1">Manage student fee assignments</p></div>
        <div class="flex gap-2">
            @access('fee-assignments.due')
            <a href="{{ route('fee-assignments.due') }}" class="px-4 py-2 border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50">Overdue Fees</a>
            @endaccess
            @access('fee-assignments.create')
            @access('fee-assignments.bulk')
                <a href="{{ route('fee-assignments.create') }}#bulk-fee-assignment" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium">Bulk Assign Fees</a>
            @endaccess
            <a data-record-form-dialog="Assign fee" href="{{ route('fee-assignments.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Assign Fee
            </a>
            @endaccess
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student..." class="flex-1 min-w-48 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="partial" {{ request('status')=='partial'?'selected':'' }}>Partial</option>
                <option value="paid" {{ request('status')=='paid'?'selected':'' }}>Paid</option>
                <option value="waived" {{ request('status')=='waived'?'selected':'' }}>Waived</option>
            </select>
            <x-filter-search name="fee_type" placeholder="Search fee type..." :options="$feeTypes->map(fn($ft)=>['id'=>$ft->id,'name'=>$ft->name])" :selected="request('fee_type')" />
            <x-search-button />
            @if(request()->hasAny(['search','status','fee_type']))@access('fee-assignments.index')
<a href="{{ route('fee-assignments.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
            @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700"><tr><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Student</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Fee Type</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Amount</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Net</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Paid</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Due</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th><th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($assignments as $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3"><p class="font-medium text-gray-900">{{ $a->student?->full_name }}</p><p class="text-xs font-mono text-purple-600">{{ $a->student?->student_id }}</p></td>
                    <td class="px-5 py-3 text-gray-500">{{ $a->feeType?->name }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ number_format($a->amount,2) }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ number_format($a->net_amount,2) }}</td>
                    <td class="px-5 py-3 text-green-700">{{ number_format($a->paid_amount,2) }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $a->due_date?->format('d M Y') ?? '—' }}</td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$a" hide-label /></td><td class="row-action-cell px-5 py-3 text-right">
                        @if(in_array($a->status,['pending','partial']))
                        <div class="row-actions">
                            @access('payments.create')
                            <x-row-action icon="payment" label="Collect" show-label data-record-form-dialog="Collect payment" href="{{ route('payments.create', ['assignment' => $a->id]) }}" />
                            @endaccess
                            @access('fee-assignments.waive')
                            <form data-confirm="Waive this fee?" method="POST" action="{{ route('fee-assignments.waive', $a) }}">@csrf
                                <x-row-action icon="payment" label="Waive" show-label type="submit" />
                            </form>
                            @endaccess
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No fee assignments. @access('fee-assignments.create')
<a data-record-form-dialog="Assign fee" href="{{ route('fee-assignments.create') }}" class="text-blue-600">Assign one →</a>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($assignments->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $assignments->links() }}</div>@endif
    </div>
</x-app-layout>
