<x-app-layout>
    <x-slot name="title">Alumni</x-slot>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Alumni</h1>
    <form method="GET" action="{{ route('alumni.index') }}" class="mb-5 flex flex-wrap items-end gap-3 rounded-xl border border-gray-200 bg-white p-4">
        <label class="text-sm text-gray-700">Name or Student ID<input type="search" name="search" value="{{ request('search') }}" class="mt-1 block rounded-lg border-gray-300 text-sm"></label>
        <label class="text-sm text-gray-700">Program
            <select name="program" class="mt-1 block rounded-lg border-gray-300 text-sm">
                <option value="">All programs</option>
                @foreach($programs as $program)<option value="{{ $program->id }}" @selected(request('program') === $program->id)>{{ $program->name }}</option>@endforeach
            </select>
        </label>
        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Filter</button>
    </form>
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-gray-50">
                <tr><th class="px-4 py-3">Student ID</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Program</th><th class="px-4 py-3">Batch</th><th class="px-4 py-3">Enrollment status</th><th class="px-4 py-3">Active</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                    <tr>
                        <td class="px-4 py-3 font-mono">{{ $student->student_id }}</td>
                        <td class="px-4 py-3 font-medium">
                            @access('students.show')
                                <a href="{{ route('students.show', $student) }}" class="text-blue-600 hover:underline">{{ $student->full_name }}</a>
                            @else
                                {{ $student->full_name }}
                            @endaccess
                        </td>
                        <td class="px-4 py-3">{{ $student->program?->name ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $student->batch?->name ?? '—' }}</td>
                        <td class="px-4 py-3">{{ ucfirst($student->status) }}</td>
                        <td class="px-4 py-3"><x-record-status-switch :record="$student" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No alumni found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($students->hasPages())<div class="border-t border-gray-200 px-4 py-3">{{ $students->links() }}</div>@endif
    </div>
</x-app-layout>
