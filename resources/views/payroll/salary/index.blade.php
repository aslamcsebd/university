<x-app-layout>
    <x-slot name="title">Salary Structures</x-slot>
    <div class="mb-6"><h1 class="text-2xl font-bold text-gray-900">Salary Structures</h1><p class="text-sm text-gray-500 mt-1">Configure salary for each staff member</p></div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search staff..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <x-search-button />
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Staff</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Department</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Designation</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Basic Salary</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Gross</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Effective From</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th><th class="row-action-heading px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($staff as $member)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ $member->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $member->employee_id }}</p>
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->department?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->designation?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $member->salaryStructure ? number_format($member->salaryStructure->basic_salary, 2) : '—' }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $member->salaryStructure ? number_format($member->salaryStructure->grossSalary(), 2) : '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->salaryStructure?->effective_from?->format('d M Y') ?? '—' }}</td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$member" /></td><td class="row-action-cell px-5 py-3">
                        @access('salary.edit')
                        <x-row-action :icon="$member->salaryStructure ? 'edit' : 'payment'"
                            :label="$member->salaryStructure ? 'Edit salary' : 'Set Salary'" :show-label="! $member->salaryStructure" data-record-form-dialog="Salary structure" href="{{ route('salary.edit', $member) }}" />
                        @endaccess
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No staff found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($staff->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $staff->links() }}</div>@endif
    </div>
</x-app-layout>
