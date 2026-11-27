<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Hampir selesai</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">Checkout</h1>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[1.4fr_1fr]">
            <form method="POST" action="{{ route('checkout.store') }}" class="surface-card space-y-7 p-5 sm:p-7">
                @csrf
                <section class="space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#0B3D42]/55">01</p>
                            <h2 class="mt-1 text-lg font-semibold text-[#0B3D42]">Alamat pengiriman</h2>
                        </div>
                        <a href="{{ route('addresses.index') }}" class="text-sm font-semibold text-[#0B3D42] hover:underline">Kelola alamat</a>
                    </div>
                    @forelse ($addresses as $address)
                        <label class="flex cursor-pointer gap-3 rounded-2xl border border-[#0B3D42]/10 p-4 transition hover:border-[#0B3D42]/35 has-[:checked]:border-[#0B3D42] has-[:checked]:bg-[#9FC0BD]/10">
                            <input type="radio" name="address_id" value="{{ $address->id }}" class="mt-1 border-[#0B3D42]/30 text-[#0B3D42] focus:ring-[#0B3D42]/30" @checked(old('address_id', $address->is_default ? $address->id : null) == $address->id)>
                            <span>
                                <span class="block font-semibold text-[#0B3D42]">{{ $address->recipient_name }} · {{ $address->phone }}</span>
                                <span class="mt-1 block text-sm leading-6 text-gray-600">{{ $address->formattedAddress() }}</span>
                                @if ($address->is_default)
                                    <span class="mt-2 inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Alamat utama</span>
                                @endif
                            </span>
                        </label>
                    @empty
                        <p class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Tambahkan alamat sebelum checkout.</p>
                    @endforelse
                    @error('address_id')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                    @if ($addresses->isEmpty())
                        <a href="{{ route('addresses.index') }}" class="btn-primary">Tambah alamat <span aria-hidden="true">＋</span></a>
                    @endif
                </section>

                <section class="space-y-3 border-t border-[#0B3D42]/10 pt-6">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#0B3D42]/55">02</p>
                    <h2 class="text-lg font-semibold text-[#0B3D42]">Metode pembayaran <span class="text-sm font-normal text-gray-500">(simulasi)</span></h2>
                    @foreach (['bank_transfer' => 'Transfer bank', 'e_wallet' => 'E-wallet', 'cash_on_delivery' => 'Bayar di tempat (COD)'] as $method => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[#0B3D42]/10 p-4 text-sm font-medium text-gray-700 transition hover:border-[#0B3D42]/35 has-[:checked]:border-[#0B3D42] has-[:checked]:bg-[#9FC0BD]/10">
                            <input type="radio" name="payment_method" value="{{ $method }}" class="border-[#0B3D42]/30 text-[#0B3D42] focus:ring-[#0B3D42]/30" @checked(old('payment_method', 'bank_transfer') === $method)>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                    @error('payment_method')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                </section>

                <button @disabled($addresses->isEmpty() || $cartItems->isEmpty()) class="btn-primary w-full">
                    Buat pesanan <span aria-hidden="true">→</span>
                </button>
            </form>

            <aside class="surface-card h-fit space-y-5 p-5 sm:sticky sm:top-24 sm:p-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#0B3D42]/55">Ringkasan</p>
                    <h2 class="mt-1 text-lg font-semibold text-[#0B3D42]">Pesanan Anda</h2>
                </div>
                @php($checkoutTotal = 0)
                @forelse ($cartItems as $cartItem)
                    @if ($cartItem->product)
                        @php($checkoutTotal += (float) $cartItem->product->price * $cartItem->quantity)
                        <div class="flex justify-between gap-4 border-b border-[#0B3D42]/5 pb-3 text-sm">
                            <span class="text-gray-600">{{ $cartItem->product->name }} <span class="text-gray-400">× {{ $cartItem->quantity }}</span></span>
                            <span class="whitespace-nowrap font-medium text-gray-800">Rp {{ number_format((float) $cartItem->product->price * $cartItem->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endif
                @empty
                    <p class="text-sm text-gray-600">Keranjang kosong.</p>
                @endforelse
                <div class="flex justify-between gap-3 border-t border-[#0B3D42]/10 pt-4 font-semibold text-[#0B3D42]">
                    <span>Total</span>
                    <span>Rp {{ number_format($checkoutTotal, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs leading-5 text-gray-500">Stok dan harga akan dikonfirmasi kembali saat pesanan dibuat.</p>
            </aside>
        </div>
    </div>
</x-app-layout>
