<x-app-layout>
    <x-slot name="title">Class Schedules</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Class Schedules</h1><p class="text-sm text-gray-500 mt-1">Weekly class timetable</p></div>
        @access('schedules.create')
        <button onclick="document.getElementById('createScheduleModal').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Schedule
        </button>
        @endaccess
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex gap-3">
            <select name="semester_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Semesters</option>
                @foreach($semesters as $s)<option value="{{ $s->id }}" {{ request('semester_id')==$s->id || $semester?->id==$s->id ? 'selected':'' }}>{{ $s->name }} ({{ $s->academicSession?->name }}) {{ $s->is_current ? '★':'' }}</option>@endforeach
            </select>
            <x-search-button />
        </form>
    </div>
    @if($semester)<p class="text-sm text-blue-600 mb-4 font-medium">Showing: {{ $semester->name }}</p>@endif
    @php $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']; @endphp
    @foreach($days as $dayNum => $dayName)
        @php $daySchedules = $schedules->where('day_of_week', $dayNum); @endphp
        @if($daySchedules->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-4">
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-100"><h3 class="font-semibold text-gray-900">{{ $dayName }}</h3></div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100"><tr><th class="text-left px-5 py-2 font-medium text-gray-600">Time</th><th class="text-left px-5 py-2 font-medium text-gray-600">Course</th><th class="text-left px-5 py-2 font-medium text-gray-600">Section</th><th class="text-left px-5 py-2 font-medium text-gray-600">Room</th><th class="text-left px-5 py-2 font-medium text-gray-600">Active</th><th class="row-action-heading text-right px-5 py-2 font-medium text-gray-600">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($daySchedules as $sch)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-2 text-gray-700 font-medium">{{ $sch->start_time }} – {{ $sch->end_time }}</td>
                        <td class="px-5 py-2"><p class="font-medium text-gray-900">{{ $sch->sessionCourse?->course?->name }}</p><p class="text-xs text-gray-400">{{ $sch->sessionCourse?->course?->code }}</p></td>
                        <td class="px-5 py-2 text-gray-500">{{ $sch->sessionCourse?->section?->name ?? '—' }}</td>
                        <td class="px-5 py-2 text-gray-500">{{ $sch->room?->name ?? '—' }}</td>
                        <td class="px-5 py-2"><x-record-status-switch :record="$sch" /></td>
                        <td class="row-action-cell px-5 py-2 text-right">
                            @access('schedules.destroy')
                            <form method="POST" action="{{ route('schedules.destroy', $sch) }}" data-confirm="Remove?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Remove" type="submit" />
                            </form>
                            @endaccess
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    @endforeach
    @if($schedules->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">No schedules yet. @access('schedules.create')
<button onclick="document.getElementById('createScheduleModal').classList.remove('hidden')" class="text-blue-600">Add one →</button>
@endaccess</div>
    @endif

    {{-- Create Schedule Modal --}}
    @access('schedules.create')
    <div data-modal-panel id="createScheduleModal" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" onclick="document.getElementById('createScheduleModal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Add Class Schedule</h2>
                <button type="button" onclick="document.getElementById('createScheduleModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            @access('schedules.store')
            @if($errors->has('conflict'))
            <div class="mx-6 mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">⚠ {{ $errors->first('conflict') }}</div>
            @endif
            <form x-modal-form data-modal-reset method="POST" action="{{ route('schedules.store') }}">
                @csrf
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Course (Session Course) <span class="text-red-500">*</span></label>
                        <select name="session_course_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">— Select Course —</option>
                            @foreach($sessionCourses as $sc)<option value="{{ $sc->id }}" {{ old('session_course_id')==$sc->id?'selected':'' }}>{{ $sc->course?->name }} ({{ $sc->course?->code }}) — {{ $sc->section?->name ?? 'No Section' }}</option>@endforeach
                        </select>
                        @error('session_course_id')<p data-modal-server-error="session_course_id" class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Day <span class="text-red-500">*</span></label>
                        <select name="day_of_week" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach($days as $num => $name)<option value="{{ $num }}" {{ old('day_of_week')==$num?'selected':'' }}>{{ $name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Start Time <span class="text-red-500">*</span></label>
                            <input type="time" name="start_time" data-modal-default="" value="{{ old('start_time') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">End Time <span class="text-red-500">*</span></label>
                            <input type="time" name="end_time" data-modal-after="start_time" data-modal-default="" value="{{ old('end_time') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Room</label>
                        <select name="room_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">— No Room —</option>
                            @foreach($rooms as $room)<option value="{{ $room->id }}" {{ old('room_id')==$room->id?'selected':'' }}>{{ $room->name }} ({{ $room->building?->name }}) — Cap: {{ $room->capacity }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div data-modal-actions class="flex justify-end gap-3 px-6 py-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('createScheduleModal').classList.add('hidden')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Create Schedule</button>
                </div>
            </form>
            @endaccess
        </div>
    </div>
    @endaccess

</x-app-layout>
