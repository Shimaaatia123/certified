{{--
    Certificate verification journey.

    Six real steps, from issuing a certificate to the result on screen.
    Behaviour lives in public/js/certificate/journey.js:
    scroll reveal, a "play the journey" walkthrough, and a soft cursor glow.
    Without JavaScript the section is fully readable; the play button stays hidden.
--}}

@php
    // step number => Font Awesome icon (texts live in lang/<locale>/journey.php)
    $steps = [
        1 => 'fa-file-circle-check',
        2 => 'fa-fingerprint',
        3 => 'fa-share-nodes',
        4 => 'fa-keyboard',
        5 => 'fa-database',
        6 => 'fa-circle-check',
    ];

    $total = count($steps);
@endphp

<section class="cert-journey" id="certificate-journey" aria-labelledby="cert-journey-title" data-journey>

    <div class="cert-journey__divider" aria-hidden="true"></div>

    <div class="cert-journey__background" aria-hidden="true">

        <div class="cert-journey__glow" data-journey-glow></div>

        <div class="cert-journey__stars">
            @for ($i = 0; $i < 14; $i++)
                <span class="cert-journey__star"></span>
            @endfor
        </div>

    </div>

    <div class="container cert-journey__container">

        <header class="cert-journey__header">

            <span class="cert-journey__badge">
                <i class="fa-solid fa-route" aria-hidden="true"></i>
                {{ __('journey.badge') }}
            </span>

            <h2 class="cert-journey__title" id="cert-journey-title">
                {{ __('journey.title') }}
            </h2>

            <p class="cert-journey__description">
                {{ __('journey.description') }}
            </p>

        </header>

        <ol class="cert-journey__steps" role="list">

            @foreach ($steps as $number => $icon)
                <li
                    class="cert-journey__card {{ $number === $total ? 'cert-journey__card--result' : '' }}"
                    style="--i: {{ $number }}"
                    data-journey-step
                    data-announce="{{ __('journey.announce', ['n' => $number, 'total' => $total, 'title' => __("journey.steps.$number.title")]) }}"
                >

                    <div class="cert-journey__card-top">

                        <span class="cert-journey__number" aria-hidden="true">
                            {{ sprintf('%02d', $number) }}
                        </span>

                        <span class="cert-journey__icon" aria-hidden="true">
                            <i class="fa-solid {{ $icon }}"></i>
                        </span>

                    </div>

                    <h3 class="cert-journey__card-title">
                        {{ __("journey.steps.$number.title") }}
                    </h3>

                    <p class="cert-journey__card-text">
                        {{ __("journey.steps.$number.description") }}
                    </p>

                    @if ($number === $total)
                        <p class="cert-journey__chip">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            {{ __('journey.result_chip') }}
                        </p>
                    @endif

                </li>
            @endforeach

        </ol>

        <div class="cert-journey__controls">

            <button type="button" class="cert-journey__play" data-journey-play hidden>
                <i class="fa-solid fa-play" aria-hidden="true" data-journey-play-icon></i>
                <span
                    data-journey-play-label
                    data-play="{{ __('journey.play') }}"
                    data-replay="{{ __('journey.replay') }}"
                >{{ __('journey.play') }}</span>
            </button>

            <p class="cert-journey__sr" role="status" aria-live="polite" data-journey-status></p>

        </div>

    </div>

</section>