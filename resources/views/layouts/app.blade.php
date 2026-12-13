<x-layouts.base :title="$title ?? null" :description="$description ?? null">
    <main id="main-content" tabindex="-1" class="mx-auto w-full max-w-screen-2xl px-4 py-6 sm:px-6 lg:px-10">
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>
</x-layouts.base>
