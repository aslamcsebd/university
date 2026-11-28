@props(['area'])

@once
    <style>
        .sidebar-department { margin-top: 12px; }
        .sidebar-department-heading {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 2px 8px 6px;
        }
        .sidebar-department-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            max-width: 100%;
            padding: 3px 7px;
            border: 1px solid color-mix(in srgb, var(--sidebar-area-color) 24%, transparent);
            border-radius: 6px;
            background: color-mix(in srgb, var(--sidebar-area-color) 10%, transparent);
        }
        .sidebar-department-dot {
            width: 5px;
            height: 5px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--sidebar-area-color);
        }
        .sidebar-department-heading h2 {
            margin: 0;
            color: var(--sidebar-area-color);
            font-size: 10px;
            font-weight: 600;
            line-height: 14px;
            letter-spacing: .045em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .sidebar-department-line {
            height: 1px;
            min-width: 8px;
            flex: 1;
            background: linear-gradient(90deg, color-mix(in srgb, var(--sidebar-area-color) 25%, transparent), transparent);
        }
        .sidebar-department-heading.is-active .sidebar-department-badge {
            border-color: color-mix(in srgb, var(--sidebar-area-color) 40%, transparent);
            background: color-mix(in srgb, var(--sidebar-area-color) 18%, transparent);
        }
        .sidebar-department-heading.is-collapsed { justify-content: center; padding-inline: 0; }
        .sidebar-department-heading.is-collapsed .sidebar-department-line { display: none; }
        .sidebar-department-heading.is-collapsed .sidebar-department-badge {
            width: 18px;
            height: 18px;
            justify-content: center;
            padding: 0;
            border-radius: 50%;
        }
        .sidebar-department-content {
            margin-left: 10px;
            padding-left: 3px;
            border-left: 1px solid color-mix(in srgb, var(--sidebar-area-color) 18%, transparent);
        }
        .sidebar-department-content.is-collapsed { margin-left: 0; padding-left: 0; border-left-color: transparent; }
    </style>
@endonce

@php
    $headingId = 'sidebar-area-'.$area['key'];
    $active = collect($area['groups'])->contains(fn ($group) => request()->routeIs(...$group['active']))
        || collect($area['links'])->contains(fn ($item) => request()->routeIs(...($item['active'] ?? [$item['route']])));
@endphp

<section class="sidebar-department" aria-labelledby="{{ $headingId }}" data-sidebar-area="{{ $area['key'] }}"
         style="--sidebar-area-color: {{ $area['color'] }};">
    <div class="sidebar-department-heading {{ $active ? 'is-active' : '' }}" :class="{ 'is-collapsed': !sidebarOpen }" title="{{ $area['label'] }}">
        <div class="sidebar-department-badge">
            <span class="sidebar-department-dot" aria-hidden="true"></span>
            <h2 id="{{ $headingId }}" x-show="sidebarOpen" x-cloak>{{ $area['label'] }}</h2>
        </div>
        <span class="sidebar-department-line" aria-hidden="true"></span>
    </div>

    <div class="sidebar-department-content" :class="{ 'is-collapsed': !sidebarOpen }">
    @foreach($area['groups'] as $group)
        @include('components.sidebar-group-item', [
            'label' => $group['label'],
            'iconName' => $group['icon'],
            'items' => $group['items'],
            'itemsFiltered' => true,
            'active' => request()->routeIs(...$group['active']),
        ])
    @endforeach

    @foreach($area['links'] as $item)
        @access($item['route'])
            <x-sidebar-item :href="route($item['route'])" :label="$item['label']" :icon="$item['icon']"
                            :active="request()->routeIs(...($item['active'] ?? [$item['route']]))" />
        @endaccess
    @endforeach
    </div>
</section>
