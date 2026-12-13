<x-layouts.base :title="$title ?? null">
    <main id="main-content" tabindex="-1" class="bazar-account mx-auto grid w-full max-w-5xl items-center gap-6 px-4 py-6 sm:px-6 sm:py-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)] lg:gap-10">
        <aside class="hidden min-w-0 space-y-5 lg:block">
            <div class="rounded-[1.75rem] bg-primary p-8 text-primary-content">
                <img src="{{ asset('bazar-mark.svg') }}" alt="" width="48" height="48" class="mb-6 size-12 rounded-xl">
                <p class="text-3xl font-extrabold leading-relaxed">{{ __('home.hero_title') }}</p>
                <p class="mt-4 leading-loose">{{ __('home.hero_description') }}</p>
            </div>
            <p class="px-2 text-sm leading-relaxed text-base-content/75">{{ __('home.availability') }}</p>
        </aside>

        <div class="mx-auto w-full max-w-lg min-w-0">
            <x-card class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-8">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </x-card>
            <div class="mt-4 text-center">
                <a href="{{ route('home') }}" wire:navigate class="link link-hover inline-flex min-h-11 items-center gap-2 text-sm text-base-content/80">
                    <x-icon name="o-home" class="size-4" aria-hidden="true" />
                    {{ __('ui.back_to_home') }}
                </a>
            </div>
        </div>
    </main>
</x-layouts.base>
