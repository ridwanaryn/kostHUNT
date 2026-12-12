<x-public-layout :title="$room->name.' — '.$room->building->name">
    @php
        $gallery = $room->photos->map(fn ($photo) => $photo->url())->values()->all();
        $reviewCount = $room->reviews->count();
        $averageRating = $reviewCount > 0 ? $room->reviews->avg('rating') : 0;
        $yearlySavings = ($room->price_yearly && $room->price_monthly > 0 && $room->price_yearly < ($room->price_monthly * 12))
            ? (int) round((1 - ($room->price_yearly / ($room->price_monthly * 12))) * 100)
            : 0;
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <nav class="flex items-center gap-2 text-xs font-medium text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-brand-700 transition">Home</a>
            <span>/</span>
            <a href="{{ route('rooms.index') }}" class="hover:text-brand-700 transition">Rooms</a>
            <span>/</span>
            <a href="{{ route('buildings.show', $room->building) }}" class="hover:text-brand-700 transition">{{ $room->building->name }}</a>
            <span>/</span>
            <span class="text-ink font-semibold truncate">{{ $room->name }}</span>
        </nav>

        <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">{{ $room->name }}</h1>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $room->status()->badgeClasses() }}">
                        {{ $room->status()->label() }}
                    </span>
                </div>
                <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-stone-600">
                    <a href="{{ route('buildings.show', $room->building) }}" class="font-semibold text-brand-700 hover:underline">
                        {{ $room->building->name }}
                    </a>
                    <span class="inline-flex items-center gap-1">
                        <svg class="h-4 w-4 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="m9.69 18.933.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 0 0 .281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 1 0 3 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 0 0 2.273 1.765 11.842 11.842 0 0 0 .976.544l.062.029.018.008.006.003ZM10 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" clip-rule="evenodd" />
                        </svg>
                        {{ $room->building->street }}, {{ $room->building->city }}, {{ $room->building->province }}
                    </span>
                    @if ($reviewCount > 0)
                        <x-rating-stars :rating="$averageRating" :count="$reviewCount" />
                    @endif
                </div>
            </div>

            @auth
                @if (auth()->user()->isTenant())
                    <form method="POST" action="{{ $isFavorited ? route('tenant.favorites.destroy', $room) : route('tenant.favorites.store', $room) }}">
                        @csrf
                        @if ($isFavorited)
                            @method('DELETE')
                        @endif
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-sm font-semibold shadow-sm transition {{ $isFavorited ? 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100' : 'border-stone-300 bg-white text-ink hover:bg-stone-50' }}">
                            <svg class="h-4 w-4 {{ $isFavorited ? 'fill-rose-600 text-rose-600' : 'fill-none text-stone-500' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                            {{ $isFavorited ? 'Saved' : 'Save' }}
                        </button>
                    </form>
                @endif
            @endauth
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 grid gap-8 lg:grid-cols-[1fr_390px] items-start">
        <div class="space-y-6 min-w-0">
            {{-- Interactive Gallery + Lightbox --}}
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
                    <div class="relative aspect-[16/10] rounded-2xl overflow-hidden bg-stone-100 border border-stone-200 shadow-card group">
                        <img :src="photos[active]" alt="{{ $room->name }}"
                             @click="lightbox = true"
                             class="h-full w-full object-cover cursor-zoom-in transition duration-300">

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

                        <div class="absolute bottom-3 right-3 flex items-center gap-2">
                            <span class="rounded-full bg-stone-900/75 backdrop-blur-sm px-3 py-1 text-xs font-semibold text-white">
                                <span x-text="active + 1"></span> / <span x-text="photos.length"></span>
                            </span>
                            <button type="button" @click="lightbox = true"
                                    class="inline-flex items-center gap-1 rounded-full bg-white/90 backdrop-blur-sm px-3 py-1 text-xs font-semibold text-ink shadow-sm hover:bg-white transition">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" /></svg>
                                Expand
                            </button>
                        </div>
                    </div>

                    @if (count($gallery) > 1)
                        <div class="mt-3 flex gap-2.5 overflow-x-auto pb-1">
                            @foreach ($gallery as $index => $photoUrl)
                                <button type="button" @click="active = {{ $index }}"
                                        :class="active === {{ $index }} ? 'ring-2 ring-brand-600 opacity-100' : 'opacity-70 hover:opacity-100'"
                                        class="relative h-16 w-24 shrink-0 rounded-xl overflow-hidden border border-stone-200 transition">
                                    <img src="{{ $photoUrl }}" alt="Thumbnail {{ $index + 1 }} of {{ $room->name }}" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    {{-- Fullscreen Lightbox --}}
                    <div x-show="lightbox" x-cloak
                         class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/95 p-4">
                        <button type="button" @click="lightbox = false"
                                class="absolute top-5 right-5 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition"
                                aria-label="Close gallery">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>

                        @if (count($gallery) > 1)
                            <button type="button" @click="prev()"
                                    class="absolute left-4 sm:left-8 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition"
                                    aria-label="Previous photo">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                            </button>
                            <button type="button" @click="next()"
                                    class="absolute right-4 sm:right-8 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition"
                                    aria-label="Next photo">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                            </button>
                        @endif

                        <div class="max-w-5xl max-h-[85vh] flex flex-col items-center">
                            <img :src="photos[active]" alt="{{ $room->name }}" class="max-h-[80vh] max-w-full rounded-xl object-contain">
                            <p class="mt-3 text-xs font-medium text-stone-300">
                                Photo <span x-text="active + 1"></span> of <span x-text="photos.length"></span>
                            </p>
                        </div>
                    </div>
                @else
                    <div class="aspect-[16/10] rounded-2xl bg-gradient-to-br from-brand-50 to-stone-100 border border-stone-200 flex flex-col items-center justify-center text-stone-400">
                        <svg class="h-12 w-12 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                        </svg>
                        <p class="text-sm font-medium">No photos uploaded yet</p>
                    </div>
                @endif
            </div>

            {{-- Specs & Utilities Strip --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="kh-card p-4">
                    <p class="text-xs font-medium text-stone-500">Room size</p>
                    <p class="mt-1 text-base font-bold text-ink">{{ $room->size_sqm ? $room->size_sqm.' m²' : 'Not specified' }}</p>
                </div>
                <div class="kh-card p-4">
                    <p class="text-xs font-medium text-stone-500">Electricity</p>
                    <p class="mt-1 text-base font-bold {{ $room->electricity_included ? 'text-emerald-700' : 'text-ink' }}">
                        {{ $room->electricity_included ? 'Included' : 'Not included' }}
                    </p>
                </div>
                <div class="kh-card p-4">
                    <p class="text-xs font-medium text-stone-500">Water</p>
                    <p class="mt-1 text-base font-bold {{ $room->water_included ? 'text-emerald-700' : 'text-ink' }}">
                        {{ $room->water_included ? 'Included' : 'Not included' }}
                    </p>
                </div>
                <div class="kh-card p-4">
                    <p class="text-xs font-medium text-stone-500">Yearly rate</p>
                    <p class="mt-1 text-base font-bold text-ink">{{ $room->price_yearly ? \App\Support\Money::format($room->price_yearly) : 'Monthly only' }}</p>
                </div>
            </div>

            {{-- About --}}
            <div class="kh-card p-6">
                <h2 class="text-lg font-bold text-ink">About this room</h2>
                <p class="mt-2.5 text-sm text-stone-700 leading-relaxed whitespace-pre-line">{{ $room->description ?: 'No description provided by the owner yet.' }}</p>
            </div>

            {{-- Facilities --}}
            <div class="kh-card p-6">
                <h2 class="text-lg font-bold text-ink">Facilities included</h2>
                @if ($room->facilities->isEmpty())
                    <p class="mt-2 text-sm text-stone-500">No facilities listed for this room.</p>
                @else
                    <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach ($room->facilities as $facility)
                            <div class="flex items-center gap-2.5 rounded-xl bg-stone-50 border border-stone-200/70 px-3 py-2.5 text-sm font-medium text-ink">
                                <svg class="h-4 w-4 shrink-0 text-brand-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                                </svg>
                                <span class="truncate">{{ $facility->name }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Building & House Rules --}}
            <div class="kh-card p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-ink">Building &amp; house rules</h2>
                        <p class="mt-1 text-sm font-semibold text-stone-800">{{ $room->building->name }}</p>
                        <p class="text-sm text-stone-500">{{ $room->building->street }}, {{ $room->building->city }}, {{ $room->building->province }}</p>
                    </div>
                    <a href="{{ route('buildings.show', $room->building) }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">
                        View building &rarr;
                    </a>
                </div>

                @if ($room->building->house_rules)
                    <div class="mt-4 rounded-xl bg-stone-50 border border-stone-200/80 p-4 text-sm text-stone-700 whitespace-pre-line leading-relaxed">
                        {{ $room->building->house_rules }}
                    </div>
                @endif
            </div>

            {{-- Reviews --}}
            <div class="kh-card p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-ink">Tenant reviews</h2>
                        <p class="text-xs text-stone-500 mt-0.5">Verified feedback from tenants who stayed in this room.</p>
                    </div>
                    @if ($reviewCount > 0)
                        <x-rating-stars :rating="$averageRating" :count="$reviewCount" size="md" />
                    @endif
                </div>

                @if ($reviewCount === 0)
                    <p class="mt-4 text-sm text-stone-500">No reviews yet. Reviews from verified tenants will appear here.</p>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($room->reviews->sortByDesc('created_at') as $review)
                            <div class="rounded-xl border border-stone-200/80 bg-stone-50/70 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-800">
                                            {{ strtoupper(substr($review->tenant->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="text-sm font-semibold text-ink">{{ $review->tenant->name }}</p>
                                            <p class="text-xs text-stone-500">{{ $review->created_at->format('d M Y') }}</p>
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

                @can('create', [\App\Models\Review::class, $room])
                    <form method="POST" action="{{ route('tenant.reviews.store', $room) }}"
                          x-data="{ rating: {{ (int) old('rating', 0) }}, hover: 0 }"
                          class="mt-6 rounded-2xl border border-stone-200 bg-canvas p-5 space-y-4">
                        @csrf
                        <h3 class="text-sm font-bold text-ink">Leave a review</h3>

                        @error('review')
                            <p class="text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror

                        <div>
                            <span class="block text-sm font-medium text-stone-700 mb-1.5">Your rating</span>
                            <input type="hidden" name="rating" x-model="rating" required>
                            <div class="flex items-center gap-1">
                                @for ($star = 1; $star <= 5; $star++)
                                    <button type="button"
                                            @click="rating = {{ $star }}"
                                            @mouseenter="hover = {{ $star }}"
                                            @mouseleave="hover = 0"
                                            class="p-0.5 focus:outline-none transition transform hover:scale-110"
                                            aria-label="Rate {{ $star }} star{{ $star > 1 ? 's' : '' }}">
                                        <svg class="h-7 w-7 transition"
                                             :class="(hover || rating) >= {{ $star }} ? 'text-amber-500' : 'text-stone-300'"
                                             viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                @endfor
                                <span class="ml-2 text-xs font-medium text-stone-600" x-text="rating > 0 ? rating + ' / 5' : 'Select stars'"></span>
                            </div>
                            @error('rating') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="comment" class="block text-sm font-medium text-stone-700 mb-1.5">Comment (optional)</label>
                            <textarea id="comment" name="comment" rows="3" placeholder="Share what you liked about the room, noise level, or owner responsiveness..."
                                      class="kh-input">{{ old('comment') }}</textarea>
                            @error('comment') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="kh-btn-primary">
                            Submit review
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        {{-- Sticky Booking Sidebar --}}
        <aside class="lg:sticky lg:top-24 space-y-4">
            <div class="kh-card p-6">
                <div class="flex items-baseline justify-between gap-2">
                    <div>
                        <span class="text-2xl font-extrabold text-ink">{{ \App\Support\Money::format($room->price_monthly) }}</span>
                        <span class="text-sm text-stone-500">/ month</span>
                    </div>
                    @if ($yearlySavings > 0)
                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                            Save {{ $yearlySavings }}% yearly
                        </span>
                    @endif
                </div>

                @if ($room->price_yearly)
                    <p class="mt-1 text-xs text-stone-500">
                        Yearly rate: <span class="font-semibold text-stone-700">{{ \App\Support\Money::format($room->price_yearly) }}</span> / year
                    </p>
                @endif

                @if (count($bookedRanges) > 0)
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                        <p class="text-xs font-bold text-amber-900">Currently occupied dates</p>
                        <ul class="mt-1.5 space-y-1 text-xs text-amber-800">
                            @foreach ($bookedRanges as $range)
                                <li class="flex items-center justify-between gap-2">
                                    <span>{{ $range['start'] }} &rarr; {{ $range['end'] }}</span>
                                    <span class="font-semibold">{{ $range['status'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-5">
                    @auth
                        @if (auth()->user()->isTenant())
                            <form method="POST" action="{{ route('tenant.bookings.store', $room) }}" class="space-y-4"
                                  x-data="{
                                      period: @js(old('period_type', 'monthly')),
                                      duration: {{ (int) old('duration', 1) }},
                                      maxDuration: {{ (int) config('kosthunt.booking.max_duration') }},
                                      startDate: @js(old('start_date', now()->toDateString())),
                                      priceMonthly: {{ (int) $room->price_monthly }},
                                      priceYearly: {{ $room->price_yearly !== null ? (int) $room->price_yearly : 'null' }},
                                      get price() { return this.period === 'yearly' ? (this.priceYearly ?? 0) : this.priceMonthly; },
                                      get safeDuration() { return Math.max(1, Math.min(this.maxDuration, parseInt(this.duration) || 1)); },
                                      get total() { return this.price * this.safeDuration; },
                                      get endDateFormatted() {
                                          if (!this.startDate) return '—';
                                          const parts = this.startDate.split('-').map(Number);
                                          if (parts.length !== 3) return '—';
                                          const dt = new Date(parts[0], parts[1] - 1, parts[2]);
                                          if (this.period === 'yearly') {
                                              dt.setFullYear(dt.getFullYear() + this.safeDuration);
                                          } else {
                                              dt.setMonth(dt.getMonth() + this.safeDuration);
                                          }
                                          dt.setDate(dt.getDate() - 1);
                                          return dt.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                                      },
                                      format(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); }
                                  }">
                                @csrf

                                @error('booking')
                                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @if ($room->price_yearly)
                                    <div>
                                        <span class="block text-sm font-medium text-stone-700 mb-1.5">Billing cycle</span>
                                        <div class="grid grid-cols-2 gap-1.5 rounded-xl bg-stone-100 p-1">
                                            <label class="cursor-pointer text-center">
                                                <input type="radio" name="period_type" value="monthly" x-model="period" class="sr-only">
                                                <span :class="period === 'monthly' ? 'bg-white text-ink shadow-sm' : 'text-stone-600 hover:text-ink'"
                                                      class="block rounded-lg py-2 text-xs font-semibold transition">Monthly</span>
                                            </label>
                                            <label class="cursor-pointer text-center">
                                                <input type="radio" name="period_type" value="yearly" x-model="period" class="sr-only">
                                                <span :class="period === 'yearly' ? 'bg-white text-ink shadow-sm' : 'text-stone-600 hover:text-ink'"
                                                      class="block rounded-lg py-2 text-xs font-semibold transition">Yearly</span>
                                            </label>
                                        </div>
                                        @error('period_type') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                                    </div>
                                @else
                                    <input type="hidden" name="period_type" value="monthly">
                                @endif

                                <div>
                                    <label for="start_date" class="block text-sm font-medium text-stone-700 mb-1.5">Move-in date</label>
                                    <input id="start_date" name="start_date" type="date"
                                           x-model="startDate"
                                           min="{{ now()->toDateString() }}"
                                           max="{{ now()->addDays((int) config('kosthunt.booking.advance_days'))->toDateString() }}"
                                           required
                                           class="kh-input">
                                    @error('start_date') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="duration" class="block text-sm font-medium text-stone-700 mb-1.5">
                                        Duration (<span x-text="period === 'yearly' ? 'years' : 'months'"></span>)
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="duration = Math.max(1, safeDuration - 1)"
                                                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-stone-300 bg-white text-ink hover:bg-stone-50 font-semibold"
                                                aria-label="Decrease duration">&minus;</button>
                                        <input id="duration" name="duration" type="number" min="1"
                                               max="{{ (int) config('kosthunt.booking.max_duration') }}"
                                               x-model.number="duration" required
                                               class="kh-input text-center font-semibold">
                                        <button type="button" @click="duration = Math.min(maxDuration, safeDuration + 1)"
                                                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-stone-300 bg-white text-ink hover:bg-stone-50 font-semibold"
                                                aria-label="Increase duration">+</button>
                                    </div>
                                    @error('duration') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                                </div>

                                <div class="rounded-xl bg-stone-50 border border-stone-200/80 p-4 space-y-2 text-sm">
                                    <div class="flex items-center justify-between text-xs text-stone-600">
                                        <span>Estimated check-out</span>
                                        <span class="font-semibold text-ink" x-text="endDateFormatted"></span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs text-stone-600">
                                        <span><span x-text="format(price)"></span> &times; <span x-text="safeDuration"></span> <span x-text="period === 'yearly' ? (safeDuration > 1 ? 'years' : 'year') : (safeDuration > 1 ? 'months' : 'month')"></span></span>
                                        <span class="font-medium text-ink" x-text="format(total)"></span>
                                    </div>
                                    <div class="border-t border-stone-200 pt-2 flex items-center justify-between font-bold text-ink">
                                        <span>Total rent</span>
                                        <span class="text-base" x-text="format(total)">Rp 0</span>
                                    </div>
                                </div>

                                <button type="submit" class="kh-btn-primary w-full py-3">
                                    Confirm booking
                                </button>
                            </form>
                        @else
                            <div class="rounded-xl bg-stone-50 border border-stone-200 p-4 text-center text-sm text-stone-600">
                                Logged in as an owner. Switch to a tenant account to book rooms.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="kh-btn-primary w-full py-3">
                            Log in to book
                        </a>
                        <p class="mt-2.5 text-center text-xs text-stone-500">
                            New here? <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:underline">Create a tenant account</a> to book, save favorites, or message the owner.
                        </p>
                    @endauth
                </div>

                @auth
                    @if (auth()->user()->isTenant())
                        <div class="mt-3 pt-3 border-t border-stone-100">
                            <form method="POST" action="{{ route('tenant.chat.start', $room) }}">
                                @csrf
                                <button type="submit" class="kh-btn-secondary w-full">
                                    <svg class="h-4 w-4 text-brand-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                                    </svg>
                                    Chat with owner
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth

                <ul class="mt-5 pt-4 border-t border-stone-100 space-y-2 text-xs text-stone-600">
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-600 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                        Instant reservation with overlap protection
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-600 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                        Transparent invoices — pay owner directly
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-600 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                        Zero hidden platform admin fees
                    </li>
                </ul>
            </div>
        </aside>
    </section>
</x-public-layout>
