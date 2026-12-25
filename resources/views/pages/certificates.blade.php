@extends('layouts.app')

@section('title', __('certificates.meta_title'))

@push('styles')
    {{-- Certificates page CSS (original order kept: cascade depends on it) --}}
    @foreach (['certificates', 'journey', 'trust-system', 'certificate-cta', 'certificate-tasks', 'certificate-spotlight', 'verification-demo', 'verification-card'] as $name)
        <link rel="stylesheet" href="{{ asset("css/certificate/$name.css") }}?v={{ filemtime(public_path("css/certificate/$name.css")) }}">
    @endforeach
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
    <script src="{{ asset('js/certificate/verification-demo-extras.js') }}" defer></script>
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