<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Edit {{ $building->name }}</h2>
            <p class="text-sm text-stone-500 mt-0.5">Update property details, rules, and photos.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="kh-card p-6 sm:p-8">
                @include('owner.buildings._form', [
                    'building' => $building,
                    'action' => route('owner.buildings.update', $building),
                    'method' => 'PATCH',
                    'submitLabel' => 'Save changes',
                    'cancelUrl' => route('owner.buildings.show', $building),
                ])
            </div>

            @include('owner.partials.photo-manager', [
                'photos' => $building->photos,
                'uploadRoute' => route('owner.buildings.photos.store', $building),
            ])
        </div>
    </div>
</x-app-layout>
