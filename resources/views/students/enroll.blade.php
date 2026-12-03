<x-app-layout>
    <x-slot name="title">Enroll Student</x-slot>
    <div class="flex items-center gap-3 mb-6">
        @access('enrollments.index')
        <a href="{{ route('enrollments.index') }}" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        @endaccess
        <h1 class="text-2xl font-bold text-gray-900">Enroll Student</h1>
    </div>
    <div class="max-w-2xl space-y-5">
        {{-- Single Enrollment --}}
        @access('enrollments.store')
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Single Student Enrollment</h3>
            <form method="POST" data-record-form action="{{ route('enrollments.store') }}" class="space-y-4">
                @csrf
                <div><x-searchable-select id="student_id" name="student_id" label="Student" :options="$students->map(fn($s)=>['id'=>$s->id,'name'=>$s->full_name.' ('.$s->student_id.')'])" required /></div>
                <div><x-searchable-select id="semester_id" name="semester_id" label="Semester" :options="$semesters->map(fn($s)=>['id'=>$s->id,'name'=>$s->name.' ('.$s->academicSession?->name.')'.($s->is_current ? ' ★ Current' : '')])" :selected="old('semester_id', $semesters->firstWhere('is_current', true)?->id)" required /></div>
                <div><x-searchable-select id="section_id" name="section_id" label="Section" :options="$sections->map(fn($s)=>['id'=>$s->id,'name'=>$s->batch?->name.' — Section '.$s->name])" /></div>
                <div data-record-form-actions>
                    <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Enroll Student</button>
                </div>
            </form>
        </div>
        @endaccess
    </div>
</x-app-layout>
