<div class="relative shrink-0" x-data="{ open: false }"
    x-on:click.outside="open = false"
    x-on:keydown.escape.window="if (open) { open = false; $refs.toggle.focus() }">
    <x-button class="btn-ghost !min-h-11 !rounded-xl gap-2 px-2 sm:px-3"
        :aria-label="__('account.dashboard')" aria-controls="bazar-account-navigation" aria-expanded="false"
        x-bind:aria-expanded="open.toString()" x-ref="toggle" x-on:click="open = !open">
        <x-icon name="o-user-circle" class="size-6" aria-hidden="true" />
        <span class="hidden sm:inline">{{ __('account.dashboard') }}</span>
        <x-icon name="o-chevron-down" class="hidden size-4 sm:block" aria-hidden="true" />
    </x-button>
    <div id="bazar-account-navigation" x-cloak x-show="open" x-transition.opacity.duration.150ms data-home-motion
        class="absolute end-0 top-full z-50 mt-2 w-56 max-w-[calc(100vw-2rem)] rounded-2xl border border-base-300 bg-base-100 p-2 shadow-lg">
        <div class="border-b border-base-300 px-3 py-2">
            <p class="break-words font-semibold">{{ auth()->user()->name }}</p>
        </div>
        <nav class="mt-1 grid gap-1" aria-label="{{ __('account.dashboard') }}">
            @if (auth()->user()->hasVerifiedEmail())
                <a href="{{ route('dashboard') }}" wire:navigate class="btn btn-ghost min-h-11 justify-start rounded-xl">{{ __('account.dashboard') }}</a>
            @else
                <a href="{{ route('verification.notice') }}" wire:navigate class="btn btn-ghost min-h-11 justify-start rounded-xl">{{ __('account.verify_email') }}</a>
            @endif
            @can('create', \App\Models\Listing::class)
                <a href="{{ route('listings.create') }}" wire:navigate class="btn btn-ghost min-h-11 justify-start rounded-xl">{{ __('listing.create') }}</a>
            @endcan
            @can('viewOwn', \App\Models\Listing::class)
                <a href="{{ route('listings.mine') }}" wire:navigate class="btn btn-ghost min-h-11 justify-start rounded-xl">{{ __('listing.my_listings') }}</a>
            @endcan
            @can('viewAny', \App\Models\Listing::class)
                <a href="{{ route('admin.listings') }}" wire:navigate class="btn btn-ghost min-h-11 justify-start rounded-xl">{{ __('listing.admin_listings') }}</a>
            @endcan
            @can('manage-taxonomy')
                <a href="{{ route('admin.taxonomy') }}" wire:navigate class="btn btn-ghost min-h-11 justify-start rounded-xl">{{ __('taxonomy.admin') }}</a>
            @endcan
            <a href="{{ route('profile') }}" wire:navigate class="btn btn-ghost min-h-11 justify-start rounded-xl">{{ __('account.profile') }}</a>
            <form method="POST" action="{{ route('logout') }}" class="border-t border-base-300 pt-1">
                @csrf
                <x-button type="submit" :label="__('account.logout')" icon="o-arrow-right-on-rectangle" class="btn-ghost min-h-11 w-full justify-start rounded-xl text-error" />
            </form>
        </nav>
    </div>
</div>
