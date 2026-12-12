<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-ink">Create your account</h1>
        <p class="text-sm text-stone-600 mt-1">Join as a tenant searching for a room or an owner listing a kost.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Full name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Rina Pratama" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label :value="__('I want to')" />
            <div class="grid grid-cols-2 gap-3">
                <label class="flex flex-col gap-1 rounded-xl border border-stone-200 bg-canvas p-3.5 cursor-pointer hover:border-stone-300 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/70 has-[:checked]:ring-1 has-[:checked]:ring-brand-600 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-ink">{{ __('Tenant') }}</span>
                        <input type="radio" name="role" value="tenant" class="border-stone-300 text-brand-700 focus:ring-brand-600" @checked(old('role', 'tenant') === 'tenant') required>
                    </div>
                    <span class="text-xs text-stone-500">Find &amp; book a room</span>
                </label>
                <label class="flex flex-col gap-1 rounded-xl border border-stone-200 bg-canvas p-3.5 cursor-pointer hover:border-stone-300 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/70 has-[:checked]:ring-1 has-[:checked]:ring-brand-600 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-ink">{{ __('Owner') }}</span>
                        <input type="radio" name="role" value="owner" class="border-stone-300 text-brand-700 focus:ring-brand-600" @checked(old('role') === 'owner') required>
                    </div>
                    <span class="text-xs text-stone-500">List &amp; manage a kost</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <x-primary-button class="w-full py-2.5">
            {{ __('Create account') }}
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-stone-600">
        Already registered?
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:text-brand-800">Log in</a>
    </p>
</x-guest-layout>
