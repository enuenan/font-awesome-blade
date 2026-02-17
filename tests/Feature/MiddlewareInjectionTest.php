<?php

use Illuminate\Support\Facades\Route;
use Enuenan\FontAwesomeBlade\Http\Middleware\InjectFontAwesome;

beforeEach(function () {
    Route::middleware([InjectFontAwesome::class])->get('/test-page', function () {
        return response('<html><head><title>X</title></head><body>Hello</body></html>')
            ->header('Content-Type', 'text/html');
    });

    Route::middleware([InjectFontAwesome::class])->get('/json', function () {
        return response()->json(['ok' => true]);
    });
});

it('injects styles into head for html responses', function () {
    config()->set('font-awesome-blade-user.auto_inject', true);
    // ensure your internal config contains a cdn url so something is injected
    config()->set('font-awesome-blade.cdn', [
        'fontawesome' => 'https://example.test/fontawesome.css',
    ]);
    config()->set('font-awesome-blade.cdn_base', ['fontawesome']);
    config()->set('font-awesome-blade.cdn_by_style', []);

    $res = $this->get('/test-page');
    $res->assertOk();

    $content = $res->getContent();
    expect($content)->toContain('https://example.test/fontawesome.css')
        ->toContain('</head>');
});

it('does not inject into json responses', function () {
    $res = $this->get('/json');
    $res->assertOk();

    expect($res->headers->get('Content-Type'))->toContain('application/json');
    expect($res->getContent())->toContain('{"ok":true}')
        ->not->toContain('<link');
});
