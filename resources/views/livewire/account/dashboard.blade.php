<div class="space-y-4">
    <x-header :title="__('account.dashboard')" use-h1 class="!mb-4" />
    <x-card class="border border-base-300">
        <h2 class="text-xl font-semibold">{{ __('account.welcome', ['name' => auth()->user()->name]) }}</h2>
        <p class="mt-2">{{ __('account.dashboard_hint') }}</p>
        <x-button :label="__('account.profile')" :link="route('profile')" class="btn-primary mt-4" />
    </x-card>
</div>
