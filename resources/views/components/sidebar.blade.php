{{-- Sidebar --}}
<aside id="application-sidebar" :class="sidebarOpen ? 'w-64' : 'w-16'"
       class="hidden lg:flex flex-col bg-white dark:bg-gray-950 border-r border-gray-200 dark:border-gray-800 text-gray-800 dark:text-white transition-all duration-300 shrink-0 h-screen">

    {{-- Logo --}}
    <div class="flex items-center h-16 px-4 border-b border-gray-200 dark:border-gray-800 shrink-0">
        <div class="flex items-center gap-3 overflow-hidden">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm truncate leading-tight text-gray-900 dark:text-white">
                {{ \Illuminate\Support\Arr::get($layoutSettings, 'general.university_name', 'My University') }}
            </span>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-3 px-2 space-y-0.5"
         style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;">

        @access('dashboard')
        <x-sidebar-item :href="route('dashboard')" label="Dashboard" icon="home" :active="request()->routeIs('dashboard')" />
        @endaccess

        @foreach(\App\Support\SidebarNavigation::visibleAreas(auth()->user()) as $area)
            <x-sidebar-department :area="$area" />
        @endforeach

    </nav>

    {{-- User Footer --}}
    <div class="border-t border-gray-200 dark:border-gray-800 p-3 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div x-show="sidebarOpen" x-cloak class="overflow-hidden min-w-0">
                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-slate-400 truncate">{{ auth()->user()->getRoleNames()->first() }}</p>
            </div>
        </div>
    </div>
</aside>
