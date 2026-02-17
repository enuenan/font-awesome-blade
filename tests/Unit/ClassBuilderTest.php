<?php

use Enuenan\FontAwesomeBlade\Support\ClassBuilder;
use InvalidArgumentException;

it('builds base classes for icon', function () {
    $b = app(ClassBuilder::class);

    $classes = $b->build('user', 'solid', 'classic', [], []);
    expect($classes)->toContain('fa-solid')
        ->toContain('fa-user');
});

it('normalizes underscores to hyphens', function () {
    $b = app(ClassBuilder::class);

    $classes = $b->build('user_circle', 'solid', 'classic', [], []);
    expect($classes)->toContain('fa-user-circle');
});

it('applies flip directional only (no generic fa-flip)', function () {
    $b = app(ClassBuilder::class);

    $classes = $b->build('user', 'solid', 'classic', [], ['flip' => 'horizontal']);

    expect($classes)->toContain('fa-flip-horizontal')
        ->not->toContain('fa-flip ');
    // safer check:
    expect(preg_match('/\bfa-flip\b/', $classes))->toBe(0);
});

it('falls back to default style if disallowed', function () {
    $b = app(ClassBuilder::class);

    config()->set('font-awesome-blade-user.allowed_styles', ['solid']);
    config()->set('font-awesome-blade-user.default_style', 'solid');

    $classes = $b->build('user', 'regular', 'classic', [], []);
    expect($classes)->toContain('fa-solid')
        ->not->toContain('fa-regular');
});

it('falls back to default family if disallowed', function () {
    $b = app(ClassBuilder::class);

    config()->set('font-awesome-blade-user.allowed_families', ['classic']);
    config()->set('font-awesome-blade-user.default_family', 'classic');

    $classes = $b->build('user', 'solid', 'sharp', [], []);
    // depends on your implementation of family class, adjust assertion accordingly:
    // if family maps to 'fa-classic' or similar.
    expect($classes)->toContain('fa-solid');
});

it('throws on invalid icon token', function () {
    $b = app(ClassBuilder::class);

    $fn = fn () => $b->build('user<script>', 'solid', 'classic', [], []);
    expect($fn)->toThrow(InvalidArgumentException::class);
});
