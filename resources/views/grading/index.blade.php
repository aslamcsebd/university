<x-app-layout>
    <x-slot name="title">Grading Systems</x-slot>
    <div x-data="{
        open: false, modalKey: 0,
        openCreate() { this.open = true; this.modalKey++; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Grading Systems</h1>
                <p class="mt-1 text-sm text-gray-500">Configure grade scales and GPA rules.</p>
            </div>
            @access('grading.create')
                <button type="button" @click="openCreate()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Grading System
                </button>
            @endaccess
        </header>

        <section aria-labelledby="grading-heading">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-[15px]">
                    <thead class="bg-blue-50 border-b border-blue-100"><tr>
                        <th class="text-left px-5 py-3 text-base font-bold text-blue-900">Name</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Max GPA</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Grades</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Default</th>
                        <th class="text-center px-5 py-3 text-base font-bold text-blue-900">Status</th>
                        <th class="row-action-heading text-right px-5 py-3 text-base font-bold text-blue-900">Actions</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($systems as $system)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3">
                                    <div class="font-medium text-gray-900">{{ $system->name }}</div>
                                    @if($system->description)
                                        <div class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($system->description, 80) }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-center font-mono text-gray-700">{{ $system->max_gpa }}</td>
                                <td class="px-5 py-3 text-center text-gray-500">{{ $system->grade_rules_count }}</td>
                                <td class="px-5 py-3 text-center">
                                    @if($system->is_default)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-blue-100 text-blue-700">Default</span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-center"><x-record-status-switch :record="$system" hide-label /></td>
                                <td class="row-action-cell px-5 py-3 text-right">
                                    <div class="row-actions flex justify-end gap-1">
                                        @access('grading.edit')
                                            <x-row-action icon="edit" label="Edit Grade Rules" href="{{ route('grading.edit', $system) }}" show-label />
                                        @endaccess
                                        @access('grading.destroy')
                                            <x-row-action icon="delete" label="Delete Grading System" show-label form-method="POST" form-action="{{ route('grading.destroy', $system) }}" form-confirm="Delete this grading system?" />
                                        @endaccess
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No grading systems yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($systems->hasPages())<div class="bg-blue-50 px-5 py-4 border-t border-blue-100 text-base font-semibold text-blue-900">{{ $systems->links() }}</div>@endif
            </div>
        </section>

        {{-- Add Grading System modal --}}
        @access('grading.create')
        <div x-cloak x-show="open" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-3 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Add Grading System</h2>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <hr class="border-gray-200">
                <form method="POST" action="{{ route('grading.store') }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required maxlength="100" placeholder="e.g. Standard 4.0 GPA"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Max GPA <span class="text-red-500">*</span></label>
                        <input type="number" name="max_gpa" value="4.0" required min="1" max="5" step="0.5"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_default" value="1" class="rounded border-gray-300 text-blue-600">
                        <label class="text-sm text-gray-700">Set as Default Grading System</label>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="open = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Create & Add Rules</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>