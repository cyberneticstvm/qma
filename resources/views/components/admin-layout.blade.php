@props(['title', 'active' => null])

<x-layout :title="$title.' | QMA administration'" description="Quilon Management Association website administration." :noindex="true">
    <div class="admin-workspace">
        <aside class="admin-sidebar">
            <x-brand />
            <nav aria-label="Administration navigation">
                <a href="{{ route('admin.dashboard') }}" @if (!$active) class="admin-nav-active" aria-current="page" @endif>Overview</a>
            </nav>
            <div class="admin-sidebar-sections">
                <p>Content management</p>
                <nav aria-label="Content modules">
                    @foreach (\App\Enums\ContentKind::cases() as $kind)
                        <a href="{{ route('admin.cms.index', $kind->value) }}"
                            @if ($active === $kind) class="admin-nav-active" aria-current="location" @endif>{{ $kind->label() }}</a>
                    @endforeach
                </nav>
            </div>
            <div class="admin-sidebar-sections">
                <nav aria-label="Website">
                    <a href="{{ route('home') }}">View public website <span aria-hidden="true">↗</span></a>
                </nav>
            </div>
        </aside>

        <main id="main" class="admin-main">
            <div class="admin-topbar">
                <p>Website administration</p>
                <div class="admin-account">
                    <span>{{ auth('admin')->user()->name }}</span>
                    <form method="post" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="text-link" type="submit">Sign out</button>
                    </form>
                </div>
            </div>

            <div class="admin-content">
                @if (session('status'))
                    <p class="admin-notice cms-notice" role="status">{{ session('status') }}</p>
                @endif
                {{ $slot }}
            </div>
        </main>
    </div>
</x-layout>
