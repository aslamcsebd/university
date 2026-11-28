<!DOCTYPE html>
@php $layoutSettings = \App\Models\Setting::getMany(['general.theme', 'general.university_name']); @endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Academic') — {{ \Illuminate\Support\Arr::get($layoutSettings, 'general.university_name', 'UMS') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <x-deferred-stylesheet href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" />
    <script>(function(){ if('{{ session('theme', \Illuminate\Support\Arr::get($layoutSettings, 'general.theme', 'light')) }}' === 'dark') document.documentElement.classList.add('dark'); })()</script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        /* ── Utility classes used by legacy page content ── */
        .badge { display:inline-flex; align-items:center; padding:2px 8px; border-radius:9999px; font-size:11px; font-weight:600; }
        .badge-green  { background:#dcfce7; color:#166534; }
        .badge-red    { background:#fee2e2; color:#991b1b; }
        .badge-yellow { background:#fef9c3; color:#854d0e; }
        .badge-blue   { background:#dbeafe; color:#1e40af; }
        .badge-purple { background:#ede9fe; color:#5b21b6; }
        .badge-gray   { background:#f3f4f6; color:#374151; }

        .btn { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:8px; font-size:13px; font-weight:500; cursor:pointer; border:none; transition:background .15s; text-decoration:none; }
        .btn-primary   { background:#2563eb; color:#fff; }
        .btn-primary:hover   { background:#1d4ed8; }
        .btn-secondary { background:#f3f4f6; color:#374151; border:1px solid #e5e7eb; }
        .btn-secondary:hover { background:#e5e7eb; }
        .btn-danger    { background:#fee2e2; color:#991b1b; }
        .btn-danger:hover    { background:#fecaca; }
        .btn-success   { background:#dcfce7; color:#166534; }
        .btn-success:hover   { background:#bbf7d0; }
        .btn-sm { padding:4px 10px; font-size:12px; }

        /* Tables — match x-app-layout style */
        table { width:100%; border-collapse:collapse; }
        thead th {
            background:#f9fafb;
            padding:10px 20px;
            text-align:left;
            font-size:12px;
            font-weight:600;
            color:#4b5563;
            border-bottom:1px solid #e5e7eb;
            white-space:nowrap;
        }
        tbody td { padding:12px 20px; font-size:13px; color:#374151; border-bottom:1px solid #f3f4f6; vertical-align:middle; }
        tbody tr:last-child td { border-bottom:none; }
        tbody tr:hover { background:#f9fafb; }

        /* Cards */
        .card { background:#fff; border-radius:12px; border:1px solid #e5e7eb; }
        .card-body { padding:20px; }

        /* Forms */
        .form-label { display:block; font-size:13px; font-weight:500; color:#374151; margin-bottom:4px; }
        .form-input, .form-select, .form-textarea {
            width:100%; padding:8px 12px; border:1px solid #d1d5db;
            border-radius:8px; font-size:13px; outline:none;
            background:#fff; color:#111827;
            transition:border-color .15s, box-shadow .15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color:#3b82f6;
            box-shadow:0 0 0 3px rgba(59,130,246,.12);
        }

        /* Modals */
        .modal {
            position:fixed; inset:0; z-index:50;
            display:flex; align-items:center; justify-content:center;
            padding:16px;
        }
        .modal-backdrop {
            position:fixed; inset:0; z-index:49;
            background:rgba(0,0,0,.4);
        }
        .modal-box {
            background:#fff; border-radius:12px; width:100%; max-width:520px;
            box-shadow:0 20px 60px rgba(0,0,0,.15);
            position:relative; z-index:51;
            max-height:90vh; overflow-y:auto;
        }
        .modal-box-lg { max-width:720px; }
        .modal-box-sm { max-width:380px; }
        .modal-header {
            display:flex; align-items:center; justify-content:space-between;
            padding:16px 20px; border-bottom:1px solid #e5e7eb;
            font-size:15px; font-weight:600; color:#111827;
        }
        .modal-body    { padding:20px; }
        .modal-footer  { padding:16px 20px; border-top:1px solid #e5e7eb; display:flex; justify-content:flex-end; gap:8px; }

        /* Legacy day-check */
        .day-check label { display:flex; align-items:center; gap:6px; font-size:13px; cursor:pointer; }

        /* Stats cards */
        .stat-card { background:#fff; border-radius:12px; border:1px solid #e5e7eb; padding:18px 20px; }
    </style>
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900" x-data="{ sidebarOpen: true, sidebarMobile: false }">

<div class="flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    @include('components.sidebar')

    {{-- Main area --}}
    <div class="flex flex-col flex-1 overflow-hidden">

        {{-- Topbar --}}
        @include('components.topbar')

        {{-- Page heading bar (heading + header-actions) --}}
        @hasSection('heading')
        <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-6 py-3 flex items-center justify-between flex-shrink-0">
            <h1 class="text-base font-semibold text-gray-800 dark:text-gray-100">@yield('heading')</h1>
            <div class="flex items-center gap-2">
                @yield('header-actions')
            </div>
        </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto bg-gray-100 dark:bg-gray-900 p-6">
            @yield('content')
        </main>
    </div>
</div>

{{-- Legacy modal backdrop (JS-driven) --}}
<div id="modal-backdrop" onclick="closeModal()" class="modal-backdrop" style="display:none; z-index:40;"></div>

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'flex';
    const bd = document.getElementById('modal-backdrop');
    if (bd) bd.style.display = 'block';
}
function closeModal(id) {
    if (id) {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    } else {
        document.querySelectorAll('[data-modal]').forEach(m => m.style.display = 'none');
    }
    const bd = document.getElementById('modal-backdrop');
    if (bd) bd.style.display = 'none';
}
// Confirm before destructive forms
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-confirm]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!confirm(form.dataset.confirm || 'Are you sure?')) e.preventDefault();
        });
    });
});
</script>

@stack('scripts')
<x-sweet-alert />
</body>
</html>
