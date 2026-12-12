<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">New maintenance request</h2>
                <p class="text-sm text-stone-500 mt-0.5">Describe what needs attention so your owner can follow up.</p>
            </div>
            <a href="{{ route('tenant.maintenance-requests.index') }}" class="kh-btn-secondary py-2 text-xs">&larr; Back</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($bookings->isEmpty())
                <div class="kh-card p-10 text-center">
                    <h3 class="text-lg font-bold text-ink">No active bookings</h3>
                    <p class="text-sm text-stone-600 mt-1">You need an active booking before submitting a maintenance request.</p>
                    <a href="{{ route('tenant.bookings.index') }}" class="kh-btn-primary mt-5">View my bookings</a>
                </div>
            @else
                <form method="POST" action="{{ route('tenant.maintenance-requests.store') }}" class="kh-card p-6 sm:p-8 space-y-5">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                            Please fix the highlighted fields below.
                        </div>
                    @endif

                    <div>
                        <label for="booking_id" class="block text-sm font-medium text-stone-700 mb-1.5">Room</label>
                        <select id="booking_id" name="booking_id" class="kh-input" required>
                            <option value="">Select your active room</option>
                            @foreach ($bookings as $booking)
                                <option value="{{ $booking->id }}" @selected((int) old('booking_id') === $booking->id)>
                                    {{ $booking->room->name }} &middot; {{ $booking->room->building->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('booking_id') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-medium text-stone-700 mb-1.5">Issue title</label>
                        <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="255" placeholder="e.g. AC leaking water"
                               class="kh-input" required>
                        @error('title') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-stone-700 mb-1.5">Description</label>
                        <textarea id="description" name="description" rows="5" maxlength="2000" placeholder="Include details like when it started and any helpful notes for entry..."
                                  class="kh-input" required>{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="kh-btn-primary">Submit request</button>
                        <a href="{{ route('tenant.maintenance-requests.index') }}" class="kh-btn-secondary">Cancel</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
