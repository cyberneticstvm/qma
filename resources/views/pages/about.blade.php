<x-layout title="About QMA | Quilon Management Association" description="Learn about QMA’s history in Kollam, its AIMA affiliation, and how the association supports management professionals across three Kerala districts.">
    <x-site-header />

    <main id="main">
        <x-page-hero title="About QMA"
            description="Quilon Management Association has brought together professionals and organisations across three Kerala districts since 1986."
            image="convention.jpg" alt="Panellists at a Quilon Management Association annual convention" />

        <section class="section shell">
            <div class="page-intro">
                <div>
                    <p class="eyebrow">Our history &amp; purpose</p>
                    <h2>A forum for better management</h2>
                </div>
                <div class="page-copy">
                    <p>QMA began in 1986 as a local management association affiliated to the All India Management Association (AIMA). Based in Kollam, it serves individual and corporate members across Kollam, Alappuzha and Pathanamthitta.</p>
                    <p>The association helps members build practical management skills and discuss challenges they face in their organisations. It brings people from different industries together through lectures, workshops, seminars and conventions.</p>
                </div>
            </div>

            <div class="phase-three-grid">
                @foreach (config('qma.activities') as $activity)
                    <article class="editorial-card">
                        <h3>{{ $activity['title'] }}</h3>
                        <p>{{ $activity['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="section about">
            <div class="shell page-intro items-center">
                <figure class="intro-image">
                    <x-photo file="lamp-lighting.jpg" alt="Guests light a ceremonial lamp at a QMA programme" />
                    <figcaption>Opening ceremony at a QMA programme</figcaption>
                </figure>
                <div>
                    <p class="eyebrow">Our members</p>
                    <h2>A community across three districts</h2>
                    <p>QMA’s membership includes organisations, management professionals, individual executives and students. The association also recognises honorary and life members.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a class="text-link" href="{{ route('membership') }}">Explore membership <span aria-hidden="true">→</span></a>
                        <a class="text-link" href="{{ route('leadership') }}">Meet the committee <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-site-footer />
</x-layout>
