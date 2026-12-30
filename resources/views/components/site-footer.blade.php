<footer class="site-footer" id="contact">
    <div class="shell">
        <section class="footer-invitation" aria-labelledby="footer-invitation-title">
            <div>
                <h2 id="footer-invitation-title">Get in touch with QMA</h2>
                <p>Ask about membership or find out how to take part in a QMA programme.</p>
            </div>
            <a class="button footer-invitation-action" href="{{ route('contact') }}#enquiry">
                Send an enquiry <span aria-hidden="true">↗</span>
            </a>
        </section>

        <div class="footer-grid">
            <div class="footer-identity">
                <x-brand />
                <p>Bringing together management professionals and organisations across Kollam, Alappuzha and Pathanamthitta since 1986.</p>
                <p class="footer-affiliation">Affiliated to the All India Management Association</p>
                <a class="footer-social" href="{{ config('qma.facebook') }}">
                    <span class="footer-social-mark" aria-hidden="true">f</span>
                    Facebook <span aria-hidden="true">↗</span>
                </a>
            </div>

            <nav class="footer-links" aria-labelledby="footer-association-title">
                <h2 id="footer-association-title">The association</h2>
                <ul>
                    <li><a href="{{ route('about') }}">About QMA</a></li>
                    <li><a href="{{ route('leadership') }}">Leadership</a></li>
                    <li><a href="{{ route('membership') }}">Membership</a></li>
                </ul>
            </nav>

            <nav class="footer-links" aria-labelledby="footer-resources-title">
                <h2 id="footer-resources-title">Resources</h2>
                <ul>
                    <li><a href="{{ route('news') }}">News &amp; events</a></li>
                    <li><a href="{{ route('gallery') }}">Photo gallery</a></li>
                    <li><a href="{{ route('downloads') }}">Reports &amp; downloads</a></li>
                </ul>
            </nav>

            <div class="footer-contact">
                <h2>Contact</h2>
                <address>
                    <span class="footer-contact-label">Postal address</span>
                    @foreach (config('qma.postal_address') as $line)
                        <span class="block">{{ $line }}</span>
                    @endforeach
                    <a href="mailto:{{ config('qma.email') }}">{{ config('qma.email') }}</a>
                </address>
            </div>
        </div>

        <div class="footer-bottom">
            <small>&copy; {{ now()->year }} Quilon Management Association</small>
            <a class="footer-top-link" href="#top">Back to top <span aria-hidden="true">↑</span></a>
        </div>
    </div>
</footer>
