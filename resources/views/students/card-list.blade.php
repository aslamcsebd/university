<form method="GET" action="{{ route($cardsRoute) }}" x-data="{ selected: [] }">
    @foreach($cardFilters as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
    @if($students->isNotEmpty() && $canPrint)
        <button type="submit" x-bind:disabled="selected.length === 0" class="mb-3 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">Print Selected</button>
    @endif
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-gray-50">
                <tr>
                    @if($canPrint)<th class="px-4 py-3"><span class="sr-only">Select</span></th>@endif
                    <th class="px-4 py-3">Student ID</th><th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Program</th><th class="px-4 py-3">Batch</th>
                    @if($canPrint)<th class="px-4 py-3"><span class="sr-only">Actions</span></th>@endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                    <tr>
                        @if($canPrint)<td class="px-4 py-3"><input type="checkbox" name="print_students[]" value="{{ $student->id }}" x-model="selected" aria-label="Select {{ $student->full_name }}" class="rounded border-gray-300 text-blue-600"></td>@endif
                        <td class="px-4 py-3 font-mono">{{ $student->student_id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $student->full_name }}</td>
                        <td class="px-4 py-3">{{ $student->program?->name ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $student->batch?->name ?? '—' }}</td>
                        @if($canPrint)
                            <td class="px-4 py-3"><a href="{{ route($cardsRoute, $cardFilters + ['print_students' => [$student->id]]) }}" class="font-medium text-blue-600 hover:underline">Print</a></td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $canPrint ? 6 : 4 }}" class="px-4 py-8 text-center text-gray-500">No eligible students found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($students->hasPages())<div class="border-t border-gray-200 px-4 py-3">{{ $students->links() }}</div>@endif
    </div>
</form>
