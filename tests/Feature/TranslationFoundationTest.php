<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Spatie\Translatable\Translatable;
use Spatie\Translatable\TranslatableServiceProvider;
use Tests\Fixtures\TranslatableProbe;

test('the translation provider uses the configured locales and deterministic fallback', function () {
    expect(app()->providerIsLoaded(TranslatableServiceProvider::class))->toBeTrue()
        ->and(app(Translatable::class)->locales)->toBe(['fa_AF', 'ps', 'en'])
        ->and(app(Translatable::class)->fallbackLocale)->toBe('en')
        ->and(app(Translatable::class)->fallbackAny)->toBeFalse();
});

test('translation maps persist as JSON and can be retrieved and searched in supported locales', function () {
    Schema::create('translation_foundation_probes', function (Blueprint $table) {
        $table->temporary();
        $table->id();
        $table->json('name');
    });

    try {
        $translations = ['fa_AF' => 'وسایل نقلیه', 'ps' => 'وسایط', 'en' => 'Vehicles'];
        $probe = TranslatableProbe::create(['name' => $translations])->fresh();
        $other = TranslatableProbe::create(['name' => ['fa_AF' => 'خانه', 'en' => 'Home']]);

        // JSON object member order is not guaranteed by the database.
        $stored = $probe->getTranslations('name');
        ksort($stored);
        ksort($translations);

        expect($stored)->toBe($translations);

        foreach ($translations as $locale => $value) {
            app()->setLocale($locale);
            expect($probe->name)->toBe($value);
        }

        app()->setLocale('ps');
        expect($other->name)->toBe('Home')
            ->and($other->getTranslation('name', 'ps', false))->toBe('');

        $probe->setTranslation('name', 'en', 'Motor vehicles')->save();

        expect($probe->fresh()->getTranslation('name', 'fa_AF'))->toBe('وسایل نقلیه')
            ->and($probe->fresh()->getTranslation('name', 'en'))->toBe('Motor vehicles')
            ->and(TranslatableProbe::query()->whereTranslationLike('name', 'vehicles')->count())->toBe(1)
            ->and(TranslatableProbe::query()->whereTranslationLike('name', 'وسایط', ['ps'])->count())->toBe(1)
            ->and(TranslatableProbe::query()->whereTranslationLike('name', 'vehicles', [])->count())->toBe(0);
    } finally {
        Schema::dropIfExists('translation_foundation_probes');
    }
});

test('the documented translation map validation rejects unknown or missing locale keys', function () {
    $locales = array_keys(config('app.supported_locales'));
    $rules = [
        'name' => ['required', 'array:'.implode(',', $locales), 'required_array_keys:'.implode(',', $locales)],
        'name.*' => ['required', 'string', 'max:120'],
    ];

    expect(Validator::make(['name' => ['fa_AF' => 'بازار', 'ps' => 'بازار', 'en' => 'Market']], $rules)->passes())->toBeTrue()
        ->and(Validator::make(['name' => ['fa_AF' => 'بازار', 'ps' => 'بازار', 'en' => 'Market', 'fr' => 'Marché']], $rules)->fails())->toBeTrue()
        ->and(Validator::make(['name' => ['fa_AF' => 'بازار', 'en' => 'Market']], $rules)->fails())->toBeTrue();
});
