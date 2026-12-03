<x-app-layout>
    <x-slot name="title">Departments</x-slot>
    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { name: '', short_name: '', code: '', faculty_id: '', description: '' },
        facultyOpen: false, facultyQuery: '',
        faculties: @js($faculties->map(fn($f) => ['id' => $f->id, 'name' => $f->name])->values()),
        allDepartments: @js($allDepartments->map(fn($d) => ['id' => $d->id, 'name' => $d->name])->values()),
        filterDeptOpen: false, filterDeptQuery: @js(request('search') ?? ''),
        get filterDeptMatches() {
            const q = this.filterDeptQuery.trim().toLowerCase();
            if (!q) return this.allDepartments;
            return this.allDepartments.filter(d => d.name.toLowerCase().includes(q));
        },
        chooseFilterDept(d) { this.filterDeptQuery = d.name; this.filterDeptOpen = false; this.$nextTick(() => this.$el.closest('form')?.requestSubmit()); },
        get facultyMatches() {
            const q = this.facultyQuery.trim().toLowerCase();
            if (!q) return this.faculties;
            return this.faculties.filter(f => f.name.toLowerCase().includes(q));
        },
        get facultyLabel() {
            const f = this.faculties.find(f => String(f.id) === String(this.form.faculty_id));
            return f ? f.name : '';
        },
        chooseFaculty(f) { this.form.faculty_id = f.id; this.facultyQuery = f.name; this.facultyOpen = false; },
        filterFacultyOpen: false, filterFacultyQuery: @js($faculties->firstWhere('id', request('faculty'))?->name ?? ''), filterFacultyId: @js(request('faculty') ?? ''),
        get filterFacultyMatches() {
            const q = this.filterFacultyQuery.trim().toLowerCase();
            if (!q) return this.faculties;
            return this.faculties.filter(f => f.name.toLowerCase().includes(q));
        },
        chooseFilterFaculty(f) { this.filterFacultyId = f.id; this.filterFacultyQuery = f.name; this.filterFacultyOpen = false; this.$nextTick(() => this.$el.closest('form')?.requestSubmit()); },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { name: '', short_name: '', code: '', faculty_id: '', description: '' }; this.facultyQuery = ''; this.facultyOpen = false; this.modalKey++; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ name: '', short_name: '', code: '', faculty_id: '', description: '' }, data); this.facultyQuery = this.facultyLabel; this.facultyOpen = false; this.modalKey++; this.open = true; }
    }">
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Departments</h1><p class="text-sm text-gray-500 mt-1">Manage university departments</p></div>
        @access('departments.create')
        <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Department
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
        <form method="GET" class="flex gap-3">
            <div class="relative flex-1 min-w-48" @click.outside="filterDeptOpen = false">
                <input type="text" name="search" x-model="filterDeptQuery" @focus="filterDeptOpen = true" @input="filterDeptOpen = true"
                       placeholder="Search departments..." autocomplete="off"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <div x-show="filterDeptOpen" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                    <template x-for="d in filterDeptMatches" :key="d.id">
                        <button type="button" @click="chooseFilterDept(d)"
                                class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50 text-gray-700"
                                x-text="d.name"></button>
                    </template>
                    <p x-show="filterDeptMatches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
                </div>
            </div>
            <div class="relative flex-1 min-w-48" @click.outside="filterFacultyOpen = false">
                <input type="text" x-model="filterFacultyQuery" @focus="filterFacultyOpen = true" @input="filterFacultyId = ''; filterFacultyOpen = true"
                       placeholder="Search faculty..." autocomplete="off"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <input type="hidden" name="faculty" x-model="filterFacultyId">
                <div x-show="filterFacultyOpen" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                    <template x-for="f in filterFacultyMatches" :key="f.id">
                        <button type="button" @click="chooseFilterFaculty(f)"
                                class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50"
                                :class="String(f.id) === String(filterFacultyId) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'"
                                x-text="f.name"></button>
                    </template>
                    <p x-show="filterFacultyMatches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
                </div>
            </div>
            <x-search-button />
            @if(request()->hasAny(['search','faculty']))@access('departments.index')
<a href="{{ route('departments.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Department</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Faculty</th>
                    <th scope="col" class="text-center px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Programs</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($departments as $dept)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ $dept->name }}</p>
                        @if($dept->short_name)<p class="text-xs text-gray-400">{{ $dept->short_name }}</p>@endif
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ $dept->faculty?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-center">
                        @access('programs.index')
                            <a href="{{ route('programs.index', ['department' => $dept->id]) }}" aria-label="View programs for {{ $dept->name }} ({{ $dept->programs_count }})" class="font-semibold text-blue-600 hover:text-blue-800 dark:text-blue-300">{{ $dept->programs_count }}</a>
                        @else
                            {{ $dept->programs_count }}
                        @endaccess
                    </td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$dept" /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('departments.edit')
                            <button type="button" class="row-action" title="Edit"
                                    @click="openEdit('{{ $dept->id }}', {{ \Illuminate\Support\Js::from($dept->only(['name','short_name','code','faculty_id','description'])) }})">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @endaccess
                            @access('departments.destroy')
                            <form method="POST" action="{{ route('departments.destroy', $dept) }}" data-confirm="Delete this department?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-gray-400">No departments yet. @access('departments.create')
<button type="button" @click="openCreate()" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($departments->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $departments->links() }}</div>@endif
    </div>

    {{-- Create / Edit Department Modal --}}
    @if(\App\Support\PermissionCatalog::canVisit(auth()->user(), 'departments.store') || \App\Support\PermissionCatalog::canVisit(auth()->user(), 'departments.update'))
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div :key="modalKey" data-modal-panel class="relative bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Department' : 'Add Department'"></h2>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <hr class="border-gray-200">

            <form x-modal-form="open" :action="mode === 'edit' ? '{{ url('/departments') }}/' + id : '{{ route('departments.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                            @error('name')<p data-modal-server-error="name" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Short Name</label>
                            <input type="text" name="short_name" x-model="form.short_name" maxlength="50"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Code</label>
                            <input type="text" name="code" x-model="form.code" maxlength="20"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Faculty</label>
                            <div class="relative" @click.outside="facultyOpen = false">
                                <input type="text" x-model="facultyQuery" @focus="facultyOpen = true" @input="form.faculty_id = ''; facultyOpen = true"
                                       placeholder="Search and select faculty..." autocomplete="off"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <input type="hidden" name="faculty_id" x-model="form.faculty_id">
                                <div x-show="facultyOpen" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                                    <template x-for="f in facultyMatches" :key="f.id">
                                        <button type="button" @click="chooseFaculty(f)"
                                                class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50"
                                                :class="String(f.id) === String(form.faculty_id) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'"
                                                x-text="f.name"></button>
                                    </template>
                                    <p x-show="facultyMatches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
                                </div>
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" x-model="form.description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                    </div>
                </div>
                <div data-modal-actions class="flex justify-between gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <span x-text="mode === 'edit' ? 'Update Department' : 'Create Department'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
    </div>

</x-app-layout>
