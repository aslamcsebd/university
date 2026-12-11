<x-app-layout>
    <x-slot name="title">Scholarships</x-slot>

    <div x-data="{
        open: false, mode: 'create', id: null,
        form: { name: '', type: 'merit', description: '', value_type: 'percentage', value: '', max_recipients: '', application_start: '', application_end: '', is_active: true },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { name: '', type: 'merit', description: '', value_type: 'percentage', value: '', max_recipients: '', application_start: '', application_end: '', is_active: true }; this.modalKey++; this.open = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ name: '', type: 'merit', description: '', value_type: 'percentage', value: '', max_recipients: '', application_start: '', application_end: '', is_active: true }, data); this.modalKey++; this.open = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Scholarships</h1>
                <p class="mt-1 text-sm text-gray-500">Manage scholarship programs.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @access('scholarships.applications')
                    <a href="{{ route('scholarships.applications') }}" class="inline-flex items-center gap-2 px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        View Applications
                    </a>
                @endaccess
                @access('scholarships.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Scholarship
                    </button>
                @endaccess
            </div>
        </header>

        <section aria-labelledby="scholarships-heading">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-[15px]">
                    <thead class="bg-blue-50 border-b border-blue-100"><tr>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Scholarship</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Type</th>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Value</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Applications</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Status</th>
                        <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($scholarships as $s)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3">
                                    <div class="font-medium text-gray-900">{{ $s->name }}</div>
                                    @if($s->description)
                                        <div class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($s->description, 80) }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-purple-100 text-purple-700">
                                        {{ ucfirst(str_replace('_', ' ', $s->type)) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-gray-700">
                                    {{ $s->value_type === 'percentage' ? $s->value.'%' : number_format($s->value, 2) }}
                                </td>
                                <td class="px-5 py-3 text-center text-gray-500">{{ $s->applications_count }}</td>
                                <td class="px-5 py-3 text-center"><x-record-status-switch :record="$s" hide-label /></td>
                                <td class="row-action-cell px-5 py-3 text-right">
                                    <div class="row-actions flex justify-end gap-1">
                                        @access('scholarships.update')
                                            <x-row-action icon="edit" label="Edit Scholarship" x-on:click="openEdit('{{ $s->id }}', {{ \Illuminate\Support\Js::from($s->only(['name','type','description','value_type','value','max_recipients','application_start','application_end','is_active'])) }})" />
                                        @endaccess
                                        @access('scholarships.destroy')
                                            <x-row-action icon="delete" label="Delete Scholarship" show-label form-method="POST" form-action="{{ route('scholarships.destroy', $s) }}" form-confirm="Delete this scholarship?" />
                                        @endaccess
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No scholarships yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($scholarships->hasPages())<div class="bg-blue-50 px-5 py-4 border-t border-blue-100 text-base font-semibold text-blue-900">{{ $scholarships->links() }}</div>@endif
            </div>
        </section>

        {{-- Add/Edit Scholarship modal --}}
        @access('scholarships.store')
        <div x-cloak x-show="open" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-3 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Scholarship' : 'Add Scholarship'"></h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form :action="mode === 'edit' ? '{{ url('/scholarships') }}/' + id : '{{ route('scholarships.store') }}'" method="POST" class="p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="form.name" required maxlength="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                            <select name="type" x-model="form.type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="merit">Merit</option>
                                <option value="need_based">Need Based</option>
                                <option value="sports">Sports</option>
                                <option value="disability">Disability</option>
                                <option value="staff_dependent">Staff Dependent</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Value Type <span class="text-red-500">*</span></label>
                            <select name="value_type" x-model="form.value_type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed Amount</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Value <span class="text-red-500">*</span></label>
                        <input type="number" name="value" x-model="form.value" required min="0" step="0.01" placeholder="e.g. 50 for 50% or 5000 for fixed" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" x-model="form.description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Recipients</label>
                            <input type="number" name="max_recipients" x-model="form.max_recipients" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Active</label>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="rounded border-gray-300 text-blue-600">
                                <span class="text-sm text-gray-700">Yes</span>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Application Start</label>
                            <input type="date" name="application_start" x-model="form.application_start" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Application End</label>
                            <input type="date" name="application_end" x-model="form.application_end" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="open = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Add Scholarship'">Add Scholarship</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>