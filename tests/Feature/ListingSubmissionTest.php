<?php

use App\Actions\Listings\SubmitListing;
use App\Enums\AccessPermission;
use App\Enums\AccountRole;
use App\Enums\AttributeType;
use App\Enums\ListingStatus;
use App\Livewire\Account\CreateListing;
use App\Livewire\Admin\Taxonomy;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Listing;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

function submissionFixture(): array
{
    $names = ['en' => 'Fixture', 'fa_AF' => 'نمونه', 'ps' => 'بېلګه'];
    $category = Category::query()->create(['slug' => 'fixture-category', 'name' => $names]);
    $province = Location::query()->create(['slug' => 'fixture-province', 'name' => $names]);
    $city = Location::query()->create(['slug' => 'fixture-city', 'name' => $names, 'parent_id' => $province->id, 'depth' => 1]);
    $area = Location::query()->create(['slug' => 'fixture-area', 'name' => $names, 'parent_id' => $city->id, 'depth' => 2]);
    $attribute = CategoryAttribute::query()->create([
        'category_id' => $category->id, 'key' => 'condition', 'name' => $names,
        'type' => AttributeType::Select, 'is_required' => true,
        'options' => [
            ['key' => 'new', 'name' => $names],
            ['key' => 'used', 'name' => $names],
        ],
    ]);
    $input = [
        'category_id' => (string) $category->id,
        'province_id' => (string) $province->id,
        'city_id' => (string) $city->id,
        'area_id' => (string) $area->id,
        'title' => 'Fixture listing',
        'description' => 'A valid fixture description.',
        'price_type' => 'fixed',
        'price' => '1250.50',
        'currency' => 'AFN',
        'contact_phone' => '+93700123456',
        'contact_url' => '',
        'show_phone' => true,
        'show_contact_url' => false,
        'attribute_values' => [$attribute->id => 'used'],
    ];

    return compact('category', 'province', 'city', 'area', 'attribute', 'input');
}

test('listing creation route and livewire action require verified explicit permission', function () {
    $this->get(route('listings.create'))->assertRedirect(route('login'));
    $user = User::factory()->unverified()->create()->assignRole(AccountRole::User->value);
    $this->actingAs($user)->get(route('listings.create'))->assertRedirect(route('verification.notice'));
    $this->actingAs(User::factory()->create())->get(route('listings.create'))->assertForbidden();
    $member = User::factory()->create()->assignRole(AccountRole::User->value);
    $this->actingAs($member)->get(route('listings.create'))->assertOk();
    $component = Livewire::test(CreateListing::class);
    Role::findByName(AccountRole::User->value, 'web')->revokePermissionTo(AccessPermission::ListingsCreate->value);
    $this->actingAs($member->fresh());
    $component->call('next')->assertStatus(403);
    $this->assertDatabaseCount('listings', 0);
});

test('listing wizard validates every step and saves an idempotent private pending listing', function () {
    $fixture = submissionFixture();
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $this->actingAs($owner);
    $component = Livewire::test(CreateListing::class)->call('next')->assertHasErrors(['form.category_id', 'form.province_id', 'form.city_id']);
    foreach (['category_id', 'province_id', 'city_id', 'area_id'] as $field) {
        $component->set('form.'.$field, $fixture['input'][$field]);
    }
    $component->call('next')->assertHasNoErrors()->assertSet('step', 2)
        ->call('next')->assertHasErrors('form.title');
    foreach ($fixture['input'] as $field => $value) {
        if (! in_array($field, ['category_id', 'province_id', 'city_id', 'area_id'], true)) {
            $component->set('form.'.$field, $value);
        }
    }
    $component->call('next')->assertHasNoErrors()->assertSet('step', 3)
        ->call('next')->assertHasNoErrors()->assertSet('step', 4);
    $this->assertDatabaseCount('listings', 0);
    $component->call('submit')->assertHasNoErrors()->assertSee(__('listing.submitted'));
    $listing = Listing::query()->sole();
    expect($listing->user_id)->toBe($owner->id)
        ->and($listing->status)->toBe(ListingStatus::PendingReview)
        ->and($listing->price_minor)->toBe(125050)
        ->and($listing->location_id)->toBe($fixture['area']->id)
        ->and($listing->published_at)->toBeNull()
        ->and($listing->isPublishedAndAvailable())->toBeFalse()
        ->and($listing->attributeValues()->sole()->value)->toBe('used');
    $component->call('submit')->assertHasNoErrors();
    $this->assertDatabaseCount('listings', 1);
    $this->assertDatabaseHas('activity_log', ['log_name' => 'listings', 'event' => 'submitted', 'causer_id' => $owner->id]);
});

