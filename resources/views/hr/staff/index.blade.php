<x-app-layout>
    <x-slot name="title">Staff List</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Staff List</h1><p class="text-sm text-gray-500 mt-1">Manage all staff members</p></div>
        @access('staff.create')
        <a data-record-form-dialog="Add staff member" href="{{ route('staff.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Staff
        </a>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or ID..." class="flex-1 min-w-48 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <x-filter-search name="department" placeholder="Search department..." :options="$departments->map(fn($d)=>['id'=>$d->id,'name'=>$d->name])" :selected="request('department')" />
            <select name="type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Types</option>
                <option value="permanent" {{ request('type') == 'permanent' ? 'selected' : '' }}>Permanent</option>
                <option value="contract" {{ request('type') == 'contract' ? 'selected' : '' }}>Contract</option>
                <option value="part_time" {{ request('type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                <option value="visiting" {{ request('type') == 'visiting' ? 'selected' : '' }}>Visiting</option>
            </select>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <x-search-button />
            @if(request()->hasAny(['search','department','type','status']))@access('staff.index')
<a href="{{ route('staff.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Staff</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Employee ID</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Department</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Designation</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Type</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Join Date</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($staff as $member)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <x-avatar :name="$member->full_name" :photo="$member->photo" class="w-8 h-8" />
                            <div>
                                <p class="font-medium text-gray-900">{{ $member->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $member->personal_email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 font-mono text-xs text-blue-600">{{ $member->employee_id }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->department?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->designation?->name ?? '—' }}</td>
                    <td class="px-5 py-3"><span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full text-xs">{{ ucfirst(str_replace('_',' ',$member->employment_type)) }}</span></td>
                    <td class="px-5 py-3 text-gray-500">{{ $member->join_date?->format('d M Y') ?? '—' }}</td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$member" /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('staff.show')
                            <x-row-action icon="view" label="View" href="{{ route('staff.show', $member) }}" />
                            @endaccess
                            @access('staff.edit')
                            <x-row-action icon="edit" label="Edit" data-record-form-dialog="Edit staff member" href="{{ route('staff.edit', $member) }}" />
                            @endaccess
                            @access('staff.destroy')
                            <form method="POST" action="{{ route('staff.destroy', $member) }}" data-confirm="Delete this staff member?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No staff found. @access('staff.create')
<a data-record-form-dialog="Add staff member" href="{{ route('staff.create') }}" class="text-blue-600">Add one →</a>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($staff->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $staff->links() }}</div>@endif
    </div>
</x-app-layout>
