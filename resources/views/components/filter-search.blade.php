@props(['name', 'placeholder' => 'Search...', 'options' => [], 'selected' => null, 'value' => 'id'])

@php
    $opts = collect($options)->map(fn ($o) => is_array($o) ? ['id' => $o['id'], 'name' => $o['name'] ?? $o['label'] ?? ''] : ['id' => $o, 'name' => (string) $o])->values();
    $sel = $selected !== null && $selected !== '' ? $opts->firstWhere('id', $selected) : null;
    $useLabel = $value === 'label';
    $initial = $useLabel ? ($sel['name'] ?? (is_string($selected) ? $selected : '')) : ($selected ?? '');
@endphp

<div x-data="{
    open: false,
    query: @js($sel['name'] ?? (is_string($selected) ? $selected : '')),
    selectedId: @js($selected ?? ''),
    options: @js($opts),
    get matches() {
        const q = this.query.trim().toLowerCase();
        if (!q) return this.options;
        return this.options.filter(o => o.name.toLowerCase().includes(q));
    },
    choose(o) { this.selectedId = o.id; this.query = o.name; this.open = false; this.$nextTick(() => this.$el.closest('form')?.requestSubmit()); },
}" class="relative flex-1 min-w-48" @click.outside="open = false">
    <input type="text" x-model="query" @focus="open = true" @input="selectedId = ''; open = true" autocomplete="off"
           placeholder="{{ $placeholder }}"
           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    @if($useLabel)
        <input type="hidden" name="{{ $name }}" x-model="query">
    @else
        <input type="hidden" name="{{ $name }}" x-model="selectedId">
    @endif
    <div x-show="open" x-cloak class="absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
        <template x-for="o in matches" :key="o.id">
            <button type="button" @click="choose(o)"
                    class="block w-full px-3 py-2 text-left text-sm hover:bg-blue-50"
                    :class="String(o.id) === String(selectedId) ? 'bg-blue-50 font-medium text-blue-700' : 'text-gray-700'"
                    x-text="o.name"></button>
        </template>
        <p x-show="matches.length === 0" class="px-3 py-2 text-sm text-gray-400">No matches</p>
    </div>
</div>