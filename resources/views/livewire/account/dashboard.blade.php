<div class="mx-auto max-w-4xl space-y-6">
    <x-header :title="__('account.dashboard')" use-h1 class="!mb-4" />
    <x-card class="!rounded-[1.75rem] !bg-primary !text-primary-content !p-6 sm:!p-10">
        <span class="mb-5 grid size-14 place-items-center rounded-2xl bg-white/15">
            <x-icon name="o-user-circle" class="size-8" aria-hidden="true" />
        </span>
        <h2 class="break-words text-2xl font-extrabold leading-relaxed sm:text-3xl">{{ __('account.welcome', ['name' => auth()->user()->name]) }}</h2>
        <p class="mt-2 leading-loose">{{ __('account.dashboard_hint') }}</p>
    </x-card>

    @can('create', \App\Models\Listing::class)
        <x-card id="dashboard-listings" class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold">{{ __('listing.create') }}</h2>
                    <p class="mt-1 text-sm leading-relaxed text-base-content/75">{{ __('listing.subtitle') }}</p>
                </div>
                <x-button :label="__('listing.create')" icon="o-plus" :link="route('listings.create')" class="btn-primary min-h-11 shrink-0 rounded-xl" />
            </div>
        </x-card>
    @endcan

    @can('viewOwn', \App\Models\Listing::class)
        <x-button :label="__('listing.my_listings')" icon="o-rectangle-stack" :link="route('listings.mine')" class="btn-outline min-h-11 rounded-xl" />
    @endcan
    @can('viewAny', \App\Models\Listing::class)
        <x-button :label="__('listing.admin_listings')" icon="o-clipboard-document-check" :link="route('admin.listings')" class="btn-outline min-h-11 rounded-xl" />
    @endcan

    @if ($imageListings->isNotEmpty())
        <x-card id="dashboard-listing-images" class="account-surface border border-base-300 !rounded-[1.5rem] !p-5">
            <h2 class="mb-3 text-lg font-bold">{{ __('listing.recent_pending') }}</h2>
            <div class="grid gap-2">
                @foreach ($imageListings as $imageListing)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-base-300 p-3">
                        <p class="min-w-0 break-words font-medium">{{ $imageListing->title }}</p>
                        <x-button :label="__('listing.manage_images')" :link="route('listings.images', $imageListing)" icon="o-photo" class="btn-outline min-h-11 rounded-xl" />
                    </div>
                @endforeach
            </div>
        </x-card>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <x-card id="dashboard-profile" class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-6">
            <x-icon name="o-identification" class="mb-3 size-8 text-primary" aria-hidden="true" />
            <h2 class="text-lg font-bold">{{ __('account.personal_details') }}</h2>
            <p dir="ltr" class="mt-2 break-all text-start text-sm text-base-content/75">{{ auth()->user()->email }}</p>
            <x-badge :value="__('account.verified')" class="badge-success badge-soft mt-3 h-auto whitespace-normal py-1" />
            <x-button :label="__('account.profile')" :link="route('profile')" class="btn-primary mt-5 min-h-11 w-full rounded-xl" />
        </x-card>

        <x-card id="dashboard-market" class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-6">
            <x-icon name="o-home-modern" class="mb-3 size-8 text-primary" aria-hidden="true" />
            <h2 class="text-lg font-bold">{{ __('ui.home_title') }}</h2>
            <p class="mt-2 leading-relaxed text-base-content/75">{{ __('home.availability') }}</p>
            <x-button :label="__('ui.back_to_home')" :link="route('home')" class="btn-outline mt-5 min-h-11 w-full rounded-xl" />
        </x-card>
    </div>
</div>
