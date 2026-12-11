<x-app-layout>
    <x-slot name="title">News</x-slot>

    <div x-data="{
        modal: false, mode: 'create', id: null,
        form: { title: '', body: '', published_at: '', is_published: false },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { title: '', body: '', published_at: '', is_published: false }; this.modalKey++; this.modal = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ title: '', body: '', published_at: '', is_published: false }, data); this.modalKey++; this.modal = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">News Articles</h1>
                <p class="mt-1 text-sm text-gray-500">Manage website news and announcements</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('frontweb.news.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Write Article
                    </button>
                @endaccess
            </div>
        </header>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Title</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Published</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Status</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Active</th>
                        <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($news as $n)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ Str::limit($n->title, 50) }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $n->published_at?->format('d M Y') ?? '—' }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $n->is_published?'bg-green-100 text-green-700':'bg-yellow-100 text-yellow-700' }}">
                                {{ $n->is_published?'Published':'Draft' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center"><x-record-status-switch :record="$n" hide-label /></td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            <div class="row-actions flex justify-end gap-1">
                                @access('frontweb.news.update')
                                <x-row-action icon="edit" label="Edit Article" x-on:click="openEdit('{{ $n->id }}', {{ \Illuminate\Support\Js::from($n->only(['title','body','published_at','is_published'])) }})" />
                                @endaccess
                                @access('frontweb.news.destroy')
                                <x-row-action icon="delete" label="Delete Article" show-label form-method="POST" form-action="{{ route('frontweb.news.destroy', $n) }}" form-confirm="Delete this article?" />
                                @endaccess
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">No news articles yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($news->hasPages())
            <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 text-sm font-medium text-gray-700">{{ $news->links() }}</div>
            @endif
        </div>

        {{-- Add/Edit News Modal --}}
        @access('frontweb.news.store')
        <div x-cloak x-show="modal" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Article' : 'Write Article'"></h2>
                    <button type="button" @click="modal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form :action="mode === 'edit' ? '{{ url('/frontweb/news') }}/' + id : '{{ route('frontweb.news.store') }}'" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                            <input type="text" name="title" x-model="form.title" required maxlength="500" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Body <span class="text-red-500">*</span></label>
                            <textarea name="body" x-model="form.body" required rows="6" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Publish At</label>
                                <input type="datetime-local" name="published_at" x-model="form.published_at" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="flex items-center gap-2 pt-6">
                                <input type="checkbox" name="is_published" value="1" x-model="form.is_published" class="rounded border-gray-300 text-blue-600">
                                <label class="text-sm text-gray-700">Publish immediately</label>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="modal = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Save Article'">Save Article</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>