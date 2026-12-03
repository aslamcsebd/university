<x-app-layout>
    <x-slot name="title">Issue & Return</x-slot>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Issue & Return</h1>
    </div>


    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by member name or number..."
               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <x-search-button />
    </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="px-4 py-3 text-left text-base font-bold text-blue-900 dark:text-blue-200">Book</th>
                    <th class="px-4 py-3 text-left text-base font-bold text-blue-900 dark:text-blue-200">Member</th>
                    <th class="px-4 py-3 text-left text-base font-bold text-blue-900 dark:text-blue-200">Issue Date</th>
                    <th class="px-4 py-3 text-left text-base font-bold text-blue-900 dark:text-blue-200">Due Date</th>
                    <th class="px-4 py-3 text-center text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading px-4 py-3 text-right text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($issues as $issue)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-900">{{ Str::limit($issue->book->title, 35) }}</td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $issue->member->name }}</div>
                        <div class="text-xs text-gray-400">{{ $issue->member->member_no }}</div>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $issue->issue_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 {{ $issue->due_date->isPast() ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                        {{ $issue->due_date->format('d M Y') }}
                        @if($issue->due_date->isPast())
                            <div class="text-xs">{{ $issue->due_date->diffInDays(today()) }} days overdue</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap"><x-record-status-switch :record="$issue" hide-label /></td><td class="row-action-cell px-4 py-3 text-right">
                        @access('library.return')
                        <form method="POST" action="{{ route('library.return', $issue) }}" data-confirm="Process return?">
                            @csrf
                            <x-row-action icon="return" label="Return" show-label type="submit" />
                        </form>
                        @endaccess
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No active issues found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $issues->links() }}</div>
    </div>
</x-app-layout>
