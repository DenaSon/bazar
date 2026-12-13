<?php

use App\Enums\AccountRole;
use App\Enums\AttributeType;
use App\Livewire\Admin\Taxonomy;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

function taxonomyNames(string $english = 'Vehicles'): array
{
    return ['fa_AF' => 'وسایط نقلیه', 'ps' => 'وسایط', 'en' => $english];
}

test('taxonomy administration requires a verified admin for routes and component requests', function () {
    $this->get(route('admin.taxonomy'))->assertRedirect(route('login'));

    foreach ([AccountRole::User, AccountRole::Seller] as $role) {
        $member = User::factory()->create()->assignRole($role->value);
        $this->actingAs($member)->get(route('admin.taxonomy'))->assertForbidden();
        Livewire::test(Taxonomy::class)->assertStatus(403);
    }

    $unverified = User::factory()->unverified()->create()->assignRole(AccountRole::Admin->value);
    $this->actingAs($unverified)->get(route('admin.taxonomy'))->assertRedirect(route('verification.notice'));
    expect(Gate::forUser($unverified)->allows('access-admin'))->toBeFalse();

    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $this->actingAs($admin)->get(route('admin.taxonomy'))->assertOk();

    $component = Livewire::test(Taxonomy::class)->call('create');
    $admin->removeRole(AccountRole::Admin->value);
    $this->actingAs($admin->fresh());
    $component->call('save')->assertStatus(403);
    $this->assertDatabaseCount('categories', 0);
});

test('categories support complete translations stable identifiers and effective ancestor availability', function () {
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $this->actingAs($admin);

    $component = Livewire::test(Taxonomy::class)->call('create')
        ->set('form.slug', 'vehicles')
        ->set('form.name', ['en' => 'Vehicles'])
        ->call('save')->assertHasErrors('form.name')
        ->set('form.name', taxonomyNames())
        ->call('save')->assertHasNoErrors();

    $root = Category::query()->where('slug', 'vehicles')->firstOrFail();
    expect($root->depth)->toBe(0)->and($root->isAvailable())->toBeTrue();
    expect($root->getTranslation('name', 'ps', false))->toBe('وسایط');
    $this->assertDatabaseHas('activity_log', ['log_name' => 'taxonomy', 'subject_type' => Category::class, 'subject_id' => $root->id, 'causer_id' => $admin->id, 'event' => 'created']);

    $component->call('create')->set('form.slug', 'vehicles')
        ->set('form.name', taxonomyNames())->call('save')->assertHasErrors('form.slug')
        ->set('form.slug', 'cars')->set('form.parentId', (string) $root->id)
        ->set('form.name', taxonomyNames('Cars'))->call('save')->assertHasNoErrors();
    $child = Category::query()->where('slug', 'cars')->firstOrFail();
    expect($child->parent_id)->toBe($root->id)->and($child->depth)->toBe(1);

    $component->call('edit', $root->id)
        ->set('form.slug', 'tampered')->set('form.parentId', (string) $child->id)
        ->set('form.name.en', 'Motor vehicles')->set('form.isActive', false)
        ->call('save')->assertHasNoErrors();
    $root->refresh();
    expect($root->slug)->toBe('vehicles')->and($root->parent_id)->toBeNull()
        ->and($root->getTranslation('name', 'en', false))->toBe('Motor vehicles')
        ->and($child->fresh()->isAvailable())->toBeFalse();

    $component->call('create')->set('form.slug', 'blocked-child')->set('form.name', taxonomyNames())
        ->set('form.parentId', (string) $root->id)->call('save')->assertHasErrors('form.parentId');
    $this->assertDatabaseMissing('categories', ['slug' => 'blocked-child']);

    $component->call('edit', $root->id)->set('form.isActive', true)->call('save')->assertHasNoErrors();
    expect($child->fresh()->isAvailable())->toBeTrue();
});

