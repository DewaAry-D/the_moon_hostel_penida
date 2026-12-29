@extends('layouts.app')

@push('structured-data')
    @if (! empty($websiteSchema))
        <script type="application/ld+json">
            {!! json_encode($websiteSchema, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
    <script type="application/ld+json">
        {!! json_encode($lodgingSchema, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode($faqSchema, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush

@section('content')
    <x-navbar :locale="$locale" />

    <main>
        @include('sections.hero')
        @include('sections.about')
        @include('sections.facilities')
        @include('sections.rooftop')
        @include('sections.gallery')
        @include('sections.reviews')
        @include('sections.location')
        @include('sections.faq')
        @include('sections.reservation')
    </main>

    @include('sections.footer')

    <x-lightbox />
@endsection
