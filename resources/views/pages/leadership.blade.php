@php
    $members = $terms[$term];
    $current = $term === array_key_first($terms);
@endphp

<x-layout :title="$current ? 'Leadership | Quilon Management Association' : 'Leadership '.$term.' | Quilon Management Association'"
    :description="$current ? 'Meet QMA’s office bearers and executive committee and browse previous committee terms.' : 'Browse Quilon Management Association’s office bearers and committee members for '.$term.'.'"
    :canonical-query="$current ? [] : ['term' => $term]">
    <x-site-header />

    <main id="main">
        @if ($current)
            <x-page-hero title="QMA leadership"
                description="Meet the current office bearers and executive committee of Quilon Management Association."
                image="committee.jpg" alt="Quilon Management Association group at the 2026–27 installation programme" :height="492" />
        @else
            <x-page-hero title="QMA leadership" description="Browse the association’s record of office bearers and committee members from previous terms." />
        @endif

        <section class="section shell" id="committee">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">{{ $current ? 'Current committee' : 'Committee archive' }}</p>
                    <h2>{{ $term }}</h2>
                </div>
                <form action="{{ route('leadership') }}#committee" method="get" class="term-picker">
                    <label for="term">Committee term</label>
                    <div>
                        <select name="term" id="term">
                            @foreach ($terms as $year => $roster)
                                <option value="{{ $year }}" @selected($term === $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="button button-dark">View term</button>
                    </div>
                </form>
            </div>

            @if ($current)
                <ul class="phase-three-grid officer-grid" aria-label="Office bearers">
                    @foreach (array_slice($members, 0, 9) as [$name, $role])
                        <li class="editorial-card officer-card">
                            <p>{{ $role }}</p>
                            <h3>{{ $name }}</h3>
                        </li>
                    @endforeach
                </ul>
                <h3 class="directory-title">Other committee members</h3>
            @endif

            <table class="directory-table" aria-label="{{ $current ? 'Other committee members' : 'Committee archive' }}">
                <thead><tr><th scope="col">Name</th><th scope="col">Role</th></tr></thead>
                <tbody>
                    @foreach ($current ? array_slice($members, 9) : $members as [$name, $role])
                        <tr><td>{{ $name }}</td><td>{{ $role }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>

    <x-site-footer />
</x-layout>
