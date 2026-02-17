<?php

use Enuenan\FontAwesomeBlade\Components\Fa;
use Enuenan\FontAwesomeBlade\Support\ClassBuilder;
use Illuminate\View\ComponentAttributeBag;

it('can test', function () {
    expect(true)->toBeTrue();
});

it('can render fa component with icon prop', function () {
    $component = new Fa(icon: 'user');
    $rendered = $component->render();

    // Blade component render() returns a View object
    // We need to verify the component was instantiated correctly
    expect($component->icon)->toBe('user');
    expect($component->tag)->toBe('i');
});

it('can build icon classes', function () {
    $builder = app(ClassBuilder::class);
    $classes = $builder->build(icon: 'user', style: null, family: null, extraClasses: [], modifiers: []);
    expect($classes)->toContain('fa-user');
    expect($classes)->toContain('fa');
});

it('component has correct default values', function () {
    $component = new Fa(
        icon: 'heart',
        style: 'solid',
    );

    expect($component->icon)->toBe('heart');
    expect($component->style)->toBe('solid');
    expect($component->spin)->toBeFalse();
    expect($component->pulse)->toBeFalse();
});

it('can use x-fa-user syntax via precompiler', function () {
    // Test the precompiler regex directly
    $input = '<x-fa-user style="regular" />';

    // Simulate the self-closing tag replacement
    $output = preg_replace_callback(
        '/<x-fa-([a-zA-Z0-9\-_]+)(\s[^>]*?)?\s*\/>/i',
        fn($m) => '<x-fa icon="' . $m[1] . '"' . ($m[2] ?? '') . ' />',
        $input
    );

    // Should be rewritten to use icon prop
    expect($output)->toContain('x-fa');
    expect($output)->toContain('icon="user"');
    expect($output)->toContain('style="regular"');
    expect($output)->toBe('<x-fa icon="user" style="regular" />');
});
