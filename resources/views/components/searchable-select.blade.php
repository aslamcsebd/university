@props(['id', 'name', 'label', 'options', 'searchUrl' => null, 'selected' => null, 'required' => false, 'submitOnChange' => false, 'ref' => null])

<div data-modal-picker x-data="searchableSelect(@js($searchUrl), @js($options), @js($selected))" @if($required) x-effect="selectedId; $dispatch('modal-field-change')" @endif @click.outside="open = false" class="relative">
    <label for="{{ $id }}-input" class="mb-1 block text-sm font-medium text-gray-700">{{ ucfirst($label) }}@if($required)<span class="text-red-500"> *</span>@endif</label>
    <input type="hidden" name="{{ $name }}" @if($ref) x-ref="{{ $ref }}" @endif x-model="selectedId" @if($submitOnChange) @change="if(selectedId) $el.form.submit()" @endif {{ $attributes->except('required') }}>
    <div class="relative">
        <input id="{{ $id }}-input" type="text" x-ref="input" x-model="query" @if($required) data-modal-selection aria-required="true" @endif
               @focus="onFocus()" @input="onInput()" @keydown.escape="open = false"
               :placeholder="placeholder()" autocomplete="off"
               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <div x-show="open" x-cloak :style="dropdownStyle"
             class="z-[9999] overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
            <template x-for="option in matches.slice(0, visibleCount)" :key="option.id">
                <button type="button" @click="choose(option); @if($submitOnChange) if(selectedId) $el.closest('form').submit(); @endif"
                        class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50"
                        :class="String(option.id) === String(selectedId) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'"
                        x-text="labelFor(option)"></button>
            </template>
            <button type="button" x-show="matches.length > visibleCount" @click="loadMore()"
                    class="block w-full border-t border-gray-100 px-3 py-2 text-center text-sm font-medium text-blue-600 hover:bg-blue-50">
                Load more
            </button>
            <p x-show="matches.length === 0" class="px-3 py-2 text-sm text-gray-400" x-text="message || 'No matches'"></p>
        </div>
    </div>
</div>
