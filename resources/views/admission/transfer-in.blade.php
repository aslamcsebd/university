<x-app-layout>
    <x-slot name="title">Student Transfers</x-slot>
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Student Transfers</h1>

    @access('admissions.transfer.store')
        <details class="mb-6" @if($errors->any()) open @endif>
            <summary class="inline-block cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Record Transfer</summary>
            <form method="POST" action="{{ route('admissions.transfer.store') }}" class="mt-3 grid grid-cols-1 items-end gap-4 rounded-xl border border-gray-200 bg-white p-5 lg:grid-cols-2">
                @csrf
                <x-searchable-select id="transfer-student" :search-url="route('admissions.transfer', ['person_options' => 'student'])" name="student_id" label="Student" :options="$studentOptions" :selected="old('student_id')" required />
                <label class="text-sm text-gray-700">Direction
                    <select name="direction" required class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                        <option value="out" @selected(old('direction') === 'out')>Transfer out</option>
                        <option value="in" @selected(old('direction') === 'in')>Transfer back in</option>
                    </select>
                </label>
                <label class="text-sm text-gray-700">Reason or institution
                    <input type="text" name="reason" maxlength="1000" value="{{ old('reason') }}" class="mt-1 block w-full rounded-lg border-gray-300 text-sm">
                </label>
                <button type="submit" class="justify-self-start rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save Transfer</button>
            </form>
        </details>
    @endaccess

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-gray-50"><tr>
                <th class="px-5 py-3">Student</th><th class="px-5 py-3">Program</th><th class="px-5 py-3">Status change</th>
                <th class="px-5 py-3">Reason</th><th class="px-5 py-3">Recorded</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transfers as $transfer)
                    <tr>
                        <td class="px-5 py-3">{{ $transfer->student?->full_name ?? '—' }} @if($transfer->student)<span class="text-xs text-gray-500">{{ $transfer->student->student_id }}</span>@endif</td>
                        <td class="px-5 py-3">{{ $transfer->student?->program?->name ?? '—' }}</td>
                        <td class="px-5 py-3">{{ ucfirst($transfer->old_status ?? '—') }} → {{ ucfirst($transfer->new_status) }}</td>
                        <td class="px-5 py-3">{{ $transfer->reason ?? '—' }}</td>
                        <td class="px-5 py-3">{{ $transfer->created_at?->format('d M Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-gray-500">No student transfers have been recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($transfers->hasPages())<div class="border-t border-gray-200 px-5 py-4">{{ $transfers->links() }}</div>@endif
    </div>
</x-app-layout>
