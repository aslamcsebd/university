@props(['id', 'name', 'label', 'options', 'selected' => null])

<div x-data="{
    query: '',
    choices: [],
    matchCount: 0,
    filter() {
        const select = this.$refs.select;
        const selected = select.value;
        const query = this.query.trim().toLowerCase();
        const matches = this.choices.filter(option => option.text.toLowerCase().includes(query));
        const exact = query && matches.find(option => option.dataset.code?.toLowerCase() === query);
        select.replaceChildren(this.$refs.placeholder, ...matches);
        select.value = exact?.value || (matches.some(option => option.value === selected) ? selected : '');
        select.size = query ? Math.max(2, Math.min(matches.length + 1, 6)) : 1;
        this.matchCount = matches.length;
    }
}" x-init="$nextTick(() => { choices = Array.from($refs.select.options).slice(1) })">
    <div x-cloak class="mb-2">
        <label for="{{ $id }}-search" class="mb-1 block text-sm font-medium text-gray-700">Find {{ strtolower($label) }}</label>
        <input id="{{ $id }}-search" type="search" x-model="query" x-on:input="$nextTick(() => filter())" x-on:keydown.enter.prevent placeholder="Search by name or ID"
               aria-controls="{{ $id }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        <p x-show="query.trim()" x-text="matchCount ? `${matchCount} matching ${matchCount === 1 ? 'record' : 'records'}` : 'No matching records'" aria-live="polite" class="mt-1 text-sm text-gray-600"></p>
    </div>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-gray-700">{{ ucfirst($label) }}</label>
    <select id="{{ $id }}" name="{{ $name }}" x-ref="select" {{ $attributes->class('w-full rounded-lg border border-gray-300 px-3 py-2 text-sm') }}>
        <option value="" x-ref="placeholder">Choose {{ strtolower($label) }}</option>
        @foreach($options as $option)
            <option value="{{ $option['id'] }}" data-code="{{ $option['code'] }}" @selected($selected === $option['id'])>{{ $option['label'] }} ({{ $option['code'] }})</option>
        @endforeach
    </select>
</div>
