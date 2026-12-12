<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Bookings</h2>
            <p class="text-sm text-stone-500 mt-0.5">Review active stays, upcoming reservations, and termination requests.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('owner.bookings.index') }}"
                  class="kh-card p-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="building_id" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Building</label>
                    <select id="building_id" name="building_id" class="kh-input">
                        <option value="">All buildings</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected((int) ($filters['building_id'] ?? 0) === $building->id)>{{ $building->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="room_id" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Room</label>
                    <select id="room_id" name="room_id" class="kh-input">
                        <option value="">All rooms</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected((int) ($filters['room_id'] ?? 0) === $room->id)>{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Status</label>
                    <select id="status" name="status" class="kh-input">
                        <option value="">All statuses</option>
                        @foreach (\App\Enums\BookingStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-3">
                    <button type="submit" class="kh-btn-primary">Filter</button>
                    <a href="{{ route('owner.bookings.index') }}" class="kh-btn-secondary">Reset</a>
                </div>
            </form>

            @if ($bookings->isEmpty())
                <div class="kh-card p-12 text-center">
                    <h3 class="text-lg font-bold text-ink">No bookings found</h3>
                    <p class="text-sm text-stone-600 mt-1">Bookings matching your filters will appear here.</p>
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
                                    <th class="px-6 py-3.5">Total</th>
                                    <th class="px-6 py-3.5">Status</th>
                                    <th class="px-6 py-3.5"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($bookings as $booking)
                                    <tr class="hover:bg-stone-50/60">
                                        <td class="px-6 py-4 font-semibold text-ink">{{ $booking->tenant->name }}</td>
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-ink">{{ $booking->room->name }}</p>
                                            <p class="text-xs text-stone-500">{{ $booking->room->building->name }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-stone-600">{{ $booking->start_date->format('d M Y') }} &rarr; {{ $booking->end_date->format('d M Y') }}</td>
                                        <td class="px-6 py-4 font-bold text-ink">{{ \App\Support\Money::format($booking->rent_amount) }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">
                                                {{ $booking->status->label() }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('owner.bookings.show', $booking) }}" class="text-xs font-semibold text-brand-700 hover:underline">View &rarr;</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden divide-y divide-stone-100">
                        @foreach ($bookings as $booking)
                            <a href="{{ route('owner.bookings.show', $booking) }}" class="block p-4 hover:bg-stone-50">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-sm text-ink">{{ $booking->tenant->name }}</span>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                                </div>
                                <p class="mt-1 text-xs text-stone-600">{{ $booking->room->name }} &middot; {{ $booking->room->building->name }}</p>
                                <div class="mt-2 flex items-center justify-between text-xs text-stone-500">
                                    <span>{{ $booking->start_date->format('d M Y') }} &rarr; {{ $booking->end_date->format('d M Y') }}</span>
                                    <span class="text-sm font-bold text-ink">{{ \App\Support\Money::format($booking->rent_amount) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>{{ $bookings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
