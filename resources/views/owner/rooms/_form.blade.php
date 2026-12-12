{{-- Expects: $room (nullable), $building, $action, $method, $submitLabel, $cancelUrl, $facilities --}}
@php
    $selectedFacilities = old('facilities', $room ? $room->facilities->pluck('id')->all() : []);
    $selectedFacilities = array_map('intval', (array) $selectedFacilities);
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
            Please fix the highlighted fields below.
        </div>
    @endif

    <div class="space-y-4">
        <h3 class="text-sm font-bold text-ink border-b border-stone-100 pb-2">Basic details</h3>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-stone-700 mb-1.5">Room name / number</label>
                <input id="name" name="name" type="text" value="{{ old('name', $room?->name) }}" placeholder="e.g. Room 101" class="kh-input" required>
                @error('name') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="size_sqm" class="block text-sm font-medium text-stone-700 mb-1.5">Size (m&sup2;)</label>
                <input id="size_sqm" name="size_sqm" type="number" min="1" value="{{ old('size_sqm', $room?->size_sqm) }}" placeholder="e.g. 16" class="kh-input">
                @error('size_sqm') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-stone-700 mb-1.5">Description</label>
            <textarea id="description" name="description" rows="3" placeholder="Bed type, window orientation, floor level..." class="kh-input">{{ old('description', $room?->description) }}</textarea>
            @error('description') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="space-y-4">
        <h3 class="text-sm font-bold text-ink border-b border-stone-100 pb-2">Pricing &amp; utilities</h3>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label for="price_monthly" class="block text-sm font-medium text-stone-700 mb-1.5">Monthly price (Rp)</label>
                <input id="price_monthly" name="price_monthly" type="number" min="0" value="{{ old('price_monthly', $room?->price_monthly) }}" class="kh-input" required>
                @error('price_monthly') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="price_yearly" class="block text-sm font-medium text-stone-700 mb-1.5">Yearly price (Rp, optional)</label>
                <input id="price_yearly" name="price_yearly" type="number" min="0" value="{{ old('price_yearly', $room?->price_yearly) }}" class="kh-input">
                @error('price_yearly') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-wrap gap-3 pt-1">
            <label class="inline-flex items-center gap-2.5 rounded-xl border border-stone-200 bg-canvas px-3.5 py-2 text-sm font-medium text-ink cursor-pointer has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60">
                <input type="hidden" name="electricity_included" value="0">
                <input type="checkbox" name="electricity_included" value="1" class="rounded border-stone-300 text-brand-700 focus:ring-brand-600"
                       @checked(old('electricity_included', $room?->electricity_included ?? false))>
                Electricity included
            </label>
            <label class="inline-flex items-center gap-2.5 rounded-xl border border-stone-200 bg-canvas px-3.5 py-2 text-sm font-medium text-ink cursor-pointer has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60">
                <input type="hidden" name="water_included" value="0">
                <input type="checkbox" name="water_included" value="1" class="rounded border-stone-300 text-brand-700 focus:ring-brand-600"
                       @checked(old('water_included', $room?->water_included ?? false))>
                Water included
            </label>
            <label class="inline-flex items-center gap-2.5 rounded-xl border border-stone-200 bg-canvas px-3.5 py-2 text-sm font-medium text-ink cursor-pointer has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="rounded border-stone-300 text-brand-700 focus:ring-brand-600"
                       @checked(old('is_active', $room?->is_active ?? true))>
                Visible (active)
            </label>
        </div>
    </div>

    <div>
        <h3 class="text-sm font-bold text-ink border-b border-stone-100 pb-2 mb-3">Facilities</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-2.5">
            @foreach ($facilities as $facility)
                <label class="inline-flex items-center gap-2.5 rounded-xl border border-stone-200 px-3 py-2 text-sm text-stone-700 cursor-pointer hover:bg-stone-50 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60 transition">
                    <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" class="rounded border-stone-300 text-brand-700 focus:ring-brand-600"
                           @checked(in_array($facility->id, $selectedFacilities, true))>
                    <span class="truncate">{{ $facility->name }}</span>
                </label>
            @endforeach
        </div>
        @error('facilities') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        @error('facilities.*') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
    </div>

    @if ($method === 'POST')
        <div>
            <label for="photos" class="block text-sm font-medium text-stone-700 mb-1.5">Photos</label>
            <input id="photos" name="photos[]" type="file" multiple accept="image/*"
                   class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
            @error('photos') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            @error('photos.*') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
    @endif

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="kh-btn-primary">
            {{ $submitLabel }}
        </button>
        <a href="{{ $cancelUrl }}" class="kh-btn-secondary">Cancel</a>
    </div>
</form>
