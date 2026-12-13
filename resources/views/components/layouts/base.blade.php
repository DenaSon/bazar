@props(['title' => null, 'description' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ config('app.supported_locales.'.app()->getLocale().'.direction', 'ltr') }}" data-theme="bazar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @if (filled($description))
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="icon" type="image/svg+xml" href="{{ asset('bazar-mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-base-200 text-base-content">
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
                @auth
                    @include('components.layouts.account-navigation')
                @else
                    <x-button :label="__('account.login')" :link="route('login')" class="btn-primary !min-h-11 !rounded-xl px-3" />
                @endauth
            </x-slot:actions>
        </x-nav>
    </header>

    {{ $slot }}

    <x-toast position="toast-top toast-end" />
    @livewireScripts
</body>
</html>
