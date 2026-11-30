@php
    $sidebarUser = auth()->user();
    $sidebarRole = $sidebarUser->getRoleNames()->first();
@endphp

<aside id="application-sidebar"
       :data-collapsed="(!sidebarOpen).toString()"
       @if ($studentPortal ?? false)
           :class="sidebarOpen ? 'max-lg:!flex' : ''"
           @click="if (narrowScreen() && $event.target.closest('a')) sidebarOpen = false"
       @endif
       @class([
           'admin-sidebar hidden h-screen shrink-0 flex-col lg:flex',
           'max-lg:fixed max-lg:inset-y-0 max-lg:start-0 max-lg:z-50' => $studentPortal ?? false,
       ])>
    <div class="admin-sidebar-brand shrink-0">
        <div class="admin-brand-mark" aria-hidden="true">S<span>U</span></div>
        <div x-show="sidebarOpen" x-cloak class="min-w-0">
            <span class="admin-brand-name">{{ $layoutSettings['general.university_name'] ?? 'My University' }}</span>
            <span class="admin-brand-detail">{{ ($studentPortal ?? false) ? 'Student Portal' : 'University administration' }}</span>
        </div>
    </div>

    <nav aria-label="{{ ($studentPortal ?? false) ? 'Student Portal' : 'Administration' }}" class="admin-sidebar-nav flex-1 space-y-0.5 overflow-y-auto"
         x-data='{ openGroup: (document.querySelector("[data-sidebar-active=\"true\"]")?.getAttribute("data-sidebar-group") || null) }'>
        @if ($studentPortal ?? false)
            @foreach (\App\Support\StudentPortalNavigation::PAGES as $route => $page)
                @access($route)
                    <x-sidebar-item :href="route($route)" :label="$page['label']" :icon="$page['icon']" :active="request()->routeIs($route)" />
                @endaccess
            @endforeach
            @access('profile.edit')
                <x-sidebar-item :href="route('profile.edit')" label="Account settings" icon="cog" :active="request()->routeIs('profile.edit')" />
            @endaccess
        @else
            @access('dashboard')
                <x-sidebar-item :href="route('dashboard')" label="Dashboard" icon="home" :active="request()->routeIs('dashboard')" />
            @endaccess

            @foreach(\App\Support\SidebarNavigation::visibleAreas($sidebarUser) as $area)
                <x-sidebar-department :area="$area" />
            @endforeach
        @endif
    </nav>

    <div class="admin-sidebar-footer shrink-0">
        <span class="admin-sidebar-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($sidebarUser->name, 0, 2)) }}</span>
        <div x-show="sidebarOpen" x-cloak class="min-w-0">
            <p class="admin-sidebar-user truncate">{{ $sidebarUser->name }}</p>
            @if ($sidebarRole)
                <p class="admin-sidebar-role truncate">{{ \Illuminate\Support\Str::headline($sidebarRole) }}</p>
            @endif
        </div>
    </div>
</aside>
