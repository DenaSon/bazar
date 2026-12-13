<nav aria-label="{{ __('home.section_navigation') }}" x-data="{
        open: false,
        active: window.location.hash.slice(1),
        syncActive() {
            if (this.open) return;
            if (window.scrollY <= 1) {
                this.active = '';
                return;
            }
            const threshold = Math.max(112, this.$el.getBoundingClientRect().bottom + 24);
            let current = '';
            for (const section of ['discover', 'how-it-works', 'market', 'sellers', 'faq']) {
                const element = document.getElementById(section);
                if (element && element.getBoundingClientRect().top <= threshold) current = section;
            }
            if (window.scrollY > 0 && window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 2) current = 'faq';
            this.active = current;
        }
    }"
    x-on:scroll.window.debounce.75ms="syncActive()"
    x-on:resize.window.debounce.100ms="syncActive()"
    x-on:hashchange.window="active = window.location.hash.slice(1)"
    x-on:keydown.escape.window="if (open) { open = false; $refs.toggle.focus() }"
    x-on:click.outside="open = false"
    class="home-section-nav sticky top-2 z-20 rounded-2xl border border-base-300 p-2 sm:top-3">
    @php($sections = ['discover' => 'nav_discover', 'how-it-works' => 'nav_paths', 'market' => 'nav_market', 'sellers' => 'nav_sellers', 'faq' => 'nav_faq'])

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
            data-home-motion class="absolute start-0 end-0 top-full mt-2 max-h-[60vh] space-y-1 overflow-y-auto rounded-2xl border border-base-300 bg-base-100 p-2 shadow-lg">
            @foreach ($sections as $section => $label)
                <li><a href="#{{ $section }}" class="btn btn-ghost w-full justify-start !rounded-xl"
                    x-bind:class="active === '{{ $section }}' && '!bg-primary/10 !text-primary'"
                    x-bind:aria-current="active === '{{ $section }}' ? 'location' : null"
                    x-on:click="active = '{{ $section }}'; open = false; $refs.toggle.focus({ preventScroll: true })">{{ __('home.'.$label) }}</a></li>
            @endforeach
        </ul>
    </div>
</nav>
