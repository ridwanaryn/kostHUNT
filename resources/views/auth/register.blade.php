<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-display text-2xl font-black uppercase tracking-tight">Create your account</h1>
        <p class="text-sm text-neutral-600 mt-1">Join as a tenant looking for a room or an owner listing one.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label :value="__('I am registering as')" />
            <div class="mt-1 grid grid-cols-2 gap-3">
                <label class="flex items-center gap-2 rounded-xl border-2 border-black p-3 cursor-pointer bg-canvas has-[:checked]:bg-cyan transition">
                    <input type="radio" name="role" value="tenant" class="text-cyan focus:ring-cyan" @checked(old('role', 'tenant') === 'tenant') required>
                    <span class="text-sm font-bold">{{ __('Tenant') }}</span>
                </label>
                <label class="flex items-center gap-2 rounded-xl border-2 border-black p-3 cursor-pointer bg-canvas has-[:checked]:bg-cyan transition">
                    <input type="radio" name="role" value="owner" class="text-cyan focus:ring-cyan" @checked(old('role') === 'owner') required>
                    <span class="text-sm font-bold">{{ __('Owner') }}</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            {{ __('Create account') }}
        </x-primary-button>
    </form>

    <p class="mt-5 text-center text-sm font-bold text-neutral-600">
        Already registered?
        <a href="{{ route('login') }}" class="underline underline-offset-4">Log in</a>
    </p>
</x-guest-layout>
