<nav aria-label="{{ __('home.section_navigation') }}" x-data="{ open: false, active: window.location.hash.slice(1) }"
    x-on:hashchange.window="active = window.location.hash.slice(1)"
    x-on:keydown.escape.window="if (open) { open = false; $refs.toggle.focus() }"
    x-on:click.outside="open = false"
    class="home-section-nav sticky top-2 z-20 rounded-2xl border border-base-300 p-2 sm:top-3">
    @php($sections = ['how-it-works' => 'nav_paths', 'discover' => 'nav_discover', 'market' => 'nav_market', 'sellers' => 'nav_sellers', 'faq' => 'nav_faq'])

    <ul class="hidden flex-wrap items-center justify-center gap-1 sm:flex">
        @foreach ($sections as $section => $label)
            <li>
                <a href="#{{ $section }}" class="btn btn-ghost btn-sm !rounded-xl px-4"
                    x-bind:class="active === '{{ $section }}' && '!bg-primary/10 !text-primary'"
                    x-bind:aria-current="active === '{{ $section }}' ? 'location' : null"
                    x-on:click="active = '{{ $section }}'">{{ __('home.'.$label) }}</a>
            </li>
        @endforeach
    </ul>

    <div class="sm:hidden">
        <x-button :label="__('home.section_navigation')" icon="o-bars-3" class="btn-ghost w-full justify-start !rounded-xl"
            x-ref="toggle" x-on:click="open = !open" aria-expanded="false"
            x-bind:aria-expanded="open.toString()" aria-controls="home-mobile-navigation" />
        <ul id="home-mobile-navigation" x-cloak x-show="open" x-transition.opacity.duration.150ms
            data-home-motion class="mt-1 space-y-1">
            @foreach ($sections as $section => $label)
                <li><a href="#{{ $section }}" class="btn btn-ghost w-full justify-start !rounded-xl"
                    x-bind:class="active === '{{ $section }}' && '!bg-primary/10 !text-primary'"
                    x-bind:aria-current="active === '{{ $section }}' ? 'location' : null"
                    x-on:click="active = '{{ $section }}'; open = false; $refs.toggle.focus()">{{ __('home.'.$label) }}</a></li>
            @endforeach
        </ul>
    </div>
</nav>
