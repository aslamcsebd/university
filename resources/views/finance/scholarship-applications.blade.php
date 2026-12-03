<x-app-layout>
    <x-slot name="title">Scholarship Applications</x-slot>
    <div class="flex items-center gap-3 mb-6">
        @access('scholarships.index')
        <a href="{{ route('scholarships.index') }}" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        @endaccess
        <h1 class="text-2xl font-bold text-gray-900">Scholarship Applications</h1>
    </div>
    @access('scholarships.apply')
        <details class="mb-5" @if($errors->any()) open @endif>
            <summary class="inline-block cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add Application</summary>
            <form method="POST" action="{{ route('scholarships.apply') }}" class="mt-3 grid grid-cols-1 items-end gap-4 rounded-xl border border-gray-200 bg-white p-5 lg:grid-cols-3">
                @csrf
                <x-searchable-select id="scholarship-student" :search-url="route('scholarships.applications', ['person_options' => 'student'])" name="student_id" label="Student" :options="$studentOptions" :selected="old('student_id')" required />
                <label class="text-sm text-gray-700">Scholarship
                    <select name="scholarship_id" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Choose a scholarship</option>
                        @foreach($scholarships as $scholarship)<option value="{{ $scholarship->id }}" @selected(old('scholarship_id') === $scholarship->id)>{{ $scholarship->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm text-gray-700">Semester
                    <select name="semester_id" class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Choose a semester (optional)</option>
                        @foreach($semesters as $semester)<option value="{{ $semester->id }}" @selected(old('semester_id') === $semester->id)>{{ $semester->name }} · {{ $semester->academicSession?->name }}</option>@endforeach
                    </select>
                </label>
                <label class="text-sm text-gray-700 lg:col-span-2">Notes<textarea name="notes" rows="2" class="mt-1 block w-full rounded-lg border-gray-300 text-sm">{{ old('notes') }}</textarea></label>
                <button type="submit" class="justify-self-start rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Submit Application</button>
            </form>
        </details>
    @endaccess
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-5">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
                <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
            </select>
            <x-filter-search name="scholarship" placeholder="Search scholarship..." :options="$scholarships->map(fn($s)=>['id'=>$s->id,'name'=>$s->name])" :selected="request('scholarship')" />
            <x-search-button />
        </form>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-[15px]">
            <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700"><tr><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Student</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Scholarship</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Semester</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Status</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Applied</th><th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($applications as $app)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3"><p class="font-medium text-gray-900">{{ $app->student?->full_name }}</p><p class="text-xs font-mono text-purple-600">{{ $app->student?->student_id }}</p></td>
                    <td class="px-5 py-3 text-gray-500">{{ $app->scholarship?->name }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $app->semester?->name ?? '—' }}</td>
                    <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$app" hide-label /></td>
                    <td class="px-5 py-3 text-gray-500">{{ $app->created_at->format('d M Y') }}</td>
                    <td class="row-action-cell px-5 py-3 text-right">
                        @if($app->status === 'pending')
                        <div class="row-actions">
                            @access('scholarships.approve')
                            <form method="POST" action="{{ route('scholarships.approve', $app) }}">@csrf
                                <x-row-action icon="approve" label="Approve" show-label type="submit" />
                            </form>
                            @endaccess
                            @access('scholarships.reject')
                            <form method="POST" action="{{ route('scholarships.reject', $app) }}">@csrf
                                <x-row-action icon="reject" label="Reject" show-label type="submit" />
                            </form>
                            @endaccess
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-gray-400">No applications found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($applications->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $applications->links() }}</div>@endif
    </div>
</x-app-layout>
