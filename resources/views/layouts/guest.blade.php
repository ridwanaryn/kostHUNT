<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'kostHUNT') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:500,600,700|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-canvas text-onyx antialiased">
        <div class="min-h-screen flex flex-col">
            <header class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex items-center justify-between">
                <a href="{{ route('home') }}">
                    <span class="inline-block bg-yellow border-[3px] border-black rounded-xl px-3 py-1.5 font-display text-lg font-black uppercase shadow-[3px_3px_0px_#000]">kostHUNT!</span>
                </a>
                <a href="{{ route('home') }}" class="text-sm font-bold uppercase underline underline-offset-4">Back home</a>
            </header>

            <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 grid gap-8 lg:grid-cols-2 lg:items-center">
                <section class="hidden lg:block bg-yellow border-[4px] border-black rounded-3xl shadow-[8px_8px_0px_#000] p-8">
                    <span class="inline-block bg-white border-2 border-black rounded-full px-3 py-1 text-xs font-black uppercase shadow-[2px_2px_0px_#000]">
                        Gen-Z approved
                    </span>
                    <h1 class="font-display text-4xl font-black uppercase leading-[0.95] tracking-tight mt-4">
                        Find your next kost.<br>
                        <span class="bg-pink px-2 inline-block mt-1">Zero drama.</span>
                    </h1>
                    <p class="mt-4 font-medium text-neutral-800 max-w-sm">
                        Verified rooms, transparent prices, and instant booking for students and young professionals.
                    </p>
                    <ul class="mt-6 space-y-2 font-bold text-sm">
                        <li>&#10003; 100% verified listings</li>
                        <li>&#10003; Zero admin fees</li>
                        <li>&#10003; Chat directly with owners</li>
                    </ul>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="border-2 border-black rounded-full px-3 py-1 text-xs font-bold bg-cyan">Instant booking</span>
                        <span class="border-2 border-black rounded-full px-3 py-1 text-xs font-bold bg-mint">Reviews &amp; ratings</span>
                        <span class="border-2 border-black rounded-full px-3 py-1 text-xs font-bold bg-lilac">Maintenance tracking</span>
                    </div>
                </section>

                <section class="w-full max-w-md mx-auto lg:mx-0 lg:ml-auto">
                    <div class="bg-white border-[4px] border-black rounded-3xl shadow-[8px_8px_0px_#000] p-6 sm:p-8">
                        {{ $slot }}
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
