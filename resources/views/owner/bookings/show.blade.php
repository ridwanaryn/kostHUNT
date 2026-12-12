<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl font-bold tracking-tight text-ink">{{ $booking->room->name }}</h2>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">
                        {{ $booking->status->label() }}
                    </span>
                </div>
                <p class="text-sm text-stone-500 mt-0.5">{{ $booking->room->building->name }} &middot; {{ $booking->tenant->name }}</p>
            </div>
            <a href="{{ route('owner.bookings.index') }}" class="kh-btn-secondary py-2 text-xs">
                &larr; Back to bookings
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 kh-card p-6">
                    <h3 class="text-base font-bold text-ink">Booking details</h3>
                    <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                        <div>
                            <dt class="text-xs font-medium text-stone-500">Tenant</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $booking->tenant->name }} <span class="text-stone-500 font-normal">({{ $booking->tenant->email }})</span></dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-stone-500">Room</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $booking->room->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-stone-500">Check-in</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $booking->start_date->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-stone-500">Check-out</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $booking->end_date->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-stone-500">Billing plan</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $booking->period_type->label() }} &times; {{ $booking->duration }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-stone-500">Total contract rent</dt>
                            <dd class="mt-1 font-bold text-ink">{{ \App\Support\Money::format($booking->rent_amount) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl bg-brand-900 text-white p-6 shadow-card flex flex-col justify-center">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-200">Rent per {{ strtolower($booking->period_type->label()) }}</p>
                    <p class="mt-1.5 text-3xl font-extrabold">{{ \App\Support\Money::format($booking->pricePerPeriod()) }}</p>
                </div>
            </div>

            @if ($booking->status === \App\Enums\BookingStatus::TerminationRequested)
                <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-6 space-y-4">
                    <div>
                        <h3 class="text-base font-bold text-rose-900">Early termination request</h3>
                        <p class="mt-1 text-sm font-semibold text-rose-800">Requested move-out: {{ $booking->requested_move_out_date?->format('d M Y') }}</p>
                        @if ($booking->termination_reason)
                            <p class="mt-1 text-sm text-rose-700">Reason: {{ $booking->termination_reason }}</p>
                        @endif
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <form method="POST" action="{{ route('owner.bookings.termination.approve', $booking) }}"
                              class="rounded-xl border border-stone-200 bg-white p-4 space-y-3">
                            @csrf
                            <label for="approve_note" class="block text-xs font-semibold uppercase tracking-wider text-stone-500">Approval note (optional)</label>
                            <textarea id="approve_note" name="note" rows="2" class="kh-input">{{ old('note') }}</textarea>
                            @error('note') <p class="text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                            <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                                Approve &amp; end booking
                            </button>
                        </form>

                        <form method="POST" action="{{ route('owner.bookings.termination.reject', $booking) }}"
                              class="rounded-xl border border-stone-200 bg-white p-4 space-y-3">
                            @csrf
                            <label for="reject_note" class="block text-xs font-semibold uppercase tracking-wider text-stone-500">Rejection note (optional)</label>
                            <textarea id="reject_note" name="note" rows="2" class="kh-input"></textarea>
                            <button type="submit" class="kh-btn-secondary w-full">
                                Reject request
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="kh-card overflow-hidden">
                <div class="px-6 py-4 border-b border-stone-100">
                    <h3 class="text-base font-bold text-ink">Invoices</h3>
                </div>
                @if ($booking->invoices->isEmpty())
                    <p class="p-6 text-sm text-stone-500">No invoices yet.</p>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-stone-50/70">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-stone-500 border-b border-stone-200">
                                    <th class="px-6 py-3">Invoice</th>
                                    <th class="px-6 py-3">Period</th>
                                    <th class="px-6 py-3">Due</th>
                                    <th class="px-6 py-3">Amount</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($booking->invoices as $invoice)
                                    <tr class="hover:bg-stone-50/60">
                                        <td class="px-6 py-3.5 font-semibold text-ink">{{ $invoice->invoice_number }}</td>
                                        <td class="px-6 py-3.5 text-stone-600">{{ $invoice->period_start->format('d M Y') }} &rarr; {{ $invoice->period_end->format('d M Y') }}</td>
                                        <td class="px-6 py-3.5 text-stone-600">{{ $invoice->due_date->format('d M Y') }}</td>
                                        <td class="px-6 py-3.5 font-bold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</td>
                                        <td class="px-6 py-3.5">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $invoice->status->badgeClasses() }}">
                                                {{ $invoice->status->label() }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden divide-y divide-stone-100">
                        @foreach ($booking->invoices as $invoice)
                            <div class="p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-ink">{{ $invoice->invoice_number }}</span>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span>
                                </div>
                                <p class="mt-1 text-xs text-stone-500">{{ $invoice->period_start->format('d M Y') }} &rarr; {{ $invoice->period_end->format('d M Y') }}</p>
                                <div class="mt-2 flex items-center justify-between text-xs text-stone-500">
                                    <span>Due {{ $invoice->due_date->format('d M Y') }}</span>
                                    <span class="text-sm font-bold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
