<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Income report</h2>
            <p class="text-sm text-stone-500 mt-0.5">Analyze paid rent revenue by period and building.</p>
        </div>
    </x-slot>

    @php
        $maxGroupTotal = max(1, (int) $report['by_group']->max('total'));
        $maxBuildingTotal = max(1, (int) $report['by_building']->max('total'));
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('owner.reports.income') }}"
                  class="kh-card p-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label for="from" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">From</label>
                    <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}" class="kh-input">
                </div>
                <div>
                    <label for="to" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">To</label>
                    <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}" class="kh-input">
                </div>
                <div>
                    <label for="group_by" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Group by</label>
                    <select id="group_by" name="group_by" class="kh-input">
                        <option value="month" @selected(($filters['group_by'] ?? 'month') === 'month')>Month</option>
                        <option value="year" @selected(($filters['group_by'] ?? '') === 'year')>Year</option>
                    </select>
                </div>
                <div>
                    <label for="building_id" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Building</label>
                    <select id="building_id" name="building_id" class="kh-input">
                        <option value="">All</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected((int) ($filters['building_id'] ?? 0) === $building->id)>{{ $building->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-3">
                    <button type="submit" class="kh-btn-primary">Apply</button>
                    <a href="{{ route('owner.reports.income') }}" class="kh-btn-secondary">Reset</a>
                </div>
            </form>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-brand-900 text-white p-6 shadow-card">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-200">Total income</p>
                    <p class="mt-2 text-3xl sm:text-4xl font-extrabold">{{ \App\Support\Money::format($report['total']) }}</p>
                </div>
                <div class="kh-card p-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Paid invoices</p>
                    <p class="mt-2 text-3xl sm:text-4xl font-extrabold text-ink">{{ $report['count'] }}</p>
                    <p class="mt-1 text-xs text-stone-500">Settled within the selected filters</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="kh-card p-6 space-y-5">
                    <h3 class="text-base font-bold text-ink">By {{ $report['group_by'] }}</h3>
                    @if ($report['by_group']->isEmpty())
                        <p class="text-sm text-stone-500">No paid invoices in this range.</p>
                    @else
                        {{-- Lightweight Visual Bar Chart --}}
                        <div class="space-y-3">
                            @foreach ($report['by_group'] as $row)
                                @php $pct = (int) round(((int) $row['total'] / $maxGroupTotal) * 100); @endphp
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-semibold text-ink">{{ $row['period'] }} <span class="text-stone-400 font-normal">({{ $row['count'] }})</span></span>
                                        <span class="font-bold text-ink">{{ \App\Support\Money::format($row['total']) }}</span>
                                    </div>
                                    <div class="h-2.5 w-full rounded-full bg-stone-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-brand-600" style="width: {{ max(4, $pct) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-3 border-t border-stone-100">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-stone-500 border-b border-stone-200">
                                        <th class="py-2">Period</th>
                                        <th class="py-2">Invoices</th>
                                        <th class="py-2 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-100">
                                    @foreach ($report['by_group'] as $row)
                                        <tr>
                                            <td class="py-2.5 font-semibold text-ink">{{ $row['period'] }}</td>
                                            <td class="py-2.5 text-stone-600">{{ $row['count'] }}</td>
                                            <td class="py-2.5 text-right font-bold text-ink">{{ \App\Support\Money::format($row['total']) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="kh-card p-6 space-y-5">
                    <h3 class="text-base font-bold text-ink">By building</h3>
                    @if ($report['by_building']->isEmpty())
                        <p class="text-sm text-stone-500">No paid invoices in this range.</p>
                    @else
                        {{-- Lightweight Visual Bar Chart --}}
                        <div class="space-y-3">
                            @foreach ($report['by_building'] as $row)
                                @php $pct = (int) round(((int) $row['total'] / $maxBuildingTotal) * 100); @endphp
                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-semibold text-ink">{{ $row['building'] }}</span>
                                        <span class="font-bold text-ink">{{ \App\Support\Money::format($row['total']) }}</span>
                                    </div>
                                    <div class="h-2.5 w-full rounded-full bg-stone-100 overflow-hidden">
                                        <div class="h-full rounded-full bg-emerald-600" style="width: {{ max(4, $pct) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-3 border-t border-stone-100">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-stone-500 border-b border-stone-200">
                                        <th class="py-2">Building</th>
                                        <th class="py-2 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-100">
                                    @foreach ($report['by_building'] as $row)
                                        <tr>
                                            <td class="py-2.5 font-semibold text-ink">{{ $row['building'] }}</td>
                                            <td class="py-2.5 text-right font-bold text-ink">{{ \App\Support\Money::format($row['total']) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
