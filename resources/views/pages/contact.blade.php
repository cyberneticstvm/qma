@php
    $previous = fn (string $key, string $fallback = '') => is_string(old($key)) ? old($key) : $fallback;
@endphp

<x-layout title="Contact QMA | Quilon Management Association" description="Contact the QMA Secretary in Kollam about membership, programmes or general enquiries.">
    <x-site-header />

    <main id="main">
        <x-page-hero title="Contact QMA" description="Ask about membership, programmes or the association. Your enquiry goes to the QMA Secretary." />

        <section class="section shell contact-grid">
            <aside aria-labelledby="contact-details">
                <div class="editorial-card contact-details">
                    <h2 id="contact-details">Contact details</h2>
                    <dl>
                        <div>
                            <dt>Email</dt>
                            <dd><a href="mailto:{{ config('qma.email') }}">{{ config('qma.email') }}</a></dd>
                        </div>
                        <div>
                            <dt>Postal address</dt>
                            <dd>
                                @foreach (config('qma.postal_address') as $line)
                                    <span class="block">{{ $line }}</span>
                                @endforeach
                            </dd>
                        </div>
                        <div>
                            <dt>Follow QMA</dt>
                            <dd><a href="{{ config('qma.facebook') }}">QMA on Facebook <span aria-hidden="true">↗</span></a></dd>
                        </div>
                    </dl>
                </div>
            </aside>

            <div class="editorial-card enquiry-card" id="enquiry">
                <h2>Send an enquiry</h2>

                @if (session('enquiry_status'))
                    <p class="form-notice form-notice-success" role="status">{{ session('enquiry_status') }}</p>
                @endif

                @if ($errors->any())
                    <div class="form-notice form-notice-error" tabindex="-1" role="group" aria-label="Enquiry errors" data-form-feedback>
                        @if ($errors->has('delivery'))
                            {{ $errors->first('delivery') }}
                        @else
                            <p>Check these fields and try again.</p>
                            <ul class="form-error-links">
                                @foreach (['name', 'email', 'phone', 'topic', 'subject', 'message'] as $field)
                                    @error($field)
                                        <li><a href="#{{ $field }}">{{ $message }}</a></li>
                                    @enderror
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif

                <form method="post" action="{{ route('contact.submit') }}" class="enquiry-form">
                    @csrf
                    <div class="enquiry-trap" aria-hidden="true">
                        <label for="website">Leave this field blank</label>
                        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="enquiry-fields">
                        <div>
                            <label for="name">Name</label>
                            <input id="name" name="name" value="{{ $previous('name') }}" placeholder="Enter your full name" autocomplete="name" required maxlength="100"
                                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                            @error('name') <p class="field-error" id="name-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ $previous('email') }}" placeholder="name@example.com" autocomplete="email" required maxlength="254"
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            @error('email') <p class="field-error" id="email-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="phone">Phone <span>(optional)</span></label>
                            <input id="phone" name="phone" type="tel" value="{{ $previous('phone') }}" placeholder="e.g. +91 98765 43210" autocomplete="tel" maxlength="25"
                                @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                            @error('phone') <p class="field-error" id="phone-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="topic">Topic</label>
                            <select id="topic" name="topic" required @error('topic') aria-invalid="true" aria-describedby="topic-error" @enderror>
                                @foreach ($topics as $value => $label)
                                    <option value="{{ $value }}" @selected($previous('topic', $topic) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('topic') <p class="field-error" id="topic-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject">Subject</label>
                        <input id="subject" name="subject" value="{{ $previous('subject') }}" placeholder="e.g. Membership eligibility" required maxlength="150"
                            @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror>
                        @error('subject') <p class="field-error" id="subject-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="message">Message <span>(optional)</span></label>
                        <textarea id="message" name="message" rows="5" maxlength="3000" placeholder="Tell us how QMA can help"
                            @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ $previous('message') }}</textarea>
                        @error('message') <p class="field-error" id="message-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <button class="button button-dark" type="submit">Send enquiry <span aria-hidden="true">→</span></button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <x-site-footer />
</x-layout>
