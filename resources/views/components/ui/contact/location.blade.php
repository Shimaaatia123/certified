<section class="cl" id="location" aria-labelledby="cl-title">
    <div class="cl__info">
        <h2 id="cl-title">{{ __('contact-location.title') }}</h2>
        <ul>
            @foreach (['remote' => 'house-laptop', 'onsite' => 'building', 'lang' => 'language'] as $item => $icon)
                <li><i class="fa-solid fa-{{ $icon }}" aria-hidden="true"></i><div><strong>{{ __("contact-location.$item") }}</strong><span>{{ __("contact-location.{$item}_text") }}</span></div></li>
            @endforeach
        </ul>
        <p class="cl__time"><i class="fa-solid fa-clock" aria-hidden="true"></i> {{ __('contact-location.time') }} <b id="cl-clock" dir="ltr">--:--</b></p>
        <a class="cl__cta" href="#contact-panel">{{ __('contact-location.write') }} <i class="fa-solid fa-paper-plane" aria-hidden="true"></i></a>
    </div>
    <div class="cl__map" data-place="{{ __('contact-location.place') }}">
        <button type="button" data-src="https://www.openstreetmap.org/export/embed.html?bbox=31.00%2C30.10%2C31.45%2C30.55&layer=mapnik" data-title="{{ __('contact-location.map') }}">
            <span class="cl__pin"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <span class="cl__place">{{ __('contact-location.place') }}</span>
            <span class="cl__show">{{ __('contact-location.show') }}</span>
        </button>
    </div>
</section>