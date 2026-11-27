<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Ruang pribadi</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-[#0B3D42]">{{ __('Dashboard') }}</h1>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">
            <section class="surface-card overflow-hidden bg-gradient-to-br from-white via-white to-[#9FC0BD]/20 p-6 sm:p-9">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Halo, {{ Auth::user()->name }}</p>
                <h2 class="mt-3 max-w-2xl text-2xl font-semibold tracking-tight text-[#0B3D42] sm:text-3xl">Semua yang Anda butuhkan, dalam satu tempat.</h2>
                <p class="mt-3 max-w-xl text-sm leading-6 text-gray-600">Lanjutkan menjelajahi koleksi, kelola alamat, atau pantau pesanan terbaru Anda.</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-6">Jelajahi katalog <span aria-hidden="true">→</span></a>
            </section>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <a href="{{ route('products.index') }}" class="surface-card group p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#9FC0BD]/25 text-lg text-[#0B3D42]" aria-hidden="true">▧</span>
                        <h3 class="mt-5 font-semibold text-[#0B3D42]">Katalog Pakaian</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">Cari produk dan kategori.</p>
                        <span class="mt-5 block text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Jelajahi <span aria-hidden="true">→</span></span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="surface-card group p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#9FC0BD]/25 text-lg text-[#0B3D42]" aria-hidden="true">⌑</span>
                        <h3 class="mt-5 font-semibold text-[#0B3D42]">Keranjang Belanja</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">Periksa item sebelum checkout.</p>
                        <span class="mt-5 block text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Lihat keranjang <span aria-hidden="true">→</span></span>
                    </a>
                    <a href="{{ route('orders.index') }}" class="surface-card group p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#9FC0BD]/25 text-lg text-[#0B3D42]" aria-hidden="true">◷</span>
                        <h3 class="mt-5 font-semibold text-[#0B3D42]">Pesanan Saya</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">Lihat riwayat dan lacak pesanan.</p>
                        <span class="mt-5 block text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Lacak pesanan <span aria-hidden="true">→</span></span>
                    </a>
                    <a href="{{ route('addresses.index') }}" class="surface-card group p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#9FC0BD]/25 text-lg text-[#0B3D42]" aria-hidden="true">⌖</span>
                        <h3 class="mt-5 font-semibold text-[#0B3D42]">Alamat Pengiriman</h3>
                        <p class="mt-2 text-sm leading-6 text-gray-500">Kelola alamat yang tersimpan.</p>
                        <span class="mt-5 block text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Kelola alamat <span aria-hidden="true">→</span></span>
                    </a>
            </div>
        </div>
    </div>
</x-app-layout>
