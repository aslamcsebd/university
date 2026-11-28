@props(['title' => null, 'description' => null, 'portal' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    <title>{{ $title ? $title.' | Smart University' : 'Smart University | SmartU' }}</title>
    @vite(['resources/css/university.css', 'resources/js/university.js'])
</head>
<body id="top">
    <a class="skip-link" href="#main-content">Skip to content</a>

    @if ($portal)
        <header class="portal-header">
            <div class="site-container">
                <x-university.brand />
                <a href="{{ route('university') }}" class="back-link">← University website</a>
            </div>
        </header>
    @else
        @php
            $navigation = [
                'about' => 'About',
                'study' => 'Study',
                'admissions' => 'Admissions',
                'campus' => 'Campus Life',
                'research' => 'Research',
                'news' => 'News',
            ];
            $activePage = match (request()->route()?->getName()) {
                'university.programme' => 'university.study',
                'university.story' => 'university.news',
                default => request()->route()?->getName(),
            };
        @endphp
        <header class="site-header" data-site-header>
            <div class="utility-bar">
                <div class="site-container">
                    <span>Smart University</span>
                    <a href="{{ route('university.contact') }}">Contact</a>
                    @guest
                        <a href="{{ route('login') }}">Login <span aria-hidden="true">↗</span></a>
                    @else
                        @access('dashboard')
                            <a href="{{ route('dashboard') }}">Dashboard <span aria-hidden="true">↗</span></a>
                        @endaccess
                    @endguest
                </div>
            </div>
            <div class="site-container header-main">
                <x-university.brand />
                <button type="button" class="menu-toggle" aria-controls="university-menu" aria-expanded="false" data-menu-toggle hidden>
                    <span class="menu-icon" aria-hidden="true"></span> Menu
                </button>
                <nav id="university-menu" class="site-nav" aria-label="Main navigation">
                    @foreach ($navigation as $page => $text)
                        <a href="{{ route('university.'.$page) }}" @if ($activePage === 'university.'.$page) aria-current="page" @endif>{{ $text }}</a>
                    @endforeach
                    <a href="{{ route('university.study') }}" class="button button--primary nav-cta">Find a programme <span aria-hidden="true">↗</span></a>
                </nav>
            </div>
        </header>
    @endif

    <main id="main-content">{{ $slot }}</main>

    @unless ($portal)
        <footer class="site-footer">
            <div class="site-container footer-main">
                <div class="footer-brand">
                    <x-university.brand />
                    <p>Explore Smart University and find your next step.</p>
                </div>
                <div>
                    <h2>Study</h2>
                    <a href="{{ route('university.study') }}">Find a programme</a>
                    <a href="{{ route('university.admissions') }}">Admissions</a>
                    <a href="{{ route('university.admissions') }}#international">International students</a>
                </div>
                <div>
                    <h2>Discover</h2>
                    <a href="{{ route('university.about') }}">About SmartU</a>
                    <a href="{{ route('university.campus') }}">Campus life</a>
                    <a href="{{ route('university.research') }}">Research</a>
                    <a href="{{ route('university.news') }}">University news</a>
                </div>
                <div>
                    <h2>Get in touch</h2>
                    <a href="{{ route('university.contact') }}">Contact</a>
                    @guest
                        <a href="{{ route('login') }}">University login</a>
                    @else
                        @access('dashboard')
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        @endaccess
                    @endguest
                </div>
            </div>
            <div class="site-container footer-bottom">
                <span>© {{ now()->year }} Smart University</span>
                <a href="#top">Back to top ↑</a>
            </div>
        </footer>
    @endunless
</body>
</html>
