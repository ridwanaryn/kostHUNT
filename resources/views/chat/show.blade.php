<x-app-layout>
    <x-slot name="header">
        @php $other = $conversation->otherParticipant(auth()->user()); @endphp
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('chat.index') }}"
                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-stone-200 bg-white text-stone-600 hover:bg-stone-50 hover:text-ink transition"
                   aria-label="Back to inbox">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                </a>
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-800">
                    {{ strtoupper(substr($other->name, 0, 1)) }}
                </span>
                <div>
                    <h2 class="text-lg font-bold text-ink leading-tight">{{ $other->name }}</h2>
                    @if ($conversation->room)
                        <p class="text-xs text-stone-500">
                            Regarding
                            <a href="{{ route('rooms.show', $conversation->room) }}" class="font-semibold text-brand-700 hover:underline">{{ $conversation->room->name }}</a>
                            &middot; {{ $conversation->room->building?->name }}
                        </p>
                    @endif
                </div>
            </div>

            @if ($conversation->room)
                <a href="{{ route('rooms.show', $conversation->room) }}" class="kh-btn-secondary py-1.5 text-xs">
                    View room
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kh-card overflow-hidden flex flex-col">
                <div x-data="{
                        scrollBottom() {
                            const list = document.getElementById('message-list');
                            if (list) list.scrollTop = list.scrollHeight;
                        }
                    }"
                     x-init="
                        $nextTick(() => scrollBottom());
                        setInterval(async () => {
                            try {
                                const list = document.getElementById('message-list');
                                const wasNearBottom = list ? (list.scrollHeight - list.scrollTop - list.clientHeight) < 80 : true;
                                const response = await fetch('{{ route('chat.messages.index', $conversation) }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                                if (response.ok && list) {
                                    list.innerHTML = await response.text();
                                    if (wasNearBottom) list.scrollTop = list.scrollHeight;
                                }
                            } catch (error) {}
                        }, 15000);
                     ">
                    <div id="message-list"
                         class="bg-stone-50/70 p-4 sm:p-5 space-y-3 h-[58vh] overflow-y-auto">
                        @include('chat.partials.messages', ['messages' => $conversation->messages])
                    </div>
                </div>

                <form method="POST" action="{{ route('chat.messages.store', $conversation) }}"
                      x-data="{ body: @js(old('body', '')) }"
                      class="border-t border-stone-200 bg-white p-4">
                    @csrf
                    <label for="body" class="sr-only">Message</label>
                    <div class="flex items-end gap-3">
                        <textarea id="body" name="body" rows="2" required maxlength="2000" x-model="body"
                                  @keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); if (body.trim().length) $el.closest('form').submit(); }"
                                  class="kh-input resize-none"
                                  placeholder="Write a message... (Enter to send, Shift+Enter for new line)"></textarea>
                        <button type="submit" class="kh-btn-primary shrink-0 px-5 py-2.5">
                            Send
                        </button>
                    </div>
                    @error('body') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
