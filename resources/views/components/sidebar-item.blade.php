@props(['label', 'href' => '#', 'icon' => 'dot', 'active' => false])

<a href="{{ $href }}" @if($active) aria-current="page" @endif aria-label="{{ $label }}"
   title="{{ $label }}" class="admin-nav-link">
    <x-sidebar-icon :name="$icon" class="h-4 w-4 shrink-0" />
    <span x-show="sidebarOpen" x-cloak class="truncate">{{ $label }}</span>
</a>
