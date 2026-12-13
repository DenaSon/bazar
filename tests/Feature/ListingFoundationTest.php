<?php

use App\Enums\AccessPermission;
use App\Enums\AccountRole;
use App\Enums\AttributeType;
use App\Enums\ListingPriceType;
use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Listing;
use App\Models\ListingAttributeValue;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

function listingFixture(User $owner): Listing
{
    $names = ['fa_AF' => 'نمونه', 'ps' => 'بېلګه', 'en' => 'Fixture'];
    $category = Category::query()->create(['slug' => 'category-'.fake()->unique()->numerify('######'), 'name' => $names]);
    $province = Location::query()->create(['slug' => 'province-'.fake()->unique()->numerify('######'), 'name' => $names]);
    $city = Location::query()->create([
        'slug' => 'city-'.fake()->unique()->numerify('######'),
        'name' => $names,
        'parent_id' => $province->id,
        'depth' => 1,
    ]);

    $listing = new Listing;
    $listing->forceFill([
        'user_id' => $owner->id,
        'category_id' => $category->id,
        'location_id' => $city->id,
        'title' => 'Fixture listing',
        'description' => 'Fixture description',
        'price_minor' => 125050,
        'currency' => 'AFN',
        'contact_phone' => '+93700123456',
        'contact_url' => 'https://example.test/contact',
    ])->save();

    return $listing->refresh();
}

test('permission seeding applies the default matrix without removing unrelated grants or users', function () {
    $member = User::factory()->create()->assignRole(AccountRole::User->value);
    $custom = Permission::findOrCreate('custom.fixture', 'web');
    $role = Role::findByName(AccountRole::User->value, 'web');
    $role->givePermissionTo($custom);
    $role->givePermissionTo(AccessPermission::ListingsModerate->value);

    $this->seed();
    $this->seed();

    expect(Role::query()->count())->toBe(3)
        ->and(Permission::query()->count())->toBe(count(AccessPermission::cases()) + 1)
        ->and(User::query()->count())->toBe(1)
        ->and($member->fresh()->can('custom.fixture'))->toBeTrue()
        ->and($member->fresh()->can(AccessPermission::ListingsModerate->value))->toBeFalse();

    foreach (AccountRole::cases() as $accountRole) {
        $role = Role::findByName($accountRole->value, 'web');
        foreach (AccessPermission::cases() as $permission) {
            expect($role->hasPermissionTo($permission->value))->toBe(in_array($permission, AccessPermission::forRole($accountRole), true));
        }
    }
});

test('listing policies require verification permissions and ownership without a global admin bypass', function () {
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $seller = User::factory()->create()->assignRole(AccountRole::Seller->value);
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $unverified = User::factory()->unverified()->create()->assignRole(AccountRole::Admin->value);
    $unassigned = User::factory()->create();
    $listing = listingFixture($owner);
    $sellerListing = listingFixture($seller);

    $guestGate = Gate::forUser(null);
    expect($guestGate->allows('create', Listing::class))->toBeFalse()
        ->and($guestGate->allows('view', $listing))->toBeFalse();

    foreach ([$owner, $seller] as $actor) {
        $gate = Gate::forUser($actor);
        $own = $actor->id === $owner->id ? $listing : $sellerListing;
        $other = $actor->id === $owner->id ? $sellerListing : $listing;

        expect($gate->allows('create', Listing::class))->toBeTrue()
            ->and($gate->allows('viewOwn', Listing::class))->toBeTrue()
            ->and($gate->allows('viewAny', Listing::class))->toBeFalse()
            ->and($gate->allows('moderate', $own))->toBeFalse()
            ->and($gate->allows('delete', $own))->toBeFalse();

        foreach (['view', 'update', 'renew', 'deactivate'] as $ability) {
            expect($gate->allows($ability, $own))->toBeTrue()
                ->and($gate->allows($ability, $other))->toBeFalse();
        }

        expect(Listing::query()->ownedBy($actor)->pluck('id')->all())->toBe([$own->id]);
    }

    $adminGate = Gate::forUser($admin);
    expect($adminGate->allows('viewAny', Listing::class))->toBeTrue()
        ->and($adminGate->allows('view', $listing))->toBeTrue()
        ->and($adminGate->allows('update', $listing))->toBeTrue()
        ->and($adminGate->allows('deactivate', $listing))->toBeTrue()
        ->and($adminGate->allows('moderate', $listing))->toBeTrue()
        ->and($adminGate->allows('renew', $listing))->toBeFalse()
        ->and($adminGate->allows('delete', $listing))->toBeFalse();

    foreach ([$unverified, $unassigned] as $actor) {
        expect(Gate::forUser($actor)->allows('create', Listing::class))->toBeFalse()
            ->and(Gate::forUser($actor)->allows('viewAny', Listing::class))->toBeFalse()
            ->and(Gate::forUser($actor)->allows('moderate', $listing))->toBeFalse();
    }

    // A global permission alone must not grant an ordinary account admin access.
    $owner->givePermissionTo(AccessPermission::ListingsModerate->value);
    expect(Gate::forUser($owner->fresh())->allows('moderate', $listing))->toBeFalse();

    $role = Role::findByName(AccountRole::User->value, 'web');
    $role->revokePermissionTo(AccessPermission::ListingsUpdateOwn->value);
    expect(Gate::forUser($owner->fresh())->allows('update', $listing))->toBeFalse()
        ->and(Gate::forUser($owner->fresh())->allows('view', $listing))->toBeTrue();

    Role::findByName(AccountRole::Admin->value, 'web')->revokePermissionTo(AccessPermission::ListingsModerate->value);
    expect(Gate::forUser($admin->fresh())->allows('moderate', $listing))->toBeFalse()
        ->and(Gate::forUser($admin->fresh())->allows('viewAny', Listing::class))->toBeTrue();
});

