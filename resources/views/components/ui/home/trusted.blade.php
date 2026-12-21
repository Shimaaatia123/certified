{{--
    Certified home · "Under the hood" (replaces the old "Trusted by Leading Companies")
    Files: this blade · public/css/trusted.css · public/js/trusted.js · resources/lang/en|ar/trusted.php
    Every class starts with "tr-" so nothing else on the page is affected.

    Why it changed: Certified is a demo project, so customer logos, ratings and partner counts
    would be invented. This section shows things a visitor can actually check instead.
--}}
@php
    $otherLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';

    // name => [icon classes, brand tint]
    $stack = [
        ['Laravel',    'fa-brands fa-laravel',   '#ff6b5b'],
        ['PHP',        'fa-brands fa-php',       '#a5b4fc'],
        ['Blade',      'fa-solid fa-code',       '#fb7185'],
        ['Bootstrap',  'fa-brands fa-bootstrap', '#a78bfa'],
        ['JavaScript', 'fa-brands fa-js',        '#fbbf24'],
        ['HTML5',      'fa-brands fa-html5',     '#fb923c'],
        ['CSS3',       'fa-brands fa-css3-alt',  '#38bdf8'],
        ['Docker',     'fa-brands fa-docker',    '#38bdf8'],
        ['Git',        'fa-brands fa-git-alt',   '#fb7185'],
        ['GitHub',     'fa-brands fa-github',    '#e2e8f0'],
    ];

    $repo = 'https://github.com/Shimaaatia123/certified';

    // each card: icon, colours, title, text, link text, href, opens in a new tab?
    $cards = [
        ['fa-solid fa-shield-halved', '#3b82f6', '#22d3ee', 'card1', route('certificates') . '#verification-demo', false],
        ['fa-solid fa-vial-circle-check', '#10b981', '#2dd4bf', 'card2', $repo . '/tree/master/tests', true],
        ['fa-solid fa-lock', '#f59e0b', '#f97316', 'card3', $repo . '/blob/master/routes/api.php', true],
        ['fa-solid fa-language', '#8b5cf6', '#6366f1', 'card4', LaravelLocalization::getLocalizedURL($otherLocale), false],
    ];
@endphp

<section class="tr" id="under-the-hood" aria-labelledby="tr-title" data-tr>

        <div class="tr-bg" aria-hidden="true">
        <span class="tr-orb tr-orb--a"></span>
        <span class="tr-orb tr-orb--b"></span>
        <span class="tr-grid-bg"></span>

        <span class="tr-tile tr-tile--s" style="--y: 70px; --x: 10px; --c: #7dd3fc; --d: 0s"><i class="fas fa-lock"></i></span>
        <span class="tr-tile tr-tile--s" style="--y: 160px; --x: -30px; --c: #34d399; --d: -2.5s"><i class="fas fa-database"></i></span>
        <span class="tr-tile tr-tile--s" style="--y: 250px; --x: 20px; --c: #f87171; --d: -5s"><i class="fab fa-laravel"></i></span>

        <span class="tr-tile tr-tile--e" style="--y: 90px; --x: 20px; --c: #a78bfa; --d: -1.5s"><i class="fas fa-language"></i></span>
        <span class="tr-tile tr-tile--e" style="--y: 180px; --x: -20px; --c: #e8f0ff; --d: -4s"><i class="fab fa-github"></i></span>
        <span class="tr-tile tr-tile--e" style="--y: 270px; --x: 10px; --c: #22d3ee; --d: -6.5s"><i class="fas fa-code"></i></span>
    </div>

    <div class="tr-container">

        <header class="tr-head" data-tr-reveal>
            <p class="tr-eyebrow">
                <i class="fa-solid fa-microscope" aria-hidden="true"></i>
                {{ __('trusted.eyebrow') }}
            </p>

            <h2 class="tr-title" id="tr-title">
                <span class="tr-t1">{{ __('trusted.title_1') }}</span>
                <span class="tr-grad">{{ __('trusted.title_2') }}</span>
            </h2>

            <p class="tr-sub">{{ __('trusted.subtitle') }}</p>
        </header>

        {{-- Technology slider (the second group is a copy for the seamless loop) --}}
        <div class="tr-stack" data-tr-reveal style="--i: 1;">
            <p class="tr-stack__label">{{ __('trusted.built_with') }}</p>

            <div class="tr-marquee" dir="ltr" data-tr-marquee>
                <div class="tr-track">
                    @foreach ([false, true] as $copy)
                        <ul class="tr-group" @if ($copy) aria-hidden="true" @endif>
                            @foreach ($stack as [$name, $icon, $tint])
                                <li class="tr-chip" style="--c: {{ $tint }};">
                                    <i class="{{ $icon }}" aria-hidden="true"></i>{{ $name }}
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Things a visitor can check --}}
        <div class="tr-grid">
            @foreach ($cards as $n => [$icon, $a, $b, $key, $href, $external])
                <article class="tr-card" data-tr-reveal data-tr-card style="--a: {{ $a }}; --b: {{ $b }}; --i: {{ $n + 2 }};">
                    <span class="tr-card__icon" aria-hidden="true"><i class="{{ $icon }}"></i></span>
                    <h3 class="tr-card__title">{{ __('trusted.' . $key . '_title') }}</h3>
                    <p class="tr-card__text">{{ __('trusted.' . $key . '_text') }}</p>
                    <a href="{{ $href }}"
                       class="tr-card__link"
                       @if ($external) target="_blank" rel="noopener noreferrer" @endif>
                        <span>{{ __('trusted.' . $key . '_link') }}</span>
                        <i class="fa-solid fa-arrow-right tr-flip" aria-hidden="true"></i>
                        @if ($external)
                            <span class="tr-sr">{{ __('trusted.new_tab') }}</span>
                        @endif
                    </a>
                </article>
            @endforeach
        </div>

        <div class="tr-foot" data-tr-reveal style="--i: 6;">
            <a href="{{ $repo }}" class="tr-btn" target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-github" aria-hidden="true"></i>
                <span>{{ __('trusted.github_cta') }}</span>
                <span class="tr-sr">{{ __('trusted.new_tab') }}</span>
            </a>
        </div>

    </div>
</section>