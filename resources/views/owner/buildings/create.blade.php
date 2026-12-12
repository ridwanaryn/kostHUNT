<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">New building</h2>
            <p class="text-sm text-stone-500 mt-0.5">Add a boarding house property before listing individual rooms.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kh-card p-6 sm:p-8">
                @include('owner.buildings._form', [
                    'building' => null,
                    'action' => route('owner.buildings.store'),
                    'method' => 'POST',
                    'submitLabel' => 'Create building',
                    'cancelUrl' => route('owner.buildings.index'),
                ])
            </div>
        </div>
    </div>
</x-app-layout>
