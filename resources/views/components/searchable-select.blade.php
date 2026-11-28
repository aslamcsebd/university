@props(['id', 'name', 'label', 'options', 'searchUrl', 'selected' => null])

<div x-data="searchableSelect(@js($searchUrl))">
    <div x-cloak class="mb-2">
        <label for="{{ $id }}-search" class="mb-1 block text-sm font-medium text-gray-700">Find {{ strtolower($label) }}</label>
        <input id="{{ $id }}-search" type="search" x-model="query" x-on:input="if ($event.target.value.trim()) $refs.select.value = ''" x-on:input.debounce.200ms="filter()" x-on:keydown.enter.prevent placeholder="Search by name or ID"
               aria-controls="{{ $id }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        <p x-show="query.trim()" x-text="message" aria-live="polite" class="mt-1 text-sm text-gray-600"></p>
    </div>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-gray-700">{{ ucfirst($label) }}</label>
    <select id="{{ $id }}" name="{{ $name }}" x-ref="select" {{ $attributes->class('w-full rounded-lg border border-gray-300 px-3 py-2 text-sm') }}>
        <option value="" x-ref="placeholder">Choose {{ strtolower($label) }}</option>
        @foreach($options as $option)
            <option value="{{ $option['id'] }}" data-code="{{ $option['code'] }}" @selected($selected === $option['id'])>{{ $option['label'] }} ({{ $option['code'] }})</option>
        @endforeach
    </select>
</div>
