<x-layout title="Membership | Quilon Management Association" description="Compare QMA membership categories and eligibility for organisations, professionals, individuals and students, and contact the Secretary about joining.">
    <x-site-header />

    <main id="main">
        <x-page-hero title="Membership"
            description="Find the QMA membership category that fits your experience, organisation or studies."
            image="recognition.jpg" alt="A recipient receives a certificate during a QMA function" />

        <section class="section shell">
            <div class="section-heading">
                <div><p class="eyebrow">Eligibility</p><h2>Membership categories</h2></div>
                <a class="text-link" href="{{ route('contact', ['topic' => 'membership']) }}#enquiry">Ask about joining <span aria-hidden="true">→</span></a>
            </div>

            <div class="membership-directory">
                <article class="editorial-card">
                    <h3>Organisation</h3>
                    <p>Firms and companies active in trade or industry, as well as educational institutions, may qualify. QMA lists corporate and associate corporate membership.</p>
                </article>
                <article class="editorial-card">
                    <h3>Professional</h3>
                    <p>AIMA professional members, including honorary fellows, fellows, members and associate members, qualify if they work in one of QMA’s three districts and their subscriptions are up to date.</p>
                </article>
                <article class="editorial-card membership-individual">
                    <h3>Ordinary individual</h3>
                    <p>QMA lists four ways to qualify.</p>
                    <ul>
                        <li>A university degree plus at least five years of management experience in the corporate sector, an educational institution or a substantial business you own.</li>
                        <li>At least 15 years of management experience in the corporate sector or a substantial business you own, if you do not hold a degree.</li>
                        <li>An MBA or equivalent qualification while working in an executive role or running your own business.</li>
                        <li>A professional degree plus three years of executive experience.</li>
                    </ul>
                </article>
                <article class="editorial-card">
                    <h3>Student</h3>
                    <p>Students aged 18 or older who study management or engineering at a recognised institution may qualify.</p>
                </article>
                <article class="editorial-card">
                    <h3>Honorary</h3>
                    <p>The committee may invite people who have made outstanding contributions to management.</p>
                </article>
                <article class="editorial-card">
                    <h3>Life</h3>
                    <p>Eligible organisation and ordinary individual members can enrol for life by paying ten times the annual subscription in a single payment.</p>
                </article>
            </div>
        </section>

        <section class="section membership">
            <div class="shell membership-grid">
                <div>
                    <h2>Ask about joining</h2>
                    <p>Tell the Secretary which category you are interested in. QMA can confirm the application steps, fees and documents for your category.</p>
                </div>
                <div class="flex lg:justify-end">
                    <a class="button button-gold" href="{{ route('contact', ['topic' => 'membership']) }}#enquiry">Send a membership enquiry <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    </main>

    <x-site-footer />
</x-layout>
