@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'border-2 border-black rounded-xl bg-mint px-3 py-2 font-bold text-onyx shadow-[2px_2px_0px_#000]']) }}>
        {{ $status }}
    </div>
@endif
