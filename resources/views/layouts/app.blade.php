<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} — {{ \App\Models\Setting::get('general.university_name', 'UMS') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    {{-- Inject theme before CSS loads to prevent flash --}}
    <script>(function(){ if('{{ session('theme', \App\Models\Setting::get('general.theme', 'light')) }}' === 'dark') document.documentElement.classList.add('dark'); })()</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900" x-data="{ sidebarOpen: true, sidebarMobile: false }">

    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        @include('components.sidebar')

        {{-- Main Content --}}
        <div class="flex flex-col flex-1 overflow-hidden">

            {{-- Topbar --}}
            @include('components.topbar')

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto bg-gray-100 dark:bg-gray-900 p-6">

                {{ $slot }}
            </main>
        </div>
    </div>

    @stack('scripts')
    <x-sweet-alert />
</body>
</html>