test('admin taxonomy and seller gates also require the specific Spatie permission', function () {
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $seller = User::factory()->create()->assignRole(AccountRole::Seller->value);
    $unverifiedSeller = User::factory()->unverified()->create()->assignRole(AccountRole::Seller->value);

    expect(Gate::forUser($admin)->allows('manage-taxonomy'))->toBeTrue()
        ->and(Gate::forUser($seller)->allows('access-seller'))->toBeTrue()
        ->and(Gate::forUser($unverifiedSeller)->allows('access-seller'))->toBeFalse();

    Role::findByName(AccountRole::Admin->value, 'web')->revokePermissionTo(AccessPermission::TaxonomyManage->value);
    $this->actingAs($admin->fresh())->get(route('admin.taxonomy'))->assertForbidden();
    expect(Gate::forUser($admin->fresh())->allows('access-admin'))->toBeTrue();

    Role::findByName(AccountRole::Seller->value, 'web')->revokePermissionTo(AccessPermission::SellerAccess->value);
    expect(Gate::forUser($seller->fresh())->allows('access-seller'))->toBeFalse();
});

test('listing persistence defaults to private pending review with integer money and guarded writes', function () {
    $owner = User::factory()->create();
    $listing = listingFixture($owner);

    expect($listing->owner->id)->toBe($owner->id)
        ->and($owner->listings()->firstOrFail()->id)->toBe($listing->id)
        ->and($listing->status)->toBe(ListingStatus::PendingReview)
        ->and($listing->price_type)->toBe(ListingPriceType::Fixed)
        ->and($listing->price_minor)->toBe(125050)
        ->and($listing->currency)->toBe('AFN')
        ->and($listing->view_count)->toBe(0)
        ->and($listing->show_phone)->toBeFalse()
        ->and($listing->show_contact_url)->toBeFalse()
        ->and($listing->isPublishedAndAvailable())->toBeFalse();

    $listing->load('owner', 'reviewer');
    expect($listing->toArray())->not->toHaveKeys([
        'contact_phone', 'contact_url', 'show_phone', 'show_contact_url',
        'reviewed_by', 'reviewed_at', 'rejection_reason', 'owner', 'reviewer',
    ]);

    expect(fn () => new Listing(['status' => 'published', 'user_id' => $owner->id]))
        ->toThrow(MassAssignmentException::class);
});

test('base publication visibility fails closed on review status dates and disabled hierarchy', function () {
    $listing = listingFixture(User::factory()->create());
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $listing->forceFill([
        'status' => ListingStatus::Published,
        'reviewed_by' => $admin->id,
        'reviewed_at' => now()->subMinute(),
        'published_at' => now()->subMinute(),
        'expires_at' => now()->addDay(),
    ])->save();

    expect($listing->isPublishedAndAvailable())->toBeTrue();

    foreach ([ListingStatus::PendingReview, ListingStatus::Rejected, ListingStatus::Inactive, ListingStatus::Expired] as $status) {
        $listing->forceFill(['status' => $status])->save();
        expect($listing->isPublishedAndAvailable())->toBeFalse();
    }

    $listing->forceFill(['status' => ListingStatus::Published, 'expires_at' => now()])->save();
    expect($listing->isPublishedAndAvailable())->toBeFalse();
    $listing->forceFill(['expires_at' => null])->save();
    expect($listing->isPublishedAndAvailable())->toBeFalse();
    $listing->forceFill(['expires_at' => now()->addDay(), 'published_at' => now()->addMinute()])->save();
    expect($listing->isPublishedAndAvailable())->toBeFalse();
    $listing->forceFill(['published_at' => now()->subMinute(), 'reviewed_at' => null])->save();
    expect($listing->isPublishedAndAvailable())->toBeFalse();
    $listing->forceFill(['reviewed_at' => now()->subMinute()])->save();

    $province = $listing->location->parent;
    $province->update(['is_active' => false]);
    expect($listing->isPublishedAndAvailable())->toBeFalse();
    $province->update(['is_active' => true]);
    $listing->category->update(['is_active' => false]);
    expect($listing->isPublishedAndAvailable())->toBeFalse();
});

test('attribute values reference existing records and cannot be duplicated for a listing', function () {
    $listing = listingFixture(User::factory()->create());
    $attribute = CategoryAttribute::query()->create([
        'category_id' => $listing->category_id,
        'key' => 'condition',
        'name' => ['fa_AF' => 'وضعیت', 'ps' => 'حالت', 'en' => 'Condition'],
        'type' => AttributeType::Text,
    ]);
    $data = ['listing_id' => $listing->id, 'category_attribute_id' => $attribute->id, 'value' => 'Fixture'];

    $value = new ListingAttributeValue;
    $value->forceFill($data)->save();

    expect($listing->attributeValues()->count())->toBe(1)
        ->and($value->categoryAttribute->id)->toBe($attribute->id)
        ->and($attribute->listingValues()->count())->toBe(1);

    expect(fn () => (new ListingAttributeValue)->forceFill($data)->save())
        ->toThrow(QueryException::class);
});

test('taxonomy foreign keys prevent removing referenced categories', function () {
    $listing = listingFixture(User::factory()->create());

    expect(fn () => $listing->category->delete())->toThrow(QueryException::class);
});
