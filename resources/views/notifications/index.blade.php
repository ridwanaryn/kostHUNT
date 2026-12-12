<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">Notifications</h2>
                <p class="text-sm text-stone-500 mt-0.5">Updates about bookings, invoices, and maintenance tickets.</p>
            </div>
            @if ($notifications->isNotEmpty())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="kh-btn-secondary">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            @if ($notifications->isEmpty())
                <div class="kh-card p-12 text-center">
                    <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-stone-100 text-stone-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-ink">You're all caught up</h3>
                    <p class="text-sm text-stone-600 mt-1">Booking, payment, and maintenance updates will appear here.</p>
                </div>
            @else
                <div class="kh-card divide-y divide-stone-100 overflow-hidden">
                    @foreach ($notifications as $notification)
                        @php
                            $data = $notification->data;
                            $unread = $notification->read_at === null;
                        @endphp
                        <div class="p-4 sm:p-5 flex items-start justify-between gap-4 {{ $unread ? 'bg-brand-50/50' : 'bg-white' }}">
                            <div class="flex items-start gap-3 min-w-0">
                                <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $unread ? 'bg-brand-600' : 'bg-stone-200' }}"></span>
                                <div class="min-w-0">
                                    <p class="text-sm {{ $unread ? 'font-semibold text-ink' : 'font-medium text-stone-700' }}">
                                        {{ $data['message'] ?? 'Notification' }}
                                    </p>
                                    <p class="text-xs text-stone-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                    @if (! empty($data['url']))
                                        <a href="{{ $data['url'] }}" class="inline-flex items-center gap-1 mt-2 text-xs font-semibold text-brand-700 hover:text-brand-800">
                                            Open details &rarr;
                                        </a>
                                    @endif
                                </div>
                            </div>
                            @if ($unread)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0">
                                    @csrf
                                    <button type="submit" class="kh-btn-secondary py-1.5 px-3 text-xs">
                                        Mark read
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="pt-2">{{ $notifications->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
