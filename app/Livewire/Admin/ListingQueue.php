<?php

namespace App\Livewire\Admin;

use App\Enums\ListingStatus;
use App\Models\Listing;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.panel')]
class ListingQueue extends Component
{
    use WithPagination;

    public string $status = 'pending_review';

    public function boot(): void
    {
        Gate::authorize('viewAny', Listing::class);
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $status = ListingStatus::tryFrom($this->status);
        abort_unless($status !== null || $this->status === 'all', 422);

        $records = Listing::query()->with(['category', 'location'])
            ->when($status !== null, fn ($query) => $query->where('status', $status?->value))
            ->latest('id')->paginate(15);

        return view('livewire.admin.listing-queue', [
            'records' => $records,
            'statuses' => [
                ['id' => 'all', 'name' => __('listing.all_statuses')],
                ...array_map(fn (ListingStatus $item): array => [
                    'id' => $item->value,
                    'name' => __($item === ListingStatus::PendingReview ? 'listing.pending' : 'listing.status_'.$item->value),
                ], ListingStatus::cases()),
            ],
        ]);
    }
}
