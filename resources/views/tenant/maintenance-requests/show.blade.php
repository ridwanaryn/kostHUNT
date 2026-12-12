<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl font-bold tracking-tight text-ink">{{ $maintenanceRequest->title }}</h2>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $maintenanceRequest->status->badgeClasses() }}">
                        {{ $maintenanceRequest->status->label() }}
                    </span>
                </div>
                <p class="text-sm text-stone-600 mt-0.5">{{ $maintenanceRequest->room->name }} &middot; {{ $maintenanceRequest->room->building->name }}</p>
            </div>
            <a href="{{ route('tenant.maintenance-requests.index') }}" class="kh-btn-secondary py-2 text-xs">
                &larr; Back to requests
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kh-card p-6 sm:p-8 space-y-6">
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Issue description</h3>
                    <p class="mt-2 text-sm text-stone-700 whitespace-pre-line leading-relaxed">{{ $maintenanceRequest->description }}</p>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-stone-100 text-sm">
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Submitted</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $maintenanceRequest->created_at->format('d M Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-stone-500">Resolved at</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $maintenanceRequest->resolved_at?->format('d M Y H:i') ?? 'Not resolved yet' }}</dd>
                    </div>
                </dl>

                <div class="rounded-xl border border-stone-200 bg-canvas p-4">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Owner response</h3>
                    <p class="mt-1.5 text-sm text-stone-700 whitespace-pre-line leading-relaxed">{{ $maintenanceRequest->owner_note ?: 'No note from the owner yet.' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
