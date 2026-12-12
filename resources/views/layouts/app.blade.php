<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $activeLocale = app()->getLocale();
        $defaultLocale = (string) config('hostel.default_locale', 'en');
        $canonicalLocale = request()->routeIs('root') ? $defaultLocale : $activeLocale;
        $canonicalUrl = route('home', ['locale' => $canonicalLocale]);
        $pageTitle = $title ?? __('seo.title');
        $pageDescription = $description ?? __('seo.description');
        $ogImage = asset(ltrim((string) config('hostel.og_image', '/images/og-cover.webp'), '/'));
        $ogLocale = $activeLocale === 'id' ? 'id_ID' : 'en_US';
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="theme-color" content="#F2F0EF">

    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="id" href="{{ route('home', ['locale' => 'id']) }}">
    <link rel="alternate" hreflang="en" href="{{ route('home', ['locale' => 'en']) }}">
    <link rel="alternate" hreflang="x-default" href="{{ route('home', ['locale' => $defaultLocale]) }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('hostel.name') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="{{ $ogLocale }}">
    <meta property="og:locale:alternate" content="{{ $activeLocale === 'id' ? 'en_US' : 'id_ID' }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @if (request()->routeIs('root'))
        <script>
            (function () {
                try {
                    var savedLocale = localStorage.getItem('moon_hostel_locale');
                    if (savedLocale === 'id' || savedLocale === 'en') {
                        window.location.replace(@json(url('/')) + '/' + savedLocale + window.location.hash);
                    }
                } catch (e) {}
            })();
        </script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <noscript><style>.apple-reveal { opacity: 1 !important; transform: none !important; }</style></noscript>
    @stack('structured-data')
</head>
<body class="bg-bg-primary text-text-primary font-sans antialiased selection:bg-accent-earth selection:text-white">
    @hasSection('content')
        @yield('content')
    @else
        {{ $slot ?? '' }}
    @endif
</body>
</html>
