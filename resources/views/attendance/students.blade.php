<x-app-layout>
    <x-slot name="title">Student Attendance</x-slot>
    <div class="mb-6"><h1 class="text-2xl font-bold text-gray-900">Student Attendance</h1><p class="text-sm text-gray-500 mt-1">Mark attendance for class sessions</p></div>
    <div class="space-y-5" data-student-attendance x-data="studentAttendance(@js(route('attendance.students.list')))">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4">Select Class</h3>
            <form id="attendanceForm" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex-1"><label class="block text-sm font-medium text-gray-700 mb-1">Course</label>
                    <select id="courseSelect" x-ref="course" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">— Select Course —</option>
                        @foreach($sessionCourses as $sc)<option value="{{ $sc->id }}">{{ $sc->course?->name }} — {{ $sc->section?->name ?? 'No Section' }}</option>@endforeach
                    </select>
                </div>
                <div class="sm:w-56"><label class="block text-sm font-medium text-gray-700 mb-1">Date</label><input type="date" id="dateInput" x-ref="date" value="{{ now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                @access('attendance.students.mark')
                    @access('attendance.students.list')
                        <button type="button" @click="loadStudents()" :disabled="loading" class="w-full sm:w-auto px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 whitespace-nowrap">Load Students</button>
                    @endaccess
                @endaccess
            </form>
        </div>
        <div id="attendancePanel" x-show="loaded" x-cloak>
            @access('attendance.students.mark')
            <form method="POST" action="{{ route('attendance.students.mark') }}" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                @csrf
                <input type="hidden" name="session_course_id" id="hiddenCourse" :value="loadedCourse">
                <input type="hidden" name="date" id="hiddenDate" :value="loadedDate">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900">Mark Attendance</h3>
                    <div class="flex gap-2">
                        <button type="button" @click="markAll('present')" class="px-3 py-1 bg-green-100 text-green-700 rounded text-xs hover:bg-green-200">All Present</button>
                        <button type="button" @click="markAll('absent')" class="px-3 py-1 bg-red-100 text-red-700 rounded text-xs hover:bg-red-200">All Absent</button>
                    </div>
                </div>
                <div id="studentsList" class="divide-y divide-gray-100">
                    <p x-show="students.length === 0" class="p-5 text-gray-400 text-sm">No enrolled students found.</p>
                    <template x-for="student in students" :key="student.student_id">
                        <div class="flex items-center justify-between px-5 py-3">
                            <div><p class="font-medium text-sm text-gray-900" x-text="student.student_name"></p><p class="text-xs text-gray-400" x-text="student.student_no"></p></div>
                            <div class="flex gap-2">
                                <template x-for="(color, status) in statuses" :key="status">
                                    <label class="flex items-center gap-1 cursor-pointer">
                                        <input type="radio" :name="'attendance[' + student.student_id + '][status]'" :value="status" x-model="student.status" class="student-radio" :data-id="student.student_id">
                                        <span :class="color" class="text-xs capitalize" x-text="status"></span>
                                    </label>
                                </template>
                                <input type="hidden" :name="'attendance[' + student.student_id + '][student_id]'" :value="student.student_id">
                            </div>
                        </div>
                    </template>
                </div>
                <div class="px-5 py-4 border-t border-gray-100">
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Save Attendance</button>
                </div>
            </form>
            @endaccess
        </div>
    </div>
</x-app-layout>
