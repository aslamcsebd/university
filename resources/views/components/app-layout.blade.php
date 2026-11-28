<!DOCTYPE html>
@php
    $layoutSettings = \App\Models\Setting::getMany(['general.theme', 'general.university_name']);
    $theme = \Illuminate\Support\Arr::get($layoutSettings, 'general.theme', 'light');
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $theme === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} — {{ \Illuminate\Support\Arr::get($layoutSettings, 'general.university_name', 'UMS') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <x-deferred-stylesheet href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="sidebar-styles-start" content="">
    @stack('styles')
    <meta name="sidebar-styles-end" content="">
    <script>
        // Apply saved theme instantly — prevents flash
        (function () {
            try {
                const saved = localStorage.getItem('theme') || '{{ $theme }}';
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch(e) {}
        })();
    </script>
</head>
<body data-sidebar-page="application" class="font-sans antialiased bg-gray-100 dark:bg-gray-950 transition-colors duration-200"
      x-data="{ sidebarOpen: true }">

    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Main --}}
        <div class="flex flex-col flex-1 overflow-hidden">

            {{-- Topbar --}}
            @include('components.topbar')

            {{-- Content --}}
            <main data-sidebar-content tabindex="-1" class="focus:outline-none flex-1 overflow-y-auto bg-gray-100 dark:bg-gray-950 p-6 transition-colors duration-200">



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
