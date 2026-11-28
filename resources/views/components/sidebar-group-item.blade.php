@php
    if (!($itemsFiltered ?? false)) {
        $items = array_values(array_filter($items, fn ($item) => \App\Support\PermissionCatalog::canVisit(auth()->user(), $item['route'])));
    }
    $isActive = $active ?? false;
    $groupKey = 'sidebar_' . \Illuminate\Support\Str::slug($label);
@endphp

@if(count($items))
<div data-sidebar-group="{{ $groupKey }}" data-sidebar-active="{{ $isActive ? 'true' : 'false' }}"
     x-data="{ open: $el.dataset.sidebarOpen === 'true' || ($el.dataset.sidebarOpen === undefined && $el.dataset.sidebarActive === 'true') }">

    {{-- Group Header --}}
    <button type="button" @click="open = !sidebarOpen || !open; sidebarOpen = true" title="{{ $label }}"
            :aria-expanded="(open && sidebarOpen).toString()" aria-controls="{{ $groupKey }}"
            class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors
                   {{ $isActive
                        ? 'text-blue-600 dark:text-white bg-blue-50 dark:bg-blue-600/20'
                        : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white' }}">
        <div class="flex items-center gap-3">
            @if(isset($iconName))
                <x-sidebar-icon :name="$iconName" class="w-4 h-4 shrink-0" />
            @else
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon !!}</svg>
            @endif
            <span x-show="sidebarOpen" x-cloak>{{ $label }}</span>
        </div>
        <svg x-show="sidebarOpen" x-cloak
             :class="open ? 'rotate-90' : ''"
             class="w-3 h-3 transition-transform shrink-0"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    {{-- Children --}}
    <div id="{{ $groupKey }}" x-show="open && sidebarOpen"
         x-collapse
         x-cloak
         class="mt-0.5 ml-3 pl-4 border-l border-gray-200 dark:border-slate-700 space-y-0.5">
        @foreach($items as $item)
        @access($item['route'])
        <a href="{{ route($item['route']) }}"
           @if(request()->routeIs($item['route'].'*')) aria-current="page" @endif
           class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-[13px] leading-5 transition-colors
                  {{ request()->routeIs($item['route'].'*')
                        ? 'bg-blue-600 text-white'
                        : 'text-gray-500 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white' }}">
            <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70 shrink-0"></span>
            <span class="truncate">{{ $item['label'] }}</span>
        </a>
        @endaccess
        @endforeach
    </div>
</div>
@endif
