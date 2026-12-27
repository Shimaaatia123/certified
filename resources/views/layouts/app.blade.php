<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', config('app.name', 'Certified'))
    </title>

    <meta property="og:type" content="website">
    <meta property="og:title" content="Certified — Online Learning & Certification Platform">
    <meta property="og:description"
        content="Full-stack learning and certification platform built with Laravel and PHP.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ secure_asset('images/og-certified.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta name="twitter:card" content="summary_large_image">

    <!-- Google Font -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap -->


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- =========================================================
     FONT AWESOME
     ---------------------------------------------------------
     Global icon library used throughout the application.
     Loaded once at the application layout level to prevent
     duplicate library loading and CSS conflicts.
========================================================= -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Project CSS -->

    <!-- NAV&FOOT CSS -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}?v={{ filemtime(public_path('css/footer.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/back-to-top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact/contact-success.css') }}">
   

    @stack('styles')

   <link rel="stylesheet" href="{{ asset('css/ui.css') }}?v={{ filemtime(public_path('css/ui.css')) }}"> 

  {{-- @vite(['resources/sass/app.scss', 'resources/js/app.js']) --}}



</head>

<body class="app-body">

    <div id="app">

        @include('components.ui.navbar')

        {{-- Contact success message --}}
        @if (session('contact_message'))
            <div class="certified-contact-success" role="status" aria-live="polite">
                <span class="certified-contact-success__icon" aria-hidden="true">
                    ✓
                </span>

                <span class="certified-contact-success__text">
                    {{ session('contact_message') }}
                </span>
            </div>
        @endif

        <main class="app-main">
            @yield('content')
        </main>

               {{-- Demo notice: tells visitors which data is sample data --}}
        
        {{-- Demo notice: tells visitors which data is sample data --}}
        <div role="note" class="demo-note">
            <i class="bi bi-info-circle-fill demo-note__icon" aria-hidden="true"></i>
            <p class="demo-note__text">
                <strong>{{ app()->getLocale() === 'ar' ? 'مشروع تجريبي' : 'Demo project' }}</strong>
                <span>{{ app()->getLocale() === 'ar' ? 'الكورسات والشهادات بيانات للعرض فقط' : 'Courses and certificates are sample data' }}</span>
            </p>
        </div>

        <style>
            /* A normal strip at the end of the page on every screen, so it never covers content */
            .demo-note {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 12px 16px;
                background: #0b1430;
                border-top: 1px solid rgba(148, 163, 184, .22);
                color: #cbd5e1;
                font-size: 12px;
                line-height: 1.5;
            }

            .demo-note__icon { color: #fbbf24; font-size: 18px; }
            .demo-note__text { margin: 0; }
            .demo-note__text strong { display: block; color: #fff; }
        </style>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
        <!-- global js (every page) -->
    <script src="{{ asset('js/navbar-pro.js') }}" defer></script>
    <script src="{{ asset('js/footer.js') }}?v={{ filemtime(public_path('js/footer.js')) }}" defer></script>
    <script src="{{ asset('js/back-to-top.js') }}"></script>
    <script src="{{ asset('js/flash-message.js') }}"></script>

    <!-- page-specific js -->
    @stack('scripts')

    
    </body>

</html>
