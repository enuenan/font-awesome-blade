<?php

namespace Enuenan\FontAwesomeBlade\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InjectFontAwesome
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        if ($response instanceof \Symfony\Component\HttpFoundation\StreamedResponse) {
            return $response;
        }

        if ($response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse) {
            return $response;
        }

        if (! config('font-awesome-blade-user.auto_inject', true)) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if (! str_contains($contentType, 'text/html')) {
            return $response;
        }

        $html = $response->getContent();
        if (! is_string($html) || $html === '') {
            return $response;
        }

        if (!str_contains(strtolower($html), '</head>')) {
            return $response;
        }

        // User allowed styles (e.g. ['solid','regular'])
        $allowedStyles = config('font-awesome-blade-user.allowed_styles', []);
        if (! is_array($allowedStyles)) {
            $allowedStyles = [];
        }

        // Internal mappings + cdn list
        $cdn = config('font-awesome-blade.cdn', []);
        $cdnBaseKeys = config('font-awesome-blade.cdn_base', ['fontawesome']);
        $cdnByStyle = config('font-awesome-blade.cdn_by_style', []);

        if (! is_array($cdn) || empty($cdn)) {
            return $response;
        }

        // Determine which CDN keys to load
        $keysToLoad = [];

        // Always load base (fontawesome.css etc.)
        foreach ($cdnBaseKeys as $baseKey) {
            if (is_string($baseKey) && $baseKey !== '') {
                $keysToLoad[] = $baseKey;
            }
        }

        // Load style-specific CSS for allowed styles
        foreach ($allowedStyles as $style) {
            if (! is_string($style) || $style === '') {
                continue;
            }

            $neededKeys = $cdnByStyle[$style] ?? [];
            if (! is_array($neededKeys)) {
                continue;
            }

            foreach ($neededKeys as $k) {
                if (is_string($k) && $k !== '') {
                    $keysToLoad[] = $k;
                }
            }
        }

        // Unique keys, keep order
        $keysToLoad = array_values(array_unique($keysToLoad));

        // Build link tags only for those keys
        $tags = [];

        foreach ($keysToLoad as $key) {
            $href = $cdn[$key] ?? null;

            if (! is_string($href) || trim($href) === '') {
                continue;
            }

            // Prevent double inject
            if (str_contains($html, $href)) {
                continue;
            }

            $tags[] = <<<HTML
<link rel="stylesheet" media="print" onload="this.media='all'" href="{$href}">
<noscript><link rel="stylesheet" href="{$href}"></noscript>
HTML;
        }

        if (empty($tags)) {
            return $response;
        }

        $injectionBlock = implode("\n", $tags);

        $updated = preg_replace(
            '/<\/head>/i',
            $injectionBlock . "\n</head>",
            $html,
            1
        );

        if (is_string($updated) && $updated !== $html) {
            $response->setContent($updated);
        }

        return $response;
    }
}
