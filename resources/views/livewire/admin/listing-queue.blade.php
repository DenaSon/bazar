<div class="mx-auto max-w-5xl space-y-5">
    <x-header :title="__('listing.admin_listings')" use-h1 class="!mb-4" />
    <x-card class="account-surface border border-base-300 !rounded-2xl !p-5">
        <x-select :label="__('listing.all_statuses')" :options="$statuses" wire:model.live="status" />
        <div class="mt-5 space-y-3" wire:loading.class="opacity-60" wire:target="status">
            @forelse ($records as $record)
                <div wire:key="review-queue-{{ $record->id }}" class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-base-300 p-4">
                    <div class="min-w-0 flex-1 space-y-2">
                        <h2 class="break-words font-bold">{{ $record->title }}</h2>
                        <p class="break-words text-sm text-base-content/75">{{ $record->category?->name }} · {{ $record->location?->name }}</p>
                        @include('livewire.account.partials.listing-status', ['record' => $record])
                    </div>
                    <x-button :label="__('listing.review_listing')" :link="route('admin.listings.review', $record)" icon="o-eye" class="btn-outline min-h-11 rounded-xl" />
                </div>
            @empty
                <p class="rounded-xl bg-base-200 p-5 text-center">{{ __('listing.empty_listings') }}</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $records->links() }}</div>
    </x-card>
</div>
