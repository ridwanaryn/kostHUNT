@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full border-[3px] border-black rounded-xl px-3 py-2 bg-white text-onyx shadow-[2px_2px_0px_#000] placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-cyan disabled:opacity-60 disabled:cursor-not-allowed']) }}>
