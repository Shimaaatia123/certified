@extends('layouts.app')

@section('title', __('certificates.meta_title'))

@push('styles')
    {{-- Certificates page CSS (original order kept: cascade depends on it) --}}
    <link rel="stylesheet" href="{{ asset('css/certificate/certificates.css') }}">
    <link rel="stylesheet" href="{{ asset('css/certificate/journey.css') }}">
    <link rel="stylesheet" href="{{ asset('css/certificate/trust-system.css') }}">
    <link rel="stylesheet" href="{{ asset('css/certificate/certificate-cta.css') }}">
    <link rel="stylesheet" href="{{ asset('css/certificate/certificate-tasks.css') }}">
    <link rel="stylesheet" href="{{ asset('css/certificate/certificate-spotlight.css') }}">
    <link rel="stylesheet" href="{{ asset('css/certificate/verification-demo.css') }}">
@endpush

@push('scripts')
    {{-- Certificates page JS (original order kept) --}}
    <script src="{{ asset('js/certificate/certificates.js') }}"></script>
    <script src="{{ asset('js/certificate/journey.js') }}" defer></script>
    <script src="{{ asset('js/certificate/certificate-cta.js') }}"></script>
    <script src="{{ asset('js/certificate/certificate-tasks.js') }}"></script>
    <script src="{{ asset('js/certificate/cert-spotlight.js') }}"></script>

    {{-- QR Code Generator: must load before verification-demo.js (it uses it) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="{{ asset('js/certificate/verification-demo.js') }}"></script>
@endpush

@section('content')

    <x-ui.certificate.hero />
    <x-ui.certificate.journey />
    <x-ui.certificate.trust-system />
    <x-ui.certificate.certificate-cta />
    <x-ui.certificate.tasks />
    <x-ui.certificate.Certificate_Spotlight />
    <x-ui.certificate.verification-demo />
    <x-ui.footer />
    <x-ui.back-to-top />

@endsection