<?php

namespace Enuenan\FontAwesomeBlade;

use Enuenan\FontAwesomeBlade\Support\ClassBuilder;

final class FontAwesomeBlade
{
    public function classes(string $icon, ?string $style = null, ?string $family = null, array $extra = [], array $mods = []): string
    {
        return app(ClassBuilder::class)->build($icon, $style, $family, $extra, $mods);
    }

    public function tag(string $icon, array $attrs = [], ?string $style = null, ?string $family = null): string
    {
        $class = $this->classes($icon, $style, $family, [], []);
        $attrs['class'] = trim(($attrs['class'] ?? '') . ' ' . $class);

        $attrStr = collect($attrs)
            ->map(fn($v, $k) => $v === null ? '' : $k . '="' . e((string) $v) . '"')
            ->filter()
            ->implode(' ');

        return "<i {$attrStr}></i>";
    }
}
