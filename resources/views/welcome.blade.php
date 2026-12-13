@extends('layouts.app', ['title' => __('home.meta_title'), 'description' => __('home.meta_description')])

@section('content')
    <div class="mx-auto max-w-6xl space-y-8 pb-4 sm:space-y-12" data-testid="homepage">
        @include('home.navigation')

        <section id="intro" aria-labelledby="home-hero-title">
            <x-card class="border border-base-300 !p-6 sm:!p-10">
                <div class="grid items-center gap-8 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
                    <div class="min-w-0 space-y-5">
                        <x-badge :value="__('home.eyebrow')" class="badge-outline badge-primary h-auto whitespace-normal py-2" />
                        <h1 id="home-hero-title" class="text-3xl font-extrabold leading-tight sm:text-5xl">
                            {{ __('home.hero_title') }}
                        </h1>
                        <p class="max-w-2xl text-base leading-relaxed text-base-content/80 sm:text-lg">{{ __('home.hero_description') }}</p>
                        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                            @auth
                                <x-button :label="__('account.dashboard')" :link="route('dashboard')" class="btn-primary" no-wire-navigate />
                            @else
                                <x-button :label="__('account.register')" :link="route('register')" class="btn-primary" no-wire-navigate />
                            @endauth
                            <x-button :label="__('home.explore')" link="#how-it-works" class="btn-outline" no-wire-navigate />
                        </div>
                        <p class="text-sm leading-relaxed text-base-content/70">{{ __('home.availability') }}</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        @foreach (['classifieds' => 'o-megaphone', 'marketplace' => 'o-building-storefront'] as $path => $icon)
                            <div class="flex items-start gap-4 rounded-box border border-base-300 bg-base-200 p-4">
                                <span class="grid size-12 shrink-0 place-items-center rounded-box bg-primary/10 text-primary">
                                    <x-icon :name="$icon" class="size-6" aria-hidden="true" />
                                </span>
                                <div class="min-w-0">
                                    <p class="font-bold">{{ __('home.'.$path.'_title') }}</p>
                                    <p class="mt-1 text-sm leading-relaxed text-base-content/80">{{ __('home.'.$path.'_summary') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </x-card>
        </section>

        <section id="how-it-works" class="scroll-mt-6 space-y-4" aria-labelledby="home-paths-title">
            <h2 id="home-paths-title" class="text-2xl font-bold">{{ __('home.paths_title') }}</h2>
            <p class="max-w-3xl leading-relaxed text-base-content/80">{{ __('home.paths_description') }}</p>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach (['classifieds' => 'o-megaphone', 'marketplace' => 'o-shopping-bag'] as $path => $icon)
                    <x-card :id="'home-path-'.$path" class="border border-base-300">
                        <x-icon :name="$icon" class="mb-3 size-8 text-primary" aria-hidden="true" />
                        <h3 class="text-xl font-bold">{{ __('home.'.$path.'_title') }}</h3>
                        <p class="mt-2 leading-relaxed text-base-content/80">{{ __('home.'.$path.'_description') }}</p>
                        <ol class="mt-4 space-y-3">
                            @foreach ([1, 2, 3] as $step)
                                <li class="flex items-start gap-3">
                                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-primary/10 text-sm font-bold text-primary" aria-hidden="true">{{ $step }}</span>
                                    <span class="leading-relaxed">{{ __('home.'.$path.'_step_'.$step) }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </x-card>
                @endforeach
            </div>
        </section>

        <section id="discover" class="scroll-mt-6 space-y-4" aria-labelledby="home-discover-title">
            <h2 id="home-discover-title" class="text-2xl font-bold">{{ __('home.discover_title') }}</h2>
            <p class="max-w-3xl leading-relaxed text-base-content/80">{{ __('home.discover_description') }}</p>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6" role="list">
                @foreach (['property' => 'o-home-modern', 'vehicles' => 'o-truck', 'digital' => 'o-device-phone-mobile', 'home_goods' => 'o-home', 'jobs' => 'o-briefcase', 'services' => 'o-wrench-screwdriver'] as $category => $icon)
                    <div role="listitem" class="flex min-w-0 flex-col items-center gap-2 rounded-box border border-base-300 bg-base-100 p-4 text-center">
                        <x-icon :name="$icon" class="size-7 text-primary" aria-hidden="true" />
                        <span class="text-sm font-medium">{{ __('home.category_'.$category) }}</span>
                    </div>
                @endforeach
            </div>
            <x-card class="border border-base-300">
                <div class="flex items-start gap-3">
                    <x-icon name="o-map-pin" class="size-7 shrink-0 text-primary" aria-hidden="true" />
                    <div class="min-w-0">
                        <h3 class="font-bold">{{ __('home.local_title') }}</h3>
                        <p class="mt-1 leading-relaxed text-base-content/80">{{ __('home.local_description') }}</p>
                    </div>
                </div>
            </x-card>
        </section>

        <section id="market" class="scroll-mt-6 space-y-4" aria-labelledby="home-market-title">
            <h2 id="home-market-title" class="text-2xl font-bold">{{ __('home.market_title') }}</h2>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach (['listings' => 'o-rectangle-stack', 'shops' => 'o-building-storefront'] as $section => $icon)
                    <x-card :id="'home-preview-'.$section" class="border border-base-300">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-lg font-bold">{{ __('home.'.$section.'_title') }}</h3>
                            <x-badge :value="__('home.in_development')" class="badge-ghost h-auto whitespace-normal py-1" />
                        </div>
                        <div class="mt-4 rounded-box border border-dashed border-base-300 bg-base-200 p-6 text-center">
                            <x-icon :name="$icon" class="mx-auto mb-2 size-8 text-primary" aria-hidden="true" />
                            <p class="leading-relaxed text-base-content/80">{{ __('home.'.$section.'_empty') }}</p>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </section>

        <section id="sellers" class="scroll-mt-6" aria-labelledby="home-seller-title">
            <x-card class="border border-base-300 !bg-base-100">
                <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                    <div class="max-w-3xl space-y-2">
                        <h2 id="home-seller-title" class="text-2xl font-bold">{{ __('home.seller_title') }}</h2>
                        <p class="leading-relaxed text-base-content/80">{{ __('home.seller_description') }}</p>
                    </div>
                    @auth
                        <x-button :label="__('account.profile')" :link="route('profile')" class="btn-primary shrink-0" no-wire-navigate />
                    @else
                        <x-button :label="__('home.create_account')" :link="route('register')" class="btn-primary shrink-0" no-wire-navigate />
                    @endauth
                </div>
            </x-card>
        </section>

        @include('home.faq')
        @include('home.footer')
    </div>
@endsection
