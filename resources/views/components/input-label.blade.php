@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-xs uppercase tracking-wide text-neutral-700 mb-1']) }}>
    {{ $value ?? $slot }}
</label>
