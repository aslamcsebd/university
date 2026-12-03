<x-app-layout>
    <x-slot name="title">Library — Books</x-slot>
    <div x-data="{ modal: null }">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div><h1 class="text-2xl font-bold text-gray-900">Book Catalogue</h1><p class="text-sm text-gray-500 mt-1">Manage the library book collection</p></div>
            <div class="flex gap-2">
                @access('library.categories.store')
                <button type="button" @click="modal = 'category'" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Category
                </button>
                @endaccess
                @access('library.books.store')
                <button type="button" @click="modal = 'book'" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Add Book
                </button>
                @endaccess
            </div>
        </div>

        <x-library-tabs active="books" />

        <div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
            <form method="GET" class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, author, ISBN..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <x-filter-search name="category" placeholder="Search category..." :options="$categories->map(fn($c)=>['id'=>$c->id,'name'=>$c->name])" :selected="request('category')" />
                <x-search-button />
            </form>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-[15px]">
                <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700"><tr><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Title</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Author</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Category</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Copies</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Available</th><th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th><th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($books as $book)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3"><p class="font-medium text-gray-900">{{ Str::limit($book->title,40) }}</p><p class="text-xs text-gray-400">{{ $book->isbn ?? 'No ISBN' }}</p></td>
                        <td class="px-5 py-3 text-gray-500">{{ $book->author ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $book->category?->name }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $book->quantity }}</td>
                        <td class="px-5 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $book->available > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $book->available }}</span></td>
                        <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$book" /></td><td class="row-action-cell px-5 py-3 text-right">
                            @access('library.books.destroy')
                            <form method="POST" action="{{ route('library.books.destroy', $book) }}" data-confirm="Delete?">@csrf @method('DELETE')
                                <x-row-action icon="delete" label="Delete" type="submit" />
                            </form>
                            @endaccess
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-gray-400">No books yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($books->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $books->links() }}</div>@endif
        </div>

        {{-- Add Book Modal --}}
        @access('library.books.store')
        <div x-show="modal === 'book'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-lg rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Add Book</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form x-modal-form="modal === 'book'" data-modal-reset method="POST" action="{{ route('library.books.store') }}" class="space-y-3 px-6 py-4">
                    @csrf
                    <div><label class="block text-xs font-medium text-gray-700 mb-1">Category *</label>
                        <select name="category_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">— Select —</option>
                            @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-xs font-medium text-gray-700 mb-1">Title *</label><input type="text" name="title" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                    <div><label class="block text-xs font-medium text-gray-700 mb-1">Author</label><input type="text" name="author" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                    <div class="grid grid-cols-2 gap-2">
                        <div><label class="block text-xs font-medium text-gray-700 mb-1">ISBN</label><input type="text" name="isbn" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                        <div><label class="block text-xs font-medium text-gray-700 mb-1">Copies *</label><input type="number" name="quantity" required min="1" value="1" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                    </div>
                    <div><label class="block text-xs font-medium text-gray-700 mb-1">Shelf No</label><input type="text" name="shelf_no" placeholder="e.g. A-01" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></div>
                    <div data-modal-actions class="flex justify-end gap-2 border-t border-gray-200 pt-3">
                        <button type="button" @click="modal = null" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Add Book</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess

        {{-- Add Category Modal --}}
        @access('library.categories.store')
        <div x-show="modal === 'category'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = null"></div>
            <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl">
                <div class="flex items-center justify-between px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Add Category</h2>
                    <button type="button" @click="modal = null" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form x-modal-form="modal === 'category'" data-modal-reset data-modal-unique="{{ route('modal-uniqueness', ['form' => 'book-categories']) }}" method="POST" action="{{ route('library.categories.store') }}" class="flex gap-2 px-6 py-4">
                    @csrf
                    <input type="text" name="name" data-modal-unique-field required placeholder="Category name" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Add</button>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>
