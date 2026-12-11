<x-app-layout>
    <x-slot name="title">Exam Types</x-slot>

    <div x-data="{
        modal: false, mode: 'create', id: null,
        form: { semester_id: '', name: '', description: '' },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { semester_id: '', name: '', description: '' }; this.modalKey++; this.modal = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ semester_id: '', name: '', description: '' }, data); this.modalKey++; this.modal = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Exam Types</h1>
                <p class="mt-1 text-sm text-gray-500">Manage exam types for {{ $semester ? $semester->name : 'all semesters' }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('exam-types.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Exam Type
                    </button>
                @endaccess
                <select x-model="semester_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" x-on:change="window.location = '{{ route('exam-types.index') }}?semester_id=' + this.value">
                    <option value="">All Semesters</option>
                    @foreach($semesters as $sem)
                        <option value="{{ $sem->id }}" {{ $semester && $semester->id == $sem->id ? 'selected' : '' }}>{{ $sem->name }} ({{ $sem->academicSession?->name }})</option>
                    @endforeach
                </select>
            </div>
        </header>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Exam Type</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Max Marks</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Pass Marks</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Duration</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Weightage</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Semester</th>
                        <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($examTypes as $type)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{ $type->name }}</span>
                            @if($type->description)
                                <p class="text-xs text-gray-400 mt-1">{{ Str::limit($type->description, 50) }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center font-bold text-gray-900">{{ $type->max_marks ?? '—' }}</td>
                        <td class="px-5 py-3 text-center font-bold text-red-500">{{ $type->pass_marks ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $type->duration ?? '—' }}</td>
                        <td class="px-5 py-3 text-center font-bold text-blue-600">{{ $type->weightage ?? '—' }}%</td>
                        <td class="px-5 py-3 text-center text-gray-500">{{ $type->semester?->name ?? 'Global' }}</td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            <div class="row-actions flex justify-end gap-1">
                                @access('exam-types.update')
                                <x-row-action icon="edit" label="Edit Exam Type" x-on:click="openEdit('{{ $type->id }}', {{ \Illuminate\Support\Js::from($type->only(['semester_id','name','description'])) }})" />
                                @endaccess
                                @access('exam-types.destroy')
                                <x-row-action icon="delete" label="Delete Exam Type" show-label form-method="POST" form-action="{{ route('exam-types.destroy', $type) }}" form-confirm="Delete this exam type?" />
                                @endaccess
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No exam types yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($examTypes->hasPages())
        <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 text-sm font-medium text-gray-700">{{ $examTypes->links() }}</div>
        @endif

        {{-- Add/Edit Exam Type Modal --}}
        @access('exam-types.store')
        <div x-cloak x-show="modal" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Exam Type' : 'Add Exam Type'"></h2>
                    <button type="button" @click="modal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form :action="mode === 'edit' ? '{{ url('/exam-types') }}/' + id : '{{ route('exam-types.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                            <select name="semester_id" x-model="form.semester_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Global (all semesters)</option>
                                @foreach($semesters as $sem)
                                    <option value="{{ $sem->id }}">{{ $sem->name }} ({{ $sem->academicSession?->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name" required maxlength="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" x-model="form.description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="modal = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Add Type'">Add Type</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>