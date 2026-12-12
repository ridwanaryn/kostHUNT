<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">{{ $invoice->invoice_number }}</h2>
                <p class="text-sm text-stone-600 mt-0.5">{{ $invoice->booking->room->name }} &middot; {{ $invoice->booking->room->building->name }}</p>
            </div>
            <a href="{{ route('tenant.invoices.index') }}" class="kh-btn-secondary py-2 text-xs">
                &larr; Back to invoices
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kh-card p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-stone-100">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Amount due</p>
                        <p class="mt-1 text-3xl sm:text-4xl font-extrabold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</p>
                    </div>
                    @if ($invoice->isOverdue())
                        <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20">Overdue</span>
                    @else
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span>
                    @endif
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Billing period</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $invoice->period_start->format('d M Y') }} &rarr; {{ $invoice->period_end->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Due date</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $invoice->due_date->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Room</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $invoice->booking->room->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Building</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $invoice->booking->room->building->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Paid at</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $invoice->paid_at ? $invoice->paid_at->format('d M Y H:i') : 'Not paid yet' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Booking</dt>
                        <dd class="mt-1"><a href="{{ route('tenant.bookings.show', $invoice->booking) }}" class="font-semibold text-brand-700 hover:underline">View booking &rarr;</a></dd>
                    </div>
                </dl>

                <div class="rounded-xl border border-stone-200 bg-canvas p-4 text-sm text-stone-700 leading-relaxed">
                    Payments are settled directly with the property owner. Once your transfer or cash payment is received, the owner will mark this invoice as paid.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
