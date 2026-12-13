<div>
    <x-header :title="__('account.register')" :subtitle="__('account.register_hint')" use-h1 class="!mb-4" />

    <x-form wire:submit="register" no-separator>
        <x-input :label="__('account.name')" :aria-label="__('account.name')" wire:model="name" autocomplete="name" required />
        <x-input :label="__('account.email')" :aria-label="__('account.email')" wire:model="email" type="email" autocomplete="email" dir="ltr" required />
        <x-password :label="__('account.password')" :aria-label="__('account.password')" :hint="__('account.password_hint')" wire:model="password" autocomplete="new-password" only-password required />
        <x-password :label="__('account.password_confirmation')" :aria-label="__('account.password_confirmation')" wire:model="password_confirmation" autocomplete="new-password" only-password required />
        <x-button type="submit" :label="__('account.register')" spinner="register" class="btn-primary w-full" />
    </x-form>

    <a href="{{ route('login') }}" wire:navigate class="link link-primary mt-4 inline-block text-sm">{{ __('account.already_registered') }}</a>
</div>
