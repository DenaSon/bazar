<?php

namespace App\Livewire\Admin;

use App\Actions\Listings\ListingImages;
use App\Actions\Listings\ReviewListing as ReviewAction;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('layouts.panel')]
class ReviewListing extends Component
{
    use Toast;

    #[Locked]
    public int $listingId;

    #[Locked]
    public string $fingerprint;

    public string $reason = '';

    public function boot(): void
    {
        Gate::authorize('viewAny', Listing::class);
    }

    public function mount(int $listing): void
    {
        $this->listingId = $listing;
        $this->fingerprint = app(ReviewAction::class)->fingerprint($this->listing());
    }

    public function approve(): void
    {
        $this->decide(true);
    }

    public function reject(): void
    {
        $this->decide(false);
    }

    public function render(): View
    {
        $listing = $this->listing();

        return view('livewire.admin.review-listing', [
            'listing' => $listing,
            'images' => app(ListingImages::class)->records($listing),
            'canPublish' => app(ReviewAction::class)->canPublish($listing),
        ]);
    }

    private function decide(bool $approve): void
    {
        $actor = Auth::user();
        abort_unless($actor instanceof User, 403);
        app(ReviewAction::class)->execute($actor, $this->listingId, $approve, $approve ? '' : $this->reason, $this->fingerprint);
        $this->reason = '';
        $this->resetValidation();
        $this->success(__($approve ? 'listing.approved' : 'listing.rejected'));
    }

    private function listing(): Listing
    {
        $listing = Listing::query()->with(['owner', 'category', 'location', 'attributeValues.categoryAttribute'])->findOrFail($this->listingId);
        Gate::authorize('view', $listing);

        return $listing;
    }
}
