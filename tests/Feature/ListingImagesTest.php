<?php

use App\Actions\Listings\ListingImages;
use App\Actions\Listings\SubmitListing;
use App\Enums\AccountRole;
use App\Enums\ListingStatus;
use App\Livewire\Account\ManageListingImages;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    Storage::fake(ListingImages::DISK);
});

function imageSubmission(): array
{
    $names = ['en' => 'Fixture', 'fa_AF' => 'نمونه', 'ps' => 'بېلګه'];
    $category = Category::query()->create(['slug' => 'image-category', 'name' => $names]);
    $province = Location::query()->create(['slug' => 'image-province', 'name' => $names]);
    $city = Location::query()->create(['slug' => 'image-city', 'name' => $names, 'parent_id' => $province->id, 'depth' => 1]);

    return [
        'category_id' => (string) $category->id,
        'province_id' => (string) $province->id,
        'city_id' => (string) $city->id,
        'area_id' => '',
        'title' => 'Image fixture listing',
        'description' => 'A valid fixture description.',
        'price_type' => 'negotiable',
        'price' => '',
        'currency' => '',
        'contact_phone' => '+93700123456',
        'contact_url' => '',
        'show_phone' => true,
        'show_contact_url' => false,
        'attribute_values' => [],
    ];
}

test('images persist in private order and are accessible only to authorized accounts', function () {
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $other = User::factory()->create()->assignRole(AccountRole::User->value);
    $admin = User::factory()->create()->assignRole(AccountRole::Admin->value);
    $input = imageSubmission();
    $key = (string) Str::uuid();
    $action = app(SubmitListing::class);
    $listing = $action->execute($owner, $input, $key, [
        UploadedFile::fake()->image('first.jpg', 20, 20),
        UploadedFile::fake()->image('second.png', 30, 20),
    ]);
    $service = app(ListingImages::class);
    $records = $service->records($listing);
    expect($records->pluck('order_column')->all())->toBe([1, 2]);
    foreach ($records as $record) {
        expect($record->disk)->toBe(ListingImages::DISK);
        Storage::disk(ListingImages::DISK)->assertExists($record->getPathRelativeToRoot());
    }
    expect($listing->load('media')->toArray())->not->toHaveKey('media');
    expect($action->execute($owner, $input, $key)->id)->toBe($listing->id);
    $this->assertDatabaseCount('media', 2);

    $url = route('listings.image', [$listing, $records->first()->id]);
    $this->get($url)->assertRedirect(route('login'));
    $this->actingAs($other)->get($url)->assertForbidden();
    $this->get(route('listings.images', $listing))->assertForbidden();
    $response = $this->actingAs($owner)->get($url)->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg')
        ->assertHeader('X-Content-Type-Options', 'nosniff');
    expect($response->headers->get('Cache-Control'))->toContain('no-store');
    $this->actingAs($admin)->get($url)->assertOk();
});

test('invalid images and limit violations roll back listing and private files', function () {
    $owner = User::factory()->create()->assignRole(AccountRole::User->value);
    $input = imageSubmission();
    $action = app(SubmitListing::class);
    $invalid = [
        UploadedFile::fake()->createWithContent('fake.jpg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
        UploadedFile::fake()->image('large.jpg')->size(6000),
        UploadedFile::fake()->image('wide.jpg', 4097, 10),
    ];
    foreach ($invalid as $file) {
        expect(fn () => $action->execute($owner, $input, (string) Str::uuid(), [
            UploadedFile::fake()->image('valid.jpg'), $file,
        ]))->toThrow(ValidationException::class);
        $this->assertDatabaseCount('listings', 0);
        $this->assertDatabaseCount('media', 0);
        expect(Storage::disk(ListingImages::DISK)->allFiles())->toBe([]);
    }
    config(['listings.max_images' => 1]);
    expect(fn () => $action->execute($owner, $input, (string) Str::uuid(), [
        UploadedFile::fake()->image('first.jpg'),
        UploadedFile::fake()->image('second.jpg'),
    ]))->toThrow(ValidationException::class);
    $this->assertDatabaseCount('listings', 0);
});

test('pending image manager scopes mutations and maintains the cover order', function () {
    $owner = User::factory()->create()->assignRole(AccountRole::Seller->value);
    $other = User::factory()->create()->assignRole(AccountRole::User->value);
    $input = imageSubmission();
    $action = app(SubmitListing::class);
    $listing = $action->execute($owner, $input, (string) Str::uuid(), [UploadedFile::fake()->image('first.jpg')]);
    $otherListing = $action->execute($other, $input, (string) Str::uuid(), [UploadedFile::fake()->image('other.jpg')]);
    $service = app(ListingImages::class);
    $foreign = $service->records($otherListing)->first();
    $this->actingAs($owner)->get(route('listings.images', $listing))->assertOk();
    $this->get(route('listings.image', [$listing, $foreign->id]))->assertNotFound();

    $component = Livewire::test(ManageListingImages::class, ['listing' => $listing->id])
        ->set('uploads', [UploadedFile::fake()->image('second.png')])
        ->call('addImages')->assertHasNoErrors();
    $records = $service->records($listing);
    expect($records)->toHaveCount(2);
    $first = $records[0];
    $second = $records[1];
    $component->call('moveImage', $second->id, -1)->assertHasNoErrors();
    expect($service->records($listing)->pluck('id')->all())->toBe([$second->id, $first->id]);
    $component->call('removeImage', $first->id)->assertHasNoErrors();
    Storage::disk(ListingImages::DISK)->assertMissing($first->getPathRelativeToRoot());
    expect($service->records($listing)->pluck('order_column')->all())->toBe([1]);
    $component->call('removeImage', $foreign->id)->assertStatus(404);
    $this->assertDatabaseHas('media', ['id' => $foreign->id]);

    // A rejected Livewire request does not return a reusable component snapshot.
    $component = Livewire::test(ManageListingImages::class, ['listing' => $listing->id]);
    $listing->forceFill(['status' => ListingStatus::Published])->save();
    $this->get(route('listings.images', $listing))->assertForbidden();
    $component->call('removeImage', $second->id)->assertStatus(403);
    $this->assertDatabaseHas('media', ['id' => $second->id]);
});
