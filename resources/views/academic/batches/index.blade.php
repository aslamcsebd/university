<x-app-layout>
    <x-slot name="title">Batches & Sections</x-slot>
    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { program_id: '', academic_session_id: '', name: '', intake_year: '{{ date('Y') }}', max_students: 0 },
        progOpen: false, progQuery: '', sessOpen: false, sessQuery: '',
        programs: @js($programs->map(fn($p) => ['id' => $p->id, 'name' => $p->name.' ('.$p->short_name.')'])->values()),
        sessions: @js($sessions->map(fn($s) => ['id' => $s->id, 'name' => $s->name])->values()),
        get progMatches() { const q = this.progQuery.trim().toLowerCase(); return q ? this.programs.filter(p => p.name.toLowerCase().includes(q)) : this.programs; },
        get progLabel() { const p = this.programs.find(p => String(p.id) === String(this.form.program_id)); return p ? p.name : ''; },
        chooseProg(p) { this.form.program_id = p.id; this.progQuery = p.name; this.progOpen = false; },
        get sessMatches() { const q = this.sessQuery.trim().toLowerCase(); return q ? this.sessions.filter(s => s.name.toLowerCase().includes(q)) : this.sessions; },
        get sessLabel() { const s = this.sessions.find(s => String(s.id) === String(this.form.academic_session_id)); return s ? s.name : ''; },
        chooseSess(s) { this.form.academic_session_id = s.id; this.sessQuery = s.name; this.sessOpen = false; },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { program_id: '', academic_session_id: '', name: '', intake_year: '{{ date('Y') }}', max_students: 0 }; this.progQuery = ''; this.sessQuery = ''; this.progOpen = false; this.sessOpen = false; this.modalKey++; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ program_id: '', academic_session_id: '', name: '', intake_year: '', max_students: 0 }, data); this.progQuery = this.progLabel; this.sessQuery = this.sessLabel; this.progOpen = false; this.sessOpen = false; this.modalKey++; this.open = true; }
    }">
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Batches & Sections</h1><p class="text-sm text-gray-500 mt-1">Manage student batches and sections</p></div>
        @access('batches.create')
        <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Batch
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
        <form method="GET" class="flex gap-3">
            <x-filter-search name="search" value="label" placeholder="Search batches..." :options="$allBatches->map(fn($b)=>['id'=>$b->id,'name'=>$b->name])" :selected="request('search')" />
            <x-filter-search name="program" placeholder="Search program..." :options="$programs->map(fn($p)=>['id'=>$p->id,'name'=>$p->name])" :selected="request('program')" />
            @if(request()->hasAny(['search','program']))@access('batches.index')
<a href="{{ route('batches.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm">Clear</a>
        @endaccess
@endif
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Batch Name</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Program</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Session</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Intake Year</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Max Students</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Sections</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($batches as $batch)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-900">{{ $batch->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $batch->program?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $batch->academicSession?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $batch->intake_year ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $batch->max_students ?: 'Unlimited' }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $batch->sections_count }}</td>
                    <td class="px-5 py-3"><x-record-status-switch :record="$batch" /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('batches.edit')
                            <button type="button" class="row-action" title="Edit"
                                    @click="openEdit('{{ $batch->id }}', {{ \Illuminate\Support\Js::from($batch->only(['program_id','academic_session_id','name','intake_year','max_students'])) }})">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @endaccess
                            @access('batches.destroy')
                            <form method="POST" action="{{ route('batches.destroy', $batch) }}" data-confirm="Delete this batch?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-gray-400">No batches yet. @access('batches.create')
<button type="button" @click="openCreate()" class="text-blue-600">Add one →</button>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($batches->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $batches->links() }}</div>@endif
    </div>

    {{-- Create / Edit Batch Modal --}}
    @if(\App\Support\PermissionCatalog::canVisit(auth()->user(), 'batches.store') || \App\Support\PermissionCatalog::canVisit(auth()->user(), 'batches.update'))
    <div x-cloak :class="open ? '' : 'hidden'" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div :key="modalKey" data-modal-panel class="relative bg-white rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Batch' : 'Add Batch'"></h2>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <hr class="border-gray-200">

            <form x-modal-form="open" :action="mode === 'edit' ? '{{ url('/batches') }}/' + id : '{{ route('batches.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                <div class="px-6 py-4 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Program <span class="text-red-500">*</span></label>
                            <div data-modal-picker class="relative" @click.outside="progOpen = false">
                                <input data-modal-selection aria-required="true" type="text" x-model="progQuery" @focus="progOpen = true" @input="form.program_id = ''; progOpen = true"
                                       placeholder="Search and select program..." autocomplete="off"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('program_id') border-red-400 @enderror">
                                <input x-effect="form.program_id; $dispatch('modal-field-change')" type="hidden" name="program_id" x-model="form.program_id">
                                <div x-show="progOpen" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                                    <template x-for="p in progMatches" :key="p.id">
                                        <button type="button" @click="chooseProg(p)" class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50" :class="String(p.id) === String(form.program_id) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'" x-text="p.name"></button>
                                    </template>
                                    <p x-show="progMatches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
                                </div>
                            </div>
                            @error('program_id')<p data-modal-server-error="program_id" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Academic Session <span class="text-red-500">*</span></label>
                            <div data-modal-picker class="relative" @click.outside="sessOpen = false">
                                <input data-modal-selection aria-required="true" type="text" x-model="sessQuery" @focus="sessOpen = true" @input="form.academic_session_id = ''; sessOpen = true"
                                       placeholder="Search and select session..." autocomplete="off"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('academic_session_id') border-red-400 @enderror">
                                <input x-effect="form.academic_session_id; $dispatch('modal-field-change')" type="hidden" name="academic_session_id" x-model="form.academic_session_id">
                                <div x-show="sessOpen" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                                    <template x-for="s in sessMatches" :key="s.id">
                                        <button type="button" @click="chooseSess(s)" class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50" :class="String(s.id) === String(form.academic_session_id) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'" x-text="s.name"></button>
                                    </template>
                                    <p x-show="sessMatches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
                                </div>
                            </div>
                            @error('academic_session_id')<p data-modal-server-error="academic_session_id" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Batch Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name" required placeholder="e.g. CSE-2025"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
                            @error('name')<p data-modal-server-error="name" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Intake Year</label>
                            <input type="number" name="intake_year" x-model="form.intake_year" min="2000" max="2100"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Students</label>
                            <input type="number" name="max_students" x-model="form.max_students" min="0"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-400 mt-1">0 = unlimited</p>
                        </div>
                    </div>
                </div>
                <div data-modal-actions class="flex justify-between gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <span x-text="mode === 'edit' ? 'Update Batch' : 'Create Batch'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
    </div>

</x-app-layout>