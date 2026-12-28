@php($dir = app()->getLocale() === 'ar' ? 'rtl' : 'ltr')

<section class="cert-hero" id="certificates-hero" dir="{{ $dir }}">

    {{-- Decorative background --}}
    <div class="cert-hero__background" aria-hidden="true">
        <div class="cert-hero__mouse-glow"></div>

        @for ($i = 1; $i <= 24; $i++)
            <span class="cert-hero__star"></span>
        @endfor

        @for ($i = 1; $i <= 10; $i++)
            <span class="cert-hero__particle"></span>
        @endfor
    </div>

    <div class="container">
        <div class="cert-hero__wrapper">

            {{-- Text column --}}
            <div class="cert-hero__content">

                <div class="cert-hero__badge cert-reveal">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ __('certificates.hero.badge_text') }}</span>
                </div>

                <h1 class="cert-hero__title cert-reveal">
                    <span>{{ __('certificates.hero.title_1') }}</span>
                    <span>{{ __('certificates.hero.headline_2') }}</span>
                    <span class="cert-hero__title-highlight">{{ __('certificates.hero.headline_3') }}</span>
                </h1>

                <p class="cert-hero__subtitle cert-reveal">{{ __('certificates.hero.lead') }}</p>

                <div class="cert-hero__buttons cert-reveal">
                    <a href="#verification-demo" class="cert-hero__button cert-hero__button--primary">
                        <i class="fa-solid fa-qrcode"></i>
                        <span>{{ __('certificates.hero.secondary_btn') }}</span>
                    </a>
                    <a href="#certificate-journey" class="cert-hero__button cert-hero__button--secondary">
                        <span>{{ __('certificates.hero.how_btn') }}</span>
                        <i class="fa-solid fa-arrow-right cert-hero__arrow"></i>
                    </a>
                </div>

                <ul class="cert-hero__facts cert-reveal">
                    @foreach ([1, 2, 3] as $n)
                        <li class="cert-hero__fact">
                            <strong><bdi>{{ __("certificates.hero.fact_{$n}_value") }}</bdi></strong>
                            <span>{{ __("certificates.hero.fact_{$n}_label") }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Visual column: floating cards have their own lane --}}
            <div class="cert-hero__visual cert-reveal">

                <ul class="cert-hero__floats">
                    @foreach (['fa-circle-check', 'fa-fingerprint', 'fa-id-card'] as $icon)
                        <li class="cert-hero__float">
                            <i class="fa-solid {{ $icon }}"></i>
                            <strong><bdi>{{ __('certificates.hero.float_' . $loop->iteration . '_title') }}</bdi></strong>
                            <small>{{ __('certificates.hero.float_' . $loop->iteration . '_text') }}</small>
                        </li>
                    @endforeach
                </ul>

                <article class="cert-hero__certificate">

                    <div class="cert-hero__ribbon">{{ __('certificates.hero.sample') }}</div>

                    <header class="cert-hero__header">
                        <span class="cert-hero__logo"><i class="fa-solid fa-graduation-cap"></i></span>
                        <div>
                        <h2 class="cert-word">
                         <bdi dir="ltr"><span class="cert-word__c">{{ mb_substr(__('certificates.hero.brand'), 0, 1) }}</span><span class="cert-word__rest">{{ mb_substr(__('certificates.hero.brand'), 1) }}</span></bdi>
                        </h2>
                            <p>{{ __('certificates.hero.sample_text') }}</p>
                        </div>

                        {{-- Gold seal with ribbon tails --}}
                        <span class="cert-seal" aria-hidden="true">
                            <span class="cert-seal__tail cert-seal__tail--a"></span>
                            <span class="cert-seal__tail cert-seal__tail--b"></span>
                            <span class="cert-seal__medal"><i class="fa-solid fa-award"></i></span>
                        </span>
                    </header>

                    <div class="cert-hero__body">
                        <div class="cert-hero__rating" aria-hidden="true">★ ★ ★</div>
                        <p class="cert-hero__overline">{{ __('certificates.hero.presented') }}</p>
                        <h3>{{ __('certificates.hero.student_full_name') }}</h3>
                        <p>{{ __('certificates.hero.completed') }}</p>
                        <h4>{{ __('certificates.hero.course_name') }}</h4>
                    </div>

                    <dl class="cert-hero__details">
                        @foreach ([
                            'instructor' => 'instructor_name',
                            'duration' => 'duration_value',
                            'issue_date' => 'issue_date_value',
                            'certificate_id' => 'certificate_number',
                        ] as $label => $value)
                            <div>
                                <dt>{{ __('certificates.hero.' . $label) }}</dt>
                                <dd><bdi>{{ __('certificates.hero.' . $value) }}</bdi></dd>
                            </div>
                        @endforeach
                    </dl>

                    <footer class="cert-hero__footer">
                        <div>
                            <span class="cert-hero__signature">{{ __('certificates.hero.instructor_name') }}</span>
                            <small>{{ __('certificates.hero.signature') }}</small>
                        </div>
                        <span class="cert-hero__qr" aria-hidden="true"><i class="fa-solid fa-qrcode"></i></span>
                    </footer>
                </article>
            </div>
        </div>
    </div>
</section>