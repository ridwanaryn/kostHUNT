<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Invoices</h2>
            <p class="text-sm text-stone-500 mt-0.5">Filter rent invoices across properties and record payments received.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('owner.invoices.index') }}"
                  class="kh-card p-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label for="building_id" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Building</label>
                    <select id="building_id" name="building_id" class="kh-input">
                        <option value="">All</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected((int) ($filters['building_id'] ?? 0) === $building->id)>{{ $building->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="room_id" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Room</label>
                    <select id="room_id" name="room_id" class="kh-input">
                        <option value="">All</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected((int) ($filters['room_id'] ?? 0) === $room->id)>{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tenant_id" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Tenant</label>
                    <select id="tenant_id" name="tenant_id" class="kh-input">
                        <option value="">All</option>
                        @foreach ($tenants as $tenant)
                            <option value="{{ $tenant->id }}" @selected((int) ($filters['tenant_id'] ?? 0) === $tenant->id)>{{ $tenant->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Status</label>
                    <select id="status" name="status" class="kh-input">
                        <option value="">All</option>
                        @foreach (\App\Enums\InvoiceStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-3">
                    <button type="submit" class="kh-btn-primary">Filter</button>
                    <a href="{{ route('owner.invoices.index') }}" class="kh-btn-secondary">Reset</a>
                </div>
            </form>

            @if ($invoices->isEmpty())
                <div class="kh-card p-12 text-center">
                    <h3 class="text-lg font-bold text-ink">No invoices found</h3>
                    <p class="text-sm text-stone-600 mt-1">Invoices matching your filters will appear here.</p>
                </div>
            @else
                <div class="kh-card overflow-hidden">
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-stone-50/70">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-stone-500 border-b border-stone-200">
                                    <th class="px-6 py-3.5">Invoice</th>
                                    <th class="px-6 py-3.5">Tenant</th>
                                    <th class="px-6 py-3.5">Room</th>
                                    <th class="px-6 py-3.5">Period</th>
                                    <th class="px-6 py-3.5">Due</th>
                                    <th class="px-6 py-3.5">Amount</th>
                                    <th class="px-6 py-3.5">Status</th>
                                    <th class="px-6 py-3.5"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($invoices as $invoice)
                                    <tr class="hover:bg-stone-50/60">
                                        <td class="px-6 py-4 font-semibold text-ink">{{ $invoice->invoice_number }}</td>
                                        <td class="px-6 py-4 text-ink">{{ $invoice->booking->tenant->name }}</td>
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-ink">{{ $invoice->booking->room->name }}</p>
                                            <p class="text-xs text-stone-500">{{ $invoice->booking->room->building->name }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-stone-600">{{ $invoice->period_start->format('d M Y') }} &rarr; {{ $invoice->period_end->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-stone-600">{{ $invoice->due_date->format('d M Y') }}</td>
                                        <td class="px-6 py-4 font-bold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</td>
                                        <td class="px-6 py-4">
                                            @if ($invoice->isOverdue())
                                                <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20">Overdue</span>
                                            @else
                                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            @if ($invoice->status === \App\Enums\InvoiceStatus::Unpaid)
                                                <form method="POST" action="{{ route('owner.invoices.mark-paid', $invoice) }}">
                                                    @csrf
                                                    <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                                                        Mark paid
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-stone-500">{{ $invoice->paid_at?->format('d M Y') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden divide-y divide-stone-100">
                        @foreach ($invoices as $invoice)
                            <div class="p-4 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-ink">{{ $invoice->invoice_number }}</span>
                                    @if ($invoice->isOverdue())
                                        <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20">Overdue</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span>
                                    @endif
                                </div>
                                <p class="text-xs text-stone-600">{{ $invoice->booking->tenant->name }} &middot; {{ $invoice->booking->room->name }}</p>
                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-sm font-bold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</span>
                                    @if ($invoice->status === \App\Enums\InvoiceStatus::Unpaid)
                                        <form method="POST" action="{{ route('owner.invoices.mark-paid', $invoice) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">
                                                Mark paid
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-stone-500">Paid {{ $invoice->paid_at?->format('d M Y') }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>{{ $invoices->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
