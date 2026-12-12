<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">{{ $building->name }}</h2>
                <p class="text-sm text-stone-500 mt-0.5">{{ $building->street }}, {{ $building->city }}, {{ $building->province }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('owner.buildings.tenants', $building) }}" class="kh-btn-secondary py-2 text-xs">
                    Tenants
                </a>
                <a href="{{ route('owner.buildings.edit', $building) }}" class="kh-btn-secondary py-2 text-xs">
                    Edit
                </a>
                <a href="{{ route('owner.rooms.create', $building) }}" class="kh-btn-primary py-2 text-xs">
                    + Add room
                </a>
                <form method="POST" action="{{ route('owner.buildings.destroy', $building) }}"
                      onsubmit="return confirm('Delete this building?');">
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
                        <p class="mt-1.5 text-sm text-stone-700 leading-relaxed">{{ $building->description ?: 'No description yet.' }}</p>
                    </div>
                    <div class="pt-4 border-t border-stone-100">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500">House rules</h3>
                        <p class="mt-1.5 text-sm text-stone-700 whitespace-pre-line leading-relaxed">{{ $building->house_rules ?: 'No house rules set.' }}</p>
                    </div>
                </div>

                <div class="kh-card p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base font-bold text-ink">Property summary</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between py-2 border-b border-stone-100">
                                <dt class="text-stone-500">Total rooms</dt>
                                <dd class="font-bold text-ink">{{ $building->rooms->count() }}</dd>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-stone-100">
                                <dt class="text-stone-500">Building photos</dt>
                                <dd class="font-bold text-ink">{{ $building->photos->count() }}</dd>
                            </div>
                        </dl>
                    </div>
                    <a href="{{ route('buildings.show', $building) }}" class="mt-4 text-xs font-semibold text-brand-700 hover:underline">
                        View public building page &rarr;
                    </a>
                </div>
            </div>

            @include('owner.partials.photo-manager', [
                'photos' => $building->photos,
                'uploadRoute' => route('owner.buildings.photos.store', $building),
            ])

            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-ink">Rooms</h3>
                    <a href="{{ route('owner.rooms.create', $building) }}" class="text-sm font-semibold text-brand-700 hover:underline">+ Add room</a>
                </div>

                @if ($building->rooms->isEmpty())
                    <div class="kh-card p-10 text-center">
                        <p class="text-sm font-medium text-stone-600">No rooms added to this building yet.</p>
                        <a href="{{ route('owner.rooms.create', $building) }}" class="kh-btn-primary mt-4">Add your first room</a>
                    </div>
                @else
                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($building->rooms as $room)
                            <a href="{{ route('owner.rooms.show', $room) }}"
                               class="group kh-card overflow-hidden hover:shadow-card-hover hover:-translate-y-0.5 transition block">
                                <div class="aspect-[16/10] bg-stone-100 overflow-hidden">
                                    @if ($cover = $room->coverPhoto())
                                        <img src="{{ $cover->url() }}" alt="{{ $room->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <div class="h-full w-full bg-gradient-to-br from-brand-50 to-stone-100 flex items-center justify-center text-xs font-medium text-stone-400">No photo</div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="font-bold text-base text-ink group-hover:text-brand-700 transition">{{ $room->name }}</h4>
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $room->status()->badgeClasses() }}">
                                            {{ $room->status()->label() }}
                                        </span>
                                    </div>
                                    <p class="mt-2 text-sm font-bold text-ink">
                                        {{ \App\Support\Money::format($room->price_monthly) }}
                                        <span class="text-xs font-normal text-stone-500">/ month</span>
                                    </p>
                                    @if ($room->size_sqm)
                                        <p class="text-xs text-stone-500 mt-0.5">{{ $room->size_sqm }} m&sup2;</p>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
