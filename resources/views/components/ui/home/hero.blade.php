{{--
    Certified home hero
    Files: this blade · public/css/home-hero.css · public/js/home-hero.js
           resources/lang/en|ar/home-hero.php
    Every class starts with "hh-" so nothing else on the page is affected.
    The card on the right is an illustration with sample data (it says so on screen).
--}}
<section class="hh" id="home-hero" aria-labelledby="hh-title" data-hh>

    <div class="hh-bg" aria-hidden="true">
        <span class="hh-orb hh-orb--a"></span>
        <span class="hh-orb hh-orb--b"></span>
        <span class="hh-grid"></span>
    </div>

    <div class="hh-container">

        {{-- Copy --}}
        <div class="hh-copy">

            <p class="hh-eyebrow hh-rise" style="--d: 0ms;">
                <span class="hh-eyebrow__dot" aria-hidden="true"></span>
                {{ __('home-hero.eyebrow') }}
            </p>

            <h1 class="hh-title hh-rise" id="hh-title" style="--d: 80ms;">
                {{ __('home-hero.title_1') }}
                <span class="hh-grad">{{ __('home-hero.title_2') }}</span>
            </h1>

            <p class="hh-lead hh-rise" style="--d: 160ms;">{{ __('home-hero.lead') }}</p>

            <div class="hh-cta hh-rise" style="--d: 240ms;">
                <a href="{{ route('courses.route') }}" class="hh-btn hh-btn--primary">
                    <span>{{ __('home-hero.cta_courses') }}</span>
                    <i class="fa-solid fa-arrow-right hh-flip" aria-hidden="true"></i>
                </a>
                <a href="{{ route('certificates') }}#verification-demo" class="hh-btn hh-btn--ghost">
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                    <span>{{ __('home-hero.cta_verify') }}</span>
                </a>
            </div>

            <ul class="hh-proof hh-rise" style="--d: 320ms;">
                <li><i class="fa-solid fa-fingerprint" aria-hidden="true"></i>{{ __('home-hero.proof_id') }}</li>
                <li><i class="fa-solid fa-lock" aria-hidden="true"></i>{{ __('home-hero.proof_fingerprint') }}</li>
                <li><i class="fa-solid fa-language" aria-hidden="true"></i>{{ __('home-hero.proof_bilingual') }}</li>
            </ul>

        </div>

        {{-- Visual: the verification feature, drawn in HTML/CSS (no image to download) --}}
        <div class="hh-visual hh-rise" style="--d: 200ms;" data-hh-visual>
            <div class="hh-stage">

                <span class="hh-chip hh-chip--a" aria-hidden="true">
                    <i class="fa-solid fa-globe"></i>{{ __('home-hero.chip_public') }}
                </span>

                <figure class="hh-card" data-hh-card role="img" aria-label="{{ __('home-hero.card_aria') }}">
                    <div class="hh-demo" data-hh-demo aria-hidden="true">

                        <div class="hh-card__bar">
                            <span class="hh-card__dots"><i></i><i></i><i></i></span>
                            <span class="hh-card__title">{{ __('home-hero.card_title') }}</span>
                            <span class="hh-card__badge">{{ __('home-hero.card_badge') }}</span>
                        </div>

                        <div class="hh-card__body">
                            <span class="hh-label">{{ __('home-hero.card_id_label') }}</span>

                            <div class="hh-field">
                                <span class="hh-field__text" dir="ltr">
                                    <span data-hh-type data-text="CERT-2026-AX91">CERT-2026-AX91</span><span class="hh-caret"></span>
                                </span>
                                <span class="hh-field__btn">{{ __('home-hero.card_verify_btn') }}</span>
                            </div>

                            <div class="hh-result">
                                <div class="hh-status">
                                    <span class="hh-status__icon"><i class="fa-solid fa-check"></i></span>
                                    <strong>{{ __('home-hero.card_status') }}</strong>
                                </div>

                                <dl class="hh-rows">
                                    <div>
                                        <dt>{{ __('home-hero.card_student') }}</dt>
                                        <dd>{{ __('home-hero.card_student_value') }}</dd>
                                    </div>
                                    <div>
                                        <dt>{{ __('home-hero.card_course') }}</dt>
                                        <dd>{{ __('home-hero.card_course_value') }}</dd>
                                    </div>
                                    <div>
                                        <dt>{{ __('home-hero.card_fingerprint') }}</dt>
                                        <dd>{{ __('home-hero.card_fingerprint_value') }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        <p class="hh-card__note">{{ __('home-hero.card_note') }}</p>
                    </div>
                </figure>

                <span class="hh-chip hh-chip--b" aria-hidden="true">
                    <i class="fa-solid fa-language"></i>{{ __('home-hero.chip_lang') }}
                </span>

            </div>
        </div>

    </div>
</section>