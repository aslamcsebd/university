<x-app-layout>
    <x-slot name="title">Transcripts & Certificates</x-slot>

    <div x-data="{
        modal: false, mode: 'create', id: null,
        form: { student_id: '', document_type: 'transcript', semester_id: '' },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { student_id: '', document_type: 'transcript', semester_id: '' }; this.modalKey++; this.modal = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Transcripts & Certificates</h1>
                <p class="mt-1 text-sm text-gray-500">Generate and manage student documents</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('transcripts.generate')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Generate Document
                    </button>
                @endaccess
            </div>
        </header>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Student</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Type</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Cert No</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Generated</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Active</th>
                        <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">View</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($documents as $doc)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-900">{{ $doc->student?->full_name }}</p>
                            <p class="text-xs font-mono text-purple-600">{{ $doc->student?->student_id }}</p>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">{{ ucfirst($doc->document_type) }}</span>
                            @if($doc->is_duplicate)<span class="ml-1 px-2 py-0.5 bg-orange-100 text-orange-700 rounded-full text-xs">Duplicate</span>@endif
                        </td>
                        <td class="px-5 py-3 text-center font-mono text-xs text-gray-600">{{ $doc->certificate_no }}</td>
                        <td class="px-5 py-3 text-center text-gray-500">{{ $doc->generated_at->format('d M Y') }}</td>
                        <td class="px-5 py-3 text-center"><x-record-status-switch :record="$doc" hide-label /></td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            @access('transcripts.show')
                            <x-row-action icon="view" label="View" href="{{ route('transcripts.show', $doc) }}" />
                            @endaccess
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No documents yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($documents->hasPages())
            <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 text-sm font-medium text-gray-700">{{ $documents->links() }}</div>
            @endif
        </div>

        {{-- Generate Document Modal --}}
        @access('transcripts.generate')
        <div x-cloak x-show="modal" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900">Generate Document</h2>
                    <button type="button" @click="modal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('transcripts.generate') }}">
                    @csrf
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Student <span class="text-red-500">*</span></label>
                            <select name="student_id" x-model="form.student_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">— Select —</option>
                                @foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }} ({{ $s->student_id }})</option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                            <select name="document_type" x-model="form.document_type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="transcript">Full Transcript</option>
                                <option value="marksheet">Semester Marksheet</option>
                                <option value="certificate">Degree Certificate</option>
                                <option value="completion">Completion Certificate</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Semester (optional)</label>
                            <select name="semester_id" x-model="form.semester_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">All Semesters</option>
                                @foreach($semesters as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="modal = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Generate</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>