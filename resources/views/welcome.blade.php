@extends('layouts.app', ['title' => __('home.meta_title'), 'description' => __('home.meta_description')])

@section('content')
    <div class="bazar-home mx-auto max-w-6xl space-y-8 pb-6 sm:space-y-14" data-testid="homepage">
        @include('home.navigation')

        <section id="intro" aria-labelledby="home-hero-title">
            <x-card id="home-hero" class="home-hero market-hero relative isolate overflow-hidden border-0 !rounded-[2rem] !bg-[#0b4242] !text-white !p-6 sm:!p-10 lg:!p-12">
                <div class="pointer-events-none absolute -end-24 -top-32 size-96 rounded-full border-[40px] border-white/5" aria-hidden="true"></div>
                <div class="relative grid items-center gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
                    <div class="min-w-0 space-y-5">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :value="__('home.eyebrow')" class="!border-white/20 !bg-white/10 !text-white h-auto whitespace-normal rounded-full px-3 py-2 font-semibold" />
                            <span class="inline-flex items-center gap-1.5 text-sm text-teal-100">
                                <x-icon name="o-map-pin" class="size-4" aria-hidden="true" />
                                {{ __('home.country') }}
                            </span>
                        </div>
                        <h1 id="home-hero-title" class="home-display text-4xl font-extrabold sm:text-5xl lg:text-6xl">
                            {{ __('home.hero_title') }}
                        </h1>
                        <p class="max-w-xl text-base leading-loose text-teal-50/90 sm:text-lg">{{ __('home.hero_description') }}</p>
                        <div class="flex flex-wrap gap-3">
                            @auth
                                <x-button :label="auth()->user()->hasVerifiedEmail() ? __('account.dashboard') : __('account.verify_email')" :link="auth()->user()->hasVerifiedEmail() ? route('dashboard') : route('verification.notice')" icon="o-user-circle" class="!border-white !bg-white !text-teal-950 !h-auto min-h-12 !rounded-xl px-5 py-3 whitespace-normal" no-wire-navigate />
                            @else
                                <x-button :label="__('account.register')" :link="route('register')" icon="o-plus" class="!border-white !bg-white !text-teal-950 !h-auto min-h-12 !rounded-xl px-5 py-3 whitespace-normal" no-wire-navigate />
                            @endauth
                            <x-button :label="__('home.explore')" link="#discover" icon="o-squares-2x2" class="!border-white/40 !bg-white/10 !text-white !h-auto min-h-12 !rounded-xl px-5 py-3 whitespace-normal" no-wire-navigate />
                        </div>
                        <p class="flex items-start gap-2 text-sm leading-relaxed text-teal-50/85">
                            <x-icon name="o-information-circle" class="mt-0.5 size-5 shrink-0" aria-hidden="true" />{{ __('home.availability') }}
                        </p>
                    </div>
                    <div class="grid min-w-0 grid-cols-2 gap-3 lg:grid-cols-1">
                        @foreach (['classifieds' => 'o-megaphone', 'marketplace' => 'o-building-storefront'] as $path => $icon)
                            <a href="{{ $loop->first ? '#discover' : '#market' }}" class="group relative isolate flex min-w-0 flex-col overflow-hidden rounded-[1.5rem] border border-white/15 bg-white/10 p-4 text-white transition-colors hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white sm:p-6 lg:flex-row lg:items-center lg:gap-5">
                                <div class="pointer-events-none absolute -end-10 -top-10 size-40 rounded-full border-[24px] border-white/5" aria-hidden="true"></div>
                                <span class="mb-3 grid size-12 shrink-0 place-items-center rounded-2xl {{ $loop->first ? 'bg-teal-200 text-teal-950' : 'bg-amber-100 text-amber-950' }} sm:size-16 lg:mb-0">
                                    <x-icon :name="$icon" class="size-7 sm:size-9" aria-hidden="true" />
                                </span>
                                <div class="relative min-w-0 flex-1">
                                    <h2 class="text-base font-bold leading-relaxed sm:text-xl">{{ __('home.'.$path.'_title') }}</h2>
                                    <p class="mt-1 text-xs leading-relaxed text-teal-50/85 sm:text-sm">{{ __('home.'.$path.'_summary') }}</p>
                                </div>
                                <x-icon name="o-arrow-up-right" class="mt-3 size-4 shrink-0 opacity-80 lg:mt-0" aria-hidden="true" />
                            </a>
                        @endforeach
                    </div>
                </div>
            </x-card>
        </section>

        @include('home.categories')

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
