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
        <div class="min-h-screen flex flex-col">
            <header class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex items-center justify-between">
                <a href="{{ route('home') }}">
                    <x-application-logo />
                </a>
                <a href="{{ route('rooms.index') }}" class="text-sm font-semibold text-stone-600 hover:text-brand-700 transition">
                    Browse rooms &rarr;
                </a>
            </header>

            <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 grid gap-10 lg:grid-cols-2 lg:items-center">
                <section class="hidden lg:flex flex-col justify-between rounded-3xl bg-brand-900 p-10 text-white shadow-card min-h-[480px]">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-brand-100 ring-1 ring-inset ring-white/15">
                            Boarding house platform
                        </span>
                        <h1 class="mt-6 text-4xl font-extrabold tracking-tight leading-tight">
                            Find a kost that feels like home.
                        </h1>
                        <p class="mt-4 text-sm text-brand-100/85 leading-relaxed max-w-sm">
                            Compare verified boarding houses, book your room online with zero overlap drama, and manage rent and maintenance in one place.
                        </p>
                    </div>

                    <div class="mt-8 space-y-3 border-t border-white/15 pt-6 text-sm text-brand-50">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-700 text-brand-100">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                            </span>
                            Transparent monthly &amp; yearly pricing
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-700 text-brand-100">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                            </span>
                            Direct chat with property owners
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-brand-700 text-brand-100">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                            </span>
                            Invoices, renewals &amp; maintenance tracking
                        </div>
                    </div>
                </section>

                <section class="w-full max-w-md mx-auto">
                    <div class="bg-white border border-stone-200 rounded-3xl shadow-card p-6 sm:p-8">
                        {{ $slot }}
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
