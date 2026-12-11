<x-app-layout>
    <x-slot name="title">Notices</x-slot>

    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { title: '', content: '', audience: 'all', category_id: '', published_at: '', expires_at: '', is_pinned: false },
        catOpen: false,
        catForm: { name: '', color: '#3b82f6' },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { title: '', content: '', audience: 'all', category_id: '', published_at: '', expires_at: '', is_pinned: false }; this.modalKey++; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ title: '', content: '', audience: 'all', category_id: '', published_at: '', expires_at: '', is_pinned: false }, data); this.modalKey++; this.open = true; },
        openCatCreate() { this.catForm = { name: '', color: '#3b82f6' }; this.catOpen = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Notices & Announcements</h1>
                <p class="mt-1 text-sm text-gray-500">Manage notices and announcements for the university.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @access('notices.categories.store')
                    <button type="button" @click="openCatCreate()"
                            class="inline-flex items-center gap-2 px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Add Category
                    </button>
                @endaccess
                @access('notices.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Post Notice
                    </button>
                @endaccess
            </div>
        </header>

        <section aria-labelledby="notices-heading">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-[15px]">
                    <thead class="bg-blue-50 border-b border-blue-100"><tr>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Title</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Category</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Audience</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Status</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Published</th>
                        <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($notices as $notice)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3">
                                    <div class="font-medium text-gray-900">{{ $notice->title }}</div>
                                    <div class="text-xs text-gray-500 line-clamp-1">{{ Str::limit(strip_tags($notice->content), 100) }}</div>
                                    @if($notice->is_pinned)
                                        <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full text-xs bg-yellow-50 text-yellow-700">Pinned</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    @if($notice->category)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs text-white" style="background-color:{{ $notice->category->color }}">
                                            {{ $notice->category->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-blue-100 text-blue-700">
                                        {{ ucfirst($notice->audience) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-center"><x-record-status-switch :record="$notice" hide-label /></td>
                                <td class="px-5 py-3 text-center text-gray-500 text-xs">
                                    @if($notice->published_at)
                                        {{ $notice->published_at->format('d M Y') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="row-action-cell px-5 py-3 text-right">
                                    <div class="row-actions flex justify-end gap-1">
                                        @access('notices.update')
                                            <x-row-action icon="edit" label="Edit Notice" x-on:click="openEdit('{{ $notice->id }}', {{ \Illuminate\Support\Js::from($notice->only(['title','content','audience','category_id','published_at','expires_at','is_pinned'])) }})" />
                                        @endaccess
                                        @access('notices.destroy')
                                            <x-row-action icon="delete" label="Delete Notice" show-label form-method="POST" form-action="{{ route('notices.destroy', $notice) }}" form-confirm="Delete this notice?" />
                                        @endaccess
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No notices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($notices->hasPages())<div class="bg-blue-50 px-5 py-4 border-t border-blue-100 text-base font-semibold text-blue-900">{{ $notices->links() }}</div>@endif
            </div>
        </section>

        {{-- Post Notice modal --}}
        @access('notices.store')
        <div x-cloak x-show="open" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-3 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Notice' : 'Post Notice'"></h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form :action="mode === 'edit' ? '{{ url('/notices') }}/' + id : '{{ route('notices.store') }}'" method="POST" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" x-model="form.title" required maxlength="500" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Content <span class="text-red-500">*</span></label>
                        <textarea name="content" x-model="form.content" required rows="5" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Audience <span class="text-red-500">*</span></label>
                            <select name="audience" x-model="form.audience" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="all">All</option>
                                <option value="students">Students</option>
                                <option value="staff">Staff</option>
                                <option value="teachers">Teachers</option>
                                <option value="parents">Parents</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select name="category_id" x-model="form.category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">No Category</option>
                                @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Publish At</label>
                            <input type="datetime-local" name="published_at" x-model="form.published_at" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Expires At</label>
                            <input type="datetime-local" name="expires_at" x-model="form.expires_at" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_pinned" value="1" x-model="form.is_pinned" class="rounded border-gray-300 text-blue-600">
                        <label class="text-sm text-gray-700">Pin Notice</label>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="open = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Post Notice'">Post Notice</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess

        {{-- Add Category modal --}}
        @access('notices.categories.store')
        <div x-cloak x-show="catOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="catOpen = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-sm max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-3 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Add Category</h2>
                    <button type="button" @click="catOpen = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form action="{{ route('notices.categories.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="catForm.name" required maxlength="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                        <input type="color" name="color" x-model="catForm.color" value="#3b82f6" class="w-full h-10 border border-gray-300 rounded-lg cursor-pointer">
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="catOpen = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>