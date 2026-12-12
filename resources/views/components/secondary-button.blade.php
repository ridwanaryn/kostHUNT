<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-ink shadow-sm hover:bg-stone-50 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2 transition disabled:opacity-50 disabled:cursor-not-allowed']) }}>
    {{ $slot }}
</button>
