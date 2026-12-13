<?php

use App\Models\User;
use Brick\Money\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

test('the permission foundation denies unassigned access and honors revocation', function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    $user = User::factory()->create();
    $permission = Permission::create(['name' => 'foundation.test', 'guard_name' => 'web']);
    $role = Role::create(['name' => 'foundation-test-role', 'guard_name' => 'web']);

    expect($user->can('foundation.test'))->toBeFalse()
        ->and($user->can('foundation.undefined'))->toBeFalse();

    $role->givePermissionTo($permission);
    $user->assignRole($role);

    expect($user->fresh()->can('foundation.test'))->toBeTrue();

    $user->removeRole($role);

    expect($user->fresh()->can('foundation.test'))->toBeFalse();
});

test('activity logging records explicit non-sensitive events', function () {
    $actor = User::factory()->create();
    $entry = activity('foundation-test')->causedBy($actor)->performedOn($actor)
        ->withProperties(['outcome' => 'ok'])->log('technical test');

    expect($entry)->not->toBeNull();
    $this->assertDatabaseHas('activity_log', [
        'id' => $entry->id,
        'description' => 'technical test',
        'causer_id' => $actor->id,
    ]);
    expect(config('activitylog.buffer.enabled'))->toBeFalse();
});

test('the media foundation uses private storage by default', function () {
    expect(Schema::hasTable('media'))->toBeTrue()
        ->and(config('media-library.disk_name'))->toBe('local')
        ->and(config('filesystems.disks.local.root'))->toBe(storage_path('app/private'))
        ->and(config('media-library.queue_conversions_after_database_commit'))->toBeTrue();

    Storage::fake('local');
    Storage::disk('local')->put('foundation/test.txt', 'private fixture');
    Storage::disk('local')->assertExists('foundation/test.txt');
});

test('database search and sitemap defaults require no external services', function () {
    expect(config('scout.driver'))->toBe('database')
        ->and(config('scout.after_commit'))->toBeTrue()
        ->and(config('sitemap.execute_javascript'))->toBeFalse();
});

test('the money library preserves exact integer minor amounts for candidate currencies', function (string $currency) {
    $amount = Money::ofMinor(100, $currency)->plus(Money::ofMinor(25, $currency));

    expect((string) $amount->getMinorAmount())->toBe('125')
        ->and($amount->getCurrency()->getCurrencyCode())->toBe($currency);
})->with(['AFN', 'USD']);
