<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/60">Satu langkah lagi</p>
        <h1 class="mt-2 text-2xl font-semibold text-[#0B3D42]">Verifikasi email</h1>
    </div>
    <div class="mb-5 text-sm leading-6 text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>{{ __('Resend Verification Email') }}</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-[#0B3D42] transition hover:bg-[#9FC0BD]/20 focus:outline-none focus:ring-2 focus:ring-[#0B3D42]/30">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
