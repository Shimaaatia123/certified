@php $isAdmin = auth()->check() && auth()->user()->role === 'admin'; @endphp

<section class="courses-section cs" id="all-courses">
    <div class="cs-wrap">
        <header class="cs-head">
            <div class="cs-heading">
    <span class="cs-icon" aria-hidden="true"><i class="fa-solid fa-graduation-cap"></i></span>
        <div>
        <h2 class="cs-title">{{ __('courses-list.title') }}</h2>
        <p class="cs-count">{{ __('courses-list.showing') }} <b id="csShown">{{ $courses->count() }}</b> / {{ $courses->count() }}</p>
        </div>
        </div>
            <div class="cs-filters">
                @foreach (['all' => 'fa-layer-group', 'popular' => 'fa-fire', 'new' => 'fa-wand-magic-sparkles', 'free' => 'fa-gift'] as $key => $icon)
                    <button type="button" class="filter-btn cs-filter {{ $key === 'all' ? 'active' : '' }}" data-filter="{{ $key }}">
                        <i class="fa-solid {{ $icon }}"></i> <span>{{ __('courses-section.filters.' . $key) }}</span>
                    </button>
                @endforeach
            </div>
        </header>

        <div class="cs-grid" id="coursesGrid">
            @foreach ($courses as $course)
                @php
                    $badge = strtolower(trim((string) $course->badge));
                    $badgeText = trans()->has('courses-list.badges.' . $badge) ? __('courses-list.badges.' . $badge) : $course->badge;
                    $duration = trans()->has('language.' . $course->duration) ? __('language.' . $course->duration) : $course->duration;
                    $price = (float) $course->price > 0 ? rtrim(rtrim(number_format($course->price, 2), '0'), '.') : __('courses-list.free');
                    $image = $course->image ? asset('storage/' . $course->image) : '';
                @endphp
                <div class="col-lg-4 cs-item">
                    <article class="course-card cs-card" data-course-id="{{ $course->id }}" data-title="{{ $course->title }}"
                        data-desc="{{ $course->description }}" data-duration="{{ $duration }}" data-price="{{ $price }}"
                        data-image="{{ $image }}" data-admin="{{ $isAdmin ? route('courses.show', $course->id) : '' }}">
                        <div class="cs-media">
                            @if ($image)
                                <img src="{{ $image }}" alt="{{ $course->title }}" loading="lazy" width="640" height="360">
                            @else
                                <i class="fa-solid fa-graduation-cap"></i>
                            @endif
                            @if ($badgeText)
                                <span class="cs-badge" data-badge="{{ $badge }}"><i class="fa-solid {{ ['new' => 'fa-wand-magic-sparkles', 'popular' => 'fa-fire', 'featured' => 'fa-star'][$badge] ?? 'fa-award' }}"></i> {{ $badgeText }}</span>
                            @endif
                        </div>
                        <div class="cs-body">
                            <h3>{{ $course->title }}</h3>
                            <p>{{ $course->description }}</p>
                            <div class="cs-meta">
                                <span><i class="fa-solid fa-clock"></i> {{ $duration }}</span>
                                <span><i class="fa-solid fa-tag"></i> {{ $price }}</span>
                            </div>
                            <button type="button" class="cs-btn cs-open">
                                <i class="fa-solid fa-book-open"></i> {{ __('courses-list.details') }}
                            </button>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <p class="cs-empty" id="csEmpty" hidden>{{ __('courses-section.no_results') }}</p>
        <button type="button" class="cs-reset" id="csReset" hidden>
            <i class="fa-solid fa-rotate-left"></i> {{ __('courses-list.show_all') }}
        </button>
    </div>

    <dialog class="cs-dialog" id="csDialog" aria-labelledby="csdTitle">
        <button type="button" class="cs-close" aria-label="{{ __('courses-list.close') }}">&times;</button>
        <img id="csdImage" src="data:," alt="">
        <div class="cs-dialog-body">
            <h3 id="csdTitle"></h3>
            <p id="csdDesc"></p>
            <div class="cs-meta">
                <span><i class="fa-solid fa-clock"></i> <b id="csdDuration"></b></span>
                <span><i class="fa-solid fa-tag"></i> <b id="csdPrice"></b></span>
            </div>
            <a class="cs-btn" href="{{ route('certificates') }}#verification-demo">
                <i class="fa-solid fa-shield-halved"></i> {{ __('courses-list.verify') }}
            </a>
            <a class="cs-admin" id="csdAdmin" href="{{ route('courses.route') }}" hidden>{{ __('courses-list.admin') }}</a>
        </div>
    </dialog>
</section>