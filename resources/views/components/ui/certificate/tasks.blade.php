{{-- What is actually built in Certified --}}
@php
    $cards = [
        'api'         => ['blue',   'fa-plug'],
        'status'      => ['green',  'fa-shield-halved'],
        'fingerprint' => ['purple', 'fa-fingerprint'],
        'admin'       => ['orange', 'fa-user-lock'],
        'languages'   => ['cyan',   'fa-language'],
        'tests'       => ['gold',   'fa-circle-check'],
    ];
@endphp

<section class="cert-tasks" id="certificate-tasks" aria-labelledby="cert-tasks-title">

    <div class="cert-tasks__lines" aria-hidden="true">
        <svg class="cert-tasks__line cert-tasks__line--top" viewBox="0 0 1440 80" preserveAspectRatio="none" focusable="false">
            <path class="cert-tasks__track" d="M0 18 Q720 92 1440 18" pathLength="100"/>
            <path class="cert-tasks__light cert-tasks__light--soft" d="M0 18 Q720 92 1440 18" pathLength="100"/>
            <path class="cert-tasks__light" d="M0 18 Q720 92 1440 18" pathLength="100"/>
        </svg>
        <svg class="cert-tasks__line cert-tasks__line--bottom" viewBox="0 0 1440 80" preserveAspectRatio="none" focusable="false">
            <path class="cert-tasks__track" d="M0 62 Q720 -12 1440 62" pathLength="100"/>
            <path class="cert-tasks__light cert-tasks__light--soft" d="M0 62 Q720 -12 1440 62" pathLength="100"/>
            <path class="cert-tasks__light" d="M0 62 Q720 -12 1440 62" pathLength="100"/>
        </svg>
    </div>

    <div class="cert-tasks__container">
        <header class="cert-tasks__header">
            <h2 class="cert-tasks__title" id="cert-tasks-title">
                <span>{{ __('certificates.tasks.title_before') }}</span>
                <span class="cert-tasks__accent">{{ __('certificates.tasks.title_accent') }}</span>
            </h2>
            <p>{{ __('certificates.tasks.description') }}</p>
        </header>

        <ul class="cert-tasks__grid">
            @foreach ($cards as $key => [$color, $icon])
                <li class="cert-tasks__card cert-tasks__card--{{ $color }}">
                    <span class="cert-tasks__icon" aria-hidden="true"><i class="fa-solid {{ $icon }}"></i></span>
                    <h3>{{ __("certificates.tasks.cards.$key.title") }}</h3>
                    <p>{{ __("certificates.tasks.cards.$key.description") }}</p>
                </li>
            @endforeach
        </ul>

        <div class="cert-tasks__cta">
            <div>
                <h3>{{ __('certificates.tasks.cta.title') }}</h3>
                <p>{{ __('certificates.tasks.cta.description') }}</p>
            </div>
            <a href="#verification-demo">{{ __('certificates.tasks.cta.button') }}</a>
        </div>
    </div>
</section>