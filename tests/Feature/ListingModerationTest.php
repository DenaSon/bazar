<?php

use App\Actions\Listings\ReviewListing as ReviewAction;
use App\Actions\Listings\SubmitListing;
use App\Enums\AccessPermission;
use App\Enums\AccountRole;
use App\Enums\ListingStatus;
use App\Livewire\Admin\ReviewListing;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Location;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

function moderationFixture(User $owner, string $title = 'Moderation fixture'): Listing
{
    $names = ['en' => 'Fixture', 'fa_AF' => 'نمونه', 'ps' => 'بېلګه'];
    $category = Category::query()->create(['slug' => 'category-'.Str::random(12), 'name' => $names]);
    $province = Location::query()->create(['slug' => 'province-'.Str::random(12), 'name' => $names]);
    $city = Location::query()->create(['slug' => 'city-'.Str::random(12), 'name' => $names, 'parent_id' => $province->id, 'depth' => 1]);

    return app(SubmitListing::class)->execute($owner, [
        'category_id' => (string) $category->id,
        'province_id' => (string) $province->id,
        'city_id' => (string) $city->id,
        'title' => $title,
        'description' => 'A valid moderation test description.',
        'price_type' => 'fixed',
        'price' => '125.50',
        'currency' => 'AFN',
        'show_phone' => true,
        'contact_phone' => '+93700123456',
        'show_contact_url' => false,
        'attribute_values' => [],
    ], (string) Str::uuid())->refresh();
}

test('moderation is restricted to verified administrators with explicit permissions', function () {
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $listing = moderationFixture($owner);
    $this->get(route('admin.listings'))->assertRedirect(route('login'));
    foreach ([$owner, User::factory()->create()->assignRole(AccountRole::Seller->value)] as $actor) {
        $this->actingAs($actor)->get(route('admin.listings'))->assertForbidden();
        $this->get(route('admin.listings.review', $listing))->assertForbidden();
        expect(fn () => app(ReviewAction::class)->execute($actor, $listing->id, false, '', app(ReviewAction::class)->fingerprint($listing)))
            ->toThrow(AuthorizationException::class);
    }
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $this->actingAs($admin)->get(route('admin.listings'))->assertOk()->assertSee($listing->title);
    $this->get(route('admin.listings.review', $listing))->assertOk()->assertSee($listing->description);
    $component = Livewire::test(ReviewListing::class, ['listing' => $listing->id]);
    Role::findByName(AccountRole::Admin->value, 'web')->revokePermissionTo(AccessPermission::ListingsModerate->value);
    $this->actingAs($admin->fresh());
    $component->call('reject')->assertStatus(403);
    expect($listing->fresh()->status)->toBe(ListingStatus::PendingReview);
});

test('rejection records the optional reason once and only its owner sees it in their listings', function () {
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $other = User::factory()->create()->assignRole(AccountRole::User->value);
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $listing = moderationFixture($owner);
    moderationFixture($other, 'Other account private title');
    $this->actingAs($admin);
    $component = Livewire::test(ReviewListing::class, ['listing' => $listing->id]);
    $component->set('reason', str_repeat('x', 1001))->call('reject')->assertHasErrors('reason');
    $component->set('reason', 'Please correct the details <script>alert(1)</script>')->call('reject')->assertHasNoErrors();
    $listing->refresh();
    expect($listing->status)->toBe(ListingStatus::Rejected)
        ->and($listing->reviewed_by)->toBe($admin->id)
        ->and($listing->published_at)->toBeNull();
    $component->call('reject')->assertHasErrors('review');
    expect(\Spatie\Activitylog\Models\Activity::query()->where('log_name', 'listings')->where('event', 'rejected')->count())->toBe(1);
    $this->actingAs($owner)->get(route('listings.mine'))->assertOk()->assertSee('Please correct the details')
        ->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('Other account private title');
    $this->actingAs($other)->get(route('listings.mine'))->assertOk()->assertDontSee('Please correct the details')->assertDontSee($listing->title);
});

test('approval fails closed until the exact free category and valid duration are configured', function () {
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $listing = moderationFixture($owner);
    $this->actingAs($admin);
    $component = Livewire::test(ReviewListing::class, ['listing' => $listing->id]);
    $component->call('approve')->assertHasErrors('review');
    config(['listings.free_publication_categories' => [(string) $listing->category_id], 'listings.publication_days' => 0]);
    $component->call('approve')->assertHasErrors('review');
    config(['listings.publication_days' => 30]);
    $listing->category->update(['is_active' => false]);
    $component->call('approve')->assertHasErrors('review');
    $listing->category->update(['is_active' => true]);
    $component->call('approve')->assertHasNoErrors();
    $listing->refresh();
    expect($listing->status)->toBe(ListingStatus::Published)
        ->and($listing->reviewed_by)->toBe($admin->id)
        ->and($listing->expires_at?->equalTo($listing->published_at?->copy()->addDays(30)))->toBeTrue()
        ->and($listing->isPublishedAndAvailable())->toBeTrue();
    $component->call('reject')->assertHasErrors('review');
    expect($listing->fresh()->status)->toBe(ListingStatus::Published);
    $this->assertDatabaseHas('activity_log', ['log_name' => 'listings', 'event' => 'approved', 'causer_id' => $admin->id]);
});

test('a stale review cannot approve or reject changed listing content', function () {
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $listing = moderationFixture($owner);
    $this->actingAs($admin);
    $component = Livewire::test(ReviewListing::class, ['listing' => $listing->id]);
    $listing->forceFill(['title' => 'Changed after review'])->save();
    $component->call('reject')->assertHasErrors('review');
    expect($listing->fresh()->status)->toBe(ListingStatus::PendingReview);
    Livewire::test(ReviewListing::class, ['listing' => $listing->id])->call('reject')->assertHasNoErrors();
    expect($listing->fresh()->rejection_reason)->toBeNull();
});
