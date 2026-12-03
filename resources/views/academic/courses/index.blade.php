<x-app-layout>
    <x-slot name="title">Courses</x-slot>
    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { name: '', code: '', department_id: '', credit_hours: 3, type: '{{ $types[0] ?? '' }}', description: '' },
        deptOpen: false, deptQuery: '',
        departments: @js($departments->map(fn($d) => ['id' => $d->id, 'name' => $d->name])->values()),
        get deptMatches() {
            const q = this.deptQuery.trim().toLowerCase();
            if (!q) return this.departments;
            return this.departments.filter(d => d.name.toLowerCase().includes(q));
        },
        get deptLabel() {
            const d = this.departments.find(d => String(d.id) === String(this.form.department_id));
            return d ? d.name : '';
        },
        chooseDept(d) { this.form.department_id = d.id; this.deptQuery = d.name; this.deptOpen = false; },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { name: '', code: '', department_id: '', credit_hours: 3, type: '{{ $types[0] ?? '' }}', description: '' }; this.deptQuery = ''; this.deptOpen = false; this.modalKey++; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ name: '', code: '', department_id: '', credit_hours: 3, type: '', description: '' }, data); this.deptQuery = this.deptLabel; this.deptOpen = false; this.modalKey++; this.open = true; }
    }">
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Courses</h1><p class="text-sm text-gray-500 mt-1">Manage all university courses</p></div>
        @access('courses.create')
        <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Course
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
        <form method="GET" class="flex gap-3">
            <x-filter-search name="search" value="label" placeholder="Search by name or code..." :options="$allCourses->map(fn($c)=>['id'=>$c->id,'name'=>$c->name])" :selected="request('search')" />
            <x-filter-search name="department" placeholder="Search department..." :options="$departments->map(fn($d)=>['id'=>$d->id,'name'=>$d->name])" :selected="request('department')" />
            <select name="type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Types</option>
                @foreach($types as $t)<option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach
            </select>
            @if(request()->hasAny(['search','department','type']))@access('courses.index')
<a href="{{ route('courses.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Code</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Course Name</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Department</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Credits</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Type</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Subjects</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($courses as $course)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-xs text-blue-600 font-medium">{{ $course->code }}</td>
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $course->department?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $course->credit_hours }}</td>
                    <td class="px-5 py-3">
                        @php $tc=['core'=>'bg-blue-100 text-blue-700','elective'=>'bg-green-100 text-green-700','lab'=>'bg-yellow-100 text-yellow-700','thesis'=>'bg-purple-100 text-purple-700','other'=>'bg-gray-100 text-gray-600']; @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $tc[$course->type] ?? 'bg-gray-100 text-gray-600' }}">{{ ucfirst($course->type) }}</span>
                    </td>
                    <td class="px-5 py-3 text-gray-500">{{ $course->subjects_count }}</td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$course" /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('courses.show')
                            <x-row-action icon="view" label="View" href="{{ route('courses.show', $course) }}" />
                            @endaccess
                            @access('courses.edit')
                            <button type="button" class="row-action" title="Edit"
                                    @click="openEdit('{{ $course->id }}', {{ \Illuminate\Support\Js::from($course->only(['name','code','department_id','credit_hours','type','description'])) }})">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @endaccess
                            @access('courses.destroy')
                            <form method="POST" action="{{ route('courses.destroy', $course) }}" data-confirm="Delete this course?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No courses yet. @access('courses.create')
<button type="button" @click="openCreate()" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($courses->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $courses->links() }}</div>@endif
    </div>

    {{-- Create / Edit Course Modal --}}
    @if(\App\Support\PermissionCatalog::canVisit(auth()->user(), 'courses.store') || \App\Support\PermissionCatalog::canVisit(auth()->user(), 'courses.update'))
    <div x-cloak :class="open ? '' : 'hidden'" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div :key="modalKey" data-modal-panel class="relative bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Course' : 'Add Course'"></h2>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <hr class="border-gray-200">

            <form x-modal-form="open" data-modal-unique="{{ route('modal-uniqueness', ['form' => 'courses']) }}" :data-modal-record="id" :action="mode === 'edit' ? '{{ url('/courses') }}/' + id : '{{ route('courses.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Course Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                            @error('name')<p data-modal-server-error="name" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Course Code <span class="text-red-500">*</span></label>
                            <input type="text" name="code" data-modal-unique-field x-model="form.code" required maxlength="50" placeholder="e.g. CS101"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('code') border-red-400 @enderror">
                            @error('code')<p data-modal-server-error="code" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department <span class="text-red-500">*</span></label>
                            <div data-modal-picker class="relative" @click.outside="deptOpen = false">
                                <input data-modal-selection aria-required="true" type="text" x-model="deptQuery" @focus="deptOpen = true" @input="form.department_id = ''; deptOpen = true"
                                       placeholder="Search and select department..." autocomplete="off"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('department_id') border-red-400 @enderror">
                                <input x-effect="form.department_id; $dispatch('modal-field-change')" type="hidden" name="department_id" x-model="form.department_id">
                                <div x-show="deptOpen" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                                    <template x-for="d in deptMatches" :key="d.id">
                                        <button type="button" @click="chooseDept(d)"
                                                class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50"
                                                :class="String(d.id) === String(form.department_id) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'"
                                                x-text="d.name"></button>
                                    </template>
                                    <p x-show="deptMatches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
                                </div>
                            </div>
                            @error('department_id')<p data-modal-server-error="department_id" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Credit Hours <span class="text-red-500">*</span></label>
                            <input type="number" name="credit_hours" x-model="form.credit_hours" required min="0.5" max="6" step="0.5"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                            <select name="type" x-model="form.type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @foreach($types as $t)<option value="{{ $t }}">{{ ucfirst($t) }}</option>@endforeach
                            </select>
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
                        <span x-text="mode === 'edit' ? 'Update Course' : 'Create Course'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
    </div>

</x-app-layout>