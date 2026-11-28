@props(['label', 'href' => '#', 'icon' => 'dot', 'active' => false])

<a href="{{ $href }}"
   @if($active) aria-current="page" @endif
   aria-label="{{ $label }}"
   class="{{ $active
        ? 'bg-blue-600 text-white'
        : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white' }}
   flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition-colors">
    <x-sidebar-icon :name="$icon" class="w-4 h-4 shrink-0"/>
    <span x-show="sidebarOpen" x-cloak class="truncate">{{ $label }}</span>
</a>
