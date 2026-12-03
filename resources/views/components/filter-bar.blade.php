@props([
    'search' => true,
    'placeholder' => 'Search...',
    'filters' => [],
])

@php
    $activeKeys = array_values(array_filter(array_merge(
        $search ? ['search'] : [],
        is_array($filters) ? $filters : [],
    ), fn ($key) => request()->filled($key)));
@endphp

<div class="bg-white rounded-xl border border-gray-200 p-3 mb-4">
    <form method="GET" class="flex gap-3">
        @if($search)
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $placeholder }}"
                   class="flex-1 min-w-48 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        @endif
        {{ $slot }}
        <x-search-button />
        @if(count($activeKeys))
            <a href="{{ url()->current() }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 whitespace-nowrap">Clear</a>
        @endif
    </form>
</div>