<section class="cert-cta" id="certificate-cta">
    <div class="cert-cta__card">
        <div class="cert-cta__content">
        <span class="cert-cta__badge"><i class="fa-solid fa-rocket" aria-hidden="true"></i> {{ __('certificates.cta.badge') }}</span>
            <h2 class="cert-cta__title">{{ __('certificates.cta.title_1') }} <span>{{ __('certificates.cta.title_2') }}</span></h2>
            <p class="cert-cta__text">{{ __('certificates.cta.description') }}</p>

            <div class="cert-cta__buttons">
                <a href="{{ url('/' . app()->getLocale() . '/courses') }}#coursesGrid" class="cert-cta__button cert-cta__button--primary">
                    <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> {{ __('certificates.cta.primary_btn') }}
                </a>
                <a href="#certificate-trust" class="cert-cta__button cert-cta__button--secondary">
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> {{ __('certificates.cta.secondary_btn') }}
                </a>
            </div>
        </div>

        <ul class="cert-cta__proofs">
            @foreach ([
                'code' => ['fa-code', 'app/Http/Controllers/API/CertificateController.php'],
                'tests' => ['fa-vial', 'tests/Feature/CertificateVerificationTest.php'],
                'routes' => ['fa-route', 'routes/api.php'],
            ] as $key => [$icon, $path])
                <li>
                    <a class="cert-cta__proof" href="https://github.com/Shimaaatia123/certified/blob/master/{{ $path }}" target="_blank" rel="noopener noreferrer">
                        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                        <b>{{ __("certificates.cta.proof.$key.title") }}</b>
                        <span>{{ __("certificates.cta.proof.$key.text") }}</span>
                        <em>{{ __('certificates.cta.proof.link') }} <span aria-hidden="true">↗</span></em>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>