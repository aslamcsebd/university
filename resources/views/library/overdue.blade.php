<x-app-layout>
    <x-slot name="title">Overdue Books</x-slot>
    <div class="mb-6"><h1 class="text-2xl font-bold text-gray-900">Overdue Books</h1><p class="text-sm text-gray-500 mt-1">{{ $overdue->total() }} overdue issue(s)</p></div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700"><tr><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Book</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Member</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Issue Date</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Due Date</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Days Overdue</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th><th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($overdue as $issue)
                <tr class="hover:bg-gray-50 bg-red-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ Str::limit($issue->book?->title,40) }}</td>
                    <td class="px-5 py-3 font-mono text-blue-600">{{ $issue->member?->member_no }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $issue->issue_date->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-red-600 font-medium">{{ $issue->due_date->format('d M Y') }}</td>
                    <td class="px-5 py-3"><span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">{{ $issue->due_date->diffInDays(now()) }} days</span></td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$issue" /></td><td class="row-action-cell px-5 py-3 text-right">
                        @access('library.return')
                        <form method="POST" action="{{ route('library.return', $issue) }}">@csrf
                            <x-row-action icon="return" label="Return & Collect Fine" show-label type="submit" />
                        </form>
                        @endaccess
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No overdue books. 🎉</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($overdue->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $overdue->links() }}</div>@endif
    </div>
</x-app-layout>
