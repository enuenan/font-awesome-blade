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

        $icon = strtolower($icon);
        $icon = str_replace('_', '-', $icon);

        if (! $this->isSafeToken($icon)) {
            throw new InvalidArgumentException("Invalid icon name: {$icon}");
        }

        // 🔹 User config defaults
        $style = $style ?: config('font-awesome-blade-user.default_style', 'solid');
        $family = $family ?: config('font-awesome-blade-user.default_family', 'classic');

        // 🔹 Enforce allowed styles
        $allowedStyles = config('font-awesome-blade-user.allowed_styles', []);
        if (! empty($allowedStyles) && ! in_array($style, $allowedStyles, true)) {
            $style = config('font-awesome-blade-user.default_style', 'solid');
        }

        $allowedFamilies = config('font-awesome-blade-user.allowed_families', []);
        if (!empty($allowedFamilies) && !in_array($family, $allowedFamilies, true)) {
            $family = config('font-awesome-blade-user.default_family', 'classic');
        }

        $styleMap = config('font-awesome-blade.style_class_map', []);
        $familyMap = config('font-awesome-blade.family_class_map', []);

        $classes = [];

        if (! empty($familyMap[$family])) {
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
            'spin' => 'fa-spin',
            'spin-reverse' => 'fa-spin fa-spin-reverse',
            'spin-pulse' => 'fa-pulse',
            'pulse' => 'fa-pulse',
            'fw' => 'fa-fw',
            'beat' => 'fa-beat',
            'beat-fade' => 'fa-beat-fade',
            'fade' => 'fa-fade',
            'bounce' => 'fa-bounce',
            'shake' => 'fa-shake',
            // 🔥 removed: 'flip' => 'fa-flip',
        ];

        foreach ($boolMap as $key => $class) {
            if (!empty($m[$key])) {
                foreach (preg_split('/\s+/', $class) as $c) {
                    $out[] = $c;
                }
            }
        }

        if (!empty($m['size']) && is_string($m['size'])) {
            $size = strtolower(trim($m['size']));
            // allow "2xl" "lg" "sm" etc, and allow "fa-2xl"
            if (preg_match('/^(fa-)?[a-z0-9\-]+$/', $size)) {
                $out[] = str_starts_with($size, 'fa-') ? $size : 'fa-' . $size;
            }
        }

        if (!empty($m['rotate']) && in_array((string) $m['rotate'], ['90', '180', '270'], true)) {
            $out[] = 'fa-rotate-' . (string) $m['rotate'];
        }

        if (!empty($m['flip'])) {
            $flip = strtolower((string) $m['flip']);

            // Allow "horizontal|vertical|both" (modern FA)
            if (in_array($flip, ['horizontal', 'vertical', 'both'], true)) {
                $out[] = 'fa-flip-' . $flip;
            }
        }

        return $out;
    }

    private function isSafeToken(string $token): bool
    {
        return (bool) preg_match('/^[a-z0-9\-]+$/', $token);
    }
}
