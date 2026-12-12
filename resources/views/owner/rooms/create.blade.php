<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">New room</h2>
            <p class="text-sm text-stone-500 mt-0.5">{{ $building->name }}</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kh-card p-6 sm:p-8">
                @include('owner.rooms._form', [
                    'room' => null,
                    'building' => $building,
                    'action' => route('owner.rooms.store', $building),
                    'method' => 'POST',
                    'submitLabel' => 'Create room',
                    'cancelUrl' => route('owner.buildings.show', $building),
                ])
            </div>
        </div>
    </div>
</x-app-layout>
