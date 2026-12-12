@props(['dark' => false])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-700 text-white shadow-sm">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 10.5L12 3l9 7.5" />
            <path d="M5 9.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9.5" />
            <circle cx="12" cy="14" r="2" />
        </svg>
    </span>
    <span class="text-lg font-extrabold tracking-tight {{ $dark ? 'text-white' : 'text-ink' }}">
        kost<span class="{{ $dark ? 'text-brand-300' : 'text-brand-700' }}">HUNT</span>
    </span>
</span>
