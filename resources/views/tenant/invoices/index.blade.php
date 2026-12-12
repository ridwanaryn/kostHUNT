<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">My invoices</h2>
            <p class="text-sm text-stone-500 mt-0.5">Keep track of rent billing periods, due dates, and payment status.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if ($invoices->isEmpty())
                <div class="kh-card p-12 text-center">
                    <h3 class="text-lg font-bold text-ink">No invoices yet</h3>
                    <p class="text-sm text-stone-600 mt-1">Invoices are generated automatically once you book a room.</p>
                </div>
            @else
                <div class="kh-card overflow-hidden">
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-stone-50/70">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-stone-500 border-b border-stone-200">
                                    <th class="px-6 py-3.5">Invoice</th>
                                    <th class="px-6 py-3.5">Room</th>
                                    <th class="px-6 py-3.5">Period</th>
                                    <th class="px-6 py-3.5">Due date</th>
                                    <th class="px-6 py-3.5">Amount</th>
                                    <th class="px-6 py-3.5">Status</th>
                                    <th class="px-6 py-3.5"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($invoices as $invoice)
                                    <tr class="hover:bg-stone-50/60 transition">
                                        <td class="px-6 py-4 font-semibold text-ink">{{ $invoice->invoice_number }}</td>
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
                                            <a href="{{ route('tenant.invoices.show', $invoice) }}" class="text-xs font-semibold text-brand-700 hover:underline">View &rarr;</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden divide-y divide-stone-100">
                        @foreach ($invoices as $invoice)
                            <a href="{{ route('tenant.invoices.show', $invoice) }}" class="block p-4 hover:bg-stone-50">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-ink">{{ $invoice->invoice_number }}</span>
                                    @if ($invoice->isOverdue())
                                        <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20">Overdue</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-stone-600">{{ $invoice->booking->room->name }} &middot; {{ $invoice->booking->room->building->name }}</p>
                                <div class="mt-2 flex items-center justify-between text-xs text-stone-500">
                                    <span>Due {{ $invoice->due_date->format('d M Y') }}</span>
                                    <span class="text-sm font-bold text-ink">{{ \App\Support\Money::format($invoice->amount) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>{{ $invoices->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
