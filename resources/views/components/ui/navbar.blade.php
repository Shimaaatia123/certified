{{--
    Certified navbar
    Files: components/ui/navbar.blade.php · public/css/navbar-pro.css · public/js/navbar-pro.js
    All class names start with "nb-" so nothing else in the project is affected.
--}}
@php
    $locale      = app()->getLocale();
    $otherLocale = $locale === 'ar' ? 'en' : 'ar';
    $otherLabel  = $otherLocale === 'ar' ? 'العربية' : 'English';
    $user        = Auth::user();
    $initial     = $user ? mb_strtoupper(mb_substr(trim($user->name), 0, 1)) : '';

    // Each page has its own icon and colour pair (--a / --b).
    $links = [
        ['route' => 'home',          'match' => 'home',         'label' => 'navbar.home',         'icon' => 'fa-house',          'a' => '#0e7490', 'b' => '#2563eb'],
        ['route' => 'courses.route', 'match' => 'courses.*',    'label' => 'navbar.courses',      'icon' => 'fa-graduation-cap', 'a' => '#be185d', 'b' => '#0e7490'],
        ['route' => 'certificates',  'match' => 'certificates', 'label' => 'navbar.certificates', 'icon' => 'fa-award',          'a' => '#2563eb', 'b' => '#be185d'],
        ['route' => 'about',         'match' => 'about',        'label' => 'navbar.about',        'icon' => 'fa-circle-info',    'a' => '#0e7490', 'b' => '#0284c7'],
        ['route' => 'contact',       'match' => 'contact',      'label' => 'navbar.contact',      'icon' => 'fa-envelope',       'a' => '#db2777', 'b' => '#0284c7'],
    ];
@endphp

<header id="navbar" class="nb" data-nb>

    <span class="nb-progress" data-nb-progress aria-hidden="true"></span>

    <div class="nb-shell">

        {{-- Brand --}}
        <a href="{{ route('home') }}" class="nb-brand" aria-label="{{ __('navbar.certified_home') }}">
            <span class="nb-brand__mark">
                <img src="{{ asset('images/logo/logo.webp') }}" width="40" height="40" alt="" class="nb-brand__logo">
            </span>
            <span class="nb-brand__name">Certified</span>
        </a>

        {{-- Desktop navigation --}}
        <nav class="nb-nav" aria-label="{{ __('navbar.primary_navigation') }}" data-nb-nav>
            <span class="nb-nav__indicator" data-nb-indicator aria-hidden="true"></span>

            <ul class="nb-list">
                @foreach ($links as $item)
                    @php $isActive = request()->routeIs($item['match']); @endphp
                    <li class="nb-item">
                        <a href="{{ route($item['route']) }}"
                           class="nb-link {{ $isActive ? 'is-active' : '' }}"
                           style="--a: {{ $item['a'] }}; --b: {{ $item['b'] }};"
                           @if ($isActive) aria-current="page" @endif>
                            <span class="nb-link__icon" aria-hidden="true">
                                <i class="fa-solid {{ $item['icon'] }}"></i>
                            </span>
                            <span class="nb-link__text">{{ __($item['label']) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Actions --}}
        <div class="nb-actions">

            <a href="{{ route('certificates') }}#verification-demo" class="nb-verify" aria-label="{{ app()->getLocale() === 'ar' ? 'تحقق من شهادة' : 'Verify a certificate' }}">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'تحقق' : 'Verify' }}</span>
            </a>

            {{-- Language: one click, no dropdown --}}
            <a href="{{ LaravelLocalization::getLocalizedURL($otherLocale) }}"
               class="nb-lang"
               dir="ltr"
               hreflang="{{ $otherLocale }}"
               title="{{ $otherLabel }}"
               aria-label="{{ __('navbar.change_language') }}: {{ $otherLabel }}">
                <span class="nb-lang__opt {{ $locale === 'en' ? 'is-current' : '' }}">EN</span>
                <span class="nb-lang__opt {{ $locale === 'ar' ? 'is-current' : '' }}">عربي</span>
            </a>

            @guest

                <a href="{{ route('login') }}" class="nb-btn nb-btn--ghost">
                    <i class="fa-solid fa-arrow-right-to-bracket nb-flip" aria-hidden="true"></i>
                    <span>{{ __('navbar.login') }}</span>
                </a>

                <a href="{{ route('register') }}" class="nb-btn nb-btn--primary">
                    <span>{{ __('navbar.register') }}</span>
                    <i class="fa-solid fa-arrow-right nb-btn__arrow nb-flip" aria-hidden="true"></i>
                </a>

            @else

                @php $onDashboard = request()->routeIs('admin.dashboard'); @endphp

                <a href="{{ route('admin.dashboard') }}"
                   class="nb-dash {{ $onDashboard ? 'is-active' : '' }}"
                   aria-label="{{ __('navbar.dashboard') }}"
                   @if ($onDashboard) aria-current="page" @endif>
                    <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                    <span class="nb-dash__label">{{ __('navbar.dashboard') }}</span>
                </a>

                <div class="nb-user">

                    <button type="button"
                            class="nb-user__btn"
                            data-nb-user-btn
                            aria-label="{{ __('navbar.user_menu') }}"
                            aria-haspopup="menu"
                            aria-expanded="false">
                        <span class="nb-avatar" aria-hidden="true">{{ $initial }}</span>
                        <span class="nb-user__name">{{ $user->name }}</span>
                        <i class="fa-solid fa-chevron-down nb-user__chev" aria-hidden="true"></i>
                    </button>

                    <div class="nb-menu" data-nb-user-menu role="menu" aria-label="{{ __('navbar.user_menu') }}">

                        <div class="nb-menu__head">
                            <span class="nb-avatar nb-avatar--lg" aria-hidden="true">{{ $initial }}</span>
                            <span class="nb-menu__who">
                                <small>{{ __('navbar.signed_in_as') }}</small>
                                <strong class="nb-grad-text">{{ $user->name }}</strong>
                            </span>
                        </div>

                        <a href="{{ route('admin.dashboard') }}" class="nb-menu__item" role="menuitem">
                            <span class="nb-menu__icon" aria-hidden="true"><i class="fa-solid fa-gauge-high"></i></span>
                            <span>{{ __('navbar.dashboard') }}</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nb-menu__item nb-menu__item--danger" role="menuitem">
                                <span class="nb-menu__icon" aria-hidden="true"><i class="fa-solid fa-right-from-bracket nb-flip"></i></span>
                                <span>{{ __('navbar.logout') }}</span>
                            </button>
                        </form>

                    </div>
                </div>

            @endguest

        </div>

        {{-- Mobile toggle --}}
        <button type="button"
                class="nb-burger"
                data-nb-burger
                aria-label="{{ __('navbar.open_menu') }}"
                aria-controls="nbDrawer"
                aria-expanded="false">
            <span class="nb-burger__bars" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>

    </div>
