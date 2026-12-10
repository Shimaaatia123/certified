@extends('layouts.app')

@section('title', __('pages.courses.meta_title'))

@push('styles')
    {{-- Courses page CSS (original order kept: cascade depends on it) --}}
    <link rel="stylesheet" href="{{ asset('css/course/courses.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/categories.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/featured-courses.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/journey.css') }}">
    <link rel="stylesheet" href="{{ asset('css/course/course-cta.css') }}">
@endpush

@push('scripts')
    {{-- Courses page JS (original order kept) --}}
    <script src="{{ asset('js/course/courses.js') }}"></script>
    <script src="{{ asset('js/course/hero.js') }}"></script>
    <script src="{{ asset('js/course/categories.js') }}"></script>
    <script src="{{ asset('js/course/featured-courses.js') }}"></script>
    <script src="{{ asset('js/course/course-testimonials.js') }}"></script>
    <script src="{{ asset('js/course/journey.js') }}"></script>
    <script src="{{ asset('js/course/course-cta.js') }}"></script>
@endpush

@section('content')

    @include('components.ui.course.courses', [
        'courses' => $courses
    ])

    <x-ui.course.hero />
    <x-ui.course.categories />
    <x-ui.course.featured-courses />
    <x-ui.course.testimonials />
    <x-ui.course.learning-journey />
    <x-ui.course.course-cta />
    <x-ui.footer />
    <x-ui.back-to-top />

@endsection