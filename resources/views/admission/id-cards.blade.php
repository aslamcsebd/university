<x-app-layout>
    <x-slot name="title">Student ID Cards</x-slot>

    @push('styles')
        @vite('resources/css/student-id-card.css')
    @endpush

    @access('admissions.id-cards')
        <div x-data="{
            selected: [],
            cardHtml: '',
            printUrl: '',
            loading: false,
            failed: false,
            previewRequest: null,
            async openPreview(button) {
                this.previewRequest?.abort();
                const request = new AbortController();
                this.previewRequest = request;
                this.cardHtml = '';
                this.failed = false;
                this.loading = true;
                this.printUrl = button.dataset.printUrl;
                this.$refs.preview.showModal();

                try {
                    const response = await fetch(button.dataset.previewUrl, {
                        signal: request.signal,
                        redirect: 'error',
                    });
                    if (!response.ok) throw new Error('Preview unavailable');
                    const html = await response.text();
                    if (!request.signal.aborted) this.cardHtml = html;
                } catch {
                    if (!request.signal.aborted) this.failed = true;
                } finally {
                    if (!request.signal.aborted) this.loading = false;
                }
            },
            resetPreview() {
                if (this.$refs.preview.open) return;
                this.previewRequest?.abort();
                this.cardHtml = '';
            },
        }">
            <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-2xl">Student ID Cards</h1>
                @if($students->isNotEmpty())
                    <button type="submit" form="print-student-cards" disabled x-bind:disabled="selected.length === 0"
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                        <x-sidebar-icon name="identification" aria-hidden="true" />
                        Print Selected<span x-cloak x-show="selected.length" x-text="'(' + selected.length + ')'"></span>
                    </button>
                @endif
            </header>

            <section class="dashboard-panel overflow-hidden" aria-labelledby="eligible-students-heading">
                <header class="dashboard-panel-header">
                    <h2 id="eligible-students-heading">Eligible Students</h2>
                    <span class="text-xs font-medium tabular-nums text-[var(--admin-muted)]">
                        {{ number_format($students->total()) }} {{ Str::plural('result', $students->total()) }}
                    </span>
                </header>
                <form method="GET" action="{{ route('admissions.id-cards') }}" class="flex flex-wrap items-center gap-2 border-b border-[var(--admin-border)] px-4 py-3" role="search">
                    <label for="student-card-search" class="sr-only">Search students</label>
                    <input id="student-card-search" type="search" name="search" value="{{ $search }}" maxlength="255"
                           placeholder="Search by name or student ID" class="w-full max-w-sm rounded-lg border-gray-300 text-sm focus:ring-blue-500">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>Search</button>
                    @if($search !== '')
                        <a href="{{ route('admissions.id-cards') }}" class="rounded-lg border border-[var(--admin-border)] px-4 py-2 text-sm font-semibold hover:bg-[var(--admin-inset)]">Clear</a>
                    @endif
                </form>

                <form id="print-student-cards" method="GET" action="{{ route('admissions.id-cards') }}" class="overflow-x-auto">
                    <table class="w-full text-sm" aria-labelledby="eligible-students-heading">
                        <thead class="bg-[var(--admin-inset)] text-xs text-[var(--admin-muted)]">
                            <tr>
                                <th scope="col" class="w-12 px-4 py-3"><span class="sr-only">Select for printing</span></th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold">Student</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold">Student ID</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold">Program</th>
                                <th scope="col" class="px-4 py-3 text-left font-semibold">Batch</th>
                                <th scope="col" class="row-action-heading px-4 py-3 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--admin-border)]">
                            @forelse($students as $student)
                                <tr class="hover:bg-[var(--admin-inset)]">
                                    <td class="px-4 py-2.5">
                                        <input type="checkbox" name="print_students[]" value="{{ $student->id }}" x-model="selected"
                                               aria-label="Select {{ $student->full_name }} for printing" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    </td>
                                    <th scope="row" class="px-4 py-2.5 text-left font-semibold [overflow-wrap:anywhere]">{{ $student->full_name }}</th>
                                    <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs">{{ $student->student_id }}</td>
                                    <td class="px-4 py-2.5 text-[var(--admin-muted)]">{{ $student->program?->name ?? '—' }}</td>
                                    <td class="px-4 py-2.5 text-[var(--admin-muted)]">{{ $student->batch?->name ?? '—' }}</td>
                                    <td class="row-action-cell px-4 py-2.5">
                                        <x-row-action icon="view" label="Preview Card" show-label aria-haspopup="dialog" aria-controls="student-card-preview"
                                                      x-on:click="openPreview($el)"
                                                      data-preview-url="{{ route('admissions.id-cards', ['preview_student' => $student->id]) }}"
                                                      data-print-url="{{ route('admissions.id-cards', ['print_students' => [$student->id]]) }}" />
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-10 text-center text-[var(--admin-muted)]">No eligible students found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>
                @if($students->hasPages())
                    <div class="border-t border-[var(--admin-border)] px-5 py-4">{{ $students->links() }}</div>
                @endif
            </section>

            <dialog id="student-card-preview" class="student-id-card-dialog" x-ref="preview" x-on:close="resetPreview()" aria-labelledby="student-card-preview-heading">
                <header class="dashboard-panel-header">
                    <h2 id="student-card-preview-heading">Student ID Card Preview</h2>
                </header>
                <div class="p-4">
                    <p x-show="loading" role="status" class="py-6 text-center text-sm text-[var(--admin-muted)]">Loading card…</p>
                    <p x-show="failed" role="alert" class="py-6 text-center text-sm">Could not load the card. Close the preview and try again.</p>
                    <div x-html="cardHtml"></div>
                </div>
                <footer class="flex justify-between gap-2 border-t border-[var(--admin-border)] px-4 py-4">
                    <button type="button" autofocus x-on:click="$refs.preview.close()"
                            class="rounded-lg border border-[var(--admin-border)] px-4 py-2 text-sm font-semibold hover:bg-[var(--admin-inset)]">Close</button>
                    <a x-show="cardHtml" x-bind:href="printUrl"
                       class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Print Card</a>
                </footer>
            </dialog>
        </div>
    @endaccess
</x-app-layout>