</header>

{{-- Mobile overlay and drawer live outside the header (a blurred parent breaks fixed children) --}}
<div class="nb-overlay" data-nb-overlay></div>

<aside class="nb-drawer" id="nbDrawer" data-nb-drawer aria-label="{{ __('navbar.menu') }}" aria-hidden="true" inert>

    <div class="nb-drawer__head">
        <a href="{{ route('home') }}" class="nb-brand" aria-label="{{ __('navbar.certified_home') }}">
            <span class="nb-brand__mark">
                <img src="{{ asset('images/logo/logo.webp') }}" width="40" height="40" alt="" class="nb-brand__logo">
            </span>
            <span class="nb-brand__name">Certified</span>
        </a>

        <button type="button" class="nb-drawer__close" data-nb-close aria-label="{{ __('navbar.close_menu') }}">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="nb-drawer__nav" aria-label="{{ __('navbar.primary_navigation') }}">
        <ul class="nb-dlist">
            @foreach ($links as $i => $item)
                @php $isActive = request()->routeIs($item['match']); @endphp
                <li style="--i: {{ $i }};">
                    <a href="{{ route($item['route']) }}"
                       class="nb-dlink {{ $isActive ? 'is-active' : '' }}"
                       style="--a: {{ $item['a'] }}; --b: {{ $item['b'] }};"
                       @if ($isActive) aria-current="page" @endif>
                        <span class="nb-dlink__icon" aria-hidden="true"><i class="fa-solid {{ $item['icon'] }}"></i></span>
                        <span class="nb-dlink__text">{{ __($item['label']) }}</span>
                        <i class="fa-solid fa-chevron-right nb-dlink__go nb-flip" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- Language: tap to switch --}}
        <a href="{{ route('certificates') }}#verification-demo" class="nb-dverify" aria-label="{{ app()->getLocale() === 'ar' ? 'تحقق من شهادة' : 'Verify a certificate' }}">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'تحقق' : 'Verify' }}</span>
        </a>

    <div class="nb-box">
        <span class="nb-box__title">
            <i class="fa-solid fa-globe" aria-hidden="true"></i>
            {{ __('navbar.language') }}
        </span>
        <div class="nb-seg" dir="ltr">
            <a href="{{ LaravelLocalization::getLocalizedURL('en') }}"
               class="nb-seg__opt {{ $locale === 'en' ? 'is-current' : '' }}"
               hreflang="en" lang="en"
               @if ($locale === 'en') aria-current="true" @endif>English</a>
            <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}"
               class="nb-seg__opt {{ $locale === 'ar' ? 'is-current' : '' }}"
               hreflang="ar" lang="ar"
               @if ($locale === 'ar') aria-current="true" @endif>العربية</a>
        </div>
    </div>

    {{-- Account --}}
    @guest

        <div class="nb-drawer__cta">
            <a href="{{ route('login') }}" class="nb-btn nb-btn--ghost">
                <i class="fa-solid fa-arrow-right-to-bracket nb-flip" aria-hidden="true"></i>
                <span>{{ __('navbar.login') }}</span>
            </a>
            <a href="{{ route('register') }}" class="nb-btn nb-btn--primary">
                <span>{{ __('navbar.register') }}</span>
                <i class="fa-solid fa-arrow-right nb-btn__arrow nb-flip" aria-hidden="true"></i>
            </a>
        </div>

    @else

        <div class="nb-box nb-box--user">
            <div class="nb-menu__head">
                <span class="nb-avatar nb-avatar--lg" aria-hidden="true">{{ $initial }}</span>
                <span class="nb-menu__who">
                    <small>{{ __('navbar.signed_in_as') }}</small>
                    <strong class="nb-grad-text">{{ $user->name }}</strong>
                </span>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="nb-menu__item">
                <span class="nb-menu__icon" aria-hidden="true"><i class="fa-solid fa-gauge-high"></i></span>
                <span>{{ __('navbar.dashboard') }}</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nb-menu__item nb-menu__item--danger">
                    <span class="nb-menu__icon" aria-hidden="true"><i class="fa-solid fa-right-from-bracket nb-flip"></i></span>
                    <span>{{ __('navbar.logout') }}</span>
                </button>
            </form>
        </div>

    @endguest

</aside>