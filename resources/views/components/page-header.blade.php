@props(['title', 'subtitle' => null])

<div class="flex items-center justify-between gap-4 mb-6">
    <div class="min-w-0">
        <h1 class="text-2xl font-bold text-gray-900 truncate">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
        @endif
    </div>
    @if(trim($slot->toHtml()) !== '')
        <div class="flex items-center gap-2 shrink-0">{{ $slot }}</div>
    @endif
</div>