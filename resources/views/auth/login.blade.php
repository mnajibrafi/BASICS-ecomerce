<x-guest-layout>
    <div class="mb-7">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/60">Selamat datang kembali</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-[#0B3D42]">{{ __('Log in') }}</h1>
        <p class="mt-2 text-sm text-gray-500">Masuk untuk melanjutkan belanja dan melihat pesanan Anda.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-2" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="mt-2" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-gray-600">
                <input id="remember_me" type="checkbox" class="rounded border-[#0B3D42]/25 text-[#0B3D42] shadow-sm focus:ring-[#0B3D42]/30" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-[#0B3D42] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0B3D42]/30" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="space-y-4 pt-1">
            <x-primary-button class="w-full">
                {{ __('Log in') }} <span aria-hidden="true">→</span>
            </x-primary-button>
            <p class="text-center text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#0B3D42] hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </form>
</x-guest-layout>
