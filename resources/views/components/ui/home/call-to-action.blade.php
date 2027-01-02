@php
$cards = [
    'verify' => ['icon' => 'bi-patch-check-fill', 'url' => route('certificates').'#verification-demo', 'external' => false],
    'code'   => ['icon' => 'bi-code-slash', 'url' => 'https://github.com/Shimaaatia123/certified', 'external' => true],
    'talk'   => ['icon' => 'bi-send-fill', 'url' => route('contact').'#contact-panel', 'external' => false],
];
@endphp
<section class="hc sec-line" aria-labelledby="hc-title">
    <div class="hc-tiles" aria-hidden="true">
        <i class="bi bi-award-fill"></i><i class="bi bi-shield-check"></i><i class="bi bi-github"></i>
        <i class="bi bi-envelope-fill"></i><i class="bi bi-terminal-fill"></i><i class="bi bi-stars"></i>
    </div>
    <div class="container">
        <header class="hc-head">
            <span class="hc-badge"><i class="bi bi-cursor-fill" aria-hidden="true"></i> {{ __('cta-home.badge') }}</span>
            <h2 id="hc-title"><span class="hc-title-main">{{ __('cta-home.title') }}</span> <span>{{ __('cta-home.highlight') }}</span></h2>            <p>{{ __('cta-home.lead') }}</p>
        </header>
        <div class="hc-grid">
            @foreach ($cards as $key => $card)
                <article class="hc-card hc-{{ $key }}">
                    <i class="bi {{ $card['icon'] }} hc-ghost" aria-hidden="true"></i>
                    <i class="bi {{ $card['icon'] }} hc-icon" aria-hidden="true"></i>
                    <h3>{{ __("cta-home.$key.title") }}</h3>
                    <ul>
                        @foreach (__("cta-home.$key.points") as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ $card['url'] }}" @if($card['external']) target="_blank" rel="noopener" @endif>{{ __("cta-home.$key.action") }}</a>
                </article>
            @endforeach
        </div>
    </div>
</section>