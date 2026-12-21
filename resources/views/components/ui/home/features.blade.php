{{-- CERTIFIED HOME · FEATURES (prefix "ft-"). Text: lang/*/features-home.php. No data from the database. --}}
@php
    $ft = fn (string $k) => __('features-home.' . $k);
    $locale = app()->getLocale();
    $cards = [
        ['n' => '01', 'icon' => 'fa-graduation-cap', 'key' => 'courses', 'href' => url('/' . $locale . '/courses'), 'a' => '#2563eb', 'b' => '#06b6d4'],
        ['n' => '02', 'icon' => 'fa-certificate', 'key' => 'certs', 'href' => url('/' . $locale . '/certificates'), 'a' => '#8b5cf6', 'b' => '#6366f1'],
        ['n' => '03', 'icon' => 'fa-magnifying-glass', 'key' => 'verify', 'href' => url('/' . $locale . '/certificates#verification-demo'), 'a' => '#10b981', 'b' => '#06b6d4'],
    ];
@endphp

<section class="ft" id="features" aria-labelledby="ft-title">
    <div class="ft-bg" aria-hidden="true">
        <span class="ft-orb ft-orb--a"></span>
        <span class="ft-orb ft-orb--b"></span>
        <span class="ft-grid-bg"></span>

        <span class="ft-tile ft-tile--s" style="--y: 64px; --x: 10px; --c: #7dd3fc; --d: 0s"><i class="fas fa-graduation-cap"></i></span>
        <span class="ft-tile ft-tile--s" style="--y: 150px; --x: -30px; --c: #fcd34d; --d: -2.5s"><i class="fas fa-folder-open"></i></span>
        <span class="ft-tile ft-tile--s" style="--y: 236px; --x: 20px; --c: #34d399; --d: -5s"><i class="fas fa-image"></i></span>

        <span class="ft-tile ft-tile--e" style="--y: 84px; --x: 20px; --c: #a78bfa; --d: -1.5s"><i class="fas fa-certificate"></i></span>
        <span class="ft-tile ft-tile--e" style="--y: 170px; --x: -20px; --c: #f472b6; --d: -4s"><i class="fas fa-fingerprint"></i></span>
        <span class="ft-tile ft-tile--e" style="--y: 256px; --x: 10px; --c: #22d3ee; --d: -6.5s"><i class="fas fa-magnifying-glass"></i></span>
    </div>

    <div class="ft-container">

        <header class="ft-head" data-ft-reveal>
            <p class="ft-eyebrow"><i class="fas fa-cubes"></i> {{ $ft('badge') }}</p>
            <h2 class="ft-title" id="ft-title">
                <span class="ft-t1">{{ $ft('title_1') }}</span>
                <span class="ft-grad">{{ $ft('title_2') }}</span>
            </h2>
            <p class="ft-sub">{{ $ft('lead') }}</p>
        </header>

        <div class="ft-grid">
            @foreach ($cards as $c)
                <article class="ft-card" data-ft-reveal style="--i: {{ $loop->index }}; --a: {{ $c['a'] }}; --b: {{ $c['b'] }}">
                    <span class="ft-card__num" aria-hidden="true">{{ $c['n'] }}</span>
                    <span class="ft-card__icon"><i class="fas {{ $c['icon'] }}"></i></span>
                    <h3 class="ft-card__title">{{ $ft($c['key'] . '_title') }}</h3>
                    <p class="ft-card__text">{{ $ft($c['key'] . '_text') }}</p>
                    <ul class="ft-card__points">
                        @foreach (range(1, 3) as $p)
                            <li><i class="fas fa-check"></i><span>{{ $ft($c['key'] . '_p' . $p) }}</span></li>
                        @endforeach
                    </ul>
                    <a class="ft-card__link" href="{{ $c['href'] }}">
                        {{ $ft($c['key'] . '_cta') }} <i class="fas fa-arrow-right ft-flip"></i>
                    </a>
                </article>
            @endforeach
        </div>

    </div>
</section>