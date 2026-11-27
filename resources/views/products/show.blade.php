<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Detail produk</p>
                <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">{{ $product->name }}</h1>
            </div>
            <a href="{{ route('products.index') }}" class="btn-secondary">← Kembali ke katalog</a>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-2">
            <div class="surface-card overflow-hidden p-3 sm:p-5">
                @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="max-h-[38rem] min-h-80 w-full rounded-xl object-cover">
                @else
                <div class="flex h-96 items-center justify-center rounded-xl bg-[#9FC0BD]/20 text-lg font-semibold tracking-[0.25em] text-[#0B3D42]/45">BASICS</div>
                @endif
            </div>
            <div class="surface-card flex flex-col gap-5 p-6 sm:p-8">
                <div class="flex flex-wrap gap-2">
                    @foreach ($product->categories as $category)
                        <span class="rounded-full bg-[#9FC0BD]/20 px-3 py-1 text-xs font-semibold text-[#0B3D42]">{{ $category->name }}</span>
                    @endforeach
                </div>
                <h2 class="text-3xl font-semibold tracking-tight text-[#0B3D42]">{{ $product->name }}</h2>
                <p class="text-2xl font-semibold text-[#0B3D42]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="leading-7 text-gray-600">{{ $product->description }}</p>
                <p class="flex items-center gap-2 text-sm font-medium {{ $product->stock > 0 ? 'text-emerald-700' : 'text-red-700' }}">
                    <span class="h-2 w-2 rounded-full {{ $product->stock > 0 ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                    {{ $product->stock > 0 ? "Stok tersedia: {$product->stock}" : 'Stok habis' }}
                </p>
                @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $errors->first() }}</div>
                @endif
                @if (auth()->check() && auth()->user()->roles()->where('slug', 'customer')->exists() && $product->stock > 0)
                <form method="POST" action="{{ route('cart.items.store') }}" class="mt-auto flex flex-wrap items-center gap-3 border-t border-[#0B3D42]/10 pt-5">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <label class="sr-only" for="quantity">Jumlah</label>
                    <input id="quantity" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control w-24">
                    <button class="btn-primary flex-1 sm:flex-none">Tambah ke keranjang</button>
                </form>
                @elseif (!auth()->check() && $product->stock > 0)
                <a href="{{ route('login') }}" class="btn-primary mt-auto">Masuk untuk membeli</a>
                @endif
                @if ($isAdmin)
                <a href="{{ route('products.edit', $product) }}" class="btn-secondary mt-auto">Edit produk</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
