<nav aria-label="{{ __('home.section_navigation') }}" x-data="{ open: false }"
    x-on:keydown.escape.window="if (open) { open = false; $refs.toggle.focus() }"
    class="rounded-box border border-base-300 bg-base-100 p-2">
    @php($sections = ['how-it-works' => 'nav_paths', 'discover' => 'nav_discover', 'market' => 'nav_market', 'sellers' => 'nav_sellers', 'faq' => 'nav_faq'])

    <ul class="hidden flex-wrap gap-2 sm:flex">
        @foreach ($sections as $section => $label)
            <li><a href="#{{ $section }}" class="btn btn-ghost btn-sm">{{ __('home.'.$label) }}</a></li>
        @endforeach
    </ul>

    <div class="sm:hidden">
        <x-button :label="__('home.section_navigation')" icon="o-bars-3" class="btn-ghost w-full justify-start"
            x-ref="toggle" x-on:click="open = !open" aria-expanded="false"
            x-bind:aria-expanded="open.toString()" aria-controls="home-mobile-navigation" />
        <ul id="home-mobile-navigation" x-cloak x-show="open" x-transition.opacity.duration.150ms
            data-home-motion class="mt-1 space-y-1">
            @foreach ($sections as $section => $label)
                <li><a href="#{{ $section }}" class="btn btn-ghost w-full justify-start" x-on:click="open = false; $refs.toggle.focus()">{{ __('home.'.$label) }}</a></li>
            @endforeach
        </ul>
    </div>
</nav>
