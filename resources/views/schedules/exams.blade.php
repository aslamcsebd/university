<x-app-layout>
    <x-slot name="title">Exam Schedules</x-slot>

    <div x-data="{
        modal: false, mode: 'create', id: null,
        form: { session_course_id: '', room_id: '', date: '', start_time: '', end_time: '' },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { session_course_id: '', room_id: '', date: '', start_time: '', end_time: '' }; this.modalKey++; this.modal = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ session_course_id: '', room_id: '', date: '', start_time: '', end_time: '' }, data); this.modalKey++; this.modal = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Exam Schedules</h1>
                <p class="mt-1 text-sm text-gray-500">Manage examination timetables {{ $semester ? '— ' . $semester->name : '' }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('exam-schedules.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Exam Schedule
                    </button>
                @endaccess
                <select wire:model="semester_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" x-on:change="$wire.semesterChanged($event.target.value)">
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
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Date</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Course</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Time</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Room</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Active</th>
                        <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($schedules as $sch)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $sch->date->format('d M Y') }}</td>
                        <td class="px-5 py-3">
                            <p class="font-medium">{{ $sch->sessionCourse?->course?->name }}</p>
                            <p class="text-xs text-gray-400">{{ $sch->sessionCourse?->course?->code }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ $sch->start_time }} – {{ $sch->end_time }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $sch->room?->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $sch->is_published ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $sch->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center"><x-record-status-switch :record="$sch" hide-label /></td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            <div class="row-actions flex justify-end gap-1">
                                @if(!$sch->is_published)
                                @access('exam-schedules.publish')
                                <form method="POST" action="{{ route('exam-schedules.publish', $sch) }}">@csrf
                                    <x-row-action icon="publish" label="Publish" show-label type="submit" />
                                </form>
                                @endaccess
                                @endif
                                @access('exam-schedules.update')
                                <x-row-action icon="edit" label="Edit Schedule" x-on:click="openEdit('{{ $sch->id }}', {{ \Illuminate\Support\Js::from($sch->only(['session_course_id','room_id','date','start_time','end_time'])) }})" />
                                @endaccess
                                @access('exam-schedules.destroy')
                                <x-row-action icon="delete" label="Delete Schedule" show-label form-method="POST" form-action="{{ route('exam-schedules.destroy', $sch) }}" form-confirm="Delete this exam schedule?" />
                                @endaccess
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No exam schedules yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($schedules->hasPages())
            <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 text-sm font-medium text-gray-700">{{ $schedules->links() }}</div>
            @endif
        </div>

        {{-- Add/Edit Exam Schedule Modal --}}
        @access('exam-schedules.store')
        <div x-cloak x-show="modal" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Exam Schedule' : 'Add Exam Schedule'"></h2>
                    <button type="button" @click="modal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form :action="mode === 'edit' ? '{{ url('/exam-schedules') }}/' + id : '{{ route('exam-schedules.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Course <span class="text-red-500">*</span></label>
                            <select name="session_course_id" x-model="form.session_course_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select course</option>
                                @foreach(\App\Models\SessionCourse::with('course', 'section')->whereHas('semester', fn($q) => $q->where('is_current', true))->get() as $sc)
                                    <option value="{{ $sc->id }}">{{ $sc->course?->name }} ({{ $sc->section?->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Room</label>
                            <select name="room_id" x-model="form.room_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">No room</option>
                                @foreach(\App\Models\Room::orderBy('name')->get() as $room)
                                    <option value="{{ $room->id }}">{{ $room->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                                <input type="date" name="date" x-model="form.date" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Start Time <span class="text-red-500">*</span></label>
                                <input type="time" name="start_time" x-model="form.start_time" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">End Time <span class="text-red-500">*</span></label>
                            <input type="time" name="end_time" x-model="form.end_time" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="modal = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Add Schedule'">Add Schedule</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>