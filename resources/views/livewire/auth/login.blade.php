<div>
    <x-header :title="__('account.login')" :subtitle="__('account.login_hint')" use-h1 class="!mb-4" />

    @if (session('account_status'))
        <x-alert class="alert-success mb-4" :title="session('account_status')" role="status" />
    @endif

    <x-form wire:submit="login" no-separator>
        <x-input :label="__('account.email')" :aria-label="__('account.email')" wire:model="email" type="email" autocomplete="email" dir="ltr" required />
        <x-password :label="__('account.password')" :aria-label="__('account.password')" wire:model="password" autocomplete="current-password" only-password required />
        <x-checkbox :label="__('account.remember')" wire:model="remember" />
        <x-button type="submit" :label="__('account.login')" spinner="login" class="btn-primary w-full" />
    </x-form>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-sm">
        <a href="{{ route('password.request') }}" wire:navigate class="link link-primary">{{ __('account.forgot_password') }}</a>
        <a href="{{ route('register') }}" wire:navigate class="link link-primary">{{ __('account.register') }}</a>
    </div>
</div>
