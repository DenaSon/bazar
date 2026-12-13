@extends('layouts.app', ['title' => __('home.meta_title'), 'description' => __('home.meta_description')])

@section('content')
    <div class="bazar-home mx-auto max-w-6xl space-y-12 pb-6 sm:space-y-20" data-testid="homepage">
        @include('home.navigation')

        <section id="intro" aria-labelledby="home-hero-title">
            <x-card id="home-hero" class="home-hero relative overflow-hidden !rounded-[2rem] border border-base-300 !p-6 sm:!p-10 lg:!p-14">
                <div class="relative grid items-center gap-10 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)]">
                    <div class="min-w-0 space-y-6">
                        <x-badge :value="__('home.eyebrow')" class="badge-primary badge-soft h-auto whitespace-normal rounded-full px-3 py-2 font-semibold" />
                        <h1 id="home-hero-title" class="home-display text-4xl font-extrabold sm:text-5xl lg:text-6xl">
                            {{ __('home.hero_title') }}
                        </h1>
                        <p class="max-w-xl text-base leading-loose text-base-content/75 sm:text-lg">{{ __('home.hero_description') }}</p>
                        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                            @auth
                                <x-button :label="auth()->user()->hasVerifiedEmail() ? __('account.dashboard') : __('account.verify_email')" :link="auth()->user()->hasVerifiedEmail() ? route('dashboard') : route('verification.notice')" class="btn-primary !h-auto min-h-12 !rounded-xl px-5 py-3 whitespace-normal" no-wire-navigate />
                            @else
                                <x-button :label="__('account.register')" :link="route('register')" class="btn-primary !h-auto min-h-12 !rounded-xl px-5 py-3 whitespace-normal" no-wire-navigate />
                            @endauth
                            <x-button :label="__('home.explore')" link="#how-it-works" class="btn-outline !h-auto min-h-12 !rounded-xl px-5 py-3 whitespace-normal" no-wire-navigate />
                        </div>
                        <p class="flex items-start gap-2 text-sm leading-relaxed text-base-content/75"><x-icon name="o-information-circle" class="mt-0.5 size-5 shrink-0 text-primary" aria-hidden="true" />{{ __('home.availability') }}</p>
                    </div>
                    <div class="grid min-w-0 gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        @foreach (['classifieds' => 'o-megaphone', 'marketplace' => 'o-building-storefront'] as $path => $icon)
                            <div class="{{ $loop->first ? 'bg-primary text-primary-content' : 'bg-neutral text-neutral-content' }} relative isolate min-w-0 overflow-hidden rounded-[1.5rem] p-5 sm:p-6">
                                <div class="pointer-events-none absolute -end-6 -top-8 size-36 rounded-full border-[18px] border-current opacity-10" aria-hidden="true"></div>
                                <span class="mb-5 grid size-12 place-items-center rounded-2xl bg-white/15">
                                    <x-icon :name="$icon" class="size-7" aria-hidden="true" />
                                </span>
                                <p class="text-xl font-bold">{{ __('home.'.$path.'_title') }}</p>
                                <p class="mt-2 text-sm leading-relaxed opacity-90">{{ __('home.'.$path.'_summary') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </x-card>
        </section>

        <section id="how-it-works" class="home-section space-y-5 sm:space-y-6" aria-labelledby="home-paths-title">
            <h2 id="home-paths-title" class="home-section-title text-2xl font-extrabold sm:text-4xl">{{ __('home.paths_title') }}</h2>
            <p class="max-w-3xl leading-relaxed text-base-content/80">{{ __('home.paths_description') }}</p>
            <div class="grid gap-4 md:grid-cols-2 md:gap-6">
                @foreach (['classifieds' => 'o-megaphone', 'marketplace' => 'o-shopping-bag'] as $path => $icon)
                    <x-card :id="'home-path-'.$path" class="home-panel border border-base-300 !rounded-[1.5rem] !p-6 sm:!p-8">
                        <span class="mb-5 grid size-14 place-items-center rounded-2xl bg-primary/10 text-primary">
                            <x-icon :name="$icon" class="size-7" aria-hidden="true" />
                        </span>
                        <h3 class="text-xl font-bold">{{ __('home.'.$path.'_title') }}</h3>
                        <p class="mt-2 leading-relaxed text-base-content/80">{{ __('home.'.$path.'_description') }}</p>
                        <ol class="mt-6 space-y-4">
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

        <section id="discover" class="home-section space-y-5 sm:space-y-6" aria-labelledby="home-discover-title">
            <h2 id="home-discover-title" class="home-section-title text-2xl font-extrabold sm:text-4xl">{{ __('home.discover_title') }}</h2>
            <p class="max-w-3xl leading-relaxed text-base-content/80">{{ __('home.discover_description') }}</p>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6" role="list">
                @foreach (['property' => 'o-home-modern', 'vehicles' => 'o-truck', 'digital' => 'o-device-phone-mobile', 'home_goods' => 'o-home', 'jobs' => 'o-briefcase', 'services' => 'o-wrench-screwdriver'] as $category => $icon)
                    <div role="listitem" class="flex min-w-0 flex-col items-center gap-3 rounded-2xl border border-base-300 bg-base-100 p-4 text-center sm:p-5">
                        <span class="grid size-12 place-items-center rounded-2xl bg-base-200 text-primary"><x-icon :name="$icon" class="size-7" aria-hidden="true" /></span>
                        <span class="text-sm font-medium">{{ __('home.category_'.$category) }}</span>
                    </div>
                @endforeach
            </div>
            <x-card id="home-location" class="home-panel border border-base-300 !rounded-[1.5rem] !p-6">
                <div class="flex items-start gap-4">
                    <x-icon name="o-map-pin" class="size-7 shrink-0 text-primary" aria-hidden="true" />
                    <div class="min-w-0">
                        <h3 class="font-bold">{{ __('home.local_title') }}</h3>
                        <p class="mt-1 leading-relaxed text-base-content/80">{{ __('home.local_description') }}</p>
                    </div>
                </div>
            </x-card>
        </section>

        <section id="market" class="home-section space-y-5 sm:space-y-6" aria-labelledby="home-market-title">
            <h2 id="home-market-title" class="home-section-title text-2xl font-extrabold sm:text-4xl">{{ __('home.market_title') }}</h2>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach (['listings' => 'o-rectangle-stack', 'shops' => 'o-building-storefront'] as $section => $icon)
                    <x-card :id="'home-preview-'.$section" class="home-panel border border-base-300 !rounded-[1.5rem] !p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-lg font-bold">{{ __('home.'.$section.'_title') }}</h3>
                            <x-badge :value="__('home.in_development')" class="badge-ghost h-auto whitespace-normal py-1" />
                        </div>
                        <div class="mt-5 grid min-h-40 content-center rounded-2xl bg-base-200 p-6 text-center">
                            <x-icon :name="$icon" class="mx-auto mb-2 size-8 text-primary" aria-hidden="true" />
                            <p class="leading-relaxed text-base-content/80">{{ __('home.'.$section.'_empty') }}</p>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </section>

        <section id="sellers" class="home-section" aria-labelledby="home-seller-title">
            <x-card id="home-seller" class="relative overflow-hidden !rounded-[1.75rem] !bg-neutral !text-neutral-content !p-6 sm:!p-10">
                <div class="pointer-events-none absolute -end-12 -top-12 size-56 rounded-full border-[30px] border-current opacity-5" aria-hidden="true"></div>
                <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="max-w-3xl space-y-2">
                        <h2 id="home-seller-title" class="home-section-title text-2xl font-extrabold sm:text-4xl">{{ __('home.seller_title') }}</h2>
                        <p class="leading-loose opacity-90">{{ __('home.seller_description') }}</p>
                    </div>
                    @auth
                        <x-button :label="__('account.profile')" :link="route('profile')" class="btn !h-auto min-h-12 shrink-0 !rounded-xl !bg-base-100 !text-base-content px-5 py-3 whitespace-normal" no-wire-navigate />
                    @else
                        <x-button :label="__('home.create_account')" :link="route('register')" class="btn !h-auto min-h-12 shrink-0 !rounded-xl !bg-base-100 !text-base-content px-5 py-3 whitespace-normal" no-wire-navigate />
                    @endauth
                </div>
            </x-card>
        </section>

        @include('home.faq')
        @include('home.footer')
    </div>
@endsection
