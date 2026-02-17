@php
    $allowed = config('font-awesome-blade-user.allowed_styles', []);
    $cdn = config('font-awesome-blade.cdn', []);
    $baseKeys = config('font-awesome-blade.cdn_base', ['fontawesome']);
    $byStyle = config('font-awesome-blade.cdn_by_style', []);

    $keys = $baseKeys;

    foreach ($allowed as $style) {
        foreach (($byStyle[$style] ?? []) as $k) {
            $keys[] = $k;
        }
    }

    $keys = array_values(array_unique($keys));
@endphp

@foreach ($keys as $key)
    @php $href = $cdn[$key] ?? null; @endphp
    @if (is_string($href) && $href !== '')
        <link rel="stylesheet" media="print" onload="this.media='all'" href="{{ $href }}">
        <noscript>
            <link rel="stylesheet" href="{{ $href }}">
        </noscript>
    @endif
@endforeach