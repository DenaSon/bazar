<div class="w-28 shrink-0">
    <x-select :options="$locales" wire:model="locale" wire:change="changeLocale" class="select-sm" :aria-label="__('account.language')" />
</div>
