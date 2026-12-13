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
