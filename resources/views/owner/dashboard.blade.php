<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">Owner dashboard</h2>
                <p class="text-sm text-stone-500 mt-0.5">Portfolio performance, occupancy, and items needing your attention.</p>
            </div>
            <a href="{{ route('owner.buildings.create') }}" class="kh-btn-primary">
                + New building
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Top 4 KPI Cards --}}
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="kh-card p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Income this month</p>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        </span>
                    </div>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-ink">{{ \App\Support\Money::format($summary['income_this_month']) }}</p>
                    <a href="{{ route('owner.reports.income') }}" class="mt-2 inline-block text-xs font-semibold text-brand-700 hover:underline">Income report &rarr;</a>
                </div>

                <div class="kh-card p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Occupancy</p>
                        <span class="text-xs font-semibold text-stone-600">{{ $summary['occupied_count'] }} / {{ $summary['rooms_count'] }} rooms</span>
                    </div>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-ink">{{ $summary['occupancy_rate'] }}%</p>
                    <div class="mt-3 h-2 w-full rounded-full bg-stone-100 overflow-hidden">
                        <div class="h-full rounded-full bg-brand-600 transition-all" style="width: {{ min(100, (int) $summary['occupancy_rate']) }}%"></div>
                    </div>
                </div>

                <a href="{{ route('owner.buildings.index') }}" class="kh-card p-5 hover:shadow-card-hover hover:-translate-y-0.5 transition block">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Portfolio</p>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-stone-100 text-stone-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        </span>
                    </div>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-ink">{{ $summary['buildings_count'] }} <span class="text-base font-semibold text-stone-500">{{ \Illuminate\Support\Str::plural('building', (int) $summary['buildings_count']) }}</span></p>
                    <p class="mt-2 text-xs text-stone-500">{{ $summary['rooms_count'] }} rooms total</p>
                </a>

                <a href="{{ route('owner.invoices.index', ['status' => 'unpaid']) }}" class="kh-card p-5 hover:shadow-card-hover hover:-translate-y-0.5 transition block">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Unpaid invoices</p>
                        @if ($summary['overdue_invoices'] > 0)
                            <span class="inline-flex items-center rounded-full bg-rose-50 px-2 py-0.5 text-[11px] font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20">
                                {{ $summary['overdue_invoices'] }} overdue
                            </span>
                        @endif
                    </div>
                    <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-ink">{{ $summary['unpaid_invoices'] }}</p>
                    <p class="mt-2 text-xs font-semibold text-brand-700">Review invoices &rarr;</p>
                </a>
            </div>

            {{-- Needs Attention Grid --}}
            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Unpaid / Overdue Invoices --}}
                <div class="kh-card p-5 flex flex-col">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-ink">Unpaid invoices</h3>
                        <a href="{{ route('owner.invoices.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">All</a>
                    </div>
                    @if ($attention['unpaid_invoices']->isEmpty())
                        <p class="mt-4 text-sm text-stone-500">All invoices are settled.</p>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($attention['unpaid_invoices'] as $invoice)
                                <div class="rounded-xl border border-stone-200 bg-canvas/70 p-3.5 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="text-xs font-bold text-ink truncate">{{ $invoice->invoice_number }}</p>
                                            @if ($invoice->isOverdue())
                                                <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20">Overdue</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-stone-500 truncate mt-0.5">{{ $invoice->booking->tenant->name }} &middot; {{ \App\Support\Money::format($invoice->amount) }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('owner.invoices.mark-paid', $invoice) }}" class="shrink-0">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-emerald-700 transition">
                                            Mark paid
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Pending Terminations --}}
                <div class="kh-card p-5 flex flex-col">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-ink">Termination requests</h3>
                            @if ($summary['pending_terminations'] > 0)
                                <span class="rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-bold text-white">{{ $summary['pending_terminations'] }}</span>
                            @endif
                        </div>
                        <a href="{{ route('owner.bookings.index', ['status' => 'termination_requested']) }}" class="text-xs font-semibold text-brand-700 hover:underline">All</a>
                    </div>
                    @if ($attention['pending_terminations']->isEmpty())
                        <p class="mt-4 text-sm text-stone-500">No pending early move-out requests.</p>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($attention['pending_terminations'] as $booking)
                                <a href="{{ route('owner.bookings.show', $booking) }}"
                                   class="block rounded-xl border border-rose-200 bg-rose-50/40 p-3.5 hover:bg-rose-50 transition">
                                    <p class="text-xs font-bold text-ink">{{ $booking->room->name }} &middot; {{ $booking->tenant->name }}</p>
                                    <p class="text-xs text-rose-700 mt-0.5">Move-out: {{ $booking->requested_move_out_date?->format('d M Y') }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Open Maintenance --}}
                <div class="kh-card p-5 flex flex-col">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-ink">Open maintenance</h3>
                            @if ($summary['open_maintenance'] > 0)
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">{{ $summary['open_maintenance'] }}</span>
                            @endif
                        </div>
                        <a href="{{ route('owner.maintenance-requests.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">All</a>
                    </div>
                    @if ($attention['open_maintenance']->isEmpty())
                        <p class="mt-4 text-sm text-stone-500">No open maintenance tickets.</p>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($attention['open_maintenance'] as $ticket)
                                <a href="{{ route('owner.maintenance-requests.index') }}"
                                   class="block rounded-xl border border-stone-200 bg-canvas/70 p-3.5 hover:border-brand-600 hover:bg-white transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-bold text-ink truncate">{{ $ticket->title }}</p>
                                        <span class="inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $ticket->status->badgeClasses() }}">{{ $ticket->status->label() }}</span>
                                    </div>
                                    <p class="text-xs text-stone-500 mt-0.5 truncate">{{ $ticket->room->name }} &middot; {{ $ticket->tenant->name }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Recent Bookings --}}
            <div class="kh-card overflow-hidden">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-ink">Recent bookings</h3>
                    <a href="{{ route('owner.bookings.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">View all bookings &rarr;</a>
                </div>
                @if ($attention['recent_bookings']->isEmpty())
                    <p class="p-6 text-sm text-stone-500">No bookings recorded yet.</p>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-stone-50/70">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-stone-500 border-b border-stone-200">
                                    <th class="px-6 py-3">Tenant</th>
                                    <th class="px-6 py-3">Room</th>
                                    <th class="px-6 py-3">Stay dates</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($attention['recent_bookings'] as $booking)
                                    <tr class="hover:bg-stone-50/60">
                                        <td class="px-6 py-3.5 font-semibold text-ink">{{ $booking->tenant->name }}</td>
                                        <td class="px-6 py-3.5 text-stone-700">{{ $booking->room->name }} &middot; <span class="text-stone-500">{{ $booking->room->building->name }}</span></td>
                                        <td class="px-6 py-3.5 text-stone-600">{{ $booking->start_date->format('d M Y') }} &rarr; {{ $booking->end_date->format('d M Y') }}</td>
                                        <td class="px-6 py-3.5">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                                        </td>
                                        <td class="px-6 py-3.5 text-right">
                                            <a href="{{ route('owner.bookings.show', $booking) }}" class="text-xs font-semibold text-brand-700 hover:underline">Manage &rarr;</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden divide-y divide-stone-100">
                        @foreach ($attention['recent_bookings'] as $booking)
                            <a href="{{ route('owner.bookings.show', $booking) }}" class="block p-4 hover:bg-stone-50">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-ink">{{ $booking->tenant->name }}</span>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                                </div>
                                <p class="text-xs text-stone-600 mt-1">{{ $booking->room->name }} &middot; {{ $booking->room->building->name }}</p>
                                <p class="text-xs text-stone-500 mt-0.5">{{ $booking->start_date->format('d M Y') }} &rarr; {{ $booking->end_date->format('d M Y') }}</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
