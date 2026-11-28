<!DOCTYPE html>
@php
    $layoutSettings = \App\Support\AdminDisplaySettings::layout();
    $theme = session('theme', $layoutSettings['general.theme'] ?? 'light');
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => $theme === 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} — {{ $layoutSettings['general.university_name'] ?? 'UMS' }}</title>
    @include('layouts.partials.admin-theme')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="sidebar-styles-start" content="">
    @stack('styles')
    <meta name="sidebar-styles-end" content="">
</head>
<body data-sidebar-page="application" class="admin-shell antialiased" x-data="{ sidebarOpen: true }">

    <div class="flex h-screen overflow-hidden">
        @include('components.sidebar')

        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
            @include('components.topbar', ['pageTitle' => $title ?? null])

            <main data-sidebar-content tabindex="-1" class="admin-content flex-1 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    <div data-sidebar-extras hidden>
        @stack('scripts')
        <x-sweet-alert />
    </div>
</body>
</html>
