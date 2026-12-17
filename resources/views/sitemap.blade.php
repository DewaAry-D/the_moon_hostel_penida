<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach (['home', 'about', 'contact', 'terms', 'privacy'] as $routeName)
@foreach ($locales as $locale)
    <url>
        <loc>{{ route($routeName, ['locale' => $locale]) }}</loc>
        <lastmod>{{ $lastModified }}</lastmod>
        <changefreq>{{ $routeName === 'home' ? 'weekly' : 'monthly' }}</changefreq>
        <priority>{{ $routeName === 'home' ? ($locale === $defaultLocale ? '1.0' : '0.9') : (in_array($routeName, ['about', 'contact'], true) ? '0.8' : '0.5') }}</priority>
@foreach ($locales as $altLocale)
        <xhtml:link rel="alternate" hreflang="{{ $altLocale }}" href="{{ route($routeName, ['locale' => $altLocale]) }}" />
@endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route($routeName, ['locale' => $defaultLocale]) }}" />
    </url>
@endforeach
@endforeach
</urlset>
