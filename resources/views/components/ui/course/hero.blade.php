@props(['courses'])

@php
    $latest = $courses->take(3)->values();
    $label = fn ($d) => $d && \Illuminate\Support\Facades\Lang::has("language.$d") ? __("language.$d") : ($d ?: '—');
@endphp

<section class="ch">
    <div class="ch__wrap">
        <div class="ch__intro">
            <span class="ch__badge">
                <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
                {{ __('course-hero.badge') }}
            </span>

            <h1 class="ch__title">
                {{ __('course-hero.title') }}
                <span>{{ __('course-hero.title_highlight') }}</span>
            </h1>

            <p class="ch__text">{{ __('course-hero.description') }}</p>

            <div class="ch__search" id="courseSearch">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="text" id="courseSearchInput" autocomplete="off"
                    placeholder="{{ __('course-hero.search_placeholder') }}"
                    aria-label="{{ __('course-hero.search_placeholder') }}">
                <button type="button" id="courseSearchButton" aria-label="{{ __('course-hero.search_button') }}">
                    <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                    <span>{{ __('course-hero.search_button') }}</span>
                </button>
            </div>

            <ul class="ch__stats">
            <li><i class="fa-solid fa-book-open" aria-hidden="true"></i><strong>{{ $courses->count() }}</strong><span>{{ __('course-hero.stat_courses') }}</span></li>
            <li><i class="fa-solid fa-language" aria-hidden="true"></i><strong>2</strong><span>{{ __('course-hero.stat_languages') }}</span></li>
            <li><i class="fa-solid fa-fingerprint" aria-hidden="true"></i><strong dir="ltr">SHA-256</strong><span>{{ __('course-hero.stat_fingerprint') }}</span></li>
           </ul>
        </div>

        @if ($latest->isNotEmpty())
            <div class="ch__panel">
                <div class="ch__cert">
            <div class="ch__paper">
            <div class="ch__frame">
            <div class="ch__sparks" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
            <div class="ch__top">
                <span class="ch__brand">
                    <img src="{{ asset('images/logo/logo.webp') }}" alt="" width="28" height="28">
                    Certified
                </span>
                <span class="ch__sample">{{ __('course-hero.sample') }}</span>
            </div>

            <h2>{{ __('course-hero.cert_title') }}</h2>
            <p class="ch__line">{{ __('course-hero.awarded') }}</p>
            <label class="ch__name">
                <input class="ch__holder" type="text" maxlength="28" autocomplete="off"
                    placeholder="{{ __('course-hero.your_name') }}" aria-label="{{ __('course-hero.your_name') }}">
                <i class="fa-solid fa-pen" aria-hidden="true"></i>
            </label>
            <p class="ch__line">{{ __('course-hero.completing') }}</p>
            <div class="ch__course" aria-live="polite">
                <i class="fa-solid fa-star" aria-hidden="true"></i>
                <span data-ch-name>{{ $latest[0]->title }}</span>
                <i class="fa-solid fa-star" aria-hidden="true"></i>
            </div>

            <div class="ch__foot">
                <div class="ch__meta">
                    <i class="fa-solid fa-clock" aria-hidden="true"></i>
                    <strong data-ch-duration>{{ $label($latest[0]->duration) }}</strong>
                    <span>{{ __('course-hero.duration') }}</span>
                </div>
                <div class="ch__seal" aria-hidden="true"><i class="fa-solid fa-award"></i></div>
                <div class="ch__meta">
                    <i class="fa-solid fa-fingerprint" aria-hidden="true"></i>
                    <strong dir="ltr">CT-SAMPLE</strong>
                    <span>{{ __('course-hero.code_label') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

                <div class="ch__tabs">
                    @foreach ($latest as $course)
                        <button type="button" data-ch-course="{{ $course->title }}"
                            data-duration="{{ $label($course->duration) }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $course->title }}</button>
                    @endforeach
                </div>

                <div class="ch__actions">
                    <a class="ch__show" href="#coursesGrid" data-ch-search="{{ $latest[0]->title }}">
                        <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                        {{ __('course-hero.show_course') }}
                    </a>
                    <a class="ch__verify" href="{{ route('certificates') }}#verification-demo">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        {{ __('course-hero.verify') }}
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>