<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Pilihan Anda</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">Keranjang Belanja</h1>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl space-y-5">
            @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
            @endif
            @php($cartTotal = 0)
            @forelse ($cartItems as $cartItem)
            @if ($cartItem->product)
            @php($cartTotal += (float) $cartItem->product->price * $cartItem->quantity)
            <article class="surface-card grid gap-5 p-4 sm:grid-cols-[7rem_1fr_auto] sm:items-center sm:p-5">
                <a href="{{ route('products.show', $cartItem->product) }}" class="block">
                    @if ($cartItem->product->image)
                    <img src="{{ asset('storage/'.$cartItem->product->image) }}" alt="{{ $cartItem->product->name }}" class="h-28 w-28 rounded-xl object-cover">
                    @else
                    <div class="flex h-28 w-28 items-center justify-center rounded-xl bg-[#9FC0BD]/20 text-xs font-bold tracking-widest text-[#0B3D42]/55">BASICS</div>
                    @endif
                </a>
                <div class="space-y-2">
                    <a href="{{ route('products.show', $cartItem->product) }}" class="font-semibold text-[#0B3D42] hover:underline">{{ $cartItem->product->name }}</a>
                    <p class="text-sm text-gray-600">Rp {{ number_format($cartItem->product->price, 0, ',', '.') }} / item</p>
                    <p class="text-sm text-gray-500">Subtotal: <span class="font-semibold text-[#0B3D42]">Rp {{ number_format((float) $cartItem->product->price * $cartItem->quantity, 0, ',', '.') }}</span></p>
                </div>
                <div class="flex flex-wrap items-center gap-3 sm:flex-col sm:items-stretch">
                    <form method="POST" action="{{ route('cart.items.update', $cartItem->product) }}" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <label class="sr-only" for="quantity-{{ $cartItem->id }}">Jumlah {{ $cartItem->product->name }}</label>
                        <input id="quantity-{{ $cartItem->id }}" type="number" name="quantity" value="{{ $cartItem->quantity }}" min="1" max="{{ $cartItem->product->stock }}" class="form-control w-20">
                        <button class="btn-secondary px-3 py-2">Ubah</button>
                    </form>
                    <form method="POST" action="{{ route('cart.items.destroy', $cartItem->product) }}">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50">Hapus</button>
                    </form>
                </div>
            </article>
            @endif
            @empty
            <div class="surface-card px-6 py-14 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#9FC0BD]/20 text-2xl text-[#0B3D42]" aria-hidden="true">⌑</span>
                <h2 class="mt-4 text-lg font-semibold text-[#0B3D42]">Keranjang Anda masih kosong.</h2>
                <p class="mt-2 text-sm text-gray-500">Temukan pakaian esensial yang cocok untuk Anda.</p>
                <a href="{{ route('products.index') }}" class="btn-primary mt-5">Jelajahi katalog</a>
            </div>
            @endforelse
            @if ($cartItems->isNotEmpty())
            <div class="surface-card flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <div>
                    <p class="text-sm text-gray-500">Total belanja</p>
                    <p class="mt-1 text-xl font-semibold text-[#0B3D42]">Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('products.index') }}" class="btn-secondary flex-1 sm:flex-none">Lanjut belanja</a>
                    <a href="{{ route('checkout.create') }}" class="btn-primary flex-1 sm:flex-none">Lanjut checkout <span aria-hidden="true">→</span></a>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