test('submission rejects incompatible hierarchy attributes amounts and unsafe contact links', function () {
    $fixture = submissionFixture();
    $owner = User::factory()->create()->assignRole(AccountRole::Seller->value);
    $action = app(SubmitListing::class);
    $input = $fixture['input'];
    $invalid = [
        ['city_id' => (string) $fixture['province']->id],
        ['area_id' => (string) $fixture['province']->id],
        ['attribute_values' => []],
        ['attribute_values' => [$fixture['attribute']->id => 'unknown']],
        ['attribute_values' => [$fixture['attribute']->id => 'used', 999999 => 'forged']],
        ['title' => ' a '],
        ['description' => '         a'],
        ['price' => '1.001'],
        ['price' => '-1'],
        ['currency' => 'EUR'],
        ['show_phone' => false],
        ['contact_url' => 'https://t.me.evil.example/user'],
        ['contact_url' => 'javascript:alert(1)'],
    ];

    foreach ($invalid as $changes) {
        expect(fn () => $action->execute($owner, array_replace($input, $changes), (string) Str::uuid()))
            ->toThrow(ValidationException::class);
    }
    $fixture['province']->update(['is_active' => false]);
    expect(fn () => $action->execute($owner, $input, (string) Str::uuid()))->toThrow(ValidationException::class);
    $this->assertDatabaseCount('listings', 0);
});

test('server controls ownership state and contact visibility and deduplicates replayed submissions', function () {
    $fixture = submissionFixture();
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $other = User::factory()->create();
    $key = (string) Str::uuid();
    $action = app(SubmitListing::class);
    $input = array_replace($fixture['input'], [
        'user_id' => $other->id, 'status' => 'published', 'reviewed_by' => $other->id,
        'price_type' => 'negotiable', 'price' => '', 'currency' => '',
        'show_phone' => false, 'show_contact_url' => true, 'contact_url' => 'https://t.me/example_user',
    ]);
    $first = $action->execute($owner, $input, $key)->refresh();
    $second = $action->execute($owner, $input, $key);
    expect($second->id)->toBe($first->id)
        ->and($first->user_id)->toBe($owner->id)
        ->and($first->status)->toBe(ListingStatus::PendingReview)
        ->and($first->reviewed_by)->toBeNull()
        ->and($first->price_minor)->toBeNull()
        ->and($first->currency)->toBeNull()
        ->and($first->show_phone)->toBeFalse();
    $this->assertDatabaseCount('listings', 1);

    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $this->actingAs($admin);
    $names = ['en' => 'Fixture', 'fa_AF' => 'نمونه', 'ps' => 'بېلګه'];
    Livewire::test(Taxonomy::class)->call('switchSection', 'attributes')
        ->call('edit', $fixture['attribute']->id)
        ->set('form.options', [
            ['key' => 'new', 'name' => $names],
            ['key' => 'other', 'name' => $names],
        ])->call('save')->assertHasErrors('form.options');
    expect($fixture['attribute']->fresh()->options[1]['key'])->toBe('used');
});

test('listing translation keys match across all supported locales', function () {
    $keys = array_keys(trans('listing', [], 'en'));
    foreach (['fa_AF', 'ps'] as $locale) {
        expect(array_keys(trans('listing', [], $locale)))->toBe($keys);
    }
});

test('wizard returns to selection when the selected taxonomy becomes unavailable', function () {
    $fixture = submissionFixture();
    $this->actingAs(User::factory()->create()->assignRole(AccountRole::User->value));
    $component = Livewire::test(CreateListing::class);
    foreach (['category_id', 'province_id', 'city_id', 'area_id'] as $field) {
        $component->set('form.'.$field, $fixture['input'][$field]);
    }

    $component->call('next')->assertSet('step', 2);
    $fixture['category']->update(['is_active' => false]);
    $component->call('next')->assertHasErrors('form.category_id')->assertSet('step', 1);
    $this->assertDatabaseCount('listings', 0);
});
