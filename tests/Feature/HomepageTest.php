<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Vite;

uses(RefreshDatabase::class);

test('the public homepage uses the selected language and presents the honest product scope', function (string $locale, string $languageTag, string $direction) {
    $this->withSession(['locale' => $locale])
        ->get(route('home'))
        ->assertOk()
        ->assertSee('lang="'.$languageTag.'"', false)
        ->assertSee('dir="'.$direction.'"', false)
        ->assertSee(__('home.hero_title', [], $locale))
        ->assertSee(__('home.meta_title', [], $locale))
        ->assertSee('name="description"', false)
        ->assertSee(__('home.meta_description', [], $locale))
        ->assertSee(__('home.classifieds_title', [], $locale))
        ->assertSee(__('home.marketplace_title', [], $locale))
        ->assertSee(__('home.listings_empty', [], $locale))
        ->assertSee(__('home.shops_empty', [], $locale))
        ->assertSee(__('home.availability', [], $locale))
        ->assertSee(__('home.category_preview', [], $locale))
        ->assertSee(__('home.category_search', [], $locale))
        ->assertSee('id="bazar-mobile-dock"', false)
        ->assertSee('data-testid="theme-toggle"', false)
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('href="'.route('login').'"', false)
        ->assertDontSee('href="'.route('dashboard').'"', false);
})->with([
    ['fa_AF', 'fa-AF', 'rtl'],
    ['ps', 'ps', 'rtl'],
    ['en', 'en', 'ltr'],
]);

test('homepage translation keys are complete across the three supported locales', function () {
    $reference = array_keys(Lang::get('home', [], 'en', false));
    sort($reference);

    foreach (array_keys(config('app.supported_locales')) as $locale) {
        $messages = Lang::get('home', [], $locale, false);
        $keys = array_keys($messages);
        sort($keys);

        expect($keys)->toBe($reference);

        foreach ($messages as $message) {
            expect(trim($message))->not->toBe('');
        }
    }
});

test('authenticated homepage links use the real account routes', function () {
    $user = User::factory()->create(['locale' => 'en']);

    $this->actingAs($user)
        ->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('dashboard').'"', false)
        ->assertSee('href="'.route('profile').'"', false)
        ->assertSee('action="'.route('logout').'"', false)
        ->assertDontSee('href="'.route('register').'"', false);
});

test('unverified account navigation directs the visitor to email verification instead of the dashboard', function () {
    $user = User::factory()->unverified()->create(['locale' => 'en']);

    $this->actingAs($user)
        ->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('verification.notice').'"', false)
        ->assertSee('href="'.route('profile').'"', false)
        ->assertSee('action="'.route('logout').'"', false)
        ->assertDontSee('href="'.route('dashboard').'"', false);
});

test('only RTL homepage responses preload the versioned local font before the stylesheet', function (string $locale, bool $rtl) {
    $response = $this->withSession(['locale' => $locale])->get(route('home'))->assertOk();

    if ($rtl) {
        $response->assertSeeInOrder([
            '<link rel="preload" href="'.Vite::asset('resources/fonts/Vazirmatn-variable.woff2').'" as="font" type="font/woff2" crossorigin="anonymous">',
            '<link rel="stylesheet"',
        ], false);
    } else {
        $response->assertDontSee('as="font"', false);
    }
})->with([
    ['fa_AF', true],
    ['ps', true],
    ['en', false],
]);
