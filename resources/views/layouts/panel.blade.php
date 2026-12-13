<x-layouts.base :title="$title ?? null">
    <div @class([
        'bazar-account mx-auto grid w-full max-w-screen-2xl gap-6 px-4 py-6 sm:px-6 lg:px-10',
        'lg:grid-cols-[16rem_minmax(0,1fr)]' => isset($navigation),
    ])>
        @isset($navigation)
            <aside class="min-w-0">
                <x-card class="account-surface border border-base-300 !rounded-[1.5rem]">
                    {{ $navigation }}
                </x-card>
            </aside>
        @endisset

        <main id="main-content" tabindex="-1" class="min-w-0">
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </main>
    </div>
</x-layouts.base>
