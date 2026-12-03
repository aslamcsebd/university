@props(['label' => 'Search'])
<button type="submit" {{ $attributes->class(['inline-flex items-center gap-2 px-4 py-2 bg-gray-800 text-white rounded-lg text-sm whitespace-nowrap hover:bg-gray-700']) }}>
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    <span>{{ $label }}</span>
</button>