@extends('layouts.app')

@section('title', __('pages.about.meta_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about/case-study.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/about/case-study.js') }}" defer></script>
@endpush

@section('content')

    <x-ui.about.case-study />
    <x-ui.footer />
    <x-ui.back-to-top />

@endsection