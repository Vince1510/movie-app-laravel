@props(['active'])

<a {{ $attributes->class([
    'responsive-nav-link',
    'responsive-nav-link--active' => $active ?? false,
    'responsive-nav-link--inactive' => ! ($active ?? false),
]) }}>
    {{ $slot }}
</a>
