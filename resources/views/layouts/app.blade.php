<!DOCTYPE html>
@php
    $studentPortal = $studentPortal ?? false;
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
<body data-sidebar-page="{{ $studentPortal ? 'student-portal' : 'application' }}" class="admin-shell antialiased"
      @if ($studentPortal)
          x-data="{ narrowScreen: () => !window.matchMedia('(min-width: 1024px)').matches, sidebarOpen: window.matchMedia('(min-width: 1024px)').matches }"
          @keydown.escape.window="if (narrowScreen()) sidebarOpen = false"
      @else
          x-data="{ sidebarOpen: true }"
      @endif
>

    <div class="flex h-screen overflow-hidden">
        @include('components.sidebar')
        @if ($studentPortal)
            <button type="button" aria-label="Close sidebar" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
                    class="fixed inset-0 z-40 bg-black/40 lg:hidden"></button>
        @endif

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
