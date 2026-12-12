@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center justify-between w-full rounded-xl px-3 py-2.5 text-sm font-semibold text-brand-800 bg-brand-50 transition'
            : 'flex items-center justify-between w-full rounded-xl px-3 py-2.5 text-sm font-medium text-stone-600 hover:text-ink hover:bg-stone-100 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
