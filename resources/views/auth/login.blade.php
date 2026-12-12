<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-ink">Welcome back</h1>
        <p class="text-sm text-stone-600 mt-1">Log in to manage your bookings, invoices, and messages.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}"
          x-data="{ email: @js(old('email', '')), password: '' }"
          class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" x-model="email" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-stone-700">{{ __('Password') }}</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" x-model="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-stone-300 text-brand-700 focus:ring-brand-600">
                <span class="text-sm text-stone-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <x-primary-button class="w-full py-2.5">
            {{ __('Log in') }}
        </x-primary-button>

        <div class="mt-5 rounded-2xl border border-stone-200 bg-canvas p-4">
            <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Quick demo access</p>
            <p class="text-xs text-stone-600 mt-1">Fill credentials for the seeded demo accounts (password: <code class="font-mono text-ink">password</code>).</p>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <button type="button"
                        @click="email = 'tenant@kostHUNT.test'; password = 'password'"
                        class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-ink shadow-sm hover:border-brand-600 hover:text-brand-700 transition">
                    Fill Tenant demo
                </button>
                <button type="button"
                        @click="email = 'owner@kostHUNT.test'; password = 'password'"
                        class="rounded-xl border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-ink shadow-sm hover:border-brand-600 hover:text-brand-700 transition">
                    Fill Owner demo
                </button>
            </div>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-stone-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:text-brand-800">Create one</a>
    </p>
</x-guest-layout>
