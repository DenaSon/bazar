<div>
    <x-header :title="__('account.verify_email')" :subtitle="__('account.verify_hint')" use-h1 class="!mb-4" />

    @if ($sent)
        <x-alert :title="__('account.verification_sent')" class="alert-info mb-4" role="status" />
    @endif

    @error('verification')
        <x-alert :title="$message" class="alert-error mb-4" role="alert" />
    @enderror

    <x-button :label="__('account.resend_verification')" wire:click="resend" spinner="resend" class="btn-primary w-full" />
    <a href="{{ route('profile') }}" wire:navigate class="link link-primary mt-4 inline-block text-sm">{{ __('account.profile') }}</a>
</div>
