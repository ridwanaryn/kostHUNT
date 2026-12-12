<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="shrink-0">
                    <x-application-logo />
                </a>

                <div class="hidden lg:flex items-center gap-1">
                    <x-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*') || request()->routeIs('buildings.*')">
                        Browse rooms
                    </x-nav-link>
                    <x-nav-link :href="route('tenant.dashboard')" :active="request()->routeIs('tenant.dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('tenant.bookings.index')" :active="request()->routeIs('tenant.bookings.*')">
                        Bookings
                    </x-nav-link>
                    <x-nav-link :href="route('tenant.invoices.index')" :active="request()->routeIs('tenant.invoices.*')">
                        Invoices
                    </x-nav-link>
                    <x-nav-link :href="route('tenant.favorites.index')" :active="request()->routeIs('tenant.favorites.*')">
                        Favorites
                    </x-nav-link>
                    <x-nav-link :href="route('tenant.maintenance-requests.index')" :active="request()->routeIs('tenant.maintenance-requests.*')">
                        Maintenance
                    </x-nav-link>
                    <x-nav-link :href="route('chat.index')" :active="request()->routeIs('chat.*')">
                        <span>Messages</span>
                        @if (($unreadMessagesCount ?? 0) > 0)
                            <span class="inline-flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-brand-700 px-1.5 text-[10px] font-bold text-white">
                                {{ $unreadMessagesCount }}
                            </span>
                        @endif
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden lg:flex items-center gap-3">
                <a href="{{ route('notifications.index') }}"
                   class="relative inline-flex items-center justify-center rounded-xl p-2 text-stone-600 hover:bg-stone-100 hover:text-ink transition"
                   aria-label="Notifications">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    @if (($unreadNotificationsCount ?? 0) > 0)
                        <span class="absolute -top-0.5 -right-0.5 inline-flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white">
                            {{ $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button"
                                class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-3 py-1.5 text-sm font-medium text-ink shadow-sm hover:bg-stone-50 transition">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-800">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-stone-100">
                            <p class="text-xs font-semibold text-ink truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-stone-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('rooms.index')">Browse rooms</x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <div class="my-1 border-t border-stone-100"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center gap-2 lg:hidden">
                <a href="{{ route('notifications.index') }}"
                   class="relative inline-flex items-center justify-center rounded-xl p-2 text-stone-600 hover:bg-stone-100"
                   aria-label="Notifications">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    @if (($unreadNotificationsCount ?? 0) > 0)
                        <span class="absolute top-0.5 right-0.5 inline-flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white">
                            {{ $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>
                <button @click="open = ! open" type="button"
                        class="inline-flex items-center justify-center rounded-xl border border-stone-200 bg-white p-2 text-stone-700 hover:bg-stone-50"
                        aria-label="Toggle navigation">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak class="lg:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-1">
        <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')">
            Browse rooms
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('tenant.dashboard')" :active="request()->routeIs('tenant.dashboard')">
            Dashboard
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('tenant.bookings.index')" :active="request()->routeIs('tenant.bookings.*')">
            My bookings
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('tenant.invoices.index')" :active="request()->routeIs('tenant.invoices.*')">
            Invoices
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('tenant.favorites.index')" :active="request()->routeIs('tenant.favorites.*')">
            Favorites
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('tenant.maintenance-requests.index')" :active="request()->routeIs('tenant.maintenance-requests.*')">
            Maintenance
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('chat.index')" :active="request()->routeIs('chat.*')">
            <span>Messages</span>
            @if (($unreadMessagesCount ?? 0) > 0)
                <span class="rounded-full bg-brand-700 px-2 py-0.5 text-xs font-bold text-white">{{ $unreadMessagesCount }}</span>
            @endif
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
            <span>Notifications</span>
            @if (($unreadNotificationsCount ?? 0) > 0)
                <span class="rounded-full bg-rose-600 px-2 py-0.5 text-xs font-bold text-white">{{ $unreadNotificationsCount }}</span>
            @endif
        </x-responsive-nav-link>

        <div class="pt-3 mt-3 border-t border-stone-100">
            <div class="px-3 pb-2">
                <p class="text-sm font-semibold text-ink">{{ Auth::user()->name }}</p>
                <p class="text-xs text-stone-500">{{ Auth::user()->email }}</p>
            </div>
            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                Profile
            </x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left rounded-xl px-3 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-50 transition">
                    Log out
                </button>
            </form>
        </div>
    </div>
</nav>
