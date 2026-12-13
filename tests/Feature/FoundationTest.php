<?php

use Illuminate\Support\Facades\Validator;

test('the development foundation uses Dari with an English fallback and UTC storage', function () {
    expect(config('app.name'))->toBe('Bazar')
        ->and(config('app.locale'))->toBe('fa_AF')
        ->and(config('app.fallback_locale'))->toBe('en')
        ->and(config('app.timezone'))->toBe('UTC')
        ->and(config('app.display_timezone'))->toBe('Asia/Kabul')
        ->and(array_keys(config('app.supported_locales')))->toBe(['fa_AF', 'ps', 'en']);
});

test('generic validation messages support Dari and Pashto', function (string $locale, string $attribute, string $message) {
    app()->setLocale($locale);

    $validator = Validator::make([], ['name' => 'required'], [], ['name' => $attribute]);

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->first('name'))->toBe($message);
})->with([
    ['fa_AF', 'نام', 'وارد کردن نام الزامی است.'],
    ['ps', 'نوم', 'د نوم ډکول اړین دي.'],
]);

test('the public shell uses the current locale and reading direction', function (string $locale, string $languageTag, string $direction, string $title) {
    app()->setLocale($locale);

    $this->get('/')
        ->assertOk()
        ->assertSee('lang="'.$languageTag.'"', false)
        ->assertSee('dir="'.$direction.'"', false)
        ->assertSee($title);
})->with([
    ['fa_AF', 'fa-AF', 'rtl', 'بازار'],
    ['ps', 'ps', 'rtl', 'بازار'],
    ['en', 'en', 'ltr', 'Bazar'],
]);
