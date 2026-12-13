<?php

use App\Enums\AccountRole;
use App\Enums\AttributeType;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Location;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$email = $argv[1] ?? '';
$password = $argv[2] ?? '';
$database = config('database.connections.sqlite.database');

if (! $app->environment('testing')
    || getenv('BAZAR_SERVICE_SMOKE') !== '1'
    || config('app.url') !== 'http://127.0.0.1:8765'
    || config('database.default') !== 'sqlite'
    || ! is_string($database)
    || basename($database) !== 'probe.sqlite'
    || ! str_ends_with($email, '@example.test')
    || strlen($password) < 16
) {
    throw new RuntimeException('Only isolated browser listing fixtures are permitted.');
}

app(DatabaseSeeder::class)->run();
User::factory()->create(['email' => $email, 'password' => $password, 'locale' => 'en'])->assignRole(AccountRole::User->value);
$names = ['en' => 'Listing fixture', 'fa_AF' => 'نمونه آگهی', 'ps' => 'د اعلان بېلګه'];
$category = Category::query()->create(['slug' => 'listing-browser-category', 'name' => $names]);
$province = Location::query()->create(['slug' => 'listing-browser-province', 'name' => $names]);
$city = Location::query()->create(['slug' => 'listing-browser-city', 'name' => $names, 'parent_id' => $province->id, 'depth' => 1]);
$attribute = CategoryAttribute::query()->create([
    'category_id' => $category->id,
    'key' => 'condition',
    'name' => ['en' => 'Condition', 'fa_AF' => 'وضعیت', 'ps' => 'حالت'],
    'type' => AttributeType::Text,
    'is_required' => true,
]);

echo json_encode(['category' => $category->id, 'province' => $province->id, 'city' => $city->id], JSON_THROW_ON_ERROR);
