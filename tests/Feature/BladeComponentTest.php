<?php

use Illuminate\Support\Facades\Blade;

it('renders webfonts mode as an i tag by default', function () {
    config()->set('font-awesome-blade-user.mode', 'webfonts');

    $html = view()->make('font-awesome-blade::components.fa', [
        'icon' => 'user',
        'style' => 'solid',
        'family' => 'classic',
        'tag' => null,
        'mode' => null,
    ])->render();

    expect($html)->toContain('<i')
        ->toContain('fa-user')
        ->toContain('fa-solid');
});

it('renders aria-hidden when no a11y label is provided', function () {
    $html = Blade::render('<x-fa icon="user" />');

    expect($html)->toContain('aria-hidden="true"');
});

it('renders role=img when aria-label is provided', function () {
    $html = Blade::render('<x-fa icon="user" aria-label="User icon" />');

    expect($html)->toContain('role="img"')
        ->not->toContain('aria-hidden="true"');
});
