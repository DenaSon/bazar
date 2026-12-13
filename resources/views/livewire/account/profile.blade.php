<div class="mx-auto max-w-3xl space-y-4">
    <x-header :title="__('account.profile')" use-h1 class="!mb-4" />

    @if (auth()->user()->hasVerifiedEmail())
        <x-badge :value="__('account.verified')" class="badge-success" />
    @else
        <x-alert :title="__('account.verify_email')" class="alert-warning">
            <x-slot:actions>
                <x-button :label="__('account.verify_email')" :link="route('verification.notice')" class="btn-sm" />
            </x-slot:actions>
        </x-alert>
    @endif

    <x-card :title="__('account.personal_details')" class="border border-base-300">
        <x-form wire:submit="saveProfile" no-separator>
            <x-input :label="__('account.name')" :aria-label="__('account.name')" wire:model="name" autocomplete="name" required />
            <x-input :label="__('account.email')" :aria-label="__('account.email')" wire:model="email" type="email" autocomplete="email" dir="ltr" required />
            <x-input :label="__('account.phone')" :aria-label="__('account.phone')" :hint="__('account.phone_hint')" wire:model="phone" type="tel" autocomplete="tel" dir="ltr" />
            <x-password :label="__('account.current_password')" :aria-label="__('account.current_password')" :hint="__('account.email_change_hint')" wire:model="emailPassword" autocomplete="current-password" only-password />
            <x-slot:actions>
                <x-button type="submit" :label="__('account.save')" spinner="saveProfile" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-card>

    <x-card :title="__('account.change_password')" class="border border-base-300">
        <x-form wire:submit="changePassword" no-separator>
            <x-password :label="__('account.current_password')" :aria-label="__('account.current_password')" wire:model="currentPassword" autocomplete="current-password" only-password required />
            <x-password :label="__('account.new_password')" :aria-label="__('account.new_password')" :hint="__('account.password_hint')" wire:model="password" autocomplete="new-password" only-password required />
            <x-password :label="__('account.password_confirmation')" :aria-label="__('account.password_confirmation')" wire:model="password_confirmation" autocomplete="new-password" only-password required />
            <x-slot:actions>
                <x-button type="submit" :label="__('account.change_password')" spinner="changePassword" class="btn-primary" />
            </x-slot:actions>
        </x-form>
    </x-card>

    @if (auth()->user()->hasVerifiedEmail())
        <a href="{{ route('dashboard') }}" wire:navigate class="link link-primary">{{ __('account.dashboard') }}</a>
    @endif
</div>
