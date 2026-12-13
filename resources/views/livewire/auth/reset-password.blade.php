<div>
    <x-header :title="__('account.reset_password')" use-h1 class="!mb-4" />

    <x-form wire:submit="resetPassword" no-separator>
        <x-input :label="__('account.email')" :aria-label="__('account.email')" wire:model="email" type="email" autocomplete="email" dir="ltr" required />
        <x-password :label="__('account.password')" :aria-label="__('account.password')" :hint="__('account.password_hint')" wire:model="password" autocomplete="new-password" only-password required />
        <x-password :label="__('account.password_confirmation')" :aria-label="__('account.password_confirmation')" wire:model="password_confirmation" autocomplete="new-password" only-password required />
        <x-button type="submit" :label="__('account.reset_password')" spinner="resetPassword" class="btn-primary w-full" />
    </x-form>

    <a href="{{ route('password.request') }}" wire:navigate class="link link-primary mt-4 inline-block text-sm">{{ __('account.send_reset_link') }}</a>
</div>
