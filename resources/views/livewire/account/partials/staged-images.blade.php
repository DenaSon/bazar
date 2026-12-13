<div class="grid grid-cols-2 gap-3 sm:grid-cols-3" data-testid="staged-images">
    @forelse ($images as $index => $image)
        <div wire:key="staged-image-{{ $image->getFilename() }}-{{ $index }}" class="min-w-0 overflow-hidden rounded-xl border border-base-300 bg-base-100">
            <div class="relative aspect-square bg-base-200">
                @if ($image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile && $image->exists() && $image->isPreviewable())
                    <img src="{{ $image->temporaryUrl() }}" alt="{{ __('listing.image_number', ['number' => $index + 1]) }}" class="size-full object-contain" loading="lazy" referrerpolicy="no-referrer" />
                @else
                    <div class="grid size-full place-items-center p-2 text-center text-xs">{{ __('listing.image_unavailable') }}</div>
                @endif
                @if ($loop->first)
                    <span class="badge badge-primary absolute start-2 top-2">{{ __('listing.cover_image') }}</span>
                @endif
            </div>
            @if ($editableImages)
                <div class="flex flex-wrap justify-center gap-1 p-1">
                    <x-button icon="o-arrow-up" :aria-label="__('listing.image_earlier')" wire:click="moveImage({{ $index }}, -1)" :disabled="$loop->first" class="btn-ghost min-h-11 px-2" />
                    <x-button icon="o-arrow-down" :aria-label="__('listing.image_later')" wire:click="moveImage({{ $index }}, 1)" :disabled="$loop->last" class="btn-ghost min-h-11 px-2" />
                    <x-button icon="o-trash" :aria-label="__('listing.remove_image')" wire:click="removeImage({{ $index }})" class="btn-ghost min-h-11 px-2 text-error" />
                </div>
            @endif
        </div>
    @empty
        <p class="col-span-full rounded-xl bg-base-200 p-4 text-center text-sm text-base-content/75">{{ __('listing.no_images') }}</p>
    @endforelse
</div>
