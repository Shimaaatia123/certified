@extends('layouts.app')

@section('title', __('pages.courses.meta_title'))

@push('styles')
    {{-- Order matters: later files override earlier ones --}}
    <link rel="stylesheet" href="{{ asset('css/course/courses.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/categories.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/course-cta.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/course/courses.js') }}"></script>
    <script src="{{ asset('js/course/hero.js') }}"></script>
    <script src="{{ asset('js/course/categories.js') }}"></script>
    <script src="{{ asset('js/course/course-cta.js') }}"></script>
@endpush

@section('content')

    <x-ui.course.hero :courses="$courses" />
    <x-ui.section-divider />
    @include('components.ui.course.courses', ['courses' => $courses])
    <x-ui.section-divider />
    <x-ui.course.categories />
    <x-ui.section-divider />
    <x-ui.course.course-cta />
    <x-ui.footer />
    <x-ui.back-to-top />

@endsection