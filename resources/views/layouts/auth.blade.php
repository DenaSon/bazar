<x-layouts.base :title="$title ?? null">
    <main id="main-content" tabindex="-1" class="mx-auto flex min-h-[calc(100vh-5rem)] w-full max-w-md flex-col justify-center px-4 py-8 sm:px-6">
        <x-card class="border border-base-300">
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </x-card>
    </main>
</x-layouts.base>
