<?php

use App\Http\Controllers\ListingImageController;
use App\Livewire\Account\CreateListing;
use App\Livewire\Account\Dashboard;
use App\Livewire\Account\ManageListingImages;
use App\Livewire\Account\MyListings;
use App\Livewire\Account\Profile;
use App\Livewire\Admin\ListingQueue;
use App\Livewire\Admin\ReviewListing;
use App\Livewire\Admin\Taxonomy;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\VerifyEmail;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::livewire('/login', Login::class)->name('login');
    Route::livewire('/register', Register::class)->name('register');
    Route::livewire('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::livewire('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::livewire('/email/verify', VerifyEmail::class)->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()->route('dashboard');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    Route::livewire('/profile', Profile::class)->name('profile');
    Route::livewire('/dashboard', Dashboard::class)->middleware('verified')->name('dashboard');

    Route::livewire('/my-listings', MyListings::class)->middleware(['verified', 'can:viewOwn,App\\Models\\Listing'])->name('listings.mine');

    Route::livewire('/listings/create', CreateListing::class)->middleware(['verified', 'can:create,App\\Models\\Listing'])->name('listings.create');

    Route::livewire('/listings/{listing}/images', ManageListingImages::class)->middleware('verified')->whereNumber('listing')->name('listings.images');
    Route::get('/listings/{listing}/images/{media}', ListingImageController::class)->middleware('verified')->whereNumber('listing')->whereNumber('media')->name('listings.image');

    Route::livewire('/admin/listings', ListingQueue::class)->middleware(['verified', 'can:viewAny,App\\Models\\Listing'])->name('admin.listings');
    Route::livewire('/admin/listings/{listing}', ReviewListing::class)->middleware(['verified', 'can:viewAny,App\\Models\\Listing'])->whereNumber('listing')->name('admin.listings.review');

    Route::livewire('/admin/taxonomy', Taxonomy::class)->middleware(['verified', 'can:manage-taxonomy'])->name('admin.taxonomy');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    })->name('logout');
});
