<x-public-layout :title="$building->name">
    @php
        $gallery = $building->photos->map(fn ($photo) => $photo->url())->values()->all();
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <nav class="flex items-center gap-2 text-xs font-medium text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-brand-700 transition">Home</a>
            <span>/</span>
            <a href="{{ route('rooms.index') }}" class="hover:text-brand-700 transition">Rooms</a>
            <span>/</span>
            <span class="text-ink font-semibold truncate">{{ $building->name }}</span>
        </nav>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-5">
        <div class="grid gap-8 lg:grid-cols-[1.35fr_1fr] items-start">
            <div x-data="{
                photos: @js($gallery),
                active: 0,
                lightbox: false,
                prev() { this.active = (this.active - 1 + this.photos.length) % this.photos.length; },
                next() { this.active = (this.active + 1) % this.photos.length; }
            }"
                 @keydown.escape.window="lightbox = false"
                 @keydown.left.window="if (lightbox && photos.length > 1) prev()"
                 @keydown.right.window="if (lightbox && photos.length > 1) next()">
                @if (count($gallery) > 0)
                    <div class="relative aspect-[16/10] rounded-2xl overflow-hidden bg-stone-100 border border-stone-200 shadow-card">
                        <img :src="photos[active]" alt="{{ $building->name }}"
                             @click="lightbox = true"
                             class="h-full w-full object-cover cursor-zoom-in">

                        @if (count($gallery) > 1)
                            <button type="button" @click.stop="prev()"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-ink shadow-md hover:bg-white transition"
                                    aria-label="Previous photo">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                            </button>
                            <button type="button" @click.stop="next()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-ink shadow-md hover:bg-white transition"
                                    aria-label="Next photo">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </button>
                        @endif

                        <button type="button" @click="lightbox = true"
                                class="absolute bottom-3 right-3 inline-flex items-center gap-1 rounded-full bg-white/90 backdrop-blur-sm px-3 py-1 text-xs font-semibold text-ink shadow-sm hover:bg-white transition">
                            <span x-text="(active + 1) + ' / ' + photos.length"></span> &middot; Expand
                        </button>
                    </div>

                    @if (count($gallery) > 1)
                        <div class="mt-3 flex gap-2.5 overflow-x-auto pb-1">
                            @foreach ($gallery as $index => $photoUrl)
                                <button type="button" @click="active = {{ $index }}"
                                        :class="active === {{ $index }} ? 'ring-2 ring-brand-600 opacity-100' : 'opacity-70 hover:opacity-100'"
                                        class="h-16 w-24 shrink-0 rounded-xl overflow-hidden border border-stone-200 transition">
                                    <img src="{{ $photoUrl }}" alt="Thumbnail {{ $index + 1 }} of {{ $building->name }}" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/95 p-4">
                        <button type="button" @click="lightbox = false"
                                class="absolute top-5 right-5 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"
                                aria-label="Close gallery">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                        <img :src="photos[active]" alt="{{ $building->name }}" class="max-h-[85vh] max-w-full rounded-xl object-contain">
                    </div>
                @else
                    <div class="aspect-[16/10] rounded-2xl bg-gradient-to-br from-brand-50 to-stone-100 border border-stone-200 flex items-center justify-center text-stone-400 text-sm font-medium">
                        No building photos yet
                    </div>
                @endif
            </div>

            <div class="kh-card p-6 space-y-5">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">{{ $building->name }}</h1>
                    <p class="mt-1.5 text-sm text-stone-600 flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-stone-400 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="m9.69 18.933.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 0 0 .281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 1 0 3 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 0 0 2.273 1.765 11.842 11.842 0 0 0 .976.544l.062.029.018.008.006.003ZM10 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" clip-rule="evenodd" /></svg>
                        {{ $building->street }}, {{ $building->city }}, {{ $building->province }}
                    </p>

                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                            {{ $building->rooms->count() }} {{ \Illuminate\Support\Str::plural('room', $building->rooms->count()) }}
                        </span>
                        @if (($building->reviews_count ?? 0) > 0)
                            <x-rating-stars :rating="$building->reviews_avg_rating" :count="$building->reviews_count" />
                        @endif
                    </div>
                </div>

                <div class="border-t border-stone-100 pt-4">
                    <h2 class="text-sm font-bold text-ink">About this property</h2>
                    <p class="mt-1.5 text-sm text-stone-700 whitespace-pre-line leading-relaxed">{{ $building->description ?: 'No description provided.' }}</p>
                </div>

                @if ($building->house_rules)
                    <div class="border-t border-stone-100 pt-4">
                        <h2 class="text-sm font-bold text-ink">House rules</h2>
                        <div class="mt-2 rounded-xl bg-stone-50 border border-stone-200/80 p-3.5 text-sm text-stone-700 whitespace-pre-line leading-relaxed">
                            {{ $building->house_rules }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">Rooms in {{ $building->name }}</h2>
                <p class="text-sm text-stone-600 mt-1">Select a room to check available dates and book.</p>
            </div>
            <a href="{{ route('rooms.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">
                Back to all rooms &rarr;
            </a>
        </div>

        @if ($building->rooms->isEmpty())
            <div class="mt-6 kh-card p-10 text-center">
                <p class="text-lg font-bold text-ink">No active rooms</p>
                <p class="text-sm text-stone-600 mt-1">This building has no visible rooms right now.</p>
            </div>
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($building->rooms as $room)
                    <x-room-card :room="$room" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <h2 class="text-2xl font-bold tracking-tight text-ink">Reviews</h2>
        @if ($reviews->isEmpty())
            <div class="mt-4 kh-card p-8 text-center">
                <p class="text-sm text-stone-500">No reviews for this building yet.</p>
            </div>
        @else
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                @foreach ($reviews as $review)
                    <div class="kh-card p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-800">
                                    {{ strtoupper(substr($review->tenant->name, 0, 1)) }}
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-ink">{{ $review->tenant->name }}</p>
                                    <p class="text-xs text-stone-500">{{ $review->room->name }} &middot; {{ $review->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            <x-rating-stars :rating="$review->rating" />
                        </div>
                        @if ($review->comment)
                            <p class="mt-3 text-sm text-stone-700 leading-relaxed">{{ $review->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-public-layout>
