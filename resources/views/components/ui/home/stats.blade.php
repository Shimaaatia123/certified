{{-- =========================================================
     HOME / STATS  ("sn-" prefix)
     ---------------------------------------------------------
     Purpose : real figures from the repository, each with a link
               to where it can be checked.
     Data    : the $items array below is the single source of truth.
               Re-count before every release:
                 tests     -> php artisan test (passed + assertions)
                 endpoints -> routes/api.php
     Text    : lang/{en,ar}/stats-home.php
========================================================= --}}
@php
    $repo = 'https://github.com/Shimaaatia123/certified';

    $items = [
        [
            'key' => 'tests',
            'value' => 29,
            'proof' => ['php artisan test', '29 passed', '69 assertions'],
            'icon' => 'shield',
            'href' => $repo . '/tree/master/tests',
            'external' => true,
        ],
        [
            'key' => 'api',
            'value' => 3,
            'proof' => ['/api/categories/all', '/api/courses/all', '/api/certificates/verify'],
            'icon' => 'code',
            'href' => $repo . '/blob/master/routes/api.php',
            'external' => true,
        ],
        [
            'key' => 'langs',
            'value' => 2,
            'proof' => ['/en', '/ar', 'LTR + RTL'],
            'icon' => 'globe',
            'href' => url(app()->getLocale() === 'ar' ? '/en' : '/ar'),
            'external' => false,
        ],
    ];

    // Static SVG paths (no user input), rendered with {!! !!}.
    $icons = [
        'shield' => '<path d="M12 3l8 3v6c0 4.5-3.2 8.2-8 9-4.8-.8-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
        'code'   => '<path d="M8 8l-4 4 4 4"/><path d="M16 8l4 4-4 4"/><path d="M13.5 5l-3 14"/>',
        'globe'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c2.8 3 2.8 15 0 18-2.8-3-2.8-15 0-18z"/>',
    ];
@endphp

<section class="sn" id="project-numbers" aria-labelledby="sn-title">

    <div class="sn-bg" aria-hidden="true"></div>

    <div class="container">

        <header class="sn-head sn-reveal">
            <span class="sn-badge">{{ __('stats-home.badge') }}</span>
            <h2 class="sn-title" id="sn-title">{{ __('stats-home.title') }}</h2>
            <p class="sn-sub">{{ __('stats-home.subtitle') }}</p>
        </header>

        <ul class="sn-ledger sn-reveal" role="list">
            @foreach ($items as $item)
                <li class="sn-row">

                    <p class="sn-num">
                        <span class="sn-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$item['icon']] !!}</svg>
                        </span>
                        <span class="sn-sr">{{ $item['value'] }}</span>
                        <span class="sn-value" data-count="{{ $item['value'] }}" aria-hidden="true">{{ $item['value'] }}</span>
                    </p>

                    <div class="sn-text">
                        <h3 class="sn-label">{{ __('stats-home.items.' . $item['key'] . '.label') }}</h3>
                        <p class="sn-desc">{{ __('stats-home.items.' . $item['key'] . '.desc') }}</p>
                        <ul class="sn-chips" role="list">
                            @foreach ($item['proof'] as $chip)
                                <li class="sn-chip">{{ $chip }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <a class="sn-proof" href="{{ $item['href'] }}"
                       @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif>
                        {{ __('stats-home.items.' . $item['key'] . '.cta') }}
                        @if ($item['external'])
                            <span class="sn-sr">({{ __('stats-home.new_tab') }})</span>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>
                            </svg>
                        @endif
                    </a>

                </li>
            @endforeach
        </ul>

        <p class="sn-note sn-reveal">{{ __('stats-home.note') }}</p>

    </div>
</section>