test('locations enforce province city area depth and block disabled ancestors', function () {
    $this->actingAs(User::factory()->create()->assignRole(AccountRole::Admin->value));
    $component = Livewire::test(Taxonomy::class)->call('switchSection', 'locations');
    $parent = '';
    foreach (['fixture-province', 'fixture-city', 'fixture-area'] as $depth => $slug) {
        $component->call('create')->set('form.slug', $slug)->set('form.parentId', $parent)
            ->set('form.name', taxonomyNames($slug))->call('save')->assertHasNoErrors();
        $record = Location::query()->where('slug', $slug)->firstOrFail();
        expect($record->depth)->toBe($depth)->and($record->isAvailable())->toBeTrue();
        $parent = (string) $record->id;
    }
    $component->call('create')->set('form.slug', 'invalid-fourth-level')->set('form.parentId', $parent)
        ->set('form.name', taxonomyNames())->call('save')->assertHasErrors('form.parentId');
    $province = Location::query()->where('slug', 'fixture-province')->firstOrFail();
    $component->call('edit', $province->id)->set('form.isActive', false)->call('save')->assertHasNoErrors();
    expect(Location::query()->where('slug', 'fixture-area')->firstOrFail()->isAvailable())->toBeFalse();
    $this->assertDatabaseCount('locations', 3);
});

test('select attributes validate option keys and translations and are scoped to their category', function () {
    $this->actingAs(User::factory()->create()->assignRole(AccountRole::Admin->value));
    $category = Category::query()->create(['slug' => 'vehicles', 'name' => taxonomyNames()]);
    $component = Livewire::test(Taxonomy::class)->call('switchSection', 'attributes')->call('create')
        ->set('form.slug', 'fuel')->set('form.parentId', (string) $category->id)
        ->set('form.name', taxonomyNames('Fuel'))->set('form.type', 'select')
        ->call('save')->assertHasErrors('form.options');

    $options = [
        ['key' => 'petrol', 'name' => ['fa_AF' => 'پترول', 'ps' => 'پټرول', 'en' => 'Petrol']],
        ['key' => 'diesel', 'name' => ['fa_AF' => 'دیزل', 'ps' => 'ډیزل', 'en' => 'Diesel']],
    ];
    $component->set('form.options', [$options[0], $options[0]])
        ->call('save')->assertHasErrors('form.options.0.key')
        ->set('form.options', $options)->set('form.isRequired', true)
        ->call('save')->assertHasNoErrors();

    $attribute = CategoryAttribute::query()->firstOrFail();
    expect($attribute->category_id)->toBe($category->id)
        ->and($attribute->type)->toBe(AttributeType::Select)
        ->and($attribute->is_required)->toBeTrue()
        ->and($attribute->options[1]['name']['en'])->toBe('Diesel')
        ->and($attribute->isAvailable())->toBeTrue();

    $component->call('edit', $attribute->id)->set('form.type', 'number')
        ->set('form.name.en', 'Fuel type')->call('save')->assertHasNoErrors();
    expect($attribute->fresh()->type)->toBe(AttributeType::Select);
    $category->update(['is_active' => false]);
    expect($attribute->fresh()->isAvailable())->toBeFalse();
});

test('taxonomy UI locales have matching keys and search covers managed translations', function () {
    $this->actingAs(User::factory()->create(['locale' => 'en'])->assignRole(AccountRole::Admin->value));
    $keys = array_keys(trans('taxonomy', [], 'en'));
    foreach (['fa_AF', 'ps'] as $locale) {
        expect(array_keys(trans('taxonomy', [], $locale)))->toBe($keys);
    }
    Category::query()->create(['slug' => 'vehicles', 'name' => taxonomyNames()]);
    Category::query()->create(['slug' => 'property', 'name' => ['fa_AF' => 'املاک', 'ps' => 'جایدادونه', 'en' => 'Property']]);

    Livewire::test(Taxonomy::class)->set('search', 'وسایط')
        ->assertSee('vehicles')->assertDontSee('property');
});
