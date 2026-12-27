<section class="conversation-terminal" id="conversation-terminal" data-conversation-terminal>
    <div class="ct-capsule">
    <aside class="ct-side">
    <span class="ct-badge"><i></i>{{ __('contact-side.available') }}</span>
    <h2>{{ __('contact-side.title') }}</h2>
    <ol class="ct-steps">
        @foreach (__('contact-side.steps') as $step)
            <li><b>{{ $loop->iteration }}</b>{{ $step }}</li>
        @endforeach
    </ol>
    <a href="mailto:shaimaa.attia.dev26@gmail.com"><i class="fa-solid fa-envelope"></i><span dir="ltr">shaimaa.attia.dev26@gmail.com</span></a>
    <button type="button" class="ct-copy" data-copy="shaimaa.attia.dev26@gmail.com" data-done="{{ __('contact-side.copied') }}">{{ __('contact-side.copy') }}</button>
    <a href="https://github.com/Shimaaatia123" target="_blank" rel="noopener"><i class="fa-brands fa-github"></i><span dir="ltr">Shimaaatia123</span></a>
    </aside>

        <div class="ct-panel" id="contact-panel">
            <h3>{{ __('contact.conversation_terminal.message_title') }}</h3>
            <form id="contact-form" class="conversation-terminal__form" method="POST" action="{{ route('contact.send') }}" data-conversation-form novalidate>
                @csrf
                <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="ct-trap" readonly>

                @foreach (['name' => 'text', 'email' => 'email', 'subject' => 'text', 'message' => null] as $field => $type)
                    <div class="conversation-terminal__field" data-field="{{ $field }}">
                        <label for="conversation-{{ $field }}">{{ __("contact.conversation_terminal.fields.$field") }}</label>
                        @if ($type)
                            <input id="conversation-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" placeholder="{{ __("contact.conversation_terminal.fields.{$field}_placeholder") }}" required>
                        @else
                            <textarea id="conversation-{{ $field }}" name="{{ $field }}" rows="4" placeholder="{{ __("contact.conversation_terminal.fields.{$field}_placeholder") }}" required>{{ old($field) }}</textarea>
                        @endif
                        <small id="conversation-{{ $field }}-error">@error($field) {{ $message }} @enderror</small>
                    </div>
                @endforeach

                <button type="submit" class="ct-send" data-submit-button>
                    <span data-submit-text data-sending="{{ __('contact.conversation_terminal.sending') }}">{{ __('contact-side.send') }}</span>
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
                <div class="ct-status" data-form-status role="status"></div>
            </form>
        </div>
    </div>
</section>