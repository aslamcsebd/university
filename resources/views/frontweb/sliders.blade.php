<x-app-layout>
    <x-slot name="title">Sliders</x-slot>

    <div x-data="{
        modal: false, mode: 'create', id: null,
        form: { title: '', subtitle: '', cta_text: '', cta_link: '', order: '', image: null },
        modalKey: 0,
        openCreate() { this.mode = 'create'; this.id = null; this.form = { title: '', subtitle: '', cta_text: '', cta_link: '', order: '', image: null }; this.modalKey++; this.modal = true; },
        openEdit(id, data) { this.mode = 'edit'; this.id = id; this.form = Object.assign({ title: '', subtitle: '', cta_text: '', cta_link: '', order: '', image: null }, data); this.modalKey++; this.modal = true; },
    }">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Homepage Sliders</h1>
                <p class="mt-1 text-sm text-gray-500">Manage homepage carousel sliders</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @access('frontweb.sliders.store')
                    <button type="button" @click="openCreate()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Slider
                    </button>
                @endaccess
            </div>
        </header>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Image</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Title</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Subtitle</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">CTA</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Order</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Active</th>
                        <th class="row-action-heading text-right px-5 py-3 font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sliders as $slider)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">
                            @if($slider->image)
                                <img src="{{ asset('storage/'.$slider->image) }}" class="w-20 h-12 object-cover rounded-lg" alt="">
                            @else
                                <div class="w-20 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-xs">No image</div>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $slider->title ?? 'Untitled' }}</td>
                        <td class="px-5 py-3 text-gray-500 text-xs truncate max-w-xs">{{ $slider->subtitle }}</td>
                        <td class="px-5 py-3 text-center">
                            @if($slider->cta_text)
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-700 rounded-full text-xs">{{ $slider->cta_text }}</span>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center font-medium text-gray-900">{{ $slider->order ?? 0 }}</td>
                        <td class="px-5 py-3 text-center"><x-record-status-switch :record="$slider" hide-label /></td>
                        <td class="row-action-cell px-5 py-3 text-right">
                            <div class="row-actions flex justify-end gap-1">
                                @access('frontweb.sliders.update')
                                <x-row-action icon="edit" label="Edit Slider" x-on:click="openEdit('{{ $slider->id }}', {{ \Illuminate\Support\Js::from($slider->only(['title','subtitle','cta_text','cta_link','order'])) }})" />
                                @endaccess
                                @access('frontweb.sliders.destroy')
                                <x-row-action icon="delete" label="Delete Slider" show-label form-method="POST" form-action="{{ route('frontweb.sliders.destroy', $slider) }}" form-confirm="Delete this slider?" />
                                @endaccess
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No sliders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($sliders->hasPages())<div class="bg-blue-50 px-5 py-4 border-t border-blue-100 text-base font-semibold text-blue-900">{{ $sliders->links() }}</div>@endif
        </div>

        {{-- Add/Edit Slider Modal --}}
        @access('frontweb.sliders.store')
        <div x-cloak x-show="modal" :key="modalKey" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/40" @click="modal = false"></div>
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h2 class="text-base font-semibold text-gray-900" x-text="mode === 'edit' ? 'Edit Slider' : 'Add Slider'"></h2>
                    <button type="button" @click="modal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form :action="mode === 'edit' ? '{{ url('/frontweb/sliders') }}/' + id : '{{ route('frontweb.sliders.store') }}'" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="px-4 py-3 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700" @change="form.image = $event.target.files[0]">
                            <p x-show="mode === 'edit' && id" class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                            <input type="text" name="title" x-model="form.title" maxlength="255" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                            <input type="text" name="subtitle" x-model="form.subtitle" maxlength="500" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                                <input type="text" name="cta_text" x-model="form.cta_text" maxlength="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Button Link</label>
                                <input type="text" name="cta_link" x-model="form.cta_link" maxlength="500" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                            <input type="number" name="order" x-model="form.order" min="0" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="flex justify-between gap-3 px-4 py-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50" @click="modal = false">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700" x-text="mode === 'edit' ? 'Update' : 'Add Slider'">Add Slider</button>
                    </div>
                </form>
            </div>
        </div>
        @endaccess
    </div>
</x-app-layout>