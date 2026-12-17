{{--
    Certificate trust section.

    Every card describes something the project really does today.
    Planned work is shown separately, in the roadmap block.
    The panel on the side is a labelled sample, not a real certificate.
--}}

@php
    // key in lang/<locale>/trust.php => Font Awesome icon
    $features = [
        'unique_id'   => 'fa-fingerprint',
        'lookup'      => 'fa-database',
        'status'      => 'fa-circle-check',
        'fingerprint' => 'fa-hashtag',
        'readonly'    => 'fa-eye',
        'tested'      => 'fa-clipboard-check',
    ];

    // Where the verification form lives on the certificates page.
    $verifyUrl = '#verification-demo';
@endphp

<section class="cert-trust" id="certificate-trust" aria-labelledby="cert-trust-title">

    <div class="container cert-trust__container">

        <header class="cert-trust__header">

            <span class="cert-trust__badge">
                <span class="cert-trust__badge-dot" aria-hidden="true"></span>
                {{ __('trust.badge') }}
            </span>

            <h2 class="cert-trust__title" id="cert-trust-title">
                {{ __('trust.title') }}
            </h2>

            <p class="cert-trust__subtitle">
                {{ __('trust.subtitle') }}
            </p>

        </header>

        <div class="cert-trust__content">

            <ul class="cert-trust__features" role="list">

                @foreach ($features as $key => $icon)
                    <li class="cert-trust__card">

                        <div class="cert-trust__card-head">

                            <span class="cert-trust__card-icon" aria-hidden="true">
                                <i class="fa-solid {{ $icon }}"></i>
                            </span>

                            <span class="cert-trust__tag cert-trust__tag--done">
                                <i class="fa-solid fa-check" aria-hidden="true"></i>
                                {{ __('trust.status.implemented') }}
                            </span>

                        </div>

                        <h3 class="cert-trust__card-title">
                            {{ __("trust.features.$key.title") }}
                        </h3>

                        <p class="cert-trust__card-text">
                            {{ __("trust.features.$key.description") }}
                        </p>

                    </li>
                @endforeach

            </ul>

            <div class="cert-trust__side">

                <aside class="cert-trust__panel" aria-labelledby="cert-trust-panel-title">

                    <header class="cert-trust__panel-header">

                        <span class="cert-trust__sample-label">
                            {{ __('trust.panel.label') }}
                        </span>

                        <h3 class="cert-trust__panel-title" id="cert-trust-panel-title">
                            {{ __('trust.panel.title') }}
                        </h3>

                        <p class="cert-trust__panel-text">
                            {{ __('trust.panel.description') }}
                        </p>

                    </header>

                    <dl class="cert-trust__rows">

                        <div class="cert-trust__row">
                            <dt>{{ __('trust.panel.certificate_id') }}</dt>
                            <dd dir="ltr">CERT-2026-AX91</dd>
                        </div>

                        <div class="cert-trust__row">
                            <dt>{{ __('trust.panel.issue_date') }}</dt>
                            <dd>{{ __('trust.panel.sample_date') }}</dd>
                        </div>

                        <div class="cert-trust__row">
                            <dt>{{ __('trust.panel.status') }}</dt>
                            <dd>
                                <span class="cert-trust__valid">
                                    <span class="cert-trust__valid-dot" aria-hidden="true"></span>
                                    {{ __('trust.panel.status_value') }}
                                </span>
                            </dd>
                        </div>

                        <div class="cert-trust__row cert-trust__row--stack">
                            <dt>{{ __('trust.panel.fingerprint') }}</dt>
                            <dd class="cert-trust__hash" dir="ltr">9f86d081…b0f00a08</dd>
                        </div>

                    </dl>

                    <div class="cert-trust__panel-footer">

                        <a class="cert-trust__verify-btn" href="{{ $verifyUrl }}">
                            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                            <span>{{ __('trust.panel.verify') }}</span>
                        </a>

                    </div>

                </aside>

                <div class="cert-trust__roadmap">

                    <div class="cert-trust__roadmap-head">

                        <h3 class="cert-trust__roadmap-title">
                            {{ __('trust.roadmap.title') }}
                        </h3>

                        <span class="cert-trust__tag cert-trust__tag--planned">
                            {{ __('trust.status.planned') }}
                        </span>

                    </div>

                    <ul class="cert-trust__roadmap-list">
                        @foreach (__('trust.roadmap.items') as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>

                </div>

            </div>

        </div>

    </div>

</section>