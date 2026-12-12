<x-public-layout title="Browse rooms">
    @php
        $selectedFacilities = array_map('intval', (array) ($filters['facilities'] ?? []));
        $sort = $filters['sort'] ?? 'newest';

        $activeFilterCount = 0;
        if (! empty($filters['province'])) {
            $activeFilterCount++;
        }
        if (! empty($filters['min_price'])) {
            $activeFilterCount++;
        }
        if (! empty($filters['max_price'])) {
            $activeFilterCount++;
        }
        if (! empty($filters['start_date'])) {
            $activeFilterCount++;
        }
        $activeFilterCount += count($selectedFacilities);

        $hasAnyFilter = $activeFilterCount > 0 || ! empty($filters['city']);
    @endphp

    <div x-data="{ filtersOpen: false }">
        {{-- Sticky Horizontal Filter Strip --}}
        <section class="sticky top-16 z-30 bg-white/95 backdrop-blur-md border-b border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 space-y-3">
                <form action="{{ route('rooms.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                    {{-- Preserve advanced drawer params when using quick top bar --}}
                    @if (! empty($filters['province']))
                        <input type="hidden" name="province" value="{{ $filters['province'] }}">
                    @endif
                    @if (! empty($filters['min_price']))
                        <input type="hidden" name="min_price" value="{{ $filters['min_price'] }}">
                    @endif
                    @if (! empty($filters['start_date']))
                        <input type="hidden" name="start_date" value="{{ $filters['start_date'] }}">
                    @endif
                    @foreach ($selectedFacilities as $facilityId)
                        <input type="hidden" name="facilities[]" value="{{ $facilityId }}">
                    @endforeach

                    <div class="relative flex-1 min-w-[180px] sm:max-w-xs">
                        <label for="quick-city" class="sr-only">City</label>
                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <input id="quick-city" name="city" type="text" list="filter-cities-list"
                               value="{{ $filters['city'] ?? '' }}" placeholder="Search city..."
                               class="w-full rounded-xl border border-stone-300 bg-white pl-9 pr-3 py-2 text-sm text-ink placeholder:text-stone-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none">
                        <datalist id="filter-cities-list">
                            @foreach ($cities as $cityOption)
                                <option value="{{ $cityOption }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="w-40 hidden sm:block">
                        <label for="quick-max-price" class="sr-only">Max budget</label>
                        <select id="quick-max-price" name="max_price" @change="$el.form.submit()"
                                class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none">
                            <option value="">Any budget</option>
                            <option value="1500000" @selected(($filters['max_price'] ?? '') == '1500000')>Max Rp 1.5M</option>
                            <option value="2500000" @selected(($filters['max_price'] ?? '') == '2500000')>Max Rp 2.5M</option>
                            <option value="3500000" @selected(($filters['max_price'] ?? '') == '3500000')>Max Rp 3.5M</option>
                            <option value="5000000" @selected(($filters['max_price'] ?? '') == '5000000')>Max Rp 5.0M</option>
                        </select>
                    </div>

                    <div class="w-40 hidden md:block">
                        <label for="quick-sort" class="sr-only">Sort by</label>
                        <select id="quick-sort" name="sort" @change="$el.form.submit()"
                                class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm text-ink focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-none">
                            <option value="newest" @selected($sort === 'newest')>Sort: Newest</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to high</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Price: High to low</option>
                        </select>
                    </div>

                    <button type="submit" class="kh-btn-primary py-2">
                        Search
                    </button>

                    <button type="button" @click="filtersOpen = true"
                            class="kh-btn-secondary py-2 relative">
                        <svg class="h-4 w-4 text-stone-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                        </svg>
                        <span>Filters</span>
                        @if ($activeFilterCount > 0)
                            <span class="inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-brand-700 px-1.5 text-[11px] font-bold text-white">
                                {{ $activeFilterCount }}
                            </span>
                        @endif
                    </button>
                </form>

                {{-- Quick Facility Toggle Pills --}}
                @if ($facilities->isNotEmpty())
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        @foreach ($facilities as $facility)
                            @php
                                $isSelected = in_array($facility->id, $selectedFacilities, true);
                                $nextFacilities = $isSelected
                                    ? array_values(array_diff($selectedFacilities, [$facility->id]))
                                    : [...$selectedFacilities, $facility->id];
                                $toggleParams = array_merge($filters, ['facilities' => $nextFacilities]);
                                if ($nextFacilities === []) {
                                    unset($toggleParams['facilities']);
                                }
                            @endphp
                            <a href="{{ route('rooms.index', $toggleParams) }}"
                               class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium transition {{ $isSelected ? 'bg-brand-700 text-white shadow-sm' : 'bg-stone-100 text-stone-700 hover:bg-stone-200/80' }}">
                                @if ($isSelected)
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                                @endif
                                {{ $facility->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Results Header & Active Filter Chips --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-ink">
                        {{ $rooms->total() }} {{ \Illuminate\Support\Str::plural('room', $rooms->total()) }} available
                    </h1>
                    <p class="text-xs text-stone-500 mt-0.5">All prices shown are monthly base rent.</p>
                </div>

                @if ($hasAnyFilter)
                    <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800">
                        Clear all filters
                    </a>
                @endif
            </div>

            @if ($hasAnyFilter)
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    @foreach (['city' => 'City', 'province' => 'Province', 'start_date' => 'Move-in'] as $key => $label)
                        @if (! empty($filters[$key]))
                            @php $without = collect($filters)->except($key)->all(); @endphp
                            <a href="{{ route('rooms.index', $without) }}"
                               class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-800 ring-1 ring-inset ring-brand-600/20 hover:bg-brand-100 transition">
                                <span>{{ $label }}: {{ $filters[$key] }}</span>
                                <span aria-hidden="true">&times;</span>
                            </a>
                        @endif
                    @endforeach

                    @if (! empty($filters['min_price']))
                        <a href="{{ route('rooms.index', collect($filters)->except('min_price')->all()) }}"
                           class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-800 ring-1 ring-inset ring-brand-600/20 hover:bg-brand-100 transition">
                            <span>Min: {{ \App\Support\Money::format((int) $filters['min_price']) }}</span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif

                    @if (! empty($filters['max_price']))
                        <a href="{{ route('rooms.index', collect($filters)->except('max_price')->all()) }}"
                           class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-800 ring-1 ring-inset ring-brand-600/20 hover:bg-brand-100 transition">
                            <span>Max: {{ \App\Support\Money::format((int) $filters['max_price']) }}</span>
                            <span aria-hidden="true">&times;</span>
                        </a>
                    @endif
                </div>
            @endif
        </section>

        {{-- Room Cards Grid --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            @if ($rooms->isEmpty())
                <div class="kh-card p-12 text-center max-w-lg mx-auto my-8">
                    <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-stone-100 text-stone-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <h2 class="mt-4 text-lg font-bold text-ink">No rooms match your filters</h2>
                    <p class="text-sm text-stone-600 mt-1">Try widening your budget, clearing the move-in date, or removing a facility filter.</p>
                    <div class="mt-5 flex justify-center gap-3">
                        <a href="{{ route('rooms.index') }}" class="kh-btn-primary">See all rooms</a>
                        <button type="button" @click="filtersOpen = true" class="kh-btn-secondary">Adjust filters</button>
                    </div>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($rooms as $room)
                        <x-room-card :room="$room" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $rooms->links() }}
                </div>
            @endif
        </section>

        {{-- Slide-over Filters Drawer --}}
        <div x-show="filtersOpen"
             x-cloak
             @keydown.escape.window="filtersOpen = false"
             class="fixed inset-0 z-50 overflow-hidden">
            <div x-show="filtersOpen"
                 x-transition.opacity
                 @click="filtersOpen = false"
                 class="fixed inset-0 bg-stone-900/50 backdrop-blur-sm"></div>

            <div class="fixed inset-y-0 right-0 flex max-w-full pl-8">
                <div x-show="filtersOpen"
                     x-transition:enter="transform transition ease-out duration-250"
                     x-transition:enter-start="translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transform transition ease-in duration-200"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="translate-x-full"
                     class="w-screen max-w-md bg-white shadow-float flex flex-col">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-stone-200">
                        <h2 class="text-lg font-bold text-ink">All filters</h2>
                        <button type="button" @click="filtersOpen = false"
                                class="rounded-xl p-1.5 text-stone-500 hover:bg-stone-100 hover:text-ink"
                                aria-label="Close filters">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </button>
                    </div>

                    <form action="{{ route('rooms.index') }}" method="GET"
                          x-data="{ minPrice: '{{ $filters['min_price'] ?? '' }}', maxPrice: '{{ $filters['max_price'] ?? '' }}' }"
                          class="flex-1 flex flex-col overflow-hidden">
                        <div class="flex-1 overflow-y-auto px-6 py-5 space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="province" class="block text-sm font-medium text-stone-700 mb-1.5">Province</label>
                                    <input id="province" name="province" type="text" list="filter-provinces-list"
                                           value="{{ $filters['province'] ?? '' }}" placeholder="e.g. Jawa Barat"
                                           class="kh-input">
                                    <datalist id="filter-provinces-list">
                                        @foreach ($provinces as $provinceOption)
                                            <option value="{{ $provinceOption }}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div>
                                    <label for="city" class="block text-sm font-medium text-stone-700 mb-1.5">City</label>
                                    <input id="city" name="city" type="text" list="filter-cities-list"
                                           value="{{ $filters['city'] ?? '' }}" placeholder="e.g. Bandung"
                                           class="kh-input">
                                </div>
                            </div>

                            <div>
                                <span class="block text-sm font-medium text-stone-700 mb-2">Monthly budget (Rp)</span>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label for="min_price" class="block text-xs text-stone-500 mb-1">Minimum</label>
                                        <input id="min_price" name="min_price" type="number" min="0" x-model="minPrice" placeholder="0" class="kh-input">
                                    </div>
                                    <div>
                                        <label for="max_price" class="block text-xs text-stone-500 mb-1">Maximum</label>
                                        <input id="max_price" name="max_price" type="number" min="0" x-model="maxPrice" placeholder="Any" class="kh-input">
                                    </div>
                                </div>
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    <button type="button" @click="minPrice = ''; maxPrice = '1500000'"
                                            class="rounded-lg border border-stone-200 bg-stone-50 px-2.5 py-1 text-xs font-medium text-stone-700 hover:border-brand-600 hover:text-brand-700">
                                        &le; Rp 1.5M
                                    </button>
                                    <button type="button" @click="minPrice = ''; maxPrice = '2500000'"
                                            class="rounded-lg border border-stone-200 bg-stone-50 px-2.5 py-1 text-xs font-medium text-stone-700 hover:border-brand-600 hover:text-brand-700">
                                        &le; Rp 2.5M
                                    </button>
                                    <button type="button" @click="minPrice = ''; maxPrice = '3500000'"
                                            class="rounded-lg border border-stone-200 bg-stone-50 px-2.5 py-1 text-xs font-medium text-stone-700 hover:border-brand-600 hover:text-brand-700">
                                        &le; Rp 3.5M
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="start_date" class="block text-sm font-medium text-stone-700 mb-1.5">Available from</label>
                                <input id="start_date" name="start_date" type="date" min="{{ now()->toDateString() }}"
                                       value="{{ $filters['start_date'] ?? '' }}" class="kh-input">
                            </div>

                            <div>
                                <span class="block text-sm font-medium text-stone-700 mb-2">Facilities</span>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($facilities as $facility)
                                        <label class="flex items-center gap-2.5 rounded-xl border border-stone-200 px-3 py-2 text-sm text-stone-700 cursor-pointer hover:bg-stone-50 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60 transition">
                                            <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                                   class="rounded border-stone-300 text-brand-700 focus:ring-brand-600"
                                                   @checked(in_array($facility->id, $selectedFacilities, true))>
                                            <span class="truncate">{{ $facility->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <label for="sort" class="block text-sm font-medium text-stone-700 mb-1.5">Sort by</label>
                                <select id="sort" name="sort" class="kh-input">
                                    <option value="newest" @selected($sort === 'newest')>Newest first</option>
                                    <option value="price_asc" @selected($sort === 'price_asc')>Price: low to high</option>
                                    <option value="price_desc" @selected($sort === 'price_desc')>Price: high to low</option>
                                </select>
                            </div>
                        </div>

                        <div class="border-t border-stone-200 px-6 py-4 flex items-center justify-between gap-3 bg-stone-50">
                            <a href="{{ route('rooms.index') }}" class="text-sm font-semibold text-stone-600 hover:text-ink">
                                Reset all
                            </a>
                            <button type="submit" class="kh-btn-primary">
                                Show rooms
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
