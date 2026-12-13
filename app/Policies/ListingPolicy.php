<?php

namespace App\Policies;

use App\Enums\AccessPermission;
use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->administratorCan($user, AccessPermission::ListingsViewAny);
    }

    public function viewOwn(User $user): bool
    {
        return $this->verifiedCan($user, AccessPermission::ListingsViewOwn);
    }

    public function view(User $user, Listing $listing): bool
    {
        return $this->ownerCan($user, $listing, AccessPermission::ListingsViewOwn)
            || $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->verifiedCan($user, AccessPermission::ListingsCreate);
    }

    public function update(User $user, Listing $listing): bool
    {
        return $this->ownerCan($user, $listing, AccessPermission::ListingsUpdateOwn)
            || $this->administratorCan($user, AccessPermission::ListingsUpdateAny);
    }

    public function deactivate(User $user, Listing $listing): bool
    {
        return $this->ownerCan($user, $listing, AccessPermission::ListingsDeactivateOwn)
            || $this->administratorCan($user, AccessPermission::ListingsDeactivateAny);
    }

    public function renew(User $user, Listing $listing): bool
    {
        return $this->ownerCan($user, $listing, AccessPermission::ListingsRenewOwn);
    }

    public function moderate(User $user, Listing $listing): bool
    {
        return $this->administratorCan($user, AccessPermission::ListingsModerate);
    }

    public function delete(User $user, Listing $listing): bool
    {
        return false;
    }

    private function verifiedCan(User $user, AccessPermission $permission): bool
    {
        return $user->hasVerifiedEmail() && $user->can($permission->value);
    }

    private function ownerCan(User $user, Listing $listing, AccessPermission $permission): bool
    {
        return $listing->user_id === $user->id && $this->verifiedCan($user, $permission);
    }

    private function administratorCan(User $user, AccessPermission $permission): bool
    {
        return $user->can('access-admin') && $user->can($permission->value);
    }
}
