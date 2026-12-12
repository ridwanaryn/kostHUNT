{{-- Expects: $building (nullable), $action, $method, $submitLabel, $cancelUrl --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
            Please fix the highlighted fields below.
        </div>
    @endif

    <div>
        <label for="name" class="block text-sm font-medium text-stone-700 mb-1.5">Building name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $building?->name) }}"
               placeholder="e.g. Kost Harmoni Dago" class="kh-input" required>
        @error('name') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-stone-700 mb-1.5">Description</label>
        <textarea id="description" name="description" rows="3"
                  placeholder="Describe the neighborhood, nearby campuses or transit, and shared amenities..."
                  class="kh-input">{{ old('description', $building?->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div>
            <label for="street" class="block text-sm font-medium text-stone-700 mb-1.5">Street address</label>
            <input id="street" name="street" type="text" value="{{ old('street', $building?->street) }}"
                   class="kh-input" required>
            @error('street') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="city" class="block text-sm font-medium text-stone-700 mb-1.5">City</label>
            <input id="city" name="city" type="text" value="{{ old('city', $building?->city) }}"
                   class="kh-input" required>
            @error('city') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="province" class="block text-sm font-medium text-stone-700 mb-1.5">Province</label>
            <input id="province" name="province" type="text" value="{{ old('province', $building?->province) }}"
                   class="kh-input" required>
            @error('province') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="house_rules" class="block text-sm font-medium text-stone-700 mb-1.5">House rules</label>
        <textarea id="house_rules" name="house_rules" rows="3"
                  placeholder="Guest hours, quiet hours, smoking/pet policy..."
                  class="kh-input">{{ old('house_rules', $building?->house_rules) }}</textarea>
        @error('house_rules') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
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
