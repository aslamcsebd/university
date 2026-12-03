<x-app-layout>
    <x-slot name="title">Results</x-slot>
    <div class="flex items-center justify-between mb-6">
        <div><h1 class="text-2xl font-bold text-gray-900">Result Management</h1><p class="text-sm text-gray-500 mt-1">Process and publish semester results</p></div>
    </div>

    {{-- Process & Publish Actions --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-5">
        <h3 class="font-semibold text-gray-900 mb-3">Actions</h3>
        <div class="flex flex-wrap gap-3">
            @access('results.process')
            <form data-confirm="Process results for selected semester?" method="POST" action="{{ route('results.process') }}" class="flex gap-2">
                @csrf
                <select name="semester_id" required class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">— Select Semester —</option>
                    @foreach($semesters as $s)<option value="{{ $s->id }}" {{ $semester?->id==$s->id?'selected':'' }}>{{ $s->name }} ({{ $s->academicSession?->name }}) {{ $s->is_current?'★ Current':'' }}</option>@endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Process Results</button>
            </form>
            @endaccess
            @access('results.publish')
            <form data-confirm="Publish all results? Students will be able to see them." method="POST" action="{{ route('results.publish') }}" class="flex gap-2">
                @csrf
                <select name="semester_id" required class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">— Select Semester —</option>
                    @foreach($semesters as $s)<option value="{{ $s->id }}" {{ $semester?->id==$s->id?'selected':'' }}>{{ $s->name }}</option>@endforeach
                </select>
                <x-row-action icon="publish" label="Publish Results" show-label type="submit" />
            </form>
            @endaccess
        </div>
    </div>

    {{-- Results Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-semibold text-gray-900">Results {{ $semester ? '— '.$semester->name : '' }}</h2>
            <span class="text-sm text-gray-400">{{ $results->total() }} records</span>
        </div>
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700"><tr><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Student</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Course</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Marks</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">%</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Grade</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">GPA</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Pass</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($results as $result)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3"><p class="font-medium text-gray-900">{{ $result->student?->full_name }}</p><p class="text-xs font-mono text-purple-600">{{ $result->student?->student_id }}</p></td>
                    <td class="px-5 py-3 text-gray-500">{{ $result->sessionCourse?->course?->name }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $result->obtained_marks }} / {{ $result->total_marks }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ number_format($result->percentage, 1) }}%</td>
                    <td class="px-5 py-3 font-bold text-blue-700">{{ $result->letter_grade ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $result->gpa_point }}</td>
                    <td class="px-5 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $result->is_pass ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $result->is_pass ? 'Pass' : 'Fail' }}</span></td>
                    <td class="px-5 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $result->is_published ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $result->is_published ? 'Published' : 'Draft' }}</span></td>
                <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$result" /></td></tr>
                @empty
                <tr><td colspan="9" class="px-5 py-12 text-center text-gray-400">No results yet. Select a semester and click "Process Results".</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($results->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $results->links() }}</div>@endif
    </div>
</x-app-layout>
