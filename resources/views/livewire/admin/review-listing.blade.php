<div class="mx-auto max-w-4xl space-y-5">
    <x-header :title="__('listing.review_listing')" use-h1 class="!mb-4">
        <x-slot:actions>
            <x-button :label="__('listing.back')" :link="route('admin.listings')" class="btn-outline min-h-11 rounded-xl" />
        </x-slot:actions>
    </x-header>
    <x-card class="account-surface border border-base-300 !rounded-2xl !p-5">
        <div class="space-y-4">
            @include('livewire.account.partials.listing-status', ['record' => $listing])
            <h2 class="break-words text-2xl font-bold">{{ $listing->title }}</h2>
            <p class="whitespace-pre-wrap break-words">{{ $listing->description }}</p>
            <dl class="grid gap-3 rounded-xl bg-base-200 p-4 sm:grid-cols-2">
                <div><dt class="font-semibold">{{ __('listing.owner') }}</dt><dd class="break-words">{{ $listing->owner?->name }}</dd></div>
                <div><dt class="font-semibold">{{ __('listing.category') }}</dt><dd>{{ $listing->category?->name }}</dd></div>
                <div><dt class="font-semibold">{{ __('listing.city') }} / {{ __('listing.area') }}</dt><dd>{{ $listing->location?->name }}</dd></div>
                <div><dt class="font-semibold">{{ __('listing.price') }}</dt><dd><bdi>{{ $listing->price_minor === null ? __('listing.negotiable') : (string) \Brick\Money\Money::ofMinor($listing->price_minor, (string) $listing->currency)->getAmount().' '.$listing->currency }}</bdi></dd></div>
                @if ($listing->show_phone)
                    <div><dt class="font-semibold">{{ __('listing.phone') }}</dt><dd><bdi>{{ $listing->contact_phone }}</bdi></dd></div>
                @endif
                @if ($listing->show_contact_url)
                    <div><dt class="font-semibold">{{ __('listing.contact_url') }}</dt><dd class="break-all"><bdi>{{ $listing->contact_url }}</bdi></dd></div>
                @endif
                @foreach ($listing->attributeValues as $attribute)
                    <div wire:key="review-attribute-{{ $attribute->id }}"><dt class="font-semibold">{{ $attribute->categoryAttribute?->name }}</dt><dd class="break-words">{{ $attribute->value }}</dd></div>
                @endforeach
            </dl>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @forelse ($images as $image)
                    <img wire:key="review-image-{{ $image->id }}" src="{{ route('listings.image', [$listing, $image->id]) }}" alt="{{ __('listing.image_number', ['number' => $loop->iteration]) }}" class="aspect-square w-full rounded-xl bg-base-200 object-contain" loading="lazy" />
                @empty
                    <p class="col-span-full text-sm">{{ __('listing.no_images') }}</p>
                @endforelse
            </div>
            <p class="text-sm text-base-content/75">{{ __('listing.private_until_browse') }}</p>
            @if (filled($listing->rejection_reason))
                <p class="whitespace-pre-wrap break-words rounded-xl bg-base-200 p-3">{{ __('listing.review_result') }}: {{ $listing->rejection_reason }}</p>
            @endif
        </div>
    </x-card>
    @can('moderate', $listing)
        @if ($listing->status === \App\Enums\ListingStatus::PendingReview)
            <x-card class="account-surface border border-base-300 !rounded-2xl !p-5">
                <div class="space-y-4">
                    <x-errors :title="__('listing.validation_error')" role="alert" />
                    @unless ($canPublish)
                        <p class="rounded-xl bg-base-200 p-3 text-sm">{{ __('listing.publication_disabled') }}</p>
                    @endunless
                    <x-textarea :label="__('listing.rejection_reason')" wire:model="reason" maxlength="1000" rows="3" />
                    <div class="flex flex-wrap gap-2">
                        <x-button :label="__('listing.approve')" icon="o-check" wire:click="approve" :disabled="!$canPublish" wire:loading.attr="disabled" class="btn-primary min-h-11 rounded-xl" />
                        <x-button :label="__('listing.reject')" icon="o-x-mark" wire:click="reject" wire:loading.attr="disabled" class="btn-outline btn-error min-h-11 rounded-xl" />
                        <x-button :label="__('listing.refresh_review')" :link="route('admin.listings.review', $listing)" no-wire-navigate class="btn-ghost min-h-11 rounded-xl" />
                    </div>
                </div>
            </x-card>
        @endif
    @endcan
</div>
