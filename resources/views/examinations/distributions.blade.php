<x-app-layout>
    <x-slot name="title">Mark Distributions</x-slot>

    <div x-data="{
        modal: false, mode: 'create', id: null,
        form: { session_course_id: '', exam_type_id: '', total_marks: '', pass_marks: '', weightage: '' },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { session_course_id: '', exam_type_id: '', total_marks: '', pass_marks: '', weightage: '' }; this.modalKey++; this.modal = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ session_course_id: '', exam_type_id: '', total_marks: '', pass_marks: '', weightage: '' }, data); this.modalKey++; this.modal = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Mark Distributions</h1>
                <p class="mt-1 text-sm text-gray-500">Configure marks weightage per course and exam type {{ $semester ? '— ' . $semester->name : '' }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('mark-distributions.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Distribution
                    </button>
                @endaccess
            </div>
        </header>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Program</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Course</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Exam Type</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Max Marks</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Pass Marks</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Weightage</th>
                        <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($distributions as $dist)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-semibold text-gray-900">{{ $dist->sessionCourse?->course?->program?->name ?? '—' }}</td>
                        <td class="px-5 py-3">
                            <p class="font-medium">{{ $dist->sessionCourse?->course?->name }}</p>
                            <p class="text-xs text-gray-400">{{ $dist->sessionCourse?->section?->name }}</p>
                        </td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{ $dist->examType->name }}</span>
                        </td>
                        <td class="px-5 py-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-700">{{ $dist->total_marks }}</span></td>
                        <td class="px-5 py-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">{{ $dist->pass_marks ?? '—' }}</span></td>
                        <td class="px-5 py-3 text-center font-bold text-blue-600">{{ $dist->weightage }}%</td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            <div class="row-actions flex justify-end gap-1">
                                @access('mark-distributions.update')
                                <x-row-action icon="edit" label="Edit Distribution" x-on:click="openEdit('{{ $dist->id }}', {{ \Illuminate\Support\Js::from($dist->only(['session_course_id','exam_type_id','total_marks','pass_marks','weightage'])) }})" />
                                @endaccess
                                @access('mark-distributions.destroy')
                                <x-row-action icon="delete" label="Delete Distribution" show-label form-method="POST" form-action="{{ route('mark-distributions.destroy', $dist) }}" form-confirm="Delete this distribution?" />
                                @endaccess
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No mark distributions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($distributions->hasPages())
        <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 text-sm font-medium text-gray-700">{{ $distributions->links() }}</div>
        @endif

        {{-- Add/Edit Mark Distribution Modal --}}
        @access('mark-distributions.store')
        <div x-cloak x-show="modal" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Distribution' : 'Add Distribution'"></h2>
                    <button type="button" @click="modal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form :action="mode === 'edit' ? '{{ url('/mark-distributions') }}/' + id : '{{ route('mark-distributions.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Course <span class="text-red-500">*</span></label>
                            <select name="session_course_id" x-model="form.session_course_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select course</option>
                                @foreach($sessionCourses as $sc)
                                    <option value="{{ $sc->id }}">{{ $sc->course?->name }} ({{ $sc->section?->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Exam Type <span class="text-red-500">*</span></label>
                            <select name="exam_type_id" x-model="form.exam_type_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select exam type</option>
                                @foreach($examTypes as $et)
                                    <option value="{{ $et->id }}">{{ $et->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Max Marks <span class="text-red-500">*</span></label>
                                <input type="number" name="total_marks" x-model="form.total_marks" required min="1" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pass Marks</label>
                                <input type="number" name="pass_marks" x-model="form.pass_marks" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Weightage (%) <span class="text-red-500">*</span></label>
                            <input type="number" name="weightage" x-model="form.weightage" required min="0.01" max="100" step="0.01" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="modal = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Add Distribution'">Add Distribution</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>