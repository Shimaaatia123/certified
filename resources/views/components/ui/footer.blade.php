@php
    $devEmail = 'shaimaa.attia.dev26@gmail.com';
@endphp

<footer class="footer">

    {{-- Decorative layer (CSS only, hidden from screen readers) --}}
    <div class="footer-fx" aria-hidden="true">
        <span class="footer-fx__stars"></span>
        <span class="footer-fx__stars footer-fx__stars--far"></span>
        <span class="footer-fx__ring footer-fx__ring--a"></span>
        <span class="footer-fx__ring footer-fx__ring--b"></span>
        <span class="footer-fx__aurora"></span>
    </div>
    <div class="footer-scan" aria-hidden="true"><span></span></div>

    <div class="container footer-inner">

        {{-- Verify strip: the one job this platform does --}}
        <div class="footer-verify">
            <div>
                <h2 class="footer-verify__title">{{ __('footer.verify_title') }}</h2>
                <p class="footer-verify__text">{{ __('footer.verify_text') }}</p>
            </div>
            <a class="footer-btn footer-btn--light" href="{{ route('certificates') }}#verification-demo">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                <span>{{ __('footer.verify_button') }}</span>
            </a>
        </div>

        <div class="footer-main">

            {{-- Brand + page links --}}
            <div class="footer-brand">
                <div>
                    <a href="{{ route('home') }}" class="footer-logo" aria-label="Certified">
                        <img src="{{ asset('images/logo/logo.webp') }}" alt="" width="46" height="46" loading="lazy" decoding="async">
                        <span class="footer-logo-text" dir="ltr"><strong class="footer-logo-c">C</strong>ertified</span>
                    </a>
                    <p class="footer-about">{{ __('footer.description') }}</p>
                </div>

                <ol class="footer-flow" aria-label="{{ __('footer.flow_label') }}">
                    <li><i class="fa-solid fa-award" aria-hidden="true"></i><span>{{ __('footer.flow_issue') }}</span></li>
                    <li><i class="fa-solid fa-share-nodes" aria-hidden="true"></i><span>{{ __('footer.flow_share') }}</span></li>
                    <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>{{ __('footer.flow_verify') }}</span></li>
                </ol>

                <nav class="footer-nav" aria-label="{{ __('footer.quick_links') }}">
                    <a href="{{ route('home') }}">{{ __('footer.home') }}</a>
                    <a href="{{ route('courses.route') }}">{{ __('footer.courses') }}</a>
                    <a href="{{ route('certificates') }}">{{ __('footer.certificates') }}</a>
                    <a href="{{ route('about') }}">{{ __('footer.about') }}</a>
                    <a href="{{ route('contact') }}">{{ __('footer.contact') }}</a>
                </nav>

                <p class="footer-place">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <span>{{ __('footer.location') }}</span>
                </p>
            </div>

            {{-- Developer card: a "verified credential" with a rotating border --}}
            <section class="footer-dev" aria-labelledby="footer-dev-name">
                <div class="footer-dev__inner">

                    <div class="footer-dev__head">
                        <span class="footer-seal" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                        <div>
                            <p class="footer-dev__label">{{ __('footer.built_by') }}</p>
                            <h2 id="footer-dev-name" class="footer-dev__name">{{ __('footer.developer_name') }}</h2>
                        </div>
                    </div>

                    <p class="footer-dev__role">{{ __('footer.developer_role') }}</p>

                    <ul class="footer-stack" aria-label="{{ __('footer.stack_label') }}">
                        <li><i class="fa-brands fa-php" aria-hidden="true"></i> PHP</li>
                        <li><i class="fa-brands fa-laravel" aria-hidden="true"></i> Laravel</li>
                        <li><i class="fa-brands fa-react" aria-hidden="true"></i> React</li>
                        <li><i class="fa-solid fa-database" aria-hidden="true"></i> MySQL</li>
                    </ul>

                    <a class="footer-btn footer-btn--solid" href="{{ route('contact') }}#contact-panel">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                        <span>{{ __('footer.send_message') }}</span>
                    </a>

                    <div class="footer-email">
                        <a class="footer-email__link" href="mailto:{{ $devEmail }}">
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            <span dir="ltr">{{ $devEmail }}</span>
                        </a>
                        <button type="button" class="footer-copy" hidden
                                data-copy-email="{{ $devEmail }}"
                                data-copied="{{ __('footer.copied') }}">
                            <i class="fa-regular fa-copy" aria-hidden="true"></i>
                            <span class="visually-hidden">{{ __('footer.copy_email') }}</span>
                        </button>
                    </div>
                    <p class="visually-hidden" role="status" data-copy-status></p>

                    <div class="footer-tiles">
                        <a class="footer-tile" href="https://github.com/Shimaaatia123" target="_blank" rel="noopener noreferrer">
                            <span class="footer-tile__icon" aria-hidden="true"><i class="fa-brands fa-github"></i></span>
                            <span class="footer-tile__text">
                                <strong>GitHub</strong>
                                <small dir="ltr">@Shimaaatia123</small>
                            </span>
                            <i class="fa-solid fa-arrow-up-right-from-square footer-tile__go" aria-hidden="true"></i>
                            <span class="visually-hidden">{{ __('footer.new_tab') }}</span>
                        </a>

                        <a class="footer-tile footer-tile--repo" href="https://github.com/Shimaaatia123/certified" target="_blank" rel="noopener noreferrer">
                            <span class="footer-tile__icon" aria-hidden="true"><i class="fa-solid fa-code-branch"></i></span>
                            <span class="footer-tile__text">
                                <strong>{{ __('footer.source_code') }}</strong>
                                <small dir="ltr">Shimaaatia123/certified</small>
                            </span>
                            <i class="fa-solid fa-arrow-up-right-from-square footer-tile__go" aria-hidden="true"></i>
                            <span class="visually-hidden">{{ __('footer.new_tab') }}</span>
                        </a>
                    </div>

                </div>
            </section>
        </div>

        <p class="footer-bottom">© {{ date('Y') }} Certified. {{ __('footer.copyright') }}</p>
    </div>
</footer>
