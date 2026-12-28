{{-- CERTIFIED HOME · FOUND AND FIXED (prefix "ff-"). Text: lang/*/home-fixes.php. No data from the database. --}}
@php
    $ff = fn (string $k, array $r = []) => __('home-fixes.' . $k, $r);
    $repo = 'https://github.com/Shimaaatia123/certified';
    $items = [
        ['key' => 'api', 'icon' => 'fa-shield-halved', 'hash' => '6c98a9a'],
        ['key' => 'https', 'icon' => 'fa-lock', 'hash' => '9dfeefb'],
        ['key' => 'storage', 'icon' => 'fa-hard-drive', 'hash' => 'ca423ae'],
        ['key' => 'honest', 'icon' => 'fa-fingerprint', 'hash' => null],
        ['key' => 'delete', 'icon' => 'fa-trash-can', 'hash' => 'a87464b'],
        ['key' => 'claims', 'icon' => 'fa-scale-balanced', 'hash' => 'd53709b'],
    ];
    $total = count($items);
@endphp

<section class="ff" id="fixes" aria-labelledby="ff-title">
    <div class="ff-bg" aria-hidden="true">
        <span class="ff-orb ff-orb--a"></span>
        <span class="ff-orb ff-orb--b"></span>
        <span class="ff-grid-bg"></span>

        <span class="ff-tile ff-tile--s" style="--y: 64px; --x: 10px; --c: #fcd34d; --d: 0s"><i class="fas fa-bug"></i></span>
        <span class="ff-tile ff-tile--s" style="--y: 150px; --x: -30px; --c: #7dd3fc; --d: -2.5s"><i class="fas fa-magnifying-glass"></i></span>
        <span class="ff-tile ff-tile--s" style="--y: 236px; --x: 20px; --c: #34d399; --d: -5s"><i class="fas fa-wrench"></i></span>

        <span class="ff-tile ff-tile--e" style="--y: 84px; --x: 20px; --c: #a78bfa; --d: -1.5s"><i class="fas fa-code-commit"></i></span>
        <span class="ff-tile ff-tile--e" style="--y: 170px; --x: -20px; --c: #22d3ee; --d: -4s"><i class="fas fa-flask"></i></span>
        <span class="ff-tile ff-tile--e" style="--y: 256px; --x: 10px; --c: #f472b6; --d: -6.5s"><i class="fas fa-shield-halved"></i></span>
    </div>

    <div class="ff-container">

        <header class="ff-head">
            <p class="ff-eyebrow"><i class="fas fa-screwdriver-wrench"></i> {{ $ff('badge') }}</p>
            <h2 class="ff-title" id="ff-title">
                <span class="ff-t1">{{ $ff('title_1') }}</span>
                <span class="ff-grad">{{ $ff('title_2') }}</span>
            </h2>
            <p class="ff-sub">{{ $ff('lead') }}</p>
        </header>

        <div class="ff-slider" role="region" aria-roledescription="carousel" aria-label="{{ $ff('carousel_label') }}">

            <div class="ff-track" aria-live="off">
                @foreach ($items as $i => $item)
                    @php
                        $k = $item['key'];
                        $href = $item['hash'] ? $repo . '/commit/' . $item['hash'] : $repo . '/commits/master';
                    @endphp
                    <article class="ff-slide" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ $total }}">
                        <div class="ff-slide__top">
                            <span class="ff-tag"><i class="fas {{ $item['icon'] }}"></i> {{ $ff($k . '_tag') }}</span>
                            <span class="ff-hash"><i class="fas fa-code-commit"></i> {{ $item['hash'] ?? $ff('history_chip') }}</span>
                        </div>

                        <h3 class="ff-slide__title">{{ $ff($k . '_title') }}</h3>

                        <div class="ff-rows">
                            <div class="ff-row ff-row--found">
                                <h4>{{ $ff('found') }}</h4>
                                <p>{{ $ff($k . '_found') }}</p>
                            </div>
                            <div class="ff-row ff-row--cause">
                                <h4>{{ $ff('cause') }}</h4>
                                <p>{{ $ff($k . '_cause') }}</p>
                            </div>
                            <div class="ff-row ff-row--fixed">
                                <h4>{{ $ff('fixed') }}</h4>
                                <p>{{ $ff($k . '_fixed') }}</p>
                            </div>
                        </div>

                        <a class="ff-link" href="{{ $href }}" target="_blank" rel="noopener noreferrer">
                            {{ $ff($item['hash'] ? 'cta_commit' : 'cta_history') }} <i class="fas fa-arrow-up-right-from-square ff-ext"></i>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="ff-progress" aria-hidden="true"><span class="ff-bar"></span></div>

            <div class="ff-controls">
                <span class="ff-count" data-ff-count aria-hidden="true">01 / {{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</span>

                <button class="ff-arrow" type="button" data-ff-prev aria-label="{{ $ff('prev') }}"><i class="fas fa-chevron-left"></i></button>

                <div class="ff-dots" role="group" aria-label="{{ $ff('carousel_label') }}">
                    @foreach ($items as $i => $item)
                        <button class="ff-dot" type="button" aria-label="{{ $ff('go_to', ['n' => $i + 1]) }}"></button>
                    @endforeach
                </div>

                <button class="ff-arrow" type="button" data-ff-next aria-label="{{ $ff('next') }}"><i class="fas fa-chevron-right"></i></button>

                <button class="ff-play" type="button" data-ff-toggle aria-pressed="false" aria-label="{{ $ff('pause') }}">
                    <i class="fas fa-pause ff-ic-pause"></i><i class="fas fa-play ff-ic-play"></i>
                </button>
            </div>

        </div>
    </div>
</section>