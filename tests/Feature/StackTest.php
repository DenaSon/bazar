<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\Fixtures\StackProbe;

uses(RefreshDatabase::class);

test('the livewire and mary component stack renders and updates', function () {
    Livewire::test(StackProbe::class)
        ->assertSee('Increment')
        ->assertSee('Alpine fixture')
        ->assertSet('count', 0)
        ->call('increment')
        ->assertSet('count', 1);
});

test('the configured test database supports persistence', function () {
    $expectedDriver = getenv('BAZAR_EXPECT_DB_DRIVER') ?: 'sqlite';

    expect(DB::connection()->getDriverName())->toBe($expectedDriver);

    $user = User::factory()->create();

    $this->assertDatabaseHas('users', ['id' => $user->id]);
});
