<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">Saved rooms</h2>
                <p class="text-sm text-stone-500 mt-0.5">Shortlist of boarding house rooms you're considering.</p>
            </div>
            <a href="{{ route('rooms.index') }}" class="kh-btn-primary">
                Browse rooms
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if ($rooms->isEmpty())
                <div class="kh-card p-12 text-center max-w-lg mx-auto">
                    <h3 class="text-lg font-bold text-ink">No saved rooms yet</h3>
                    <p class="text-sm text-stone-600 mt-1">Click Save on any room page to compare your favorites here.</p>
                    <a href="{{ route('rooms.index') }}" class="kh-btn-primary mt-5">Explore rooms</a>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($rooms as $room)
                        <div class="flex flex-col gap-2">
                            <x-room-card :room="$room" />
                            <form method="POST" action="{{ route('tenant.favorites.destroy', $room) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-600 hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 transition">
                                    Remove from favorites
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div>{{ $rooms->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
