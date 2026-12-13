<?php

use Illuminate\Support\HtmlString;

test('the public shell uses the shared Bazar theme and accessible main landmark', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('data-theme="bazar"', false)
        ->assertSee('id="main-content"', false)
        ->assertSee('href="#main-content"', false)
        ->assertSee(__('ui.skip_to_content'));
});

test('the authentication and panel layouts share the same localized theme', function (string $layout, string $locale, string $direction) {
    app()->setLocale($locale);

    $this->view($layout, [
        'title' => 'Foundation test',
        'slot' => new HtmlString('<p>Layout fixture</p>'),
    ])
        ->assertSee('data-theme="bazar"', false)
        ->assertSee('dir="'.$direction.'"', false)
        ->assertSee('id="main-content"', false)
        ->assertSee('Foundation test')
        ->assertSee('Layout fixture');
})->with([
    ['layouts.auth', 'fa_AF', 'rtl'],
    ['layouts.auth', 'ps', 'rtl'],
    ['layouts.auth', 'en', 'ltr'],
    ['layouts.panel', 'fa_AF', 'rtl'],
    ['layouts.panel', 'ps', 'rtl'],
    ['layouts.panel', 'en', 'ltr'],
]);

test('shared UI translation keys match across all supported locales', function () {
    $reference = array_keys(__('ui', [], 'en'));
    sort($reference);

    foreach (array_keys(config('app.supported_locales')) as $locale) {
        $messages = __('ui', [], $locale);
        $keys = array_keys($messages);
        sort($keys);
        expect($keys)->toBe($reference);

        foreach ($messages as $message) {
            expect(trim($message))->not->toBe('');
        }
    }
});
