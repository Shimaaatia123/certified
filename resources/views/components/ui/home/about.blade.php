{{-- CERTIFIED HOME · ABOUT (prefix "ab-"). Text: lang/*/about-home.php. Decoration only: no data from the database. --}}
@php($ab = fn (string $k) => __('about-home.' . $k))
@php($locale = app()->getLocale())

<section class="ab" id="about" aria-labelledby="ab-title">
    <div class="ab-bg" aria-hidden="true">
        <span class="ab-orb ab-orb--a"></span>
        <span class="ab-orb ab-orb--b"></span>
        <span class="ab-grid-bg"></span>

        <span class="ab-tile ab-tile--s" style="--y: 64px; --x: 10px; --c: #34d399; --d: 0s"><i class="fas fa-flask"></i></span>
        <span class="ab-tile ab-tile--s" style="--y: 150px; --x: -30px; --c: #fb923c; --d: -2.5s"><i class="fas fa-code-branch"></i></span>
        <span class="ab-tile ab-tile--s" style="--y: 236px; --x: 20px; --c: #38bdf8; --d: -5s"><i class="fab fa-docker"></i></span>

        <span class="ab-tile ab-tile--e" style="--y: 84px; --x: 20px; --c: #7dd3fc; --d: -1.5s"><i class="fas fa-shield-halved"></i></span>
        <span class="ab-tile ab-tile--e" style="--y: 170px; --x: -20px; --c: #fcd34d; --d: -4s"><i class="fas fa-route"></i></span>
        <span class="ab-tile ab-tile--e" style="--y: 256px; --x: 10px; --c: #a78bfa; --d: -6.5s"><i class="fas fa-server"></i></span>
    </div>
    <div class="ab-container">

        <header class="ab-head" data-ab-reveal>
            <p class="ab-eyebrow"><i class="fas fa-circle-info"></i> {{ $ab('badge') }}</p>
            <h2 class="ab-title" id="ab-title">
                <span class="ab-t1">{{ $ab('title_1') }}</span>
                <span class="ab-grad">{{ $ab('title_2') }}</span>
            </h2>
            <p class="ab-sub">{{ $ab('lead') }}</p>
        </header>

        <ol class="ab-story">
            @foreach ([1 => 'fa-circle-question', 2 => 'fa-bullseye', 3 => 'fa-layer-group'] as $n => $icon)
                <li class="ab-step" data-ab-reveal style="--i: {{ $n - 1 }}">
                    <span class="ab-step__icon"><i class="fas {{ $icon }}"></i></span>
                    <h3 class="ab-step__title">{{ $ab("story_{$n}_title") }}</h3>
                    <p class="ab-step__text">{{ $ab("story_{$n}_text") }}</p>
                </li>
            @endforeach
        </ol>

        <div class="ab-panel" data-ab-reveal>
            <div class="ab-col ab-col--done">
                <h3 class="ab-col__title"><i class="fas fa-circle-check"></i> {{ $ab('done_title') }}</h3>
                <ul class="ab-list">
                    @foreach (range(1, 6) as $n)
                        <li><i class="fas fa-check"></i><span>{{ $ab("done_{$n}") }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="ab-col ab-col--next">
                <h3 class="ab-col__title"><i class="fas fa-route"></i> {{ $ab('next_title') }}</h3>
                <ul class="ab-list">
                    @foreach (range(1, 2) as $n)
                        <li><i class="far fa-clock"></i><span>{{ $ab("next_{$n}") }}</span></li>
                    @endforeach
                </ul>
                <p class="ab-note">{{ $ab('note') }}</p>
            </div>
        </div>

        <div class="ab-foot" data-ab-reveal>
            <a class="ab-btn ab-btn--primary" href="{{ url('/' . $locale . '/certificates#verification-demo') }}">
                <i class="fas fa-shield-halved"></i> {{ $ab('cta_verify') }}
                <i class="fas fa-arrow-right ab-flip"></i>
            </a>
            <a class="ab-btn" href="{{ url('/' . $locale . '/courses') }}">
                <i class="fas fa-graduation-cap"></i> {{ $ab('cta_courses') }}
            </a>
            <a class="ab-btn" href="https://github.com/Shimaaatia123/certified" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-github"></i> {{ $ab('cta_source') }}
            </a>
        </div>

    </div>
</section>