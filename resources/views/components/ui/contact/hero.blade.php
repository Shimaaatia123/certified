<section class="ch" aria-labelledby="ch-title">
    <div class="ch__intro">
        <span class="ch__open"><i></i>{{ __('contact-hero.open') }}</span>
        <h1 id="ch-title">{{ __('contact-hero.hi') }} <span>{{ __('contact-hero.hi2') }}</span></h1>
        <p>{{ __('contact-hero.lead') }}</p>
        <div class="ch__actions">
            <a class="ch__btn" href="#contact-panel">{{ __('contact-hero.write') }} <i class="fa-solid fa-paper-plane"></i></a>
            <a class="ch__btn ch__btn--ghost" href="https://github.com/Shimaaatia123" target="_blank" rel="noopener"><i class="fa-brands fa-github"></i> {{ __('contact-hero.code') }}</a>
        </div>
        <div class="ch__want"><strong>{{ __('contact-hero.want') }}</strong><span dir="ltr">Junior Laravel Developer</span><span dir="ltr">React Developer</span><span dir="ltr">Full Stack</span><span dir="ltr">PHP Backend</span></div>    </div>
    <article class="ch__card">
        <header>
        <img src="{{ asset('images/shaimaa.webp') }}" alt="Shaimaa Attia" width="400" height="400">
            <div>
                <h2>{{ __('contact-hero.name') }}</h2>                <span>{{ __('contact-hero.role') }}</span>
                <small>{{ __('contact-hero.place') }}</small>
                <small class="ch__dip">{{ __('contact-hero.dip') }}</small>            </div>
        </header>
        <ul class="ch__stack" dir="ltr"><li>PHP</li><li>Laravel</li><li>MySQL</li><li>JavaScript</li><li>React</li><li>Bootstrap</li></ul>
        <h3>{{ __('contact-hero.proof') }}</h3>
        <div class="ch__work"><strong dir="ltr">Certified</strong><span>{{ __('contact-hero.p1') }}</span><nav><a href="https://github.com/Shimaaatia123/certified" target="_blank" rel="noopener">{{ __('contact-hero.view') }}</a></nav></div>
        <div class="ch__work"><strong dir="ltr">TaskFlow</strong><span>{{ __('contact-hero.p2') }} <small>{{ __('contact-hero.wake') }}</small></span><nav><a href="https://taskflow-production-f996.up.railway.app" target="_blank" rel="noopener">{{ __('contact-hero.live') }}</a><a href="https://github.com/Shimaaatia123/taskflow" target="_blank" rel="noopener">{{ __('contact-hero.view') }}</a></nav></div>        <div class="ch__work"><strong dir="ltr">React Product Store</strong><span>{{ __('contact-hero.p4') }}</span><nav><a href="https://react-product-store-gamma.vercel.app/" target="_blank" rel="noopener">{{ __('contact-hero.live') }}</a><a href="https://github.com/Shimaaatia123/react-product-store" target="_blank" rel="noopener">{{ __('contact-hero.view') }}</a></nav></div>
        <div class="ch__work"><strong dir="ltr">FlowCore</strong><span>{{ __('contact-hero.p3') }}</span><em>{{ __('contact-hero.wip') }}</em></div>
    </article>
        <div class="ch__wave" aria-hidden="true">
    <svg viewBox="0 0 1200 40" preserveAspectRatio="none">
        <path d="M0 20 Q75 0 150 20 T300 20 T450 20 T600 20 T750 20 T900 20 T1050 20 T1200 20"/>
    </svg>
    <i class="ch__ball"></i>
    </div>
</section>