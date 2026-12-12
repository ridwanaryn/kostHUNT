<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">Welcome back, {{ auth()->user()->name }}</h2>
                <p class="text-sm text-stone-500 mt-0.5">Manage your active stay, rent invoices, and maintenance requests.</p>
            </div>
            <a href="{{ route('rooms.index') }}" class="kh-btn-primary">
                Browse rooms
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Current / Upcoming Stay Hero Hub --}}
            @if ($activeBooking)
                @php
                    $stayRoom = $activeBooking->room;
                    $stayCover = $stayRoom->coverPhoto();
                    $totalDays = max(1, $activeBooking->start_date->diffInDays($activeBooking->end_date) + 1);
                    $elapsedDays = now()->lt($activeBooking->start_date)
                        ? 0
                        : min($totalDays, $activeBooking->start_date->diffInDays(now()) + 1);
                    $progress = (int) round(($elapsedDays / $totalDays) * 100);
                    $remainingDays = max(0, (int) now()->startOfDay()->diffInDays($activeBooking->end_date, false) + 1);
                @endphp
                <div class="kh-card overflow-hidden">
                    <div class="grid md:grid-cols-[260px_1fr]">
                        <div class="aspect-[16/10] md:aspect-auto bg-stone-100">
                            @if ($stayCover)
                                <img src="{{ $stayCover->url() }}" alt="{{ $stayRoom->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full min-h-[180px] bg-gradient-to-br from-brand-50 to-stone-100 flex items-center justify-center text-xs font-medium text-stone-400">
                                    No photo
                                </div>
                            @endif
                        </div>
                        <div class="p-6 flex flex-col justify-between gap-5">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-brand-700">
                                        {{ $activeBooking->status === \App\Enums\BookingStatus::Upcoming ? 'Upcoming stay' : 'Current stay' }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $activeBooking->status->badgeClasses() }}">
                                        {{ $activeBooking->status->label() }}
                                    </span>
                                </div>
                                <h3 class="mt-1.5 text-xl font-bold text-ink">
                                    {{ $stayRoom->name }} &middot; <span class="text-stone-600 font-semibold">{{ $stayRoom->building->name }}</span>
                                </h3>
                                <p class="text-sm text-stone-500 mt-0.5">{{ $stayRoom->building->street }}, {{ $stayRoom->building->city }}</p>

                                <div class="mt-4">
                                    <div class="flex items-center justify-between text-xs font-medium text-stone-600 mb-1.5">
                                        <span>{{ $activeBooking->start_date->format('d M Y') }} &rarr; {{ $activeBooking->end_date->format('d M Y') }}</span>
                                        <span class="font-semibold text-ink">
                                            {{ now()->lt($activeBooking->start_date) ? 'Starts in '.now()->startOfDay()->diffInDays($activeBooking->start_date).' days' : $remainingDays.' days left' }}
                                        </span>
                                    </div>
                                    <div class="h-2 w-full rounded-full bg-stone-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-brand-600 transition-all" style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5 pt-2 border-t border-stone-100">
                                <a href="{{ route('tenant.bookings.show', $activeBooking) }}" class="kh-btn-primary py-2 text-xs">
                                    Manage stay
                                </a>
                                <a href="{{ route('tenant.maintenance-requests.create') }}" class="kh-btn-secondary py-2 text-xs">
                                    Report issue
                                </a>
                                <form method="POST" action="{{ route('tenant.chat.start', $stayRoom) }}">
                                    @csrf
                                    <button type="submit" class="kh-btn-secondary py-2 text-xs">
                                        Message owner
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-2xl bg-brand-900 text-white p-6 sm:p-8 shadow-card flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                    <div>
                        <h3 class="text-xl font-bold">Ready to find your next kost?</h3>
                        <p class="mt-1 text-sm text-brand-100/85">You don't have an active booking yet. Compare verified rooms and book online in minutes.</p>
                    </div>
                    <a href="{{ route('rooms.index') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-brand-900 hover:bg-brand-50 transition">
                        Explore rooms &rarr;
                    </a>
                </div>
            @endif

            {{-- Stat Strip --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <a href="{{ route('tenant.invoices.index') }}" class="kh-card p-5 hover:shadow-card-hover hover:-translate-y-0.5 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Unpaid invoices</p>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-extrabold text-ink">{{ $unpaidInvoices->count() }}</p>
                    <p class="mt-1 text-xs font-medium text-brand-700">View billing &rarr;</p>
                </a>

                <a href="{{ route('tenant.favorites.index') }}" class="kh-card p-5 hover:shadow-card-hover hover:-translate-y-0.5 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Saved rooms</p>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-extrabold text-ink">{{ $favoritesCount }}</p>
                    <p class="mt-1 text-xs font-medium text-brand-700">View favorites &rarr;</p>
                </a>

                <a href="{{ route('tenant.maintenance-requests.index') }}" class="kh-card p-5 hover:shadow-card-hover hover:-translate-y-0.5 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Open maintenance</p>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" /></svg>
                        </span>
                    </div>
                    <p class="mt-2 text-3xl font-extrabold text-ink">{{ $openMaintenanceCount }}</p>
                    <p class="mt-1 text-xs font-medium text-brand-700">View requests &rarr;</p>
                </a>
            </div>

            {{-- Bookings & Unpaid Invoices --}}
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="kh-card p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-ink">Recent bookings</h3>
                        <a href="{{ route('tenant.bookings.index') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800">See all</a>
                    </div>
                    @if ($bookings->isEmpty())
                        <p class="mt-4 text-sm text-stone-500">No bookings yet.</p>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($bookings as $booking)
                                <a href="{{ route('tenant.bookings.show', $booking) }}"
                                   class="block rounded-xl border border-stone-200 bg-canvas/70 p-4 hover:border-brand-600 hover:bg-white transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-ink truncate">{{ $booking->room->name }} &middot; {{ $booking->room->building->name }}</p>
                                        <span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                                    </div>
                                    <p class="text-xs text-stone-500 mt-1">{{ $booking->start_date->format('d M Y') }} &rarr; {{ $booking->end_date->format('d M Y') }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="kh-card p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-ink">Unpaid invoices</h3>
                        <a href="{{ route('tenant.invoices.index') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800">See all</a>
                    </div>
                    @if ($unpaidInvoices->isEmpty())
                        <div class="mt-4 rounded-xl bg-emerald-50/60 border border-emerald-200/70 p-4 text-sm text-emerald-800">
                            You're all paid up. No pending invoices!
                        </div>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($unpaidInvoices as $invoice)
                                <a href="{{ route('tenant.invoices.show', $invoice) }}"
                                   class="block rounded-xl border border-stone-200 bg-canvas/70 p-4 hover:border-brand-600 hover:bg-white transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-ink">{{ $invoice->invoice_number }}</p>
                                        @if ($invoice->isOverdue())
                                            <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20">Overdue</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-stone-600 mt-1">
                                        <span class="font-semibold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</span>
                                        &middot; due {{ $invoice->due_date->format('d M Y') }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
