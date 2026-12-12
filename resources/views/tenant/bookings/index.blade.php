<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">My bookings</h2>
                <p class="text-sm text-stone-500 mt-0.5">Track your active, upcoming, and past kost stays.</p>
            </div>
            <a href="{{ route('rooms.index') }}" class="kh-btn-primary">
                Browse rooms
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if ($bookings->isEmpty())
                <div class="kh-card p-12 text-center">
                    <h3 class="text-lg font-bold text-ink">No bookings yet</h3>
                    <p class="text-sm text-stone-600 mt-1">Find a room you like and reserve it online in seconds.</p>
                    <a href="{{ route('rooms.index') }}" class="kh-btn-primary mt-5">Find rooms</a>
                </div>
            @else
                <div class="grid gap-4">
                    @foreach ($bookings as $booking)
                        <a href="{{ route('tenant.bookings.show', $booking) }}"
                           class="kh-card p-5 hover:shadow-card-hover hover:-translate-y-0.5 transition block">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-bold text-ink">{{ $booking->room->name }}</h3>
                                    <p class="text-sm text-stone-600 mt-0.5">{{ $booking->room->building->name }} &middot; {{ $booking->room->building->city }}</p>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">
                                    {{ $booking->status->label() }}
                                </span>
                            </div>
                            <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3 text-sm">
                                <div class="flex flex-wrap gap-x-5 gap-y-1 text-stone-600">
                                    <span>{{ $booking->start_date->format('d M Y') }} &rarr; {{ $booking->end_date->format('d M Y') }}</span>
                                    <span>{{ $booking->period_type->label() }} &times; {{ $booking->duration }}</span>
                                </div>
                                <span class="font-bold text-ink">{{ \App\Support\Money::format($booking->rent_amount) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="pt-2">{{ $bookings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
