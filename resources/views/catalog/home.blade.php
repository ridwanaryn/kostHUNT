<x-public-layout title="Find a kost that feels like home">
    {{-- Hero & Search Pill --}}
    <section class="relative overflow-hidden border-b border-stone-200/80 bg-gradient-to-b from-brand-50/70 via-canvas to-canvas">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-14 lg:pt-20 lg:pb-20">
            <div class="max-w-3xl mx-auto text-center">
                <span class="inline-flex items-center gap-2 rounded-full bg-white border border-stone-200 px-3.5 py-1 text-xs font-semibold text-stone-700 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    {{ $availableRooms }} active {{ \Illuminate\Support\Str::plural('room', $availableRooms) }} ready to book
                </span>

                <h1 class="mt-5 text-4xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight text-ink leading-[1.1]">
                    Find a kost that feels like <span class="text-brand-700">home.</span>
                </h1>

                <p class="mt-4 text-base sm:text-lg text-stone-600 max-w-2xl mx-auto leading-relaxed">
                    Browse verified boarding houses with transparent monthly and yearly rates, real utility details, instant booking, and direct owner chat.
                </p>
            </div>

            {{-- Airbnb-style Search Pill --}}
            <form action="{{ route('rooms.index') }}" method="GET"
                  class="mt-8 max-w-4xl mx-auto bg-white border border-stone-200 rounded-2xl sm:rounded-full p-2 sm:p-2.5 shadow-float">
                <div class="grid grid-cols-1 sm:grid-cols-[1.3fr_1fr_1fr_auto] gap-2 sm:gap-0 sm:divide-x sm:divide-stone-200 items-center">
                    <div class="px-3.5 py-2 sm:py-1.5">
                        <label for="home-city" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500">Location</label>
                        <input id="home-city" name="city" type="text" list="home-cities-list" placeholder="Bandung, Jakarta, Depok..."
                               class="w-full border-0 bg-transparent p-0 text-sm font-medium text-ink placeholder:text-stone-400 focus:ring-0">
                        <datalist id="home-cities-list">
                            @foreach ($citiesList as $cityName)
                                <option value="{{ $cityName }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="px-3.5 py-2 sm:py-1.5">
                        <label for="home-budget" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500">Monthly budget</label>
                        <select id="home-budget" name="max_price"
                                class="w-full border-0 bg-transparent p-0 text-sm font-medium text-ink focus:ring-0">
                            <option value="">Any budget</option>
                            <option value="1500000">Up to Rp 1.500.000</option>
                            <option value="2500000">Up to Rp 2.500.000</option>
                            <option value="3500000">Up to Rp 3.500.000</option>
                            <option value="5000000">Up to Rp 5.000.000</option>
                        </select>
                    </div>

                    <div class="px-3.5 py-2 sm:py-1.5">
                        <label for="home-start-date" class="block text-[11px] font-bold uppercase tracking-wider text-stone-500">Move-in date</label>
                        <input id="home-start-date" name="start_date" type="date" min="{{ now()->toDateString() }}"
                               class="w-full border-0 bg-transparent p-0 text-sm font-medium text-ink focus:ring-0">
                    </div>

                    <div class="sm:pl-2">
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl sm:rounded-full bg-brand-700 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-brand-800 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            Search
                        </button>
                    </div>
                </div>
            </form>

            {{-- Quick Facility Chips --}}
            @if ($facilities->isNotEmpty())
                <div class="mt-5 flex flex-wrap items-center justify-center gap-2 max-w-3xl mx-auto">
                    <span class="text-xs font-medium text-stone-500 mr-1">Popular filters:</span>
                    @foreach ($facilities as $facility)
                        <a href="{{ route('rooms.index', ['facilities' => [$facility->id]]) }}"
                           class="inline-flex items-center gap-1.5 rounded-full border border-stone-200 bg-white px-3 py-1 text-xs font-medium text-stone-700 shadow-sm hover:border-brand-600 hover:text-brand-700 transition">
                            {{ $facility->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Latest Rooms Grid --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-ink">Latest available rooms</h2>
                <p class="mt-1 text-sm text-stone-600">Freshly listed rooms with transparent utilities and real tenant ratings.</p>
            </div>
            <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-800 transition">
                Explore all rooms &rarr;
            </a>
        </div>

        @if ($rooms->isEmpty())
            <div class="mt-8 kh-card p-12 text-center">
                <p class="text-lg font-bold text-ink">No rooms listed yet</p>
                <p class="text-sm text-stone-600 mt-1">Owners haven't published any rooms yet. Check back soon.</p>
            </div>
        @else
            <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($rooms as $room)
                    <x-room-card :room="$room" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Browse by City --}}
    @if ($cities->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-ink">Browse by city</h2>
                    <p class="mt-1 text-sm text-stone-600">Jump straight into active kost neighborhoods.</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach ($cities as $city)
                    <a href="{{ route('rooms.index', ['city' => $city->city]) }}"
                       class="group kh-card p-4 hover:shadow-card-hover hover:-translate-y-0.5 transition">
                        <div class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-700 group-hover:bg-brand-700 group-hover:text-white transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                        </div>
                        <p class="mt-3 font-bold text-sm text-ink group-hover:text-brand-700 transition truncate">{{ $city->city }}</p>
                        <p class="text-xs text-stone-500 mt-0.5">{{ $city->buildings_count }} {{ \Illuminate\Support\Str::plural('building', $city->buildings_count) }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- How kostHUNT Works --}}
    <section id="how-it-works" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
        <div class="max-w-2xl">
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-ink">How kostHUNT works</h2>
            <p class="mt-2 text-sm text-stone-600">Everything you need from finding a room to managing your stay — without messy spreadsheets or middlemen.</p>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            <div class="kh-card p-6">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700 font-bold text-sm">01</div>
                <h3 class="mt-4 text-lg font-bold text-ink">Compare with full clarity</h3>
                <p class="mt-2 text-sm text-stone-600 leading-relaxed">Filter by city, budget, move-in date, and facilities. See room size, electricity/water inclusion, house rules, and verified tenant reviews upfront.</p>
            </div>
            <div class="kh-card p-6">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700 font-bold text-sm">02</div>
                <h3 class="mt-4 text-lg font-bold text-ink">Book &amp; chat directly</h3>
                <p class="mt-2 text-sm text-stone-600 leading-relaxed">Reserve monthly or yearly stays with automatic date-overlap protection, or message the property owner directly before committing.</p>
            </div>
            <div class="kh-card p-6">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700 font-bold text-sm">03</div>
                <h3 class="mt-4 text-lg font-bold text-ink">Manage your whole stay</h3>
                <p class="mt-2 text-sm text-stone-600 leading-relaxed">Track rent invoices, renew your lease, submit maintenance requests, or request early move-out from one clean portal.</p>
            </div>
        </div>
    </section>

    {{-- Owner CTA Banner --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="rounded-3xl bg-brand-900 p-8 sm:p-12 text-white shadow-card flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-xl">
                <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-brand-100 ring-1 ring-inset ring-white/15">
                    For boarding house owners
                </span>
                <h2 class="mt-4 text-2xl sm:text-3xl font-bold tracking-tight">Own a kost? Manage every room in one workspace.</h2>
                <p class="mt-2 text-sm text-brand-100/85 leading-relaxed">
                    List buildings and rooms, track monthly occupancy and income, record invoice payments, and handle maintenance tickets effortlessly.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                @auth
                    <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('dashboard') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-900 shadow-sm hover:bg-brand-50 transition">
                        Go to dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-900 shadow-sm hover:bg-brand-50 transition">
                        List your kost
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-white/25 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
                        Owner sign in
                    </a>
                @endauth
            </div>
        </div>
    </section>
</x-public-layout>
