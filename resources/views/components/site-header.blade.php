<header class="site-header">
    <div class="shell header-row">
        <x-brand />
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" hidden>
            <span class="menu-glyph" aria-hidden="true"></span><span>Menu</span>
        </button>
        <nav id="site-navigation" aria-label="Main navigation">
            @foreach (config('qma.navigation') as $item)
                <a href="{{ route($item['route']) }}{{ isset($item['anchor']) ? '#'.$item['anchor'] : '' }}"
                    @if (!isset($item['anchor']) && request()->routeIs($item['route'])) aria-current="page" @endif
                    @if ($item['route'] === 'membership') class="nav-membership" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>
    </div>
</header>
