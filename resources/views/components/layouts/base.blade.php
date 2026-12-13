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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-base-200 text-base-content">
    <a href="#main-content" class="sr-only z-50 focus:not-sr-only focus:absolute focus:start-4 focus:top-4 focus:rounded-field focus:bg-base-100 focus:p-3 focus:outline-2 focus:outline-primary">
        {{ __('ui.skip_to_content') }}
    </a>

    <header>
        <x-nav>
            <x-slot:brand>
                <a href="{{ url('/') }}" wire:navigate class="inline-flex items-center gap-2 text-xl font-extrabold text-primary">
                    <span class="grid size-8 shrink-0 place-items-center rounded-xl bg-primary text-primary-content"><x-icon name="o-squares-2x2" class="size-5" aria-hidden="true" /></span>
                    {{ __('ui.home_title') }}
                </a>
            </x-slot:brand>
            <x-slot:actions class="!gap-2 min-w-0 flex-wrap justify-end">
                <livewire:locale-switcher />
                @auth
                    <x-button :label="__('account.profile')" :link="route('profile')" class="btn-ghost btn-sm" />
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-button type="submit" :label="__('account.logout')" class="btn-ghost btn-sm" />
                    </form>
                @else
                    <x-button :label="__('account.login')" :link="route('login')" class="btn-primary btn-sm" />
                @endauth
            </x-slot:actions>
        </x-nav>
    </header>

    {{ $slot }}

    <x-toast position="toast-top toast-end" />
    @livewireScripts
</body>
</html>
