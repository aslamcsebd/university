<x-app-layout>
    <x-slot name="title">Notice Categories</x-slot>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Notice Categories</h1>
            <p class="mt-1 text-sm text-gray-500">Manage categories for notices and announcements.</p>
        </div>
        @access('notices.categories.store')
            <button type="button" @click="openCreate()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Category
            </button>
        @endaccess
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Category</th>
                    <th class="text-left px-5 py-3 font-medium text-gray-600">Description</th>
                    <th class="text-center px-5 py-3 font-medium text-gray-600">Status</th>
                    <th class="text-center px-5 py-3 font-medium text-gray-600">Notices</th>
                    <th class="text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $category)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-white text-sm font-medium" style="background-color:{{ $category->color }}">{{ Str::upper($category->name[0]) }}</span>
                            <div>
                                <p class="font-medium text-gray-900">{{ $category->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-500 text-sm">{{ $category->description ?? '—' }}</td>
                    <td class="px-5 py-3 text-center">
                        <x-record-status-switch :record="$category" hide-label />
                    </td>
                    <td class="px-5 py-3 text-center font-medium text-gray-900">{{ number_format($category->notices_count ?? 0) }}</td>
                    <td class="px-5 py-3 text-right">
                        <div class="row-actions flex justify-end gap-1">
                            @access('notices.categories.update')
                            <x-row-action icon="edit" label="Edit Category" x-on:click="openEdit('{{ $category->id }}', {{ \Illuminate\Support\Js::from($category->only(['name','color','description'])) }})" />
                            @endaccess
                            @access('notices.categories.destroy')
                            <x-row-action icon="delete" label="Delete Category" show-label form-method="POST" form-action="{{ route('notices.categories.destroy', $category) }}" form-confirm="Delete this category?" />
                            @endaccess
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($categories->hasPages())
        <div class="bg-gray-50 px-5 py-4 border-t border-gray-100 text-sm font-medium text-gray-700">{{ $categories->links() }}</div>
        @endif
    </div>

    {{-- Category modal (create/edit) --}}
    @access('notices.categories.store')
    <div x-cloak x-show="open" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-4 py-3">
                <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Category' : 'Add Category'"></h2>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <hr class="border-gray-200">
            <form :action="mode === 'edit' ? '{{ url('/notices/categories') }}/' + id : '{{ route('notices.categories.store') }}'" method="POST">
                @csrf
                <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                <div class="px-4 py-3 space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="form.name" required maxlength="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Color <span class="text-red-500">*</span></label>
                            <input type="color" name="color" x-model="form.color" required class="w-full h-10 border border-gray-300 rounded-lg cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" x-model="form.status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" x-model="form.description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>
                <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                    <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="open = false">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Add Category'">Add Category</button>
                </div>
            </form>
        </div>
    </div>
    @endaccess

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('noticeCategoriesPage', () => ({
                open: false,
                mode: 'create',
                id: null,
                form: { name: '', color: '#3b82f6', status: 'active', description: '' },
                modalKey: 0,
                openCreate() {
                    this.mode = 'create';
                    this.id = null;
                    this.form = { name: '', color: '#3b82f6', status: 'active', description: '' };
                    this.modalKey++;
                    this.open = true;
                },
                openEdit(id, data) {
                    this.mode = 'edit';
                    this.id = id;
                    this.form = Object.assign({ name: '', color: '#3b82f6', status: 'active', description: '' }, data);
                    this.modalKey++;
                    this.open = true;
                },
            }));
        });
    </script>
    @endpush
</x-app-layout>