<x-app-layout>
    <x-slot name="title">Teachers</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Teachers</h1><p class="text-sm text-gray-500 mt-1">Manage all teaching staff</p></div>
        @access('teachers.create')
        <a data-record-form-dialog="Add teacher" href="{{ route('teachers.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Teacher
        </a>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or ID..." class="flex-1 min-w-48 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <x-filter-search name="department" placeholder="Search department..." :options="$departments->map(fn($d)=>['id'=>$d->id,'name'=>$d->name])" :selected="request('department')" />
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
                <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Inactive</option>
            </select>
            <x-search-button />
            @if(request()->hasAny(['search','department','status']))@access('teachers.index')
<a href="{{ route('teachers.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Teacher</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Employee ID</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Department</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Designation</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Specialization</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($teachers as $teacher)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <x-avatar :name="$teacher->full_name" :photo="$teacher->photo" class="w-8 h-8" />
                            <div>
                                <p class="font-medium text-gray-900">{{ $teacher->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $teacher->user?->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 font-mono text-xs text-blue-600">{{ $teacher->employee_id }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $teacher->department?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $teacher->designation?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $teacher->specialization ?? '—' }}</td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$teacher" resource="teachers" /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('teachers.show')
                            <x-row-action icon="view" label="View" href="{{ route('teachers.show', $teacher) }}" />
                            @endaccess
                            @access('teachers.edit')
                            <x-row-action icon="edit" label="Edit" data-record-form-dialog="Edit teacher" href="{{ route('teachers.edit', $teacher) }}" />
                            @endaccess
                            @access('teachers.destroy')
                            <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" data-confirm="Delete this teacher?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No teachers found. @access('teachers.create')
<a data-record-form-dialog="Add teacher" href="{{ route('teachers.create') }}" class="text-blue-600">Add one →</a>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($teachers->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $teachers->links() }}</div>@endif
    </div>
</x-app-layout>
