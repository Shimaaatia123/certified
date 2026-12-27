@php
    $icon = fn ($title) => match (true) {
        str_contains($title, 'Artificial') => 'fa-robot',
        str_contains($title, 'Security') => 'fa-shield-halved',
        str_contains($title, 'Data') => 'fa-chart-line',
        str_contains($title, 'Cloud') => 'fa-cloud',
        str_contains($title, 'Mobile') => 'fa-mobile-screen-button',
        str_contains($title, 'DevOps') => 'fa-gears',
        str_contains($title, 'Quality') => 'fa-bug',
        default => 'fa-layer-group',
    };
@endphp

<section class="categories-section cg" id="categories">
    <div class="cg-wrap">
        <header class="cg-head">
            <span class="cg-eyebrow"><i class="fa-solid fa-compass"></i> {{ __('course-categories.subtitle') }}</span>
            <h2>{{ __('course-categories.title') }} <span>{{ __('course-categories.highlight') }}</span></h2>
            <p>{{ __('course-categories.description') }}</p>
        </header>

        <div class="cg-grid" id="categories-data">
            @foreach ($categories as $category)
                @php $courseId = $courseIds->get($category->title_en); @endphp
                <div class="col-lg-4 cg-item">
                    <article class="category-card cg-card" data-category-id="{{ $category->id }}">
                        <div class="cg-media">
                            <img src="{{ asset($category->image ? 'storage/' . $category->image : 'images/courses/courses.jpg') }}"
                                alt="" loading="lazy" width="640" height="360">
                            <span class="cg-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="cg-body">
                            <span class="cg-icon" aria-hidden="true"><i class="fa-solid {{ $icon($category->title_en) }}"></i></span>
                            <h3>{{ $category->title }}</h3>
                            <p>{{ $category->description }}</p>

                            @if ($courseId)
                                <div class="cg-chips" data-chips="{{ $courseId }}"></div>
                                <button type="button" class="cg-btn" data-open-course="{{ $courseId }}">
                                    {{ __('course-categories.open') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </button>
                            @else
                                <div class="cg-chips">
                                    <span><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i> {{ __('course-categories.soon') }}</span>
                                </div>
                                <button type="button" class="cg-btn" data-ask="{{ $category->title }}"
                                    data-desc="{{ $category->description }}">
                                    {{ __('course-categories.ask') }} <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                                </button>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        @if ($categories->isEmpty())
            <p class="cg-empty">{{ __('course-categories.empty') }}</p>
        @endif
        <button type="button" class="cg-reset" hidden><i class="fa-solid fa-rotate-left"></i> {{ __('course-categories.show_all') }}</button>
    </div>

    <dialog class="cg-dialog" aria-labelledby="cgAskTitle">
        <div class="cg-dialog-head">
            <h3 id="cgAskTitle"></h3>
            <p data-ask-desc></p>
            <button type="button" class="cg-close" aria-label="{{ __('course-categories.close') }}">&times;</button>
        </div>

        <form class="cg-form" method="POST" action="{{ route('contact.send') }}">
            @csrf
            <input type="text" name="website" class="cg-trap" readonly tabindex="-1" autocomplete="off" aria-hidden="true">
            <input type="hidden" name="subject">

            <label>{{ __('course-categories.name') }}
                <input type="text" name="name" minlength="3" maxlength="255" autocomplete="name" required>
            </label>
            <label>{{ __('course-categories.email') }}
                <input type="email" name="email" maxlength="255" autocomplete="email" required>
            </label>
            <label>{{ __('course-categories.message') }}
                <textarea name="message" rows="4" minlength="10" maxlength="5000" required
                    data-prefill="{{ __('course-categories.prefill') }}"></textarea>
            </label>

    <p class="cg-status" role="status" data-sent="{{ __('course-categories.sent') }}"
    data-failed="{{ __('course-categories.failed') }}" data-wait="{{ __('course-categories.wait') }}" hidden></p>

            <button type="submit" class="cg-btn">
                {{ __('course-categories.send') }} <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
            </button>
        </form>
    </dialog>
</section>