<?php

namespace App\Livewire\Account;

use App\Actions\Listings\ListingImages;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

#[Layout('layouts.panel')]
class ManageListingImages extends Component
{
    use Toast, WithFileUploads;

    #[Locked]
    public int $listingId;

    public array $uploads = [];

    public function mount(int $listing): void
    {
        $this->listingId = $listing;
        $this->listing();
    }

    public function addImages(): void
    {
        app(ListingImages::class)->append($this->actor(), $this->listingId, $this->uploads);
        $this->uploads = [];
        $this->resetValidation();
        $this->success(__('listing.images_saved'));
    }

    public function removeImage(int $media): void
    {
        app(ListingImages::class)->remove($this->actor(), $this->listingId, $media);
        $this->success(__('listing.images_saved'));
    }

    public function moveImage(int $media, int $direction): void
    {
        app(ListingImages::class)->move($this->actor(), $this->listingId, $media, $direction);
    }

    public function render(): View
    {
        $listing = $this->listing();

        return view('livewire.account.manage-listing-images', [
            'listing' => $listing,
            'records' => app(ListingImages::class)->records($listing),
        ]);
    }

    private function actor(): User
    {
        $actor = Auth::user();
        abort_unless($actor instanceof User, 403);

        return $actor;
    }

    private function listing(): Listing
    {
        return app(ListingImages::class)->editable($this->actor(), $this->listingId);
    }
}
