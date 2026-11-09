<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center bg-cyan border-[3px] border-black rounded-xl px-5 py-2.5 font-black uppercase text-onyx shadow-[4px_4px_0px_#000] hover:-translate-x-0.5 hover:-translate-y-0.5 active:translate-x-0 active:translate-y-0 active:shadow-none transition disabled:opacity-60']) }}>
    {{ $slot }}
</button>
