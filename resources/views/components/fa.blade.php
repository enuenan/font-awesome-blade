@php
    use Enuenan\FontAwesomeBlade\Support\ClassBuilder;

    $extraClasses = array_filter(
        preg_split('/\s+/', (string) $attributes->get('class', ''), -1, PREG_SPLIT_NO_EMPTY)
    );

    $computed = app(ClassBuilder::class)->build(
        icon: $icon,
        style: $style,
        family: $family,
        extraClasses: $extraClasses,
        modifiers: [
            'spin' => $spin ?? false,
            'pulse' => $pulse ?? false,
            'fw' => $fw ?? false,
            'size' => $size ?? null,
            'rotate' => $rotate ?? null,
            'flip' => $flip ?? null,
            'beat' => $beat ?? false,
            'fade' => $fade ?? false,
            'bounce' => $bounce ?? false,
            'shake' => $shake ?? false,
        ],
    );
@endphp

<{{ $tag ?? 'i' }}
    {{ $attributes
    ->merge(['class' => $computed])
    ->except([
        'icon',
        'style',
        'family',
        'tag',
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
    ></{{ $tag ?? 'i' }}>