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
                <p class="text-sm text-stone-600 mt-0.5">
                    <a href="{{ route('buildings.show', $booking->room->building) }}" class="font-semibold text-brand-700 hover:underline">{{ $booking->room->building->name }}</a>
                    &middot; {{ $booking->room->building->city }}
                </p>
            </div>
            <a href="{{ route('tenant.bookings.index') }}" class="kh-btn-secondary py-2 text-xs">
                &larr; Back to bookings
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 kh-card p-6">
                    <h3 class="text-base font-bold text-ink">Booking details</h3>
                    <dl class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-5 text-sm">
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
                            <dt class="text-xs font-medium text-stone-500">Rate per period</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ \App\Support\Money::format($booking->pricePerPeriod()) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-stone-500">Total contract rent</dt>
                            <dd class="mt-1 font-bold text-ink">{{ \App\Support\Money::format($booking->rent_amount) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-stone-500">Listing</dt>
                            <dd class="mt-1"><a href="{{ route('rooms.show', $booking->room) }}" class="font-semibold text-brand-700 hover:underline">View room page &rarr;</a></dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl bg-brand-900 text-white p-6 shadow-card flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-brand-200">Base monthly price</p>
                        <p class="mt-1.5 text-3xl font-extrabold">{{ \App\Support\Money::format($booking->room->price_monthly) }}</p>
                        <p class="mt-3 text-sm text-brand-100/85">{{ $booking->room->building->street }}, {{ $booking->room->building->city }}</p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-white/15 flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('tenant.chat.start', $booking->room) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-xl bg-white/15 px-3.5 py-2 text-xs font-semibold text-white hover:bg-white/25 transition">
                                Message owner
                            </button>
                        </form>
                        <a href="{{ route('tenant.maintenance-requests.create') }}" class="inline-flex items-center rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-brand-900 hover:bg-brand-50 transition">
                            Report issue
                        </a>
                    </div>
                </div>
            </div>

            @if ($booking->status === \App\Enums\BookingStatus::TerminationRequested)
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-6">
                    <h3 class="text-base font-bold text-rose-900">Early termination requested</h3>
                    <p class="mt-1.5 text-sm font-semibold text-rose-800">Requested move-out date: {{ $booking->requested_move_out_date?->format('d M Y') }}</p>
                    @if ($booking->termination_reason)
                        <p class="mt-1 text-sm text-rose-700">Reason: {{ $booking->termination_reason }}</p>
                    @endif
                    <p class="mt-2 text-xs text-rose-600">Waiting for the property owner to approve or decline your request.</p>
                </div>
            @endif

            @if ($booking->status === \App\Enums\BookingStatus::Active || $booking->status === \App\Enums\BookingStatus::Upcoming)
                <div class="grid gap-6 md:grid-cols-2">
                    @can('renew', $booking)
                        <div class="kh-card p-6">
                            <h3 class="text-base font-bold text-ink">Renew this stay</h3>
                            <p class="text-sm text-stone-600 mt-1">Current stay ends {{ $booking->end_date->format('d M Y') }}. Extend for another term seamlessly.</p>
                            <form method="POST" action="{{ route('tenant.bookings.renew', $booking) }}" class="mt-4 space-y-4">
                                @csrf
                                @error('renew')
                                    <p class="text-sm font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                                <div>
                                    <label for="renew_period_type" class="block text-sm font-medium text-stone-700 mb-1.5">Billing cycle</label>
                                    <select id="renew_period_type" name="period_type" class="kh-input">
                                        <option value="monthly">Monthly</option>
                                        @if ($booking->room->price_yearly)
                                            <option value="yearly">Yearly</option>
                                        @endif
                                    </select>
                                    @error('period_type') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="renew_duration" class="block text-sm font-medium text-stone-700 mb-1.5">Duration</label>
                                    <input id="renew_duration" name="duration" type="number" min="1" max="{{ (int) config('kosthunt.booking.max_duration') }}" value="{{ old('duration', 1) }}" class="kh-input">
                                    @error('duration') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <button type="submit" class="kh-btn-primary w-full">
                                    Renew booking
                                </button>
                            </form>
                        </div>
                    @endcan

                    @can('requestTermination', $booking)
                        <div class="kh-card p-6">
                            <h3 class="text-base font-bold text-ink">Request early move-out</h3>
                            <p class="text-sm text-stone-600 mt-1">Need to leave before {{ $booking->end_date->format('d M Y') }}? Submit a date for the owner to review.</p>
                            <form method="POST" action="{{ route('tenant.bookings.termination', $booking) }}"
                                  onsubmit="return confirm('Send early termination request to the owner?');"
                                  class="mt-4 space-y-4">
                                @csrf
                                <div>
                                    <label for="requested_move_out_date" class="block text-sm font-medium text-stone-700 mb-1.5">Requested move-out date</label>
                                    <input id="requested_move_out_date" name="requested_move_out_date" type="date"
                                           min="{{ now()->toDateString() }}"
                                           max="{{ $booking->end_date->copy()->subDay()->toDateString() }}"
                                           value="{{ old('requested_move_out_date') }}"
                                           class="kh-input">
                                    @error('requested_move_out_date') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="termination_reason" class="block text-sm font-medium text-stone-700 mb-1.5">Reason (optional)</label>
                                    <textarea id="termination_reason" name="reason" rows="2" class="kh-input">{{ old('reason') }}</textarea>
                                    @error('reason') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-rose-700 transition">
                                    Request termination
                                </button>
                            </form>
                        </div>
                    @endcan
                </div>
            @endif

            {{-- Invoices --}}
            <div class="kh-card overflow-hidden">
                <div class="px-6 py-4 border-b border-stone-100">
                    <h3 class="text-base font-bold text-ink">Invoices for this stay</h3>
                </div>
                @if ($booking->invoices->isEmpty())
                    <p class="p-6 text-sm text-stone-500">No invoices generated yet.</p>
                @else
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-stone-50/70">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-stone-500 border-b border-stone-200">
                                    <th class="px-6 py-3">Invoice</th>
                                    <th class="px-6 py-3">Period</th>
                                    <th class="px-6 py-3">Due date</th>
                                    <th class="px-6 py-3">Amount</th>
                                    <th class="px-6 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($booking->invoices as $invoice)
                                    <tr class="hover:bg-stone-50/60">
                                        <td class="px-6 py-3.5 font-semibold text-ink">
                                            <a href="{{ route('tenant.invoices.show', $invoice) }}" class="text-brand-700 hover:underline">{{ $invoice->invoice_number }}</a>
                                        </td>
                                        <td class="px-6 py-3.5 text-stone-600">{{ $invoice->period_start->format('d M Y') }} &rarr; {{ $invoice->period_end->format('d M Y') }}</td>
                                        <td class="px-6 py-3.5 text-stone-600">{{ $invoice->due_date->format('d M Y') }}</td>
                                        <td class="px-6 py-3.5 font-semibold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</td>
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
                            <a href="{{ route('tenant.invoices.show', $invoice) }}" class="block p-4 hover:bg-stone-50">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-sm text-brand-700">{{ $invoice->invoice_number }}</span>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span>
                                </div>
                                <p class="mt-1 text-xs text-stone-500">{{ $invoice->period_start->format('d M Y') }} &rarr; {{ $invoice->period_end->format('d M Y') }}</p>
                                <div class="mt-2 flex items-center justify-between text-sm">
                                    <span class="text-xs text-stone-500">Due {{ $invoice->due_date->format('d M Y') }}</span>
                                    <span class="font-bold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
