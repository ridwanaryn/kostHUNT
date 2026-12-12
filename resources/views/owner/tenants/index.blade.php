<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">Tenants</h2>
                <p class="text-sm text-stone-500 mt-0.5">{{ $building->name }} &middot; {{ $building->city }}</p>
            </div>
            <a href="{{ route('owner.buildings.show', $building) }}" class="kh-btn-secondary py-2 text-xs">
                &larr; Back to building
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($bookings->isEmpty())
                <div class="kh-card p-12 text-center">
                    <h3 class="text-lg font-bold text-ink">No tenants yet</h3>
                    <p class="text-sm text-stone-600 mt-1">Tenants with bookings in this building will appear here.</p>
                </div>
            @else
                <div class="kh-card overflow-hidden">
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-stone-50/70">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-stone-500 border-b border-stone-200">
                                    <th class="px-6 py-3.5">Tenant</th>
                                    <th class="px-6 py-3.5">Room</th>
                                    <th class="px-6 py-3.5">Dates</th>
                                    <th class="px-6 py-3.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($bookings as $booking)
                                    <tr class="hover:bg-stone-50/60">
                                        <td class="px-6 py-4">
                                            <p class="font-semibold text-ink">{{ $booking->tenant->name }}</p>
                                            <p class="text-xs text-stone-500">{{ $booking->tenant->email }}</p>
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-ink">{{ $booking->room->name }}</td>
                                        <td class="px-6 py-4 text-stone-600">{{ $booking->start_date->format('d M Y') }} &rarr; {{ $booking->end_date->format('d M Y') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">
                                                {{ $booking->status->label() }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden divide-y divide-stone-100">
                        @foreach ($bookings as $booking)
                            <div class="p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-bold text-sm text-ink">{{ $booking->tenant->name }}</p>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                                </div>
                                <p class="text-xs text-stone-500">{{ $booking->tenant->email }}</p>
                                <p class="mt-1.5 text-xs font-semibold text-ink">{{ $booking->room->name }} &middot; {{ $booking->start_date->format('d M Y') }} &rarr; {{ $booking->end_date->format('d M Y') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6">{{ $bookings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
