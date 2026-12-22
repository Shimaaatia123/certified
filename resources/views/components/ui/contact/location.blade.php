<section class="cl" id="location" aria-labelledby="cl-title">
    <div>
        <h2 id="cl-title">{{ __('contact-location.title') }}</h2>
        <ul>
            @foreach (['remote', 'onsite', 'lang'] as $item)
                <li><strong>{{ __("contact-location.$item") }}</strong><span>{{ __("contact-location.{$item}_text") }}</span></li>
            @endforeach
        </ul>
        <p>{{ __('contact-location.time') }} <b id="cl-clock" dir="ltr">--:--</b></p>
        <a href="#contact-panel">{{ __('contact-location.write') }}</a>
    </div>
    <div class="cl__map">
        <button type="button" data-src="https://www.openstreetmap.org/export/embed.html?bbox=31.00%2C30.10%2C31.45%2C30.55&layer=mapnik" data-title="{{ __('contact-location.map') }}">
            <i aria-hidden="true"></i>{{ __('contact-location.show') }}
        </button>
    </div>
</section>