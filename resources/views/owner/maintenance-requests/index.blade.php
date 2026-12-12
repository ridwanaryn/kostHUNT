<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Maintenance requests</h2>
            <p class="text-sm text-stone-500 mt-0.5">Track repair tickets reported by tenants and post status updates.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('owner.maintenance-requests.index') }}"
                  class="kh-card p-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="building_id" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Building</label>
                    <select id="building_id" name="building_id" class="kh-input">
                        <option value="">All</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected((int) ($filters['building_id'] ?? 0) === $building->id)>{{ $building->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="room_id" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Room</label>
                    <select id="room_id" name="room_id" class="kh-input">
                        <option value="">All</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected((int) ($filters['room_id'] ?? 0) === $room->id)>{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Status</label>
                    <select id="status" name="status" class="kh-input">
                        <option value="">All</option>
                        @foreach (\App\Enums\MaintenanceStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-3">
                    <button type="submit" class="kh-btn-primary">Filter</button>
                    <a href="{{ route('owner.maintenance-requests.index') }}" class="kh-btn-secondary">Reset</a>
                </div>
            </form>

            @if ($requests->isEmpty())
                <div class="kh-card p-12 text-center">
                    <h3 class="text-lg font-bold text-ink">No maintenance requests</h3>
                    <p class="text-sm text-stone-600 mt-1">Submitted repair requests will appear here.</p>
                </div>
            @else
                <div class="grid gap-4">
                    @foreach ($requests as $maintenanceRequest)
                        <div class="kh-card p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-bold text-ink">{{ $maintenanceRequest->title }}</h3>
                                    <p class="text-xs text-stone-500 mt-0.5">
                                        {{ $maintenanceRequest->room->name }} &middot; {{ $maintenanceRequest->room->building->name }}
                                        &middot; {{ $maintenanceRequest->tenant->name }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $maintenanceRequest->status->badgeClasses() }}">
                                    {{ $maintenanceRequest->status->label() }}
                                </span>
                            </div>

                            <p class="mt-3 text-sm text-stone-700 whitespace-pre-line leading-relaxed">{{ $maintenanceRequest->description }}</p>

                            <form method="POST" action="{{ route('owner.maintenance-requests.update', $maintenanceRequest) }}"
                                  class="mt-5 pt-4 border-t border-stone-100 grid gap-3 sm:grid-cols-[180px_1fr_auto] sm:items-end">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label for="status-{{ $maintenanceRequest->id }}" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Status</label>
                                    <select id="status-{{ $maintenanceRequest->id }}" name="status" class="kh-input">
                                        @foreach (\App\Enums\MaintenanceStatus::cases() as $status)
                                            <option value="{{ $status->value }}" @selected($maintenanceRequest->status === $status)>{{ $status->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="note-{{ $maintenanceRequest->id }}" class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Owner note</label>
                                    <input id="note-{{ $maintenanceRequest->id }}" name="owner_note" type="text" maxlength="1000"
                                           value="{{ $maintenanceRequest->owner_note }}" placeholder="Add repair schedule or note for tenant..."
                                           class="kh-input">
                                </div>
                                <button type="submit" class="kh-btn-primary">
                                    Update
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div>{{ $requests->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
