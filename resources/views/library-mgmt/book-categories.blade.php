<x-app-layout>
    <x-slot name="title">Book Categories</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Book Categories</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $categories->count() }} categories</p>
        </div>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-[15px]">
                <thead class="bg-blue-50 dark:bg-slate-800 border-b border-blue-100 dark:border-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-base font-bold text-blue-900 dark:text-blue-200">Book Category</th>
                        <th class="px-4 py-3 text-left text-base font-bold text-blue-900 dark:text-blue-200">Description</th>
                        <th class="px-4 py-3 text-center text-base font-bold text-blue-900 dark:text-blue-200">Books</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900 dark:text-blue-200">Active</th><th class="row-action-heading px-4 py-3 text-right text-base font-bold text-blue-900 dark:text-blue-200">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $cat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $cat->name }}</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $cat->description ?? '—' }}</td>
                        <td class="px-4 py-3 text-center font-bold text-indigo-600">{{ $cat->books_count }}</td>
                        <td class="px-5 py-3 whitespace-nowrap"><x-record-status-switch :record="$cat" /></td><td class="row-action-cell px-4 py-3 text-right">
                            <div class="row-actions">
                                <x-row-action icon="edit" label="Edit" onclick="openEdit({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->description) }}')" />
                                <form method="POST" action="{{ route('book-categories.destroy', $cat) }}" data-confirm="Delete this category?">
                                    @csrf @method('DELETE')
                                    <x-row-action icon="delete" label="Delete" type="submit" />
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @if($categories->hasPages())<div class="bg-blue-50 dark:bg-slate-800 px-5 py-4 border-t border-blue-100 dark:border-slate-700 text-base font-semibold text-blue-900 dark:text-blue-200">{{ $categories->links() }}</div>@endif
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-semibold text-gray-900 mb-4" id="form-title">Add Category</h3>
            <form method="POST" id="cat-form" action="{{ route('book-categories.store') }}">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="cat-name" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="cat-desc" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Save</button>
                        <button type="button" onclick="resetForm()" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Reset</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openEdit(id, name, desc) {
            document.getElementById('form-title').textContent = 'Edit Category';
            document.getElementById('cat-form').action = '/book-categories/' + id;
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('cat-name').value = name;
            document.getElementById('cat-desc').value = desc;
        }
        function resetForm() {
            document.getElementById('form-title').textContent = 'Add Category';
            document.getElementById('cat-form').action = '{{ route('book-categories.store') }}';
            document.getElementById('form-method').value = 'POST';
            document.getElementById('cat-name').value = '';
            document.getElementById('cat-desc').value = '';
        }
    </script>
    @endpush
</x-app-layout>
