<footer class="rounded-[1.5rem] border border-base-300 bg-base-100 p-6 sm:p-8">
    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <a href="{{ route('home') }}" class="text-2xl font-extrabold text-primary">{{ __('ui.home_title') }}</a>
            <p class="mt-2 max-w-md text-sm leading-relaxed text-base-content/80">{{ __('home.footer_description') }}</p>
        </div>
        <nav aria-label="{{ __('home.footer_navigation') }}" class="flex flex-wrap items-start gap-3 sm:justify-end">
            <a href="#how-it-works" class="link link-hover">{{ __('home.nav_paths') }}</a>
            <a href="#faq" class="link link-hover">{{ __('home.nav_faq') }}</a>
            @auth
                <a href="{{ route('profile') }}" class="link link-hover">{{ __('account.profile') }}</a>
            @else
                <a href="{{ route('login') }}" class="link link-hover">{{ __('account.login') }}</a>
                <a href="{{ route('register') }}" class="link link-hover">{{ __('account.register') }}</a>
            @endauth
        </nav>
    </div>
    <p class="mt-6 border-t border-base-300 pt-5 text-xs leading-relaxed text-base-content/70">{{ __('home.footer_note') }}</p>
</footer>
