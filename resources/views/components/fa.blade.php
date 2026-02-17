@php
    use Enuenan\FontAwesomeBlade\Support\ClassBuilder;
    use Enuenan\FontAwesomeBlade\Support\SvgIconRenderer;

    // Decide rendering mode (webfonts|svg)
    $mode = $mode ?? config('font-awesome-blade-user.mode', 'webfonts');
    $mode = is_string($mode) ? strtolower(trim($mode)) : 'webfonts';

    $icon = $icon ?? '';
    $style = $style ?? config('font-awesome-blade-user.default_style', 'solid');
    $family = $family ?? config('font-awesome-blade-user.default_family', 'classic');

    // Extract user-supplied classes from attributes (for both svg and webfonts)
    $userClasses = array_values(array_filter(
        preg_split('/\s+/', (string) $attributes->get('class', ''), -1, PREG_SPLIT_NO_EMPTY)
    ));

    // Accessibility defaults
    $hasA11y = $attributes->has('aria-label') || $attributes->has('title');
    $a11yDefaults = $hasA11y ? ['role' => 'img'] : ['aria-hidden' => 'true'];
@endphp

@if ($mode === 'svg')
    @php
        // In SVG mode we inline the SVG, and inject attributes into <svg ...>
        // Merge a11y defaults + user attributes (class, id, data-*, etc.)
        // NOTE: We intentionally EXCLUDE component-only props so they don’t become SVG attributes.
        $attrs = array_merge(
            $a11yDefaults,
            $attributes
                ->except([
                    'icon',
                    'style',
                    'family',
                    'tag',
                    'mode',
                    'spin',
                    'pulse',
                    'fw',
                    'size',
                    'rotate',
                    'flip',
                    'beat',
                    'fade',
                    'bounce',
                    'shake',
                ])
                ->getAttributes()
        );

        // Ensure class is present (already included in getAttributes(), but keep safe)
        if (!array_key_exists('class', $attrs)) {
            $attrs['class'] = '';
        }

        // Render SVG
        $svg = app(SvgIconRenderer::class)->render(
            style: (string) $style,
            icon: (string) $icon,
            attrs: $attrs,
            size: $size ?? null
        );
    @endphp

    {!! $svg ?? '' !!}
@else
    @php
        // Webfonts mode: build FA classes and render as <i> by default (or user-defined tag)
        $computedClasses = app(ClassBuilder::class)->build(
            icon: (string) $icon,
            style: (string) $style,
            family: (string) $family,
            extraClasses: $userClasses,
            modifiers: [
                'spin' => (bool) ($spin ?? false),
                'pulse' => (bool) ($pulse ?? false),
                'fw' => (bool) ($fw ?? false),
                'size' => $size ?? null,
                'rotate' => $rotate ?? null,
                'flip' => $flip ?? null,
                'beat' => (bool) ($beat ?? false),
                'fade' => (bool) ($fade ?? false),
                'bounce' => (bool) ($bounce ?? false),
                'shake' => (bool) ($shake ?? false),
            ],
        );

        $tagName = $tag ?? 'i';
    @endphp

    <{{ $tagName }}
        {{ $attributes
            ->merge($a11yDefaults)
            ->merge(['class' => $computedClasses])
            ->except([
                'icon',
                'style',
                'family',
                'tag',
                'mode',
                'spin',
                'pulse',
                'fw',
                'size',
                'rotate',
                'flip',
                'beat',
                'fade',
                'bounce',
                'shake',
            ])
                                }}
        ></{{ $tagName }}>
@endif