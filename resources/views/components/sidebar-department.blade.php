@props(['area'])

@php
    $headingId = 'sidebar-area-'.$area['key'];
    $active = collect($area['groups'])->contains(fn ($group) => request()->routeIs(...$group['active']))
        || collect($area['links'])->contains(fn ($item) => request()->routeIs(...($item['active'] ?? [$item['route']])));
@endphp

<section class="admin-nav-area" aria-labelledby="{{ $headingId }}" data-sidebar-area="{{ $area['key'] }}"
         style="--sidebar-area-color: {{ $area['color'] }};">
    <div class="admin-nav-area-heading {{ $active ? 'is-active' : '' }}" title="{{ $area['label'] }}">
        <span class="admin-nav-area-marker" aria-hidden="true"></span>
        <h2 id="{{ $headingId }}" x-show="sidebarOpen" x-cloak>{{ $area['label'] }}</h2>
    </div>

    {{-- SidebarNavigation has already checked access to these routes. --}}
    @foreach($area['groups'] as $group)
        @include('components.sidebar-group-item', [
            'label' => $group['label'],
            'iconName' => $group['icon'],
            'items' => $group['items'],
            'active' => request()->routeIs(...$group['active']),
        ])
    @endforeach

    @foreach($area['links'] as $item)
        <x-sidebar-item :href="route($item['route'])" :label="$item['label']" :icon="$item['icon']"
                        :active="request()->routeIs(...($item['active'] ?? [$item['route']]))" />
    @endforeach
</section>
