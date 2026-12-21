<section class="hq sec-line" id="faq">
<div class="container">
<header class="hq-head"><h2>{{ __('closing-home.faq.title') }}</h2><p>{{ __('closing-home.faq.lead') }}</p></header>
<div class="hq-board">
<input type="radio" name="hq" id="hq-real" class="hq-r" checked>
<label for="hq-real" class="hq-q c1">{{ __('closing-home.faq.real.q') }}</label>
<div class="hq-a c1">
    <p>{{ __('closing-home.faq.real.a') }}</p>
    <figure dir="ltr"><figcaption>README / routes</figcaption><code>Laravel · Blade · MySQL<br>EN + AR (RTL)</code></figure>
    <a href="https://github.com/Shimaaatia123/certified" target="_blank" rel="noopener">{{ __('closing-home.faq.real.proof') }}</a>
</div>
<input type="radio" name="hq" id="hq-how" class="hq-r">
<label for="hq-how" class="hq-q c2">{{ __('closing-home.faq.how.q') }}</label>
<div class="hq-a c2">
    <p>{{ __('closing-home.faq.how.a') }}</p>
    <figure dir="ltr"><figcaption>GET /api/certificates/verify</figcaption><code>200  valid | revoked<br>400  missing certificate_id<br>404  not found</code></figure>
    <a href="{{ route('certificates') }}#verification-demo">{{ __('closing-home.faq.how.proof') }}</a>
</div>
<input type="radio" name="hq" id="hq-hash" class="hq-r">
<label for="hq-hash" class="hq-q c3">{{ __('closing-home.faq.hash.q') }}</label>
<div class="hq-a c3">
    <p>{{ __('closing-home.faq.hash.a') }}</p>
    <figure dir="ltr"><figcaption>CertificateController.php</figcaption><code>hash('sha256',<br>&nbsp;&nbsp;$certificate-&gt;certificate_code<br>&nbsp;&nbsp;. '|' . $certificate-&gt;user_id<br>&nbsp;&nbsp;. '|' . $certificate-&gt;course_id<br>&nbsp;&nbsp;. '|' . $certificate-&gt;issue_date);</code></figure>
    <a href="https://github.com/Shimaaatia123/certified/blob/master/app/Http/Controllers/API/CertificateController.php" target="_blank" rel="noopener">{{ __('closing-home.faq.hash.proof') }}</a>
</div>
<input type="radio" name="hq" id="hq-api" class="hq-r">
<label for="hq-api" class="hq-q c4">{{ __('closing-home.faq.api.q') }}</label>
<div class="hq-a c4">
    <p>{{ __('closing-home.faq.api.a') }}</p>
    <figure dir="ltr"><figcaption>routes/api.php</figcaption><code>Route::get('/categories/all')<br>Route::get('/courses/all')<br>Route::get('/certificates/verify')</code></figure>
    <a href="https://github.com/Shimaaatia123/certified/blob/master/routes/api.php" target="_blank" rel="noopener">{{ __('closing-home.faq.api.proof') }}</a>
</div>
<input type="radio" name="hq" id="hq-tests" class="hq-r">
<label for="hq-tests" class="hq-q c5">{{ __('closing-home.faq.tests.q') }}</label>
<div class="hq-a c5">
    <p>{{ __('closing-home.faq.tests.a') }}</p>
    <figure dir="ltr"><figcaption>CertificateVerificationTest.php</figcaption><code>requires_a_certificate_id<br>returns_404_for_unknown<br>details_for_a_valid<br>reports_a_revoked</code></figure>
    <a href="https://github.com/Shimaaatia123/certified/blob/master/tests/Feature/CertificateVerificationTest.php" target="_blank" rel="noopener">{{ __('closing-home.faq.tests.proof') }}</a>
</div>
</div>
</div>
</section>
