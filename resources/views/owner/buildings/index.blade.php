<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">My buildings</h2>
                <p class="text-sm text-stone-500 mt-0.5">Manage your boarding house properties, rooms, and tenants.</p>
            </div>
            <a href="{{ route('owner.buildings.create') }}" class="kh-btn-primary">
                + New building
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if ($buildings->isEmpty())
                <div class="kh-card p-12 text-center max-w-lg mx-auto">
                    <h3 class="text-lg font-bold text-ink">No buildings yet</h3>
                    <p class="text-sm text-stone-600 mt-1">Add your first boarding house property to start listing rooms.</p>
                    <a href="{{ route('owner.buildings.create') }}" class="kh-btn-primary mt-5">Create a building</a>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($buildings as $building)
                        <a href="{{ route('owner.buildings.show', $building) }}"
                           class="group kh-card overflow-hidden hover:shadow-card-hover hover:-translate-y-0.5 transition block">
                            <div class="aspect-[16/10] bg-stone-100 overflow-hidden">
                                @if ($cover = $building->coverPhoto())
                                    <img src="{{ $cover->url() }}" alt="{{ $building->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="h-full w-full bg-gradient-to-br from-brand-50 to-stone-100 flex items-center justify-center text-xs font-medium text-stone-400">
                                        No photo
                                    </div>
                                @endif
                            </div>
                            <div class="p-5">
                                <h3 class="text-base font-bold text-ink group-hover:text-brand-700 transition">{{ $building->name }}</h3>
                                <p class="text-xs text-stone-500 mt-1 line-clamp-1">{{ $building->street }}, {{ $building->city }}, {{ $building->province }}</p>
                                <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap gap-2 text-xs font-semibold">
                                    <span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-stone-700">{{ $building->rooms_count }} rooms</span>
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">{{ $building->available_rooms_count }} available</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="pt-2">{{ $buildings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
