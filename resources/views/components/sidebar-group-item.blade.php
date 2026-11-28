@php($groupKey = 'sidebar_' . \Illuminate\Support\Str::slug($label))

<div data-sidebar-group="{{ $groupKey }}" data-sidebar-active="{{ $active ? 'true' : 'false' }}" x-data>
    <button type="button"
            @click="sidebarOpen = true; openGroup = (openGroup === @js($groupKey) ? null : @js($groupKey))"
            aria-label="{{ $label }}" title="{{ $label }}" :aria-expanded="(openGroup === @js($groupKey) && sidebarOpen).toString()" aria-controls="{{ $groupKey }}"
            class="admin-nav-group" data-active="{{ $active ? 'true' : 'false' }}">
        <span class="flex min-w-0 items-center gap-2.5">
            <x-sidebar-icon :name="$iconName" class="h-4 w-4 shrink-0" />
            <span x-show="sidebarOpen" x-cloak class="truncate">{{ $label }}</span>
        </span>
        <svg x-show="sidebarOpen" x-cloak :class="openGroup === @js($groupKey) ? 'rotate-90' : ''"
             class="h-3 w-3 shrink-0 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <div id="{{ $groupKey }}" x-show="openGroup === @js($groupKey) && sidebarOpen" x-collapse x-cloak class="admin-nav-children">
        @foreach($items as $item)
            <a href="{{ route($item['route']) }}" @if(request()->routeIs($item['route'].'*')) aria-current="page" @endif
               class="admin-nav-link">
                <span class="admin-nav-dot" aria-hidden="true"></span>
                <span class="truncate">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</div>