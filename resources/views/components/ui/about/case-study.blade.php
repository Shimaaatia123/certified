@php
    $t = __('case-study');
    $repo = 'https://github.com/Shimaaatia123/certified';
    $locale = app()->getLocale();
    $verify = url("/$locale/certificates") . '#verification-demo';
@endphp

<div class="cs2">
    <section class="cs2-sec cs2-hero">
        <div class="cs2-wrap">
            <span class="cs2-badge"><i class="fa-solid fa-diagram-project" aria-hidden="true"></i> {{ $t['badge'] }}</span>
            <h1 class="cs2-title">{{ $t['title'] }}</h1>
            <p class="cs2-lead">{{ $t['lead'] }}</p>
            <div class="cs2-actions">
                <a class="cs2-btn cs2-btn--main" href="{{ $verify }}"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> {{ $t['try'] }}</a>
                <a class="cs2-btn" href="{{ $repo }}" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github" aria-hidden="true"></i> {{ $t['code'] }}</a>
            </div>
            <ul class="cs2-even cs2-stack" dir="ltr">
                @foreach (['PHP 8.2', 'Laravel 12', 'MySQL', 'Blade', 'JavaScript', 'Bootstrap', 'Git', 'Docker'] as $tech)
                    <li>{{ $tech }}</li>
                @endforeach
            </ul>
            <nav class="cs2-nav cs2-even" aria-label="{{ $t['badge'] }}">
                @foreach ($t['nav'] as $id => $label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach
            </nav>
            <ul class="cs2-grid cs2-grid--4">
                @foreach ($t['facts'] as [$value, $label])
                    <li class="cs2-card cs2-fact"><b dir="ltr">{{ $value }}</b><span>{{ $label }}</span></li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-ui.section-divider />

    <section class="cs2-sec" id="cs-idea">
        <div class="cs2-wrap">
            <h2 class="cs2-h"><i class="cs2-hicon fa-solid fa-lightbulb" aria-hidden="true"></i>{{ $t['idea']['title'] }}</h2>
            <div class="cs2-grid cs2-grid--3">
                @foreach ($t['idea']['cards'] as [$icon, $name, $text])
                    <article class="cs2-card">
                        <i class="cs2-icon fa-solid {{ $icon }}" aria-hidden="true"></i>
                        <h3>{{ $name }}</h3><p>{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-ui.section-divider />

    <section class="cs2-sec" id="cs-flow">
        <div class="cs2-wrap">
            <h2 class="cs2-h"><i class="cs2-hicon fa-solid fa-route" aria-hidden="true"></i>{{ $t['flow']['title'] }}</h2>
            <p class="cs2-lead">{{ $t['flow']['lead'] }}</p>
            <ol class="cs2-grid cs2-grid--4 cs2-flow">
                @foreach ($t['flow']['steps'] as [$name, $text])
                    <li class="cs2-card"><span class="cs2-num">{{ $loop->iteration }}</span><h3>{{ $name }}</h3><p>{{ $text }}</p></li>
                @endforeach
            </ol>
            <div class="cs2-live" data-url="/api/certificates/verify">
                <h3 class="cs2-sub"><i class="cs2-hicon fa-solid fa-satellite-dish" aria-hidden="true"></i>{{ $t['live']['title'] }}</h3>
                <p class="cs2-hint">{{ $t['live']['hint'] }}</p>
                <form class="cs2-form" novalidate>
                    <label class="cs2-sr" for="cs2-code">{{ $t['live']['label'] }}</label>
                    <input id="cs2-code" type="text" dir="ltr" maxlength="60" placeholder="CERT-XXXXXXXX" autocomplete="off">
                    <button class="cs2-btn cs2-btn--main" type="submit"><i class="fa-solid fa-play" aria-hidden="true"></i> {{ $t['live']['send'] }}</button>
                </form>
                <div class="cs2-presets">
                    <button type="button" data-code="">{{ $t['live']['missing'] }} · 400</button>
                    <button type="button" data-code="CERT-UNKNOWN">{{ $t['live']['unknown'] }} · 404</button>
                </div>
                <div class="cs2-code" dir="ltr">
                    <code class="cs2-req">GET /api/certificates/verify?certificate_id=…</code>
                    <pre class="cs2-res" aria-live="polite" data-wait="{{ $t['live']['wait'] }}" data-fail="{{ $t['live']['fail'] }}">200 found · 400 missing · 404 not found</pre>
                </div>
            </div>
        </div>
    </section>

    <x-ui.section-divider />

    <section class="cs2-sec" id="cs-inside">
        <div class="cs2-wrap">
            <h2 class="cs2-h"><i class="cs2-hicon fa-solid fa-server" aria-hidden="true"></i>{{ $t['inside']['title'] }}</h2>
            <div class="cs2-grid cs2-grid--3">
                @foreach ($t['inside']['cards'] as [$icon, $name, $text, $path])
                    <article class="cs2-card">
                        <i class="cs2-icon fa-solid {{ $icon }}" aria-hidden="true"></i>
                        <h3>{{ $name }}</h3><p>{{ $text }}</p>
                        <a class="cs2-link" href="{{ $repo }}/{{ $path }}" target="_blank" rel="noopener noreferrer">{{ $t['inside']['link'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <h3 class="cs2-sub"><i class="cs2-hicon fa-solid fa-diagram-project" aria-hidden="true"></i>{{ $t['inside']['relations'] }}</h3>
            <ul class="cs2-even cs2-rel" dir="ltr">
                @foreach ([
                    ['User', 'many', 'Certificates'], ['Course', 'many', 'Certificates'], ['Course', 'many', 'Reviews'], ['Lesson', 'one', 'Course'],
                    ['Exam', 'one', 'Course'], ['Question', 'one', 'Exam'], ['Answer', 'one', 'Question'], ['Enrollment', 'one', 'User + Course'],
                ] as [$from, $count, $to])
                    <li><b>{{ $from }}</b><span>{{ $count }} <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></span><b>{{ $to }}</b></li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-ui.section-divider />

    <section class="cs2-sec" id="cs-story">
        <div class="cs2-wrap">
            <h2 class="cs2-h"><i class="cs2-hicon fa-solid fa-timeline" aria-hidden="true"></i>{{ $t['story']['title'] }}</h2>
            <div class="cs2-grid cs2-grid--3">
                @foreach ($t['story']['columns'] as [$icon, $name, $items])
                    <article class="cs2-card cs2-list">
                        <i class="cs2-icon fa-solid {{ $icon }}" aria-hidden="true"></i>
                        <h3>{{ $name }}</h3>
                        <ul>
                            @foreach ($items as $item)
                                <li>
                                    @if (is_array($item))
                                        {{ $item[0] }} <a class="cs2-commit" dir="ltr" href="{{ $repo }}/commit/{{ $item[1] }}" target="_blank" rel="noopener noreferrer">{{ $item[1] }} ↗</a>
                                    @else
                                        {{ $item }}
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-ui.section-divider />

    <section class="cs2-sec" id="cs-contact">
        <div class="cs2-wrap">
            <div class="cs2-card cs2-author">
                <p class="cs2-by">{{ $t['author']['by'] }}</p>
                <h2 class="cs2-name">{{ $t['author']['name'] }}</h2>
                <p class="cs2-role" dir="ltr"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i> Junior Full Stack Developer</p>
                <p class="cs2-lead">{{ $t['author']['text'] }}</p>
                <ul class="cs2-even cs2-facts">
                    @foreach ($t['author']['facts'] as [$icon, $fact])
                        <li><i class="fa-solid {{ $icon }}" aria-hidden="true"></i> {{ $fact }}</li>
                    @endforeach
                </ul>
                <a class="cs2-mail" dir="ltr" href="mailto:shaimaa.attia.dev26@gmail.com"><i class="fa-solid fa-envelope" aria-hidden="true"></i><span>shaimaa.attia.dev26@gmail.com</span></a>
                <div class="cs2-actions">
                    <a class="cs2-btn cs2-btn--main" href="{{ url("/$locale/contact") }}#contact-panel"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i> {{ $t['author']['contact'] }}</a>
                    <a class="cs2-btn" href="https://github.com/Shimaaatia123" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github" aria-hidden="true"></i> GitHub</a>
                </div>
            </div>
        </div>
    </section>
</div>
