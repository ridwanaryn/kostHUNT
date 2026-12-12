<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Messages</h2>
            <p class="text-sm text-stone-500 mt-0.5">Direct conversations between tenants and kost owners.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if ($conversations->isEmpty())
                <div class="kh-card p-12 text-center">
                    <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-ink">No conversations yet</h3>
                    <p class="text-sm text-stone-600 mt-1">Open any room listing and click "Chat with owner" to ask questions before booking.</p>
                    <a href="{{ route('rooms.index') }}" class="kh-btn-primary mt-5">Browse rooms</a>
                </div>
            @else
                <div class="kh-card divide-y divide-stone-100 overflow-hidden">
                    @foreach ($conversations as $conversation)
                        @php
                            $other = $conversation->otherParticipant(auth()->user());
                            $unread = ($conversation->unread_count ?? 0) > 0;
                        @endphp
                        <a href="{{ route('chat.show', $conversation) }}"
                           class="flex items-center justify-between gap-4 p-4 sm:p-5 hover:bg-stone-50/80 transition {{ $unread ? 'bg-brand-50/40' : '' }}">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-800">
                                    {{ strtoupper(substr($other->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="text-sm font-bold text-ink truncate">{{ $other->name }}</p>
                                        @if ($conversation->room)
                                            <span class="inline-flex items-center rounded-full bg-stone-100 px-2.5 py-0.5 text-[11px] font-medium text-stone-700 truncate max-w-[220px]">
                                                {{ $conversation->room->name }} &middot; {{ $conversation->room->building?->name }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm truncate mt-1 {{ $unread ? 'font-semibold text-ink' : 'text-stone-600' }}">
                                        {{ $conversation->latestMessage?->body ?? 'No messages yet' }}
                                    </p>
                                </div>
                            </div>
                            <div class="shrink-0 flex flex-col items-end gap-1.5">
                                <span class="text-xs text-stone-400">{{ $conversation->updated_at->diffForHumans() }}</span>
                                @if ($unread)
                                    <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-brand-700 px-1.5 text-[11px] font-bold text-white">
                                        {{ $conversation->unread_count }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                <div>{{ $conversations->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
