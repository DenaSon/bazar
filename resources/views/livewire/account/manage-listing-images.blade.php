<div class="mx-auto max-w-3xl space-y-5">
    <x-header :title="__('listing.manage_images')" :subtitle="$listing->title" use-h1 class="!mb-4">
        <x-slot:actions>
            <x-button :label="__('account.dashboard')" :link="route('dashboard')" class="btn-outline min-h-11 rounded-xl" />
        </x-slot:actions>
    </x-header>

    <x-card id="listing-image-editor" class="account-surface border border-base-300 !rounded-[1.5rem] !p-4 sm:!p-8">
        <div class="space-y-5">
            <x-badge :value="__('listing.pending')" class="badge-warning badge-soft" />
            <p class="text-sm leading-relaxed text-base-content/75">{{ __('listing.images_hint', ['count' => \App\Actions\Listings\ListingImages::maxCount(), 'size' => \App\Actions\Listings\ListingImages::maxKilobytes()]) }}</p>
            <x-form wire:submit="addImages" no-separator>
                <x-errors :title="__('listing.validation_error')" role="alert" />
                <x-file :label="__('listing.choose_images')" :aria-label="__('listing.choose_images')" wire:model="uploads" accept="image/jpeg,image/png,image/webp" multiple wire:loading.attr="disabled" wire:target="uploads,addImages" />
                <x-slot:actions>
                    <x-button type="submit" :label="__('listing.add_images')" icon="o-plus" spinner="uploads,addImages" class="btn-primary min-h-11 rounded-xl" />
                </x-slot:actions>
            </x-form>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3" data-testid="saved-images">
                @forelse ($records as $record)
                    <div wire:key="saved-image-{{ $record->id }}" class="min-w-0 overflow-hidden rounded-xl border border-base-300 bg-base-100">
                        <div class="relative aspect-square bg-base-200">
                            <img src="{{ route('listings.image', [$listing, $record->id]) }}" alt="{{ __('listing.image_number', ['number' => $loop->iteration]) }}" class="size-full object-contain" loading="lazy" />
                            @if ($loop->first)
                                <span class="badge badge-primary absolute start-2 top-2">{{ __('listing.cover_image') }}</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap justify-center gap-1 p-1">
                            <x-button icon="o-arrow-up" :aria-label="__('listing.image_earlier')" wire:click="moveImage({{ $record->id }}, -1)" :disabled="$loop->first" class="btn-ghost min-h-11 px-2" wire:loading.attr="disabled" />
                            <x-button icon="o-arrow-down" :aria-label="__('listing.image_later')" wire:click="moveImage({{ $record->id }}, 1)" :disabled="$loop->last" class="btn-ghost min-h-11 px-2" wire:loading.attr="disabled" />
                            <x-button icon="o-trash" :aria-label="__('listing.remove_image')" wire:click="removeImage({{ $record->id }})" wire:confirm="{{ __('listing.remove_image_confirm') }}" class="btn-ghost min-h-11 px-2 text-error" wire:loading.attr="disabled" />
                        </div>
                    </div>
                @empty
                    <p class="col-span-full rounded-xl bg-base-200 p-4 text-center text-sm text-base-content/75">{{ __('listing.no_images') }}</p>
                @endforelse
            </div>
        </div>
    </x-card>
</div>
