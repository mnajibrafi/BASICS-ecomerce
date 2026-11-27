<x-guest-layout>
    <div class="mb-7">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/60">Mulai perjalanan Anda</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-[#0B3D42]">{{ __('Create an account') }}</h1>
        <p class="mt-2 text-sm text-gray-500">Buat akun untuk menikmati pengalaman belanja yang lebih mudah.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="mt-2" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-2" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="mt-2" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="space-y-4 pt-1">
            <x-primary-button class="w-full">
                {{ __('Register') }} <span aria-hidden="true">→</span>
            </x-primary-button>
            <p class="text-center text-sm text-gray-500">
                {{ __('Already registered?') }}
                <a class="font-semibold text-[#0B3D42] hover:underline" href="{{ route('login') }}">{{ __('Log in') }}</a>
            </p>
        </div>
    </form>
</x-guest-layout>
