<div class="mx-auto max-w-4xl space-y-5">
    <x-header :title="__('listing.my_listings')" use-h1 class="!mb-4">
        @can('create', \App\Models\Listing::class)
            <x-slot:actions>
                <x-button :label="__('listing.create')" :link="route('listings.create')" icon="o-plus" class="btn-primary min-h-11 rounded-xl" />
            </x-slot:actions>
        @endcan
    </x-header>
    <div class="space-y-3">
        @forelse ($records as $record)
            <x-card :id="'own-listing-'.$record->id" wire:key="own-listing-{{ $record->id }}" class="account-surface border border-base-300 !rounded-2xl !p-5">
                <div class="space-y-3">
                    <h2 class="break-words text-lg font-bold">{{ $record->title }}</h2>
                    <p class="break-words text-sm text-base-content/75">{{ $record->category?->name }} · {{ $record->location?->name }}</p>
                    @include('livewire.account.partials.listing-status', ['record' => $record])
                    @if (filled($record->rejection_reason))
                        <p class="whitespace-pre-wrap break-words rounded-xl bg-base-200 p-3">{{ __('listing.review_result') }}: {{ $record->rejection_reason }}</p>
                    @endif
                    @if ($record->expires_at)
                        <p class="text-sm">{{ __('listing.expires') }}: <bdi>{{ $record->expires_at->timezone(config('app.display_timezone'))->format('Y-m-d H:i') }}</bdi></p>
                    @endif
                    @if ($record->status === \App\Enums\ListingStatus::PendingReview)
                        @can('update', $record)
                            <x-button :label="__('listing.manage_images')" icon="o-photo" :link="route('listings.images', $record)" class="btn-outline min-h-11 rounded-xl" />
                        @endcan
                    @endif
                </div>
            </x-card>
        @empty
            <p class="rounded-xl bg-base-200 p-5 text-center">{{ __('listing.empty_listings') }}</p>
        @endforelse
    </div>
    <div>{{ $records->links() }}</div>
</div>
