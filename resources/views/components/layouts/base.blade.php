@props(['title' => null, 'description' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ config('app.supported_locales.'.app()->getLocale().'.direction', 'ltr') }}" data-theme="bazar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <script>
        // Initialize Mary UI's persisted theme before CSS paints.
        try {
            let theme = JSON.parse(localStorage.getItem('mary-theme') || 'null');
            if (!['bazar', 'bazar-dark'].includes(theme)) {
                theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'bazar-dark' : 'bazar';
            }
            localStorage.setItem('mary-theme', JSON.stringify(theme));
            localStorage.setItem('mary-class', JSON.stringify(theme === 'bazar-dark' ? 'dark' : 'light'));
            document.documentElement.dataset.theme = theme;
        } catch (_) {
            // Keep the server-rendered theme when storage is unavailable.
        }
    </script>
    <title>{{ $title ?? config('app.name') }}</title>
    @if (filled($description))
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="icon" type="image/svg+xml" href="{{ asset('bazar-mark.svg') }}">
    {{-- Resolve the same versioned font URL used by Vite's stylesheet, only for RTL locales. --}}
    @if (config('app.supported_locales.'.app()->getLocale().'.direction') === 'rtl')
        <link rel="preload" href="{{ Vite::asset('resources/fonts/Vazirmatn-variable.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body @class(['min-h-screen bg-base-200 text-base-content', 'bazar-has-dock' => ! request()->routeIs('admin.*')])>
    <a href="#main-content" class="sr-only z-50 focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:rounded-field focus:bg-base-100 focus:p-3 focus:outline-2 focus:outline-primary">
        {{ __('ui.skip_to_content') }}
    </a>

    <header class="bazar-header">
        <x-nav class="bazar-nav">
            <x-slot:brand class="min-w-0">
                <a href="{{ url('/') }}" wire:navigate class="inline-flex shrink-0 items-center gap-1.5 text-lg font-extrabold text-primary sm:gap-2 sm:text-xl">
                    <img src="{{ asset('bazar-mark.svg') }}" alt="" width="32" height="32" class="size-8 shrink-0 rounded-xl">
                    {{ __('ui.home_title') }}
                </a>
            </x-slot:brand>
            <x-slot:actions class="!gap-1.5 min-w-0 justify-end sm:!gap-3">
                <livewire:locale-switcher />
                <x-theme-toggle id="bazar-theme" light-theme="bazar" dark-theme="bazar-dark"
                    class="bazar-theme-toggle shrink-0" :aria-label="__('ui.toggle_theme')" :title="__('ui.toggle_theme')" data-testid="theme-toggle" />
                @auth
                    @include('components.layouts.account-navigation')
                @else
                    <x-button :link="route('login')" :aria-label="__('account.login')" class="btn-primary !min-h-11 !rounded-xl px-2 sm:px-3">
                        <x-icon name="o-user-circle" class="size-5" aria-hidden="true" />
                        <span class="hidden sm:inline">{{ __('account.login') }}</span>
                    </x-button>
                @endauth
            </x-slot:actions>
        </x-nav>
    </header>

    {{ $slot }}

    @unless (request()->routeIs('admin.*'))
        @include('components.layouts.mobile-dock')
    @endunless

    <x-toast position="toast-top toast-end" />
    @livewireScripts
</body>
</html>
