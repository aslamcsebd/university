<x-app-layout>
    <x-slot name="title">Issue / Return Books</x-slot>

    <div x-data="{
        open: false, modalKey: 0,
        openCreate() { this.modalKey++; this.open = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Issue & Return Books</h1>
                <p class="mt-1 text-sm text-gray-500">Issue books to library members and track recent issues.</p>
            </div>
            @access('library.issue.store')
                <button type="button" @click="openCreate()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Issue Book
                </button>
            @endaccess
        </header>

        <section aria-labelledby="recent-issues-heading">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-[15px]">
                    <thead class="bg-blue-50 border-b border-blue-100"><tr>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Book</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Member</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Due Date</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Status</th>
                        <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentIssues as $issue)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 font-medium text-gray-900">{{ Str::limit($issue->book?->title, 50) }}</td>
                                <td class="px-5 py-3 font-mono text-blue-600">{{ $issue->member?->member_no }}</td>
                                <td class="px-5 py-3 {{ $issue->due_date?->isPast() && $issue->status === 'issued' ? 'text-red-600 font-medium' : 'text-gray-500' }}">{{ $issue->due_date?->format('d M Y') }}</td>
                                <td class="px-5 py-3 text-center"><x-record-status-switch :record="$issue" hide-label /></td>
                                <td class="row-action-cell px-5 py-3 text-right">
                                    <div class="row-actions flex justify-end gap-1">
                                        @if($issue->status === 'issued')
                                            @access('library.return')
                                                <x-row-action icon="return" label="Return Book" show-label form-method="POST" form-action="{{ route('library.return', $issue) }}" />
                                            @endaccess
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">No issues yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Issue Book modal --}}
        @access('library.issue.store')
        <div x-cloak x-show="open" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-3 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Issue Book</h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form method="POST" action="{{ route('library.issue.store') }}" class="p-6 space-y-4">
                    @csrf
                    <div><x-searchable-select id="book_id" name="book_id" label="Book" :options="$books->map(fn($b)=>['id'=>$b->id,'name'=>Str::limit($b->title,50).' — '.$b->available.' left'])" required /></div>
                    <div><x-searchable-select id="member_id" name="member_id" label="Member" :options="$members->map(fn($m)=>['id'=>$m->id,'name'=>$m->member_no.' ('.ucfirst($m->person_type).')'])" required /></div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Due Date <span class="text-red-500">*</span></label>
                        <input type="date" name="due_date" required min="{{ now()->addDay()->format('Y-m-d') }}" value="{{ now()->addDays(14)->format('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="open = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Issue Book</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>