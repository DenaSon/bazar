<?php

namespace App\Livewire\Account;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.panel')]
class MyListings extends Component
{
    use WithPagination;

    public function boot(): void
    {
        Gate::authorize('viewOwn', Listing::class);
    }

    public function render(): View
    {
        $actor = Auth::user();
        abort_unless($actor instanceof User, 403);

        return view('livewire.account.my-listings', [
            'records' => Listing::query()->ownedBy($actor)->with(['category', 'location'])->latest('id')->paginate(15),
        ]);
    }
}
