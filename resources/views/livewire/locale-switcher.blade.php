<div class="w-24 shrink-0 sm:w-32">
    <x-select :options="$locales" wire:model="locale" wire:change="changeLocale" class="select-sm !rounded-xl" :aria-label="__('account.language')" />
</div>
