@props(['room'])

@php
    $cover = $room->coverPhoto();
    $reviewCount = $room->reviews_count ?? 0;
    $averageRating = $room->reviews_avg_rating;
@endphp

<a href="{{ route('rooms.show', $room) }}"
   class="group flex flex-col bg-white border border-stone-200/90 rounded-2xl shadow-card overflow-hidden hover:shadow-card-hover hover:-translate-y-0.5 transition duration-200">
    <div class="relative aspect-[4/3] bg-stone-100 overflow-hidden">
        @if ($cover)
            <img src="{{ $cover->url() }}" alt="{{ $room->name }}"
                 class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <div class="h-full w-full bg-gradient-to-br from-brand-50 to-stone-100 flex flex-col items-center justify-center text-stone-400">
                <svg class="h-10 w-10 mb-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                </svg>
                <span class="text-xs font-medium">No photo yet</span>
            </div>
        @endif

        <span class="absolute top-3 left-3 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold backdrop-blur-sm shadow-sm {{ $room->status()->badgeClasses() }}">
            {{ $room->status()->label() }}
        </span>

        @if ($reviewCount > 0)
            <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-white/95 backdrop-blur-sm px-2.5 py-0.5 text-xs font-semibold text-ink shadow-sm">
                <svg class="h-3.5 w-3.5 text-amber-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                </svg>
                {{ number_format((float) $averageRating, 1) }}
                <span class="text-stone-400 font-normal">({{ $reviewCount }})</span>
            </span>
        @endif
    </div>

    <div class="p-4 flex flex-col flex-1">
        <div class="flex items-start justify-between gap-2">
            <h3 class="text-base font-bold text-ink group-hover:text-brand-700 transition line-clamp-1">{{ $room->name }}</h3>
        </div>
        <p class="mt-0.5 text-xs text-stone-500 flex items-center gap-1 line-clamp-1">
            <svg class="h-3.5 w-3.5 shrink-0 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="m9.69 18.933.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 0 0 .281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 1 0 3 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 0 0 2.273 1.765 11.842 11.842 0 0 0 .976.544l.062.029.018.008.006.003ZM10 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" clip-rule="evenodd" />
            </svg>
            <span class="truncate">{{ $room->building->name }} &middot; {{ $room->building->city }}</span>
        </p>

        <div class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-600">
            @if ($room->size_sqm)
                <span class="inline-flex items-center gap-1">
                    <span class="font-medium">{{ $room->size_sqm }} m&sup2;</span>
                </span>
            @endif
            <span class="inline-flex items-center gap-1 {{ $room->electricity_included ? 'text-brand-700 font-medium' : 'text-stone-500' }}">
                {{ $room->electricity_included ? 'Electricity incl.' : 'Excl. electricity' }}
            </span>
            <span class="inline-flex items-center gap-1 {{ $room->water_included ? 'text-brand-700 font-medium' : 'text-stone-500' }}">
                {{ $room->water_included ? 'Water incl.' : 'Excl. water' }}
            </span>
        </div>

        @if ($room->facilities->isNotEmpty())
            <div class="mt-3 flex flex-wrap gap-1.5">
                @foreach ($room->facilities->take(3) as $facility)
                    <span class="rounded-lg bg-stone-100 px-2 py-0.5 text-[11px] font-medium text-stone-700">{{ $facility->name }}</span>
                @endforeach
                @if ($room->facilities->count() > 3)
                    <span class="rounded-lg bg-stone-100 px-2 py-0.5 text-[11px] font-medium text-stone-500">+{{ $room->facilities->count() - 3 }}</span>
                @endif
            </div>
        @endif

        <div class="mt-auto pt-4 border-t border-stone-100 flex items-baseline justify-between gap-2">
            <div>
                <span class="text-base font-bold text-ink">{{ \App\Support\Money::format($room->price_monthly) }}</span>
                <span class="text-xs text-stone-500">/ month</span>
            </div>
            <span class="text-xs font-semibold text-brand-700 group-hover:translate-x-0.5 transition">Details &rarr;</span>
        </div>
    </div>
</a>
