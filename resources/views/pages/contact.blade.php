@extends('layouts.app')

@section('title', __('pages.contact.meta_title'))

@push('styles')
    {{-- Contact page CSS (original order kept: cascade depends on it) --}}
    <link rel="stylesheet" href="{{ asset('css/contact/contact-hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact/location.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact/conversation-terminal.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/contact/contact-hero.js') }}" defer></script>
    {{-- Contact page JS (original order kept) --}}
    <script src="{{ asset('js/contact/location.js') }}" defer></script>
    <script src="{{ asset('js/contact/conversation-terminal.js') }}"></script>
@endpush

@section('content')

    <x-ui.contact.hero />
    <x-ui.contact.location />
    <x-ui.contact.conversation-terminal />
    <x-ui.footer />
    <x-ui.back-to-top />
 
@endsection