<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-ink">Maintenance requests</h2>
                <p class="text-sm text-stone-500 mt-0.5">Report repairs or room issues directly to your property owner.</p>
            </div>
            <a href="{{ route('tenant.maintenance-requests.create') }}" class="kh-btn-primary">
                + New request
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if ($requests->isEmpty())
                <div class="kh-card p-12 text-center">
                    <h3 class="text-lg font-bold text-ink">No maintenance requests</h3>
                    <p class="text-sm text-stone-600 mt-1">Need something repaired in your room? Submit a request anytime.</p>
                    <a href="{{ route('tenant.maintenance-requests.create') }}" class="kh-btn-primary mt-5">Submit request</a>
                </div>
            @else
                <div class="grid gap-4">
                    @foreach ($requests as $maintenanceRequest)
                        <a href="{{ route('tenant.maintenance-requests.show', $maintenanceRequest) }}"
                           class="kh-card p-5 hover:shadow-card-hover hover:-translate-y-0.5 transition block">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-bold text-ink">{{ $maintenanceRequest->title }}</h3>
                                    <p class="text-xs text-stone-500 mt-0.5">{{ $maintenanceRequest->room->name }} &middot; {{ $maintenanceRequest->room->building->name }}</p>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $maintenanceRequest->status->badgeClasses() }}">
                                    {{ $maintenanceRequest->status->label() }}
                                </span>
                            </div>
                            <p class="mt-3 text-sm text-stone-700 line-clamp-2">{{ $maintenanceRequest->description }}</p>
                            <p class="mt-3 text-xs text-stone-400">Submitted {{ $maintenanceRequest->created_at->format('d M Y') }}</p>
                        </a>
                    @endforeach
                </div>

                <div>{{ $requests->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
