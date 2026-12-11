<x-app-layout>
    <x-slot name="title">Fee Types</x-slot>

    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { name: '', frequency: 'semester', description: '' },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { name: '', frequency: 'semester', description: '' }; this.modalKey++; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ name: '', frequency: 'semester', description: '' }, data); this.modalKey++; this.open = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Fee Types</h1>
                <p class="mt-1 text-sm text-gray-500">Configure fee categories and frequencies.</p>
            </div>
            @access('fee-types.store')
                <button type="button" @click="openCreate()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Fee Type
                </button>
            @endaccess
        </header>

        <section aria-labelledby="fee-types-heading">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-[15px]">
                    <thead class="bg-blue-50 border-b border-blue-100"><tr>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Fee Type</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Frequency</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Assignments</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Status</th>
                        <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($feeTypes as $ft)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 font-medium text-gray-900">{{ $ft->name }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-blue-100 text-blue-700">
                                        {{ ucfirst(str_replace('_', ' ', $ft->frequency)) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-center text-gray-500">{{ $ft->assignments_count }}</td>
                                <td class="px-5 py-3 text-center"><x-record-status-switch :record="$ft" hide-label /></td>
                                <td class="row-action-cell px-5 py-3 text-right">
                                    <div class="row-actions flex justify-end gap-1">
                                        @access('fee-types.update')
                                            <x-row-action icon="edit" label="Edit Fee Type" x-on:click="openEdit('{{ $ft->id }}', {{ \Illuminate\Support\Js::from($ft->only(['name','frequency','description'])) }})" />
                                        @endaccess
                                        @access('fee-types.destroy')
                                            <x-row-action icon="delete" label="Delete Fee Type" show-label form-method="POST" form-action="{{ route('fee-types.destroy', $ft) }}" form-confirm="Delete this fee type?" />
                                        @endaccess
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">No fee types yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($feeTypes->hasPages())<div class="bg-blue-50 px-5 py-4 border-t border-blue-100 text-base font-semibold text-blue-900">{{ $feeTypes->links() }}</div>@endif
            </div>
        </section>

        {{-- Add/Edit Fee Type modal --}}
        @access('fee-types.store')
        <div x-cloak x-show="open" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-3 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Fee Type' : 'Add Fee Type'"></h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form :action="mode === 'edit' ? '{{ url('/fee-types') }}/' + id : '{{ route('fee-types.store') }}'" method="POST" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="form.name" required maxlength="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Frequency <span class="text-red-500">*</span></label>
                        <select name="frequency" x-model="form.frequency" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="one_time">One Time</option>
                            <option value="semester">Per Semester</option>
                            <option value="monthly">Monthly</option>
                            <option value="annual">Annual</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" x-model="form.description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="open = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Add Fee Type'">Add Fee Type</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>