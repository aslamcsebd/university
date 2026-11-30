<x-app-layout>
    <x-slot name="title">Students</x-slot>
    <x-page-header title="Students" :subtitle="number_format($students->total()).' students found'">
        @access('students.create')
        <a data-record-form-dialog="Add student" href="{{ route('students.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Student
        </a>
        @endaccess
    </x-page-header>
    <x-filter-bar :filters="['program','batch','status']" placeholder="Search name, ID or email...">
        <select name="program" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Programs</option>
            @foreach($programs as $p)<option value="{{ $p->id }}" {{ request('program')==$p->id?'selected':'' }}>{{ $p->name }}</option>@endforeach
        </select>
        <select name="batch" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Batches</option>
            @foreach($batches as $b)<option value="{{ $b->id }}" {{ request('batch')==$b->id?'selected':'' }}>{{ $b->name }}</option>@endforeach
        </select>
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Status</option>
            @foreach($statuses as $s)<option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach
        </select>
    </x-filter-bar>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Student</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Student ID</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Program</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Batch</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Admission</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <x-avatar :name="$student->full_name" :photo="$student->photo" class="w-8 h-8" />
                            <div>
                                <p class="font-medium text-gray-900">{{ $student->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $student->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 font-mono text-xs text-purple-600 font-medium">{{ $student->student_id }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $student->program?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $student->batch?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $student->admission_date?->format('d M Y') ?? '—' }}</td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$student" hide-label /></td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        <div class="row-actions">
                            @access('students.show')
                            <x-row-action icon="view" label="View" href="{{ route('students.show', $student) }}" />
                            @endaccess
                            @access('students.edit')
                            <x-row-action icon="edit" label="Edit" data-record-form-dialog="Edit student" :href="route('students.edit', $student)" />
                            @endaccess
                            @access('students.destroy')
                            <form method="POST" action="{{ route('students.destroy', $student) }}" data-confirm="Delete student?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No students found. @access('students.create')
<a data-record-form-dialog="Add student" href="{{ route('students.create') }}" class="text-blue-600">Add one →</a>
@endaccess</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($students->hasPages())<div class="px-5 py-4 border-t border-gray-100">{{ $students->links() }}</div>@endif
    </div>
</x-app-layout>
