<?php

namespace App\Livewire\Account;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.panel')]
class Dashboard extends Component
{
    public function render(): View
    {
        $actor = Auth::user();
        $imageListings = collect();
        if ($actor instanceof User && Gate::forUser($actor)->allows('viewOwn', Listing::class)) {
            $imageListings = Listing::query()->ownedBy($actor)
                ->where('status', ListingStatus::PendingReview->value)
                ->latest('id')->limit(10)->get()
                ->filter(fn (Listing $listing): bool => Gate::forUser($actor)->allows('view', $listing)
                    && Gate::forUser($actor)->allows('update', $listing));
        }

        return view('livewire.account.dashboard', ['imageListings' => $imageListings]);
    }
}
