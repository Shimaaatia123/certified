@extends('layouts.app')

@section('title', __('pages.home.meta_title'))

@push('styles')
    {{-- Home page CSS. Keep this order: later files override earlier ones --}}
    <link rel="stylesheet" href="{{ asset('css/home/feature.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/trusted.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/testimonial.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/call-to-action.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/stats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home/faq.css') }}">
@endpush

@push('scripts')
    {{-- Home page JS --}}
    <script src="{{ asset('js/home/hero.js') }}"></script>
    <script src="{{ asset('js/home/features.js') }}"></script>
    <script src="{{ asset('js/home/testimonial.js') }}"></script>
    <script src="{{ asset('js/home/stats.js') }}"></script>
    <script src="{{ asset('js/home/about.js') }}"></script>
@endpush

@section('content')
{{-- Home sections, in display order --}}
<x-ui.home.hero />
<x-ui.section-divider />
<x-ui.home.trusted />
<x-ui.section-divider />
<x-ui.home.about />
<x-ui.section-divider />
<x-ui.home.features />
<x-ui.section-divider />
<x-ui.home.testimonials />
<x-ui.section-divider />
<x-ui.home.stats />
<x-ui.section-divider />
<x-ui.home.faq />
<x-ui.section-divider />
<x-ui.home.call-to-action />

    {{-- Shared layout components --}}
    <x-ui.footer />
    <x-ui.back-to-top />
@endsection