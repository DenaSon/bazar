<div>
    <x-header :title="__('account.forgot_password')" :subtitle="__('account.forgot_hint')" use-h1 class="!mb-4" />

    @if ($sent)
        <x-alert :title="__('account.reset_link_sent')" class="alert-info mb-4" role="status" />
    @endif

    <x-form wire:submit="sendResetLink" no-separator>
        <x-input :label="__('account.email')" :aria-label="__('account.email')" wire:model="email" type="email" autocomplete="email" dir="ltr" required />
        <x-button type="submit" :label="__('account.send_reset_link')" spinner="sendResetLink" class="btn-primary w-full" />
    </x-form>

    <a href="{{ route('login') }}" wire:navigate class="link link-primary mt-4 inline-block text-sm">{{ __('account.back_to_login') }}</a>
</div>
