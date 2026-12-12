<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Edit {{ $room->name }}</h2>
            <p class="text-sm text-stone-500 mt-0.5">{{ $room->building->name }}</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="kh-card p-6 sm:p-8">
                @include('owner.rooms._form', [
                    'room' => $room,
                    'building' => $room->building,
                    'action' => route('owner.rooms.update', $room),
                    'method' => 'PATCH',
                    'submitLabel' => 'Save changes',
                    'cancelUrl' => route('owner.rooms.show', $room),
                ])
            </div>

            @include('owner.partials.photo-manager', [
                'photos' => $room->photos,
                'uploadRoute' => route('owner.rooms.photos.store', $room),
            ])
        </div>
    </div>
</x-app-layout>
