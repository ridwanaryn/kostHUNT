<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-display text-2xl font-black uppercase tracking-tight">Welcome back</h1>
        <p class="text-sm text-neutral-600 mt-1">Log in to manage your bookings and stay.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-2 border-black text-cyan focus:ring-cyan">
                <span class="text-sm font-bold text-neutral-700">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-bold underline underline-offset-4">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full">
            {{ __('Log in') }}
        </x-primary-button>
    </form>

    <p class="mt-5 text-center text-sm font-bold text-neutral-600">
        No account?
        <a href="{{ route('register') }}" class="underline underline-offset-4">Register</a>
    </p>

    <div class="mt-5 border-2 border-black rounded-xl bg-canvas p-3 text-xs font-bold text-neutral-700">
        <p class="uppercase tracking-wide text-[10px] text-neutral-500">Demo accounts</p>
        <p>owner@kostHUNT.test &middot; tenant@kostHUNT.test</p>
        <p class="text-neutral-500">Password: password</p>
    </div>
</x-guest-layout>
