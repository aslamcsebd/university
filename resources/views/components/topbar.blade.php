@php
    $topbarUser = auth()->user();
    $autoCrumb = null;
    if (! ($studentPortal ?? false) && ! isset($breadcrumb)) {
        $currentRoute = request()->route()?->getName();
        foreach (config('sidebar.areas', []) as $area) {
            foreach ($area['groups'] ?? [] as $group) {
                foreach ($group['items'] ?? [] as $item) {
                    if (($item['route'] ?? null) === $currentRoute) {
                        $autoCrumb = trim(($group['label'] ?? '').' / '.($item['label'] ?? ''), ' /');
                        break 3;
                    }
                }
            }
            foreach ($area['links'] ?? [] as $link) {
                if (($link['route'] ?? null) === $currentRoute) {
                    $autoCrumb = $link['label'] ?? null;
                    break 2;
                }
            }
        }
    }
    $crumbText = $breadcrumb ?? $autoCrumb ?? $pageTitle ?? null;
@endphp

<header data-sidebar-topbar class="admin-topbar flex shrink-0 items-center justify-between">
    <div class="admin-topbar-left flex items-center gap-2">
        <button type="button" @click="sidebarOpen = !sidebarOpen"
                aria-label="Toggle sidebar" aria-controls="application-sidebar" aria-expanded="true" :aria-expanded="sidebarOpen.toString()"
                class="admin-topbar-action">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        @if($crumbText)
            <nav class="admin-topbar-title" aria-label="Breadcrumb">{{ $crumbText }}</nav>
        @endif
    </div>

    <div class="admin-topbar-controls flex shrink-0 items-center">
        <a href="{{ route('university') }}" class="admin-topbar-action admin-site-link">
            University website
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10"/>
            </svg>
        </a>

        <button id="theme-toggle" type="button" x-data="themeControl(@js(route('theme.save')))" @click="toggle()"
                :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'" class="admin-topbar-action admin-topbar-theme">
            <svg x-show="dark" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="4"/>
                <path stroke-linecap="round" d="M12 2v2M12 20v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M2 12h2M20 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
            </svg>
            <svg x-show="!dark" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
            </svg>
            <span id="theme-label" x-text="dark ? 'Light mode' : 'Dark mode'">Dark mode</span>
        </button>

        {{-- Notifications --}}
        @unless ($studentPortal ?? false)
        @access('notifications.index')
        <a href="{{ route('notifications.index') }}"
           aria-label="Notifications" class="admin-topbar-action">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
        </a>
        @endaccess
        @endunless

        {{-- User menu --}}
        <div x-data="{ open: false }" @keydown.escape.stop="open = false; $refs.accountButton.focus()" class="admin-account relative">
            <button type="button" x-ref="accountButton" @click="open = !open" :aria-expanded="open.toString()"
                    aria-label="{{ $topbarUser->name }} account menu" class="admin-topbar-action">
                <x-avatar :name="$topbarUser->name" :photo="$topbarUser->avatar" loading="eager" class="admin-topbar-avatar h-7 w-7" />
                <span class="admin-account-name hidden sm:block">
                    {{ $topbarUser->name }}
                </span>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="open" x-cloak
                 @click.outside="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="admin-account-menu absolute right-0 z-50 mt-2 w-56 origin-top-right rounded-lg border py-1 shadow-lg">

                {{-- User info --}}
                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800">
                    <p class="text-sm font-semibold text-gray-800 dark:text-white truncate">{{ $topbarUser->name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate mt-0.5">{{ $topbarUser->email }}</p>
                </div>

                @unless ($studentPortal ?? false)
                @access('profile.edit')
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    My Profile
                </a>
                @endaccess

                @access('settings.general')
                <a href="{{ route('settings.general') }}"
                   class="flex items-center gap-2.5 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Settings
                </a>
                @endaccess
                @endunless

                <div class="border-t border-gray-100 dark:border-gray-800 my-1"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
