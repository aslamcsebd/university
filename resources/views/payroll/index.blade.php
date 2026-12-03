<x-app-layout>
    <x-slot name="title">Payroll</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Payroll Management</h1><p class="text-sm text-gray-500 mt-1">Generate and manage monthly payrolls</p></div>
    </div>

    {{-- Generate Form --}}
    @access('payroll.generate')
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
        <h3 class="font-semibold text-gray-900 mb-3">Generate Payroll</h3>
        <form data-confirm="Generate payrolls for all active staff?" method="POST" action="{{ route('payroll.generate') }}" class="flex flex-wrap gap-3 items-end">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Month</label>
                <select name="month" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($months as $m)<option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                <select name="year" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach($years as $y)<option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>@endforeach
                </select>
            </div>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                Generate Payrolls
            </button>
        </form>
    </div>
    @endaccess

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="month" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($months as $m)<option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>@endforeach
            </select>
            <select name="year" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($years as $y)<option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>@endforeach
            </select>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
                <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
                <option value="paid" {{ request('status')=='paid'?'selected':'' }}>Paid</option>
            </select>
            <x-search-button />
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-semibold text-gray-900">{{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }} — Payroll</h2>
            <span class="text-sm text-gray-500">{{ $payrolls->total() }} records</span>
        </div>
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Staff</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Department</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Basic</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Gross</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Tax</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Net</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($payrolls as $payroll)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ $payroll->staff?->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $payroll->staff?->employee_id }}</p>
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ $payroll->staff?->department?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ number_format($payroll->basic, 2) }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ number_format($payroll->gross, 2) }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ number_format($payroll->tax, 2) }}</td>
                    <td class="px-5 py-3 font-semibold text-gray-900">{{ number_format($payroll->net_salary, 2) }}</td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$payroll" hide-label /></td><td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @if($payroll->status === 'draft')
                                @access('payroll.approve')
                                <form method="POST" action="{{ route('payroll.approve', $payroll) }}">@csrf
                                    <x-row-action icon="approve" label="Approve" show-label type="submit" />
                                </form>
                                @endaccess
                                @access('payroll.destroy')
                                <form method="POST" action="{{ route('payroll.destroy', $payroll) }}" data-confirm="Delete?">@csrf @method('DELETE')
                                    <x-row-action icon="delete" label="Delete" type="submit" />
                                </form>
                                @endaccess
                            @elseif($payroll->status === 'approved')
                                @access('payroll.paid')
                                <form method="POST" action="{{ route('payroll.paid', $payroll) }}">@csrf
                                    <x-row-action icon="payment" label="Mark Paid" show-label type="submit" />
                                </form>
                                @endaccess
                            @else
                                <span class="text-xs text-gray-400">{{ $payroll->paid_at?->format('d M Y') }}</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No payrolls for this period. Click "Generate Payrolls" above.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($payrolls->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $payrolls->links() }}</div>@endif
    </div>
</x-app-layout>
