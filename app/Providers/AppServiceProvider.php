<?php

namespace App\Providers;

use App\Actions\Auth\CreateNewUser;
use App\Actions\Auth\ResetUserPassword;
use App\Enums\AccountRole;
use App\Models\User;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->isProduction()) {
            URL::forceHttps();
        }

        Gate::define('access-admin', fn (User $user): bool => $user->hasVerifiedEmail() && $user->hasRole(AccountRole::Admin->value));
        Gate::define('access-seller', fn (User $user): bool => $user->hasRole(AccountRole::Seller->value));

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
