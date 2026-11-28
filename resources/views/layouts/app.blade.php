<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Tahanan Coffee House, a warm neighborhood home for Philippine coffee.">
    <meta name="theme-color" content="#35251d">
    <title>@yield('title') · Tahanan Coffee House</title>
    <link rel="icon" href="{{ asset('assets/images/tahanan-mark.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('assets/fonts/lora-400.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/fraunces-600.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body class="site page-@yield('page')">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <header class="site-header">
        <div class="shell nav-shell">
            <a class="brand" href="{{ route('home') }}" aria-label="Tahanan Coffee House home">
                <span class="brand-mark" aria-hidden="true"><img src="{{ asset('assets/images/tahanan-mark.svg') }}" alt=""></span>
                <span class="brand-copy"><strong>Tahanan</strong><small>Coffee House</small></span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
                <span class="nav-toggle__lines" aria-hidden="true"><i></i><i></i></span><span class="nav-toggle__label">Menu</span>
            </button>
            <div id="site-nav" class="site-nav">
                <nav class="primary-nav" aria-label="Primary navigation">
                    <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                    <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
                    <a href="{{ route('customers.index') }}" @if(request()->routeIs('customers.*')) aria-current="page" @endif>Customers</a>
                    <a href="{{ route('users.index') }}" @if(request()->routeIs('users.*')) aria-current="page" @endif>Users</a>
                </nav>
            </div>
        </div>
    </header>

    <main id="main-content">@yield('content')</main>

    <footer class="site-footer">
        <div class="shell footer-grid">
            <div class="footer-brand">
                <span class="brand-mark brand-mark--footer" aria-hidden="true"><img src="{{ asset('assets/images/tahanan-mark.svg') }}" alt=""></span>
                <div><strong>Tahanan Coffee House</strong><p>Every cup feels like home.</p></div>
            </div>
            <nav class="footer-links" aria-label="Footer navigation">
                <a href="{{ route('home') }}">Home</a><a href="{{ route('about') }}">About</a><a href="{{ route('customers.index') }}">Customers</a><a href="{{ route('users.index') }}">Users</a>
            </nav>
            <div class="footer-note"><span>Open daily, 7:00 AM–9:00 PM</span><span>© {{ date('Y') }} Tahanan Coffee House</span></div>
        </div>
    </footer>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
