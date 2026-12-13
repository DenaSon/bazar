<div class="mx-auto max-w-4xl space-y-5 sm:space-y-6">
    <x-header :title="__('account.profile')" use-h1 class="!mb-4" />

    <x-card class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-6">
        <div class="flex min-w-0 items-center gap-4">
            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-primary/10 text-primary">
                <x-icon name="o-user-circle" class="size-8" aria-hidden="true" />
            </span>
            <div class="min-w-0">
                <p class="break-words text-xl font-bold">{{ auth()->user()->name }}</p>
                <p dir="ltr" class="break-all text-start text-sm text-base-content/75">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </x-card>

    @if (auth()->user()->hasVerifiedEmail())
        <x-badge :value="__('account.verified')" class="badge-success" />
    @else
        <x-alert :title="__('account.verify_email')" class="alert-warning">
            <x-slot:actions>
                <x-button :label="__('account.verify_email')" :link="route('verification.notice')" class="btn-sm" />
            </x-slot:actions>
        </x-alert>
    @endif

    <x-card :title="__('account.personal_details')" class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-7">
        <x-form wire:submit="saveProfile" no-separator>
            <x-input :label="__('account.name')" :aria-label="__('account.name')" wire:model="name" autocomplete="name" required />
            <x-input :label="__('account.email')" :aria-label="__('account.email')" wire:model="email" type="email" autocomplete="email" dir="ltr" required />
            <x-input :label="__('account.phone')" :aria-label="__('account.phone')" :hint="__('account.phone_hint')" wire:model="phone" type="tel" autocomplete="tel" dir="ltr" />
            <x-password :label="__('account.current_password')" :aria-label="__('account.current_password')" :hint="__('account.email_change_hint')" wire:model="emailPassword" autocomplete="current-password" only-password />
            <x-slot:actions>
                <x-button type="submit" :label="__('account.save')" spinner="saveProfile" class="btn-primary min-h-11 w-full rounded-xl sm:w-auto" />
            </x-slot:actions>
        </x-form>
    </x-card>

    <x-card :title="__('account.change_password')" class="account-surface border border-base-300 !rounded-[1.5rem] !p-5 sm:!p-7">
        <x-form wire:submit="changePassword" no-separator>
            <x-password :label="__('account.current_password')" :aria-label="__('account.current_password')" wire:model="currentPassword" autocomplete="current-password" only-password required />
            <x-password :label="__('account.new_password')" :aria-label="__('account.new_password')" :hint="__('account.password_hint')" wire:model="password" autocomplete="new-password" only-password required />
            <x-password :label="__('account.password_confirmation')" :aria-label="__('account.password_confirmation')" wire:model="password_confirmation" autocomplete="new-password" only-password required />
            <x-slot:actions>
                <x-button type="submit" :label="__('account.change_password')" spinner="changePassword" class="btn-primary min-h-11 w-full rounded-xl sm:w-auto" />
            </x-slot:actions>
        </x-form>
    </x-card>

    @if (auth()->user()->hasVerifiedEmail())
        <a href="{{ route('dashboard') }}" wire:navigate class="link link-primary">{{ __('account.dashboard') }}</a>
    @endif
</div>
