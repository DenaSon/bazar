@php($displayStatus = $record->status === \App\Enums\ListingStatus::Published && $record->expires_at?->lte(now()) ? \App\Enums\ListingStatus::Expired : $record->status)
<x-badge :value="__($displayStatus === \App\Enums\ListingStatus::PendingReview ? 'listing.pending' : 'listing.status_'.$displayStatus->value)"
    :class="match ($displayStatus) {
        \App\Enums\ListingStatus::PendingReview => 'badge-warning badge-soft',
        \App\Enums\ListingStatus::Published => 'badge-success badge-soft',
        \App\Enums\ListingStatus::Rejected => 'badge-error badge-soft',
        default => 'badge-ghost',
    }" />
