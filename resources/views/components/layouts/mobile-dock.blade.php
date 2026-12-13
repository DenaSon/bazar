<nav id="bazar-mobile-dock" aria-label="{{ __('ui.mobile_navigation') }}"
    x-data="{ section: window.location.hash }"
    x-on:hashchange.window="section = window.location.hash"
    class="dock dock-lg bazar-dock z-40 md:hidden">
    <a href="{{ route('home') }}"
        @if (request()->routeIs('home')) x-bind:aria-current="!['#discover', '#market'].includes(section) ? 'page' : null" @endif>
        <x-icon name="o-home" class="size-5" aria-hidden="true" />
        <span class="dock-label">{{ __('ui.dock_home') }}</span>
    </a>
    <a href="{{ route('home') }}#discover"
        @if (request()->routeIs('home')) x-bind:aria-current="section === '#discover' ? 'location' : null" @endif>
        <x-icon name="o-squares-2x2" class="size-5" aria-hidden="true" />
        <span class="dock-label">{{ __('ui.dock_categories') }}</span>
    </a>
    @php($startRoute = auth()->check() ? (auth()->user()->hasVerifiedEmail() ? 'dashboard' : 'verification.notice') : 'register')
    @can('create', \App\Models\Listing::class)
        @php($startRoute = 'listings.create')
    @endcan
    <a href="{{ route($startRoute) }}" class="bazar-dock-action"
        @if (request()->routeIs($startRoute)) aria-current="page" @endif>
        <span class="grid size-9 place-items-center rounded-xl bg-primary text-primary-content">
            <x-icon :name="auth()->check() ? 'o-squares-plus' : 'o-plus'" class="size-5" aria-hidden="true" />
        </span>
        <span class="dock-label">{{ $startRoute === 'listings.create' ? __('listing.create') : __('ui.dock_start') }}</span>
    </a>
    <a href="{{ route('home') }}#market"
        @if (request()->routeIs('home')) x-bind:aria-current="section === '#market' ? 'location' : null" @endif>
        <x-icon name="o-building-storefront" class="size-5" aria-hidden="true" />
        <span class="dock-label">{{ __('ui.dock_market') }}</span>
    </a>
    <a href="{{ route(auth()->check() ? 'profile' : 'login') }}"
        @if (request()->routeIs('profile', 'login')) aria-current="page" @endif>
        <x-icon name="o-user-circle" class="size-5" aria-hidden="true" />
        <span class="dock-label">{{ __('ui.dock_account') }}</span>
    </a>
</nav>
