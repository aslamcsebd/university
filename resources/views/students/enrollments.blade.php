<x-app-layout>
    <x-slot name="title">Enrollments</x-slot>
    <x-page-header title="Student Enrollments" subtitle="Manage semester enrollments">
        @access('enrollments.bulk')
        <a href="{{ route('enrollments.bulk') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Bulk Enroll</a>
        @endaccess
        @access('enrollments.create')
        <a data-record-form-dialog="Enroll student" href="{{ route('enrollments.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Enroll Student
        </a>
        @endaccess
    </x-page-header>
    <x-filter-bar :filters="['semester','status']" placeholder="Search student name or ID...">
        <x-filter-search name="semester" placeholder="Search semester..." :options="$semesters->map(fn($s)=>['id'=>$s->id,'name'=>$s->name.' ('.$s->academicSession?->name.')'])" :selected="request('semester')" />
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">All Status</option>
            <option value="active" {{ request('status')=='active'?'selected':'' }}>Active</option>
            <option value="withdrawn" {{ request('status')=='withdrawn'?'selected':'' }}>Withdrawn</option>
            <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
        </select>
    </x-filter-bar>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                <tr>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Student</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Program</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Semester</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Section</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Enrolled</th>
                    <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th>
                    <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($enrollments as $enroll)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ $enroll->student?->full_name }}</p>
                        <p class="text-xs font-mono text-purple-600">{{ $enroll->student?->student_id }}</p>
                    </td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $enroll->student?->program?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $enroll->semester?->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $enroll->section?->name ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $enroll->enrolled_at?->format('d M Y') }}</td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$enroll" hide-label /></td><td class="row-action-cell px-5 py-3 text-right">
                        @if($enroll->status === 'active')
                        @access('enrollments.withdraw')
                        <form method="POST" action="{{ route('enrollments.withdraw', $enroll) }}" data-confirm="Withdraw this enrollment?">@csrf @method('PATCH')
                            <x-row-action icon="end" label="Withdraw" show-label danger type="submit" />
                        </form>
                        @endaccess
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No enrollments found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($enrollments->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $enrollments->links() }}</div>@endif
    </div>
</x-app-layout>
