<x-app-layout>
    <x-slot name="title">Reports & Analytics</x-slot>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Reports & Analytics</h1>
        <p class="text-sm text-gray-500 mt-1">System-wide reports and statistics</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 border-b border-blue-100">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Report</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Description</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @access('reports.students')
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">Students Report</td>
                    <td class="px-5 py-3 text-gray-500">Student enrolment, status and demographic breakdown</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions flex justify-end">
                            <x-row-action icon="view" label="View Report" show-label href="{{ route('reports.students') }}" />
                        </div>
                    </td>
                </tr>
                @endaccess
                @access('reports.fees')
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">Fees Collected</td>
                    <td class="px-5 py-3 text-gray-500">Fee payments collected across students and fee types</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions flex justify-end">
                            <x-row-action icon="view" label="View Report" show-label href="{{ route('reports.fees') }}" />
                        </div>
                    </td>
                </tr>
                @endaccess
                @access('reports.salary')
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">Salary Report</td>
                    <td class="px-5 py-3 text-gray-500">Staff salary records, disbursements and payroll summary</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions flex justify-end">
                            <x-row-action icon="view" label="View Report" show-label href="{{ route('reports.salary') }}" />
                        </div>
                    </td>
                </tr>
                @endaccess
                @access('reports.finance')
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">Finance Overview</td>
                    <td class="px-5 py-3 text-gray-500">Income and expense totals with category breakdown</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions flex justify-end">
                            <x-row-action icon="view" label="View Report" show-label href="{{ route('reports.finance') }}" />
                        </div>
                    </td>
                </tr>
                @endaccess
                @access('reports.library')
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">Library History</td>
                    <td class="px-5 py-3 text-gray-500">Book issues, returns and overdue records</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions flex justify-end">
                            <x-row-action icon="view" label="View Report" show-label href="{{ route('reports.library') }}" />
                        </div>
                    </td>
                </tr>
                @endaccess
            </tbody>
        </table>
    </div>
</x-app-layout>
