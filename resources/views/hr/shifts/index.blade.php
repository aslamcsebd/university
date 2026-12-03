<x-app-layout>
    <x-slot name="title">Work Shifts</x-slot>
    <div class="mb-6"><h1 class="text-2xl font-bold text-gray-900">Work Shifts</h1><p class="text-sm text-gray-500 mt-1">Configure staff working shifts</p></div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100"><h2 class="font-semibold text-gray-900">All Shifts</h2></div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100"><tr><th class="text-left px-5 py-2 font-medium text-gray-600">Work Shift</th><th class="text-left px-5 py-2 font-medium text-gray-600">Start</th><th class="text-left px-5 py-2 font-medium text-gray-600">End</th><th class="text-left px-5 py-2 font-medium text-gray-600">Grace</th><th class="text-left px-5 py-2 font-medium text-gray-600">Staff</th><th class="text-left px-5 py-3 font-medium text-gray-600">Active</th><th class="row-action-heading text-right px-5 py-2 font-medium text-gray-600">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($shifts as $shift)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-2 font-medium text-gray-900">{{ $shift->name }}</td>
                        <td class="px-5 py-2 text-gray-600">{{ $shift->start_time }}</td>
                        <td class="px-5 py-2 text-gray-600">{{ $shift->end_time }}</td>
                        <td class="px-5 py-2 text-gray-500">{{ $shift->grace_minutes }} min</td>
                        <td class="px-5 py-2 text-gray-500">{{ $shift->staff_count }}</td>
                        <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$shift" /></td><td class="row-action-cell px-5 py-2 text-right">
                            @access('shifts.destroy')
                            <form method="POST" action="{{ route('shifts.destroy', $shift) }}" data-confirm="Delete?">@csrf @method('DELETE')<x-row-action icon="delete" label="Delete" type="submit" /></form>
                            @endaccess
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">No shifts yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @if($shifts->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $shifts->links() }}</div>@endif
        </div>
        @access('shifts.store')
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="font-semibold text-gray-900 mb-4">Add Work Shift</h2>
            <form method="POST" action="{{ route('shifts.store') }}" class="space-y-3">
                @csrf
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Shift Name <span class="text-red-500">*</span></label><input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Morning, Evening" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Start Time <span class="text-red-500">*</span></label><input type="time" name="start_time" value="{{ old('start_time') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('start_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">End Time <span class="text-red-500">*</span></label><input type="time" name="end_time" value="{{ old('end_time') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">@error('end_time')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror</div>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Grace Minutes</label><input type="number" name="grace_minutes" value="{{ old('grace_minutes', 10) }}" min="0" max="60" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><p class="text-xs text-gray-400 mt-1">Minutes of late arrival allowed before marking as late</p></div>
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Add Shift</button>
            </form>
        </div>
        @endaccess
    </div>
</x-app-layout>
