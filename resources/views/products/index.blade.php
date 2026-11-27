<x-app-layout>
    <x-slot name="header">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">{{ $isAdmin ? 'Ruang kerja BASICS' : 'Koleksi pilihan' }}</p>
                    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-[#0B3D42]">{{ $isAdmin ? 'Manajemen Produk' : 'Temukan gaya Anda' }}</h1>
                </div>
                @if ($isAdmin)
                    <a href="{{ route('products.create') }}" class="btn-primary">Tambah produk <span aria-hidden="true">＋</span></a>
                @else
                    <p class="text-sm text-gray-500">Esensial yang nyaman. Dibuat untuk dipakai setiap hari.</p>
                @endif
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl space-y-6">
                <form method="GET" action="{{ route('products.index') }}" class="surface-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1.5fr)_minmax(12rem,1fr)_auto] sm:items-center sm:p-5">
                    <label class="relative block">
                        <span class="sr-only">Cari nama produk</span>
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke-width="1.7" />
                            <path d="m16 16 4 4" stroke-linecap="round" stroke-width="1.7" />
                        </svg>
                        <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama baju..." class="form-control pl-10">
                    </label>
                    <label>
                        <span class="sr-only">Filter kategori</span>
                        <select name="category" class="form-control">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="flex gap-2">
                        <button class="btn-primary flex-1 sm:flex-none">Cari</button>
                        <a href="{{ route('products.index') }}" class="btn-secondary flex-1 sm:flex-none">Reset</a>
                    </div>
                </form>

                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
                @endif

                @if ($isAdmin)
                    <div class="surface-card overflow-hidden">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#0B3D42]/10 px-5 py-4">
                            <div>
                                <h2 class="font-semibold text-[#0B3D42]">Daftar produk</h2>
                                <p class="mt-1 text-sm text-gray-500">{{ $products->total() }} produk dalam katalog</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-[#0B3D42]/10">
                                <thead class="bg-[#9FC0BD]/15 text-left text-xs font-semibold uppercase tracking-wide text-[#0B3D42]/70">
                                    <tr>
                                        <th class="px-5 py-4">Produk</th>
                                        <th class="px-5 py-4">Kategori</th>
                                        <th class="px-5 py-4">Harga</th>
                                        <th class="px-5 py-4">Stok</th>
                                        <th class="px-5 py-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#0B3D42]/5 text-sm">
                                    @forelse ($products as $product)
                                        <tr class="transition hover:bg-[#9FC0BD]/10">
                                            <td class="min-w-[18rem] px-5 py-4">
                                                <div class="flex items-center gap-4">
                                                    @if ($product->image)
                                                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-16 w-14 rounded-xl object-cover">
                                                    @else
                                                        <div class="flex h-16 w-14 items-center justify-center rounded-xl bg-[#9FC0BD]/25 text-xs font-bold tracking-widest text-[#0B3D42]">B</div>
                                                    @endif
                                                    <div>
                                                        <a href="{{ route('products.show', $product) }}" class="font-semibold text-[#0B3D42] hover:underline">{{ $product->name }}</a>
                                                        <p class="mt-1 text-xs text-gray-500">{{ $product->sku }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-5 py-4 text-gray-600">{{ $product->categories->pluck('name')->join(', ') ?: '—' }}</td>
                                            <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-800">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                            <td class="whitespace-nowrap px-5 py-4">
                                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->stock > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                                    {{ $product->stock > 0 ? $product->stock.' tersedia' : 'Stok habis' }}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-4">
                                                <div class="flex items-center gap-3">
                                                    <a href="{{ route('products.edit', $product) }}" class="font-semibold text-[#0B3D42] hover:underline">Edit</a>
                                                    <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="font-semibold text-red-700 hover:underline">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="px-5 py-12 text-center text-gray-500">Produk tidak ditemukan.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($products as $product)
                        <article class="surface-card group overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
                            <a href="{{ route('products.show', $product) }}" class="relative block overflow-hidden bg-[#9FC0BD]/15">
                                @if ($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-72 w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                                @else
                                    <div class="flex h-72 items-center justify-center text-sm font-semibold tracking-[0.22em] text-[#0B3D42]/55">BASICS</div>
                                @endif
                                <span class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-medium text-[#0B3D42] shadow-sm">{{ $product->categories->first()?->name ?? 'Essentials' }}</span>
                            </a>
                            <div class="space-y-3 p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <a href="{{ route('products.show', $product) }}" class="font-semibold text-[#0B3D42] hover:underline">{{ $product->name }}</a>
                                        <p class="mt-1 text-sm text-gray-500">{{ $product->categories->pluck('name')->join(' · ') }}</p>
                                    </div>
                                    <p class="whitespace-nowrap text-sm font-semibold text-[#0B3D42]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                <p class="line-clamp-2 text-sm leading-6 text-gray-500">{{ Str::limit($product->description, 110) }}</p>
                                <div class="flex items-center justify-between gap-3 border-t border-[#0B3D42]/10 pt-4">
                                    <span class="text-xs font-medium {{ $product->stock > 0 ? 'text-emerald-700' : 'text-red-700' }}">
                                        {{ $product->stock > 0 ? "Stok: {$product->stock}" : 'Stok habis' }}
                                    </span>
                                    @if (auth()->check() && auth()->user()->roles()->where('slug', 'customer')->exists() && $product->stock > 0)
                                        <form method="POST" action="{{ route('cart.items.store') }}" class="flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" aria-label="Jumlah {{ $product->name }}" class="form-control w-16 px-2 py-2">
                                            <button class="btn-primary px-3 py-2">Tambah</button>
                                        </form>
                                    @else
                                        <a href="{{ route('products.show', $product) }}" class="text-sm font-semibold text-[#0B3D42] hover:underline">Lihat detail <span aria-hidden="true">→</span></a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="surface-card px-6 py-14 text-center text-gray-600 sm:col-span-2 xl:col-span-3">Produk tidak ditemukan. Coba ubah kata kunci atau filter kategori.</p>
                    @endforelse
                    </div>
                    @if ($products->isNotEmpty())
                        <div class="pt-2">{{ $products->links() }}</div>
                    @endif
                @endif

                @if ($isAdmin && $products->hasPages())
                    <div>{{ $products->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>