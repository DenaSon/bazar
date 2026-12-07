<?php

use Illuminate\Support\Facades\Validator;

test('the development foundation uses Persian with an English fallback and UTC storage', function () {
    expect(config('app.locale'))->toBe('fa')
        ->and(config('app.fallback_locale'))->toBe('en')
        ->and(config('app.timezone'))->toBe('UTC')
        ->and(config('app.display_timezone'))->toBe('Asia/Tehran');
});

test('generic validation messages support Persian', function () {
    $validator = Validator::make([], ['name' => 'required'], [], ['name' => 'نام']);

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->first('name'))->toBe('وارد کردن نام الزامی است.');
});
