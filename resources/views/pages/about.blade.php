@extends('layouts.app')

@section('title', __('pages.about.meta_title'))

@push('styles')
    {{-- About page CSS (original order kept: cascade depends on it) --}}
    <link rel="stylesheet" href="{{ asset('css/about/about-hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about/trust-story.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about/verification-engine.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about/verification-intelligence.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about/verification-verdict.css') }}">
@endpush

@push('scripts')
    {{-- About page JS (original order kept) --}}
    <script src="{{ asset('js/about/about-hero.js') }}"></script>
    <script src="{{ asset('js/about/trust-story.js') }}"></script>
    <script src="{{ asset('js/about/verification-engine.js') }}"></script>
    <script src="{{ asset('js/about/verification-intelligence.js') }}"></script>
    <script src="{{ asset('js/about/verification-verdict.js') }}"></script>
@endpush

@section('content')

    <x-ui.about.about />
    <x-ui.about.trust-story />
    <x-ui.about.verification-engine />
    <x-ui.about.verification-intelligence />
    <x-ui.about.verification-verdict />
    <x-ui.footer />
    <x-ui.back-to-top />

@endsection