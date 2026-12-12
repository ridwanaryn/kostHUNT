<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-ink">Reset your password</h1>
        <p class="mt-1 text-sm text-stone-600 leading-relaxed">
            {{ __('Enter your email address and we will send you a password reset link.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <x-primary-button class="w-full py-2.5">
            {{ __('Email password reset link') }}
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-stone-600">
        Remembered it?
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:text-brand-800">Back to log in</a>
    </p>
</x-guest-layout>
