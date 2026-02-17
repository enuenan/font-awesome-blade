<?php

namespace Enuenan\FontAwesomeBlade\Support;

use InvalidArgumentException;

final class ClassBuilder
{
    public function build(
        string $icon,
        ?string $style,
        ?string $family,
        array $extraClasses = [],
        array $modifiers = []
    ): string {

        if (!$this->isSafeToken($icon)) {
            throw new InvalidArgumentException("Invalid icon name: {$icon}");
        }

        // 🔹 User config defaults
        $style = $style ?: config('font-awesome-blade-user.default_style', 'solid');
        $family = $family ?: config('font-awesome-blade-user.default_family', 'classic');

        // 🔹 Enforce allowed styles
        $allowedStyles = config('font-awesome-blade-user.allowed_styles', []);
        if (!empty($allowedStyles) && !in_array($style, $allowedStyles, true)) {
            $style = config('font-awesome-blade-user.default_style', 'solid');
        }

        $styleMap = config('font-awesome-blade.style_class_map', []);
        $familyMap = config('font-awesome-blade.family_class_map', []);

        $classes = [];

        if (!empty($familyMap[$family])) {
            $classes[] = $familyMap[$family];
        }

        $classes[] = $styleMap[$style] ?? 'fa-solid';
        $classes[] = 'fa-' . $icon;

        foreach ($this->modifierClasses($modifiers) as $modifierClass) {
            $classes[] = $modifierClass;
        }

        foreach ($extraClasses as $class) {
            if (is_string($class) && trim($class) !== '') {
                $classes[] = trim($class);
            }
        }

        return implode(' ', array_unique($classes));
    }

    private function modifierClasses(array $m): array
    {
        $out = [];

        $boolMap = [
            'spin'   => 'fa-spin',
            'spin-reverse'   => 'fa-spin fa-spin-reverse',
            'spin-pulse'   => 'fa-pulse',
            'pulse'  => 'fa-pulse',
            'fw'     => 'fa-fw',
            'beat'   => 'fa-beat',
            'beat-fade' => 'fa-beat-fade',
            'fade'   => 'fa-fade',
            'bounce' => 'fa-bounce',
            'shake'  => 'fa-shake',
            'flip'  => 'fa-flip',
        ];

        foreach ($boolMap as $key => $class) {
            if (!empty($m[$key])) {
                $out[] = $class;
            }
        }

        if (!empty($m['size']) && $this->isSafeToken($m['size'])) {
            $size = strtolower($m['size']);
            $out[] = str_starts_with($size, 'fa-') ? $size : 'fa-' . $size;
        }

        if (!empty($m['rotate']) && in_array($m['rotate'], ['90', '180', '270'], true)) {
            $out[] = 'fa-rotate-' . $m['rotate'];
        }

        if (!empty($m['flip']) && in_array($m['flip'], ['horizontal', 'vertical', 'both'], true)) {
            $out[] = 'fa-flip-' . $m['flip'];
        }

        return $out;
    }

    private function isSafeToken(string $token): bool
    {
        return (bool) preg_match('/^[a-z0-9\-]+$/', $token);
    }
}
