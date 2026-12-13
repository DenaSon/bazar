<?php

namespace App\Providers;

use App\Actions\Auth\CreateNewUser;
use App\Actions\Auth\ResetUserPassword;
use App\Enums\AccessPermission;
use App\Enums\AccountRole;
use App\Models\Listing;
use App\Models\User;
use App\Policies\ListingPolicy;
use App\Support\ProductionUrls;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Livewire\Livewire;
use Spatie\Translatable\Translatable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Only the explicit Bazar Livewire pages and signed verification/logout routes are exposed.
        Fortify::ignoreRoutes();
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
    }

    public function boot(): void
    {
        ProductionUrls::configure();

        Gate::define('access-admin', fn (User $user): bool => $user->hasVerifiedEmail()
            && $user->hasRole(AccountRole::Admin->value)
            && $user->can(AccessPermission::AdminAccess->value));
        Gate::define('access-seller', fn (User $user): bool => $user->hasVerifiedEmail()
            && $user->hasRole(AccountRole::Seller->value)
            && $user->can(AccessPermission::SellerAccess->value));
        Gate::define('manage-taxonomy', fn (User $user): bool => $user->can('access-admin')
            && $user->can(AccessPermission::TaxonomyManage->value));
        Gate::policy(Listing::class, ListingPolicy::class);

        app(Translatable::class)
            ->fallback(fallbackLocale: (string) config('app.fallback_locale'), fallbackAny: false)
            ->locales(array_keys(config('app.supported_locales')));

        Livewire::addPersistentMiddleware([
            RedirectIfAuthenticated::class,
            EnsureEmailIsVerified::class,
            AuthenticateSession::class,
            Authorize::class,
        ]);
    }
}
