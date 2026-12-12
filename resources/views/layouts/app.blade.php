<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'kostHUNT') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-canvas text-ink antialiased">
        @if (auth()->user()?->isOwner())
            <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
                <aside class="hidden lg:block w-64 shrink-0 border-r border-stone-200 bg-white sticky top-0 h-screen">
                    @include('layouts.owner-sidebar')
                </aside>

                <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
                    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-stone-900/50 backdrop-blur-sm"></div>
                    <aside x-show="sidebarOpen"
                           x-transition:enter="transition ease-out duration-200"
                           x-transition:enter-start="-translate-x-full"
                           x-transition:enter-end="translate-x-0"
                           x-transition:leave="transition ease-in duration-150"
                           x-transition:leave-start="translate-x-0"
                           x-transition:leave-end="-translate-x-full"
                           class="relative w-72 max-w-[85vw] h-full bg-white shadow-float">
                        @include('layouts.owner-sidebar')
                    </aside>
                </div>

                <div class="flex-1 min-w-0 flex flex-col">
                    <div class="lg:hidden sticky top-0 z-30 flex items-center justify-between h-14 px-4 bg-white/95 backdrop-blur-md border-b border-stone-200">
                        <button type="button" @click="sidebarOpen = true"
                                class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-3 py-1.5 text-sm font-medium text-ink">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                            Menu
                        </button>
                        <a href="{{ route('owner.dashboard') }}"><x-application-logo /></a>
                    </div>

                    @isset($header)
                        <header class="bg-white border-b border-stone-200/80">
                            <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <main class="flex-1">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @else
            <div class="min-h-screen flex flex-col">
                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-white border-b border-stone-200/80">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        @endif

        <x-flash-toast />
    </body>
</html>
