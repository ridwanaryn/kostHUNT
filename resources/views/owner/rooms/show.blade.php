<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl font-bold tracking-tight text-ink">{{ $room->name }}</h2>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $room->status()->badgeClasses() }}">
                        {{ $room->status()->label() }}
                    </span>
                </div>
                <p class="text-sm text-stone-600 mt-0.5">
                    <a href="{{ route('owner.buildings.show', $room->building) }}" class="font-semibold text-brand-700 hover:underline">{{ $room->building->name }}</a>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('owner.rooms.edit', $room) }}" class="kh-btn-secondary py-2 text-xs">
                    Edit
                </a>
                <form method="POST" action="{{ route('owner.rooms.toggle-active', $room) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="kh-btn-secondary py-2 text-xs">
                        {{ $room->is_active ? 'Hide listing' : 'Publish listing' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('owner.rooms.destroy', $room) }}"
                      onsubmit="return confirm('Delete this room?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center rounded-xl bg-rose-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-rose-700 transition">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @error('delete')
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                    {{ $message }}
                </div>
            @enderror

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 kh-card p-6 space-y-5">
                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Description</h3>
                        <p class="mt-1.5 text-sm text-stone-700 leading-relaxed">{{ $room->description ?: 'No description yet.' }}</p>
                    </div>
                    <div class="pt-4 border-t border-stone-100">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Facilities</h3>
                        @if ($room->facilities->isEmpty())
                            <p class="mt-1.5 text-sm text-stone-500">No facilities selected.</p>
                        @else
                            <div class="mt-2.5 flex flex-wrap gap-2">
                                @foreach ($room->facilities as $facility)
                                    <span class="rounded-lg bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-700">{{ $facility->name }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="kh-card p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base font-bold text-ink">Room details</h3>
                        <dl class="mt-4 space-y-2.5 text-sm">
                            <div class="flex justify-between py-1.5 border-b border-stone-100"><dt class="text-stone-500">Monthly</dt><dd class="font-bold text-ink">{{ \App\Support\Money::format($room->price_monthly) }}</dd></div>
                            <div class="flex justify-between py-1.5 border-b border-stone-100"><dt class="text-stone-500">Yearly</dt><dd class="font-semibold text-ink">{{ $room->price_yearly ? \App\Support\Money::format($room->price_yearly) : '—' }}</dd></div>
                            <div class="flex justify-between py-1.5 border-b border-stone-100"><dt class="text-stone-500">Size</dt><dd class="font-semibold text-ink">{{ $room->size_sqm ? $room->size_sqm.' m²' : '—' }}</dd></div>
                            <div class="flex justify-between py-1.5 border-b border-stone-100"><dt class="text-stone-500">Electricity</dt><dd class="font-semibold text-ink">{{ $room->electricity_included ? 'Included' : 'Excluded' }}</dd></div>
                            <div class="flex justify-between py-1.5"><dt class="text-stone-500">Water</dt><dd class="font-semibold text-ink">{{ $room->water_included ? 'Included' : 'Excluded' }}</dd></div>
                        </dl>
                    </div>
                    @if ($room->is_active)
                        <a href="{{ route('rooms.show', $room) }}" class="mt-4 text-xs font-semibold text-brand-700 hover:underline">
                            View public room page &rarr;
                        </a>
                    @endif
                </div>
            </div>

            @include('owner.partials.photo-manager', [
                'photos' => $room->photos,
                'uploadRoute' => route('owner.rooms.photos.store', $room),
            ])
        </div>
    </div>
</x-app-layout>
