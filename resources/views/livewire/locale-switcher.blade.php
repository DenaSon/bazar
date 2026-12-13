<div class="relative w-[5.5rem] shrink-0 sm:w-32">
    <x-select :options="$locales" wire:model="locale" wire:change="changeLocale" wire:loading.attr="disabled"
        wire:target="changeLocale" class="!h-11 !rounded-xl" :aria-label="__('account.language')" />
    <div wire:loading.flex wire:target="changeLocale" role="status" class="pointer-events-none absolute inset-0 hidden items-center justify-center rounded-xl bg-base-100/95">
        <span class="loading loading-spinner loading-sm text-primary" aria-hidden="true"></span>
        <span class="sr-only">{{ __('ui.changing_language') }}</span>
    </div>
</div>
