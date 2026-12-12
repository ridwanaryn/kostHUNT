@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' — '.config('app.name') : config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-canvas text-ink antialiased flex flex-col min-h-screen">
        <header x-data="{ open: false }" class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-8">
                        <a href="{{ route('home') }}" class="shrink-0">
                            <x-application-logo />
                        </a>

                        <nav class="hidden md:flex items-center gap-1">
                            <x-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*') || request()->routeIs('buildings.*')">
                                Browse rooms
                            </x-nav-link>
                            <x-nav-link :href="route('home').'#how-it-works'" :active="false">
                                How it works
                            </x-nav-link>
                            @auth
                                @if (auth()->user()->isTenant())
                                    <x-nav-link :href="route('tenant.dashboard')" :active="request()->routeIs('tenant.dashboard')">
                                        My stay
                                    </x-nav-link>
                                    <x-nav-link :href="route('tenant.bookings.index')" :active="request()->routeIs('tenant.bookings.*')">
                                        Bookings
                                    </x-nav-link>
                                    <x-nav-link :href="route('tenant.favorites.index')" :active="request()->routeIs('tenant.favorites.*')">
                                        Favorites
                                    </x-nav-link>
                                @elseif (auth()->user()->isOwner())
                                    <x-nav-link :href="route('owner.dashboard')" :active="request()->routeIs('owner.*')">
                                        Owner portal
                                    </x-nav-link>
                                @endif
                            @endauth
                        </nav>
                    </div>

                    <div class="hidden md:flex items-center gap-3">
                        @auth
                            <a href="{{ route('chat.index') }}"
                               class="relative inline-flex items-center justify-center rounded-xl p-2 text-stone-600 hover:bg-stone-100 hover:text-ink transition"
                               aria-label="Messages">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                                </svg>
                                @if (($unreadMessagesCount ?? 0) > 0)
                                    <span class="absolute -top-0.5 -right-0.5 inline-flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-brand-700 px-1 text-[10px] font-bold text-white">
                                        {{ $unreadMessagesCount }}
                                    </span>
                                @endif
                            </a>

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
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </span>
                                        <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                        <svg class="h-4 w-4 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('dashboard')">Dashboard</x-dropdown-link>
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
                        @else
                            <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-100 hover:text-ink transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}" class="kh-btn-primary">
                                Get started
                            </a>
                        @endauth
                    </div>

                    <button @click="open = ! open" type="button"
                            class="md:hidden inline-flex items-center justify-center rounded-xl border border-stone-200 bg-white p-2 text-stone-700 hover:bg-stone-50"
                            aria-label="Toggle menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="open" x-cloak class="md:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-1">
                <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')">
                    Browse rooms
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('home').'#how-it-works'" :active="false">
                    How it works
                </x-responsive-nav-link>
                @auth
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('*.dashboard')">
                        Dashboard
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
                    <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                        Profile
                    </x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-stone-100">
                        @csrf
                        <button type="submit" class="w-full text-left rounded-xl px-3 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-50 transition">
                            Log out
                        </button>
                    </form>
                @else
                    <div class="pt-3 mt-2 border-t border-stone-100 grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="kh-btn-secondary text-center">Log in</a>
                        <a href="{{ route('register') }}" class="kh-btn-primary text-center">Get started</a>
                    </div>
                @endauth
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-white border-t border-stone-200 mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid gap-10 md:grid-cols-4">
                    <div class="md:col-span-1">
                        <x-application-logo />
                        <p class="mt-3 text-sm text-stone-600 leading-relaxed">
                            Verified boarding houses with transparent pricing, instant booking, and direct owner chat.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">Explore</h4>
                        <ul class="space-y-2.5 text-sm font-medium text-stone-600">
                            <li><a href="{{ route('rooms.index') }}" class="hover:text-brand-700 transition">All rooms</a></li>
                            <li><a href="{{ route('rooms.index', ['sort' => 'price_asc']) }}" class="hover:text-brand-700 transition">Lowest price first</a></li>
                            <li><a href="{{ route('rooms.index', ['sort' => 'newest']) }}" class="hover:text-brand-700 transition">Newest listings</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">Popular cities</h4>
                        <ul class="space-y-2.5 text-sm font-medium text-stone-600">
                            @foreach (['Bandung', 'Jakarta', 'Yogyakarta', 'Surabaya'] as $city)
                                <li><a href="{{ route('rooms.index', ['city' => $city]) }}" class="hover:text-brand-700 transition">{{ $city }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">For kost owners</h4>
                        <p class="text-sm text-stone-600 leading-relaxed">
                            Manage rooms, bookings, monthly rent invoices, and maintenance requests in one workspace.
                        </p>
                        @auth
                            <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('dashboard') }}"
                               class="inline-flex items-center gap-1.5 mt-3 text-sm font-semibold text-brand-700 hover:text-brand-800">
                                Open dashboard &rarr;
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-1.5 mt-3 text-sm font-semibold text-brand-700 hover:text-brand-800">
                                List your kost &rarr;
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="mt-10 pt-6 border-t border-stone-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-stone-500">
                    <p>&copy; {{ date('Y') }} kostHUNT. All rights reserved.</p>
                    <p>Transparent boarding house discovery &amp; stay management.</p>
                </div>
            </div>
        </footer>

        <x-flash-toast />
    </body>
</html>
