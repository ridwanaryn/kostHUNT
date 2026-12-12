@forelse ($messages as $message)
    @php $mine = $message->sender_id === auth()->id(); @endphp

    <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
        <div class="max-w-[78%] rounded-2xl px-4 py-2.5 shadow-sm {{ $mine ? 'bg-brand-700 text-white rounded-br-sm' : 'bg-white border border-stone-200 text-ink rounded-bl-sm' }}">
            @unless ($mine)
                <p class="text-[11px] font-semibold text-stone-500 mb-0.5">{{ $message->sender->name }}</p>
            @endunless
            <p class="text-sm whitespace-pre-line leading-relaxed">{{ $message->body }}</p>
            <p class="text-[10px] mt-1 {{ $mine ? 'text-brand-100/80 text-right' : 'text-stone-400' }}">
                {{ $message->created_at->format('d M Y H:i') }}
            </p>
        </div>
    </div>
@empty
    <div class="py-12 text-center">
        <p class="text-sm font-medium text-stone-500">No messages yet. Say hello to start the conversation!</p>
    </div>
@endforelse
