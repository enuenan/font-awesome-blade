<?php

namespace Enuenan\FontAwesomeBlade\Support;

use Illuminate\Support\Facades\Storage;

final class SvgIconRenderer
{
    public function render(string $style, string $icon, array $attrs = [], ?string $size = null): ?string
    {
        $style = strtolower($style);
        $icon = strtolower(str_replace('_', '-', $icon));

        $disk = config('font-awesome-blade-user.svg.disk', 'local');
        $base = trim(config('font-awesome-blade-user.svg.path', ''), '/');
        $path = "{$base}/{$style}/{$icon}.svg";

        $svg = $this->read($disk, $path);
        if (! $svg) {
            return null;
        }

        // If user explicitly sets width/height in attributes, respect it.
        $hasWidth = array_key_exists('width', $attrs) && $attrs['width'] !== null && $attrs['width'] !== '';
        $hasHeight = array_key_exists('height', $attrs) && $attrs['height'] !== null && $attrs['height'] !== '';

        // Resolve "size" into CSS units.
        $resolved = $this->resolveSize($size);

        // Font-size based sizing support:
        // If user didn't set width/height explicitly:
        // - if size provided => width/height = resolved
        // - else => default to 1em so Tailwind text-* can scale it
        if (! $hasWidth) {
            $attrs['width'] = $resolved ?: '1em';
        }
        if (! $hasHeight) {
            $attrs['height'] = $resolved ?: '1em';
        }

        return $this->injectAttributes($svg, $attrs);
    }

    private function read(string $disk, string $path): ?string
    {
        if (! Storage::disk($disk)->exists($path)) {
            return null;
        }

        return (string) Storage::disk($disk)->get($path);
    }

    private function injectAttributes(string $svg, array $attrs): string
    {
        if (empty($attrs)) {
            return $svg;
        }

        $attrStr = '';
        foreach ($attrs as $k => $v) {
            if (! is_string($k) || $k === '') {
                continue;
            }
            if ($v === null) {
                continue;
            }

            $val = htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
            $attrStr .= " {$k}=\"{$val}\"";
        }

        // Ensure xmlns exists on root svg if missing
        $withXmlns = preg_replace(
            '/<svg\b(?![^>]*\bxmlns=)/i',
            '<svg xmlns="http://www.w3.org/2000/svg"',
            $svg,
            1
        );

        // Inject attributes into the first <svg ...> tag
        $final = preg_replace(
            '/<svg\b([^>]*)>/i',
            '<svg$1'.$attrStr.'>',
            $withXmlns ?: $svg,
            1
        );

        return $final ?: $svg;
    }

    private function resolveSize(?string $size): ?string
    {
        if (! $size) {
            return null;
        }

        $size = strtolower(trim($size));

        // Support fa- prefixed tokens (fa-2xl, fa-lg, etc.)
        if (str_starts_with($size, 'fa-')) {
            $size = substr($size, 3);
        }

        // Font Awesome-like named sizes
        $map = [
            '2xs' => '0.625em',
            'xs' => '0.75em',
            'sm' => '0.875em',
            'lg' => '1.25em',
            'xl' => '1.5em',
            '2xl' => '2em',
        ];

        if (isset($map[$size])) {
            return $map[$size];
        }

        // Support "2x", "3x", "10x"
        if (preg_match('/^(\d+)x$/', $size, $m)) {
            return ((int) $m[1]).'em';
        }

        // Allow direct CSS sizes like 24px, 1.5rem, 50%
        if (preg_match('/^[0-9.]+(px|em|rem|%)$/', $size)) {
            return $size;
        }

        return null;
    }
}
