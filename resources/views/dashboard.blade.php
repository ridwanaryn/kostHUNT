<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold tracking-tight text-ink">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kh-card p-6">
                <p class="text-sm font-medium text-ink">{{ __("You're logged in!") }}</p>
                <p class="mt-2 text-sm text-stone-600">
                    {{ __('Role') }}:
                    <span class="font-semibold text-ink">{{ auth()->user()->role->label() }}</span>
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
