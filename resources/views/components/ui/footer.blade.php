<footer class="footer">

    {{-- ================= Top Divider ================= --}}
    <div class="footer-top-divider" aria-hidden="true">
        <span></span>
    </div>

    {{-- ================= Background Effects ================= --}}
    <div class="footer-stars" aria-hidden="true"></div>

    <div class="footer-aurora" aria-hidden="true"></div>

    <div class="footer-glow-line" aria-hidden="true"></div>


    <div class="container">

        {{-- ================= Footer Content ================= --}}
        <div class="footer-content">


            {{-- =====================================================
                                BRAND
            ====================================================== --}}
            <div class="footer-brand reveal-up">

                <a href="{{ route('home') }}" class="footer-logo" aria-label="Certified Home">

                <img src="{{ asset('images/logo/logo.webp') }}" alt="Certified Logo" width="46" height="46" loading="lazy" decoding="async">
                    <span class="footer-logo-text">
                        <strong class="footer-logo-c">C</strong>ertified
                    </span>

                </a>


                <p class="footer-description">
                    {{ __('footer.description') }}
                </p>

                {{-- =====================================================
                    SOCIAL LINKS
                  TODO: Add real Certified social media links
                    before publishing the project / portfolio.
                ====================================================== --}}

            {{-- 
               <div class="footer-social">

                 <a
                  href="https://facebook.com/YOUR_CERTIFIED_PAGE"
                  target="_blank"
                  rel="noopener noreferrer"
                  aria-label="Facebook"
                  >
                 <i class="fab fa-facebook-f"></i>
                </a>

                <a
                 href="https://x.com/YOUR_CERTIFIED_ACCOUNT"
                 target="_blank"
                 rel="noopener noreferrer"
                 aria-label="X / Twitter"
                >
                 <i class="fab fa-x-twitter"></i>
                </a>

                <a
                 href="https://linkedin.com/company/YOUR_CERTIFIED_PAGE"
                 target="_blank"
                 rel="noopener noreferrer"
                 aria-label="LinkedIn"
                >
                 <i class="fab fa-linkedin-in"></i>
                </a>

                <a
                 href="https://instagram.com/YOUR_CERTIFIED_ACCOUNT"
                 target="_blank"
                 rel="noopener noreferrer"
                 aria-label="Instagram"
                >
                 <i class="fab fa-instagram"></i>
                </a>

            </div>
            --}}

                {{-- ================= Social ================= --}}
              <div class="footer-social">

                <a href="#" aria-label="Facebook">
                   <svg width="1em" height="1em" viewBox="0 0 320 512" fill="currentColor" aria-hidden="true" focusable="false"><path d="M80 299.3l0 212.7 116 0 0-212.7 86.5 0 18-97.8-104.5 0 0-34.6c0-51.7 20.3-71.5 72.7-71.5 16.3 0 29.4 .4 37 1.2l0-88.7C291.4 4 256.4 0 236.2 0 129.3 0 80 50.5 80 159.4l0 42.1-66 0 0 97.8 66 0z"/></svg>
                </a>

                <a href="#" aria-label="X / Twitter">
                   <svg width="1em" height="1em" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true" focusable="false"><path d="M357.2 48L427.8 48 273.6 224.2 455 464 313 464 201.7 318.6 74.5 464 3.8 464 168.7 275.5-5.2 48 140.4 48 240.9 180.9 357.2 48zM332.4 421.8l39.1 0-252.4-333.8-42 0 255.3 333.8z"/></svg>
                </a>

                <a href="#" aria-label="LinkedIn">
                   <svg width="1em" height="1em" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true" focusable="false"><path d="M100.3 448l-92.9 0 0-299.1 92.9 0 0 299.1zM53.8 108.1C24.1 108.1 0 83.5 0 53.8 0 39.5 5.7 25.9 15.8 15.8s23.8-15.8 38-15.8 27.9 5.7 38 15.8 15.8 23.8 15.8 38c0 29.7-24.1 54.3-53.8 54.3zM447.9 448l-92.7 0 0-145.6c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7l0 148.1-92.8 0 0-299.1 89.1 0 0 40.8 1.3 0c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3l0 164.3-.1 0z"/></svg>
                </a>

                <a href="#" aria-label="Instagram">
                   <svg width="1em" height="1em" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true" focusable="false"><path d="M224.3 141a115 115 0 1 0 -.6 230 115 115 0 1 0 .6-230zm-.6 40.4a74.6 74.6 0 1 1 .6 149.2 74.6 74.6 0 1 1 -.6-149.2zm93.4-45.1a26.8 26.8 0 1 1 53.6 0 26.8 26.8 0 1 1 -53.6 0zm129.7 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM399 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg>
                </a>

              </div>
            </div>


            {{-- =====================================================
                            QUICK LINKS
            ====================================================== --}}

            <div class="footer-column footer-accordion reveal-up">

                <button type="button" class="footer-toggle" aria-expanded="false">

                    <span>
                        {{ __('footer.quick_links') }}
                    </span>

                    <i class="bi bi-chevron-down" aria-hidden="true"></i>

                </button>


                <ul class="footer-menu">

                    {{-- Home --}}
                    <li>
                        <a href="{{ route('home') }}">
                            {{ __('footer.home') }}
                        </a>
                    </li>

                    {{-- Courses --}}
                    <li>
                        <a href="{{ route('courses.route') }}">
                            {{ __('footer.courses') }}
                        </a>
                    </li>

                    {{-- Certificates --}}
                    <li>
                        <a href="{{ route('certificates') }}">
                            {{ __('footer.certificates') }}
                        </a>
                    </li>

                    {{-- About --}}
                    <li>
                        <a href="{{ route('about') }}">
                            {{ __('footer.about') }}
                        </a>
                    </li>

                    {{-- Contact --}}
                    <li>
                        <a href="{{ route('contact') }}">
                            {{ __('footer.contact') }}
                        </a>
                    </li>

                </ul>

            </div>


            {{-- =====================================================
                            RESOURCES
            ====================================================== --}}
            <div class="footer-column footer-accordion reveal-up">

                <button type="button" class="footer-toggle" aria-expanded="false">

                    <span>
                        {{ __('footer.resources') }}
                    </span>

                    <i class="bi bi-chevron-down" aria-hidden="true"></i>

                </button>


                <ul class="footer-menu">

                    <li>
                        <a href="#">
                            {{ __('footer.documentation') }}
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            {{ __('footer.privacy') }}
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            {{ __('footer.terms') }}
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            {{ __('footer.help') }}
                        </a>
                    </li>

                </ul>

            </div>


            {{-- =====================================================
                            CONTACT
            ====================================================== --}}
            <div class="footer-column footer-accordion reveal-up">

                <button type="button" class="footer-toggle" aria-expanded="false">

                    <span>
                        {{ __('footer.contact') }}
                    </span>

                    <i class="bi bi-chevron-down" aria-hidden="true"></i>

                </button>


                <ul class="footer-menu">

                    <li>
                        <a href="mailto:support@certified.com">
                            <i class="fas fa-envelope" aria-hidden="true"></i>

                            <span>
                                support@certified.com
                            </span>
                        </a>
                    </li>


                    <li>
                        <a href="tel:+201000000000">
                            <i class="fas fa-phone" aria-hidden="true"></i>

                            <span>
                                +20 100 000 0000
                            </span>
                        </a>
                    </li>


                    <li>
                        <span class="footer-contact-item">

                            <i class="fas fa-location-dot" aria-hidden="true"></i>

                            <span>
                                {{ __('footer.location') }}
                            </span>

                        </span>
                    </li>

                </ul>

            </div>

        </div>


        {{-- =====================================================
                            FOOTER BOTTOM
        ====================================================== --}}
        <div class="footer-bottom">

            <p>
                © {{ date('Y') }}

                Certified.

                {{ __('footer.copyright') }}
            </p>

        </div>

    </div>

</footer>
