@extends('layouts.app')

@section('title', __('pages.home.meta_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/contact/contact-success.css') }}">

    {{-- Home page CSS (original order kept: cascade depends on it) --}}
    <link rel="stylesheet" href="{{ asset('css/home/services.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/feature.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/trusted.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/testimonial.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/how-it-works.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/call-to-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/stats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/faq.css') }}">
@endpush

@push('scripts')
    {{-- Home page JS (original order kept) --}}
    <script src="{{ asset('js/home/hero.js') }}"></script>
    <script src="{{ asset('js/home/features.js') }}"></script>
    <script src="{{ asset('js/home/testimonial.js') }}"></script>
    <script src="{{ asset('js/home/stats.js') }}"></script>
    <script src="{{ asset('js/home/about.js') }}"></script>
    <script src="{{ asset('js/home/services.js') }}"></script>
    <script src="{{ asset('js/home/how-it-works.js') }}"></script>
    <script src="{{ asset('js/home/call-to-action.js') }}"></script>
    <script src="{{ asset('js/home/faq.js') }}"></script>
@endpush

@section('content')

    {{-- =====================================================
         CONTACT SUCCESS MESSAGE
         ===================================================== --}}
    @if (session('contact_message'))
        <div class="certified-contact-success" role="status">
            <span class="certified-contact-success__icon" aria-hidden="true">
                ✓
            </span>

            <span class="certified-contact-success__text">
                {{ session('contact_message') }}
            </span>
        </div>
    @endif

    <x-ui.home.hero />
    <x-ui.home.trusted />
    <x-ui.home.about />
    <x-ui.home.features />
    <x-ui.home.testimonials />
    <x-ui.home.stats />
    <x-ui.home.services />
    <x-ui.home.how-it-works />
    <x-ui.home.call-to-action />
    <x-ui.home.faq />
    <x-ui.footer />
    <x-ui.back-to-top />
@endsection