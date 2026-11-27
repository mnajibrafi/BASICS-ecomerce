<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Ruang kerja BASICS</p>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight text-[#0B3D42]">{{ __('Dashboard Admin') }}</h1>
            </div>
            <p class="text-sm text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-8">
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <a href="{{ route('products.index') }}" class="surface-card group p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Produk</p>
                            <p class="mt-3 text-3xl font-semibold tracking-tight text-[#0B3D42]">{{ $statistics['totalProducts'] }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#9FC0BD]/25 text-lg text-[#0B3D42]" aria-hidden="true">▧</span>
                    </div>
                    <p class="mt-4 text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Kelola katalog <span aria-hidden="true">→</span></p>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="surface-card group p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Kategori</p>
                            <p class="mt-3 text-3xl font-semibold tracking-tight text-[#0B3D42]">{{ $statistics['totalCategories'] }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#9FC0BD]/25 text-lg text-[#0B3D42]" aria-hidden="true">▤</span>
                    </div>
                    <p class="mt-4 text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Atur kategori <span aria-hidden="true">→</span></p>
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'menunggu_pembayaran']) }}" class="surface-card group p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Pesanan Baru</p>
                            <p class="mt-3 text-3xl font-semibold tracking-tight text-amber-700">{{ $statistics['newOrders'] }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-50 text-lg text-amber-700" aria-hidden="true">◷</span>
                    </div>
                    <p class="mt-4 text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Lihat pesanan <span aria-hidden="true">→</span></p>
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'sudah_sampai']) }}" class="surface-card group p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Pesanan Selesai</p>
                            <p class="mt-3 text-3xl font-semibold tracking-tight text-emerald-700">{{ $statistics['completedOrders'] }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-lg text-emerald-700" aria-hidden="true">✓</span>
                    </div>
                    <p class="mt-4 text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Riwayat selesai <span aria-hidden="true">→</span></p>
                </a>
            </section>

            <section class="surface-card overflow-hidden">
                <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Operasional</p>
                        <h2 class="mt-2 text-xl font-semibold text-[#0B3D42]">Kelola toko Anda</h2>
                        <p class="mt-2 text-sm leading-6 text-gray-500">Perbarui katalog, atur kategori, dan proses pesanan pelanggan dari satu tempat.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('products.create') }}" class="btn-primary">Tambah produk <span aria-hidden="true">＋</span></a>
                        <a href="{{ route('admin.categories.create') }}" class="btn-secondary">Tambah kategori</a>
                    </div>
                </div>
                <div class="grid border-t border-[#0B3D42]/10 bg-[#9FC0BD]/10 sm:grid-cols-3">
                    <a href="{{ route('products.index') }}" class="flex items-center justify-between gap-4 border-b border-[#0B3D42]/10 px-6 py-4 text-sm font-semibold text-[#0B3D42] transition hover:bg-[#9FC0BD]/20 sm:border-b-0 sm:border-r">
                        Manajemen produk <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center justify-between gap-4 border-b border-[#0B3D42]/10 px-6 py-4 text-sm font-semibold text-[#0B3D42] transition hover:bg-[#9FC0BD]/20 sm:border-b-0 sm:border-r">
                        Manajemen kategori <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between gap-4 px-6 py-4 text-sm font-semibold text-[#0B3D42] transition hover:bg-[#9FC0BD]/20">
                        Pesanan masuk <span aria-hidden="true">→</span>
                    </a>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>