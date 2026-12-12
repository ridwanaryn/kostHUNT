@props(['code', 'title', 'message'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $code }} — {{ $title }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css'])
    </head>
    <body class="font-sans bg-canvas text-ink min-h-screen flex flex-col items-center justify-center p-6">
        <a href="{{ url('/') }}" class="mb-8">
            <x-application-logo />
        </a>

        <div class="max-w-md w-full bg-white border border-stone-200 rounded-3xl shadow-card p-8 text-center">
            <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700 ring-1 ring-inset ring-brand-600/20">
                Error {{ $code }}
            </span>
            <h1 class="text-2xl font-bold tracking-tight text-ink mt-4">{{ $title }}</h1>
            <p class="text-sm text-stone-600 mt-2 leading-relaxed">{{ $message }}</p>

            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ url('/') }}" class="kh-btn-primary">
                    Go home
                </a>
                <a href="javascript:history.back()" class="kh-btn-secondary">
                    Go back
                </a>
            </div>
        </div>
    </body>
</html>
