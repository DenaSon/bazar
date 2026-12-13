<section id="discover" class="home-section space-y-5" aria-labelledby="home-discover-title"
    x-data="{
        query: '',
        matches(label) {
            return label.normalize('NFC').toLocaleLowerCase().includes(this.query.trim().normalize('NFC').toLocaleLowerCase());
        },
        get hasResults() {
            return Array.from(this.$el.querySelectorAll('[data-category-name]')).some(item => this.matches(item.dataset.categoryName));
        }
    }">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <h2 id="home-discover-title" class="home-section-title text-2xl font-extrabold sm:text-4xl">{{ __('home.discover_title') }}</h2>
                <x-badge :value="__('home.category_preview')" class="badge-primary badge-soft h-auto whitespace-normal py-1" />
            </div>
            <p class="max-w-xl text-sm leading-relaxed text-base-content/75">{{ __('home.discover_description') }}</p>
        </div>
        <div class="market-category-search w-full shrink-0 sm:w-72">
            <x-input icon="o-magnifying-glass" x-model="query" maxlength="80"
                :aria-label="__('home.category_search')" :placeholder="__('home.category_search')" class="!h-12 !rounded-xl" />
        </div>
    </div>

    <div class="grid grid-cols-3 gap-2 sm:gap-4 lg:grid-cols-6" role="list">
        @foreach ([
            'property' => ['o-home-modern', 'teal'],
            'vehicles' => ['o-truck', 'blue'],
            'digital' => ['o-device-phone-mobile', 'violet'],
            'home_goods' => ['o-home', 'rose'],
            'jobs' => ['o-briefcase', 'amber'],
            'services' => ['o-wrench-screwdriver', 'cyan'],
        ] as $category => [$icon, $tone])
            <div role="listitem" data-tone="{{ $tone }}" data-category-name="{{ __('home.category_'.$category) }}"
                x-show="matches($el.dataset.categoryName)"
                class="market-category relative isolate flex min-w-0 flex-col items-center justify-start gap-3 rounded-2xl border p-3 text-center sm:p-5">
                <div class="pointer-events-none absolute -end-6 -top-6 size-24 rounded-full bg-current opacity-[0.025]" aria-hidden="true"></div>
                <span class="market-category-icon grid size-12 place-items-center rounded-2xl sm:size-16">
                    <x-icon :name="$icon" class="size-7 sm:size-9" aria-hidden="true" />
                </span>
                <span class="break-words text-xs font-bold leading-relaxed sm:text-sm">{{ __('home.category_'.$category) }}</span>
            </div>
        @endforeach
    </div>
    <div role="status" x-cloak x-show="!hasResults" class="rounded-2xl border border-base-300 bg-base-100 p-6 text-center">
        <x-icon name="o-magnifying-glass" class="mx-auto mb-2 size-8 text-primary" aria-hidden="true" />
        <p>{{ __('home.category_no_results') }}</p>
        <x-button :label="__('home.category_clear')" class="btn-ghost btn-sm mt-2" x-on:click="query = ''" />
    </div>

    <div class="flex items-start gap-3 rounded-2xl border border-base-300 bg-base-100 p-4 sm:items-center sm:p-5">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary/10 text-primary">
            <x-icon name="o-map-pin" class="size-6" aria-hidden="true" />
        </span>
        <div class="min-w-0">
            <h3 class="font-bold">{{ __('home.local_title') }}</h3>
            <p class="mt-1 text-sm leading-relaxed text-base-content/75">{{ __('home.local_description') }}</p>
        </div>
    </div>
</section>
