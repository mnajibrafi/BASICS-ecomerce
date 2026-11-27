<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Pesanan masuk</p>
                <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">{{ $order->order_number }}</h1>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn-secondary">← Kembali ke pesanan</a>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[1.4fr_1fr]">
            <section class="surface-card space-y-5 p-5 sm:p-7">
                @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
                @endif
                @php($statusClasses = match ($order->status->value) {
                    'menunggu_pembayaran' => 'bg-amber-50 text-amber-800 ring-amber-200',
                    'di_gudang' => 'bg-sky-50 text-sky-800 ring-sky-200',
                    'di_jalan' => 'bg-violet-50 text-violet-800 ring-violet-200',
                    default => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
                })
                <div class="grid gap-5 rounded-2xl bg-[#9FC0BD]/15 p-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Pelanggan</p>
                        <p class="mt-2 font-semibold text-[#0B3D42]">{{ $order->user->name }}</p>
                        <p class="mt-1 text-sm text-gray-600">{{ $order->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Status pesanan</p>
                        <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses }}">{{ str_replace('_', ' ', $order->status->value) }}</span>
                        <p class="mt-2 text-sm text-gray-500">{{ $order->ordered_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="border-t border-[#0B3D42]/10 pt-5">
                    <h2 class="font-semibold text-[#0B3D42]">Alamat pengiriman</h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600">{{ $order->shipping_address }}</p>
                    <p class="mt-3 text-sm text-gray-600"><span class="font-medium text-gray-800">Pembayaran:</span> {{ str_replace('_', ' ', $order->payment_method) }}</p>
                </div>
                <div class="border-t border-[#0B3D42]/10 pt-5">
                    <h2 class="mb-4 font-semibold text-[#0B3D42]">Riwayat status</h2>
                    <ol class="space-y-4 border-s-2 border-[#9FC0BD] ps-5">
                        @foreach ($order->statusHistories as $history)
                        <li class="relative">
                            <span class="absolute -start-[1.65rem] top-1 h-3 w-3 rounded-full border-2 border-white bg-[#0B3D42] ring-2 ring-[#9FC0BD]/50"></span>
                            <p class="font-semibold text-[#0B3D42]">{{ str_replace('_', ' ', $history->status) }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ $history->created_at->format('d M Y, H:i') }} · {{ $history->changedBy?->name ?? 'Sistem' }}</p>
                            @if ($history->notes)<p class="text-sm text-gray-600">{{ $history->notes }}</p>@endif
                        </li>
                        @endforeach
                    </ol>
                </div>
            </section>
            <aside class="surface-card h-fit space-y-5 p-5 sm:p-7">
                <h2 class="font-semibold text-[#0B3D42]">Item pesanan</h2>
                @foreach ($order->items as $item)
                <div class="flex justify-between gap-4 border-b border-[#0B3D42]/5 pb-4 text-sm">
                    <span class="font-medium text-gray-800">{{ $item->product_name }} × {{ $item->quantity }}<span class="mt-1 block font-normal text-gray-500">Rp {{ number_format($item->price_at_purchase, 0, ',', '.') }} / item</span></span>
                    <span class="whitespace-nowrap font-medium text-gray-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
                <div class="flex justify-between gap-4 border-t border-[#0B3D42]/10 pt-4 font-semibold text-[#0B3D42]">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                @if ($nextStatus)
                <form method="POST" action="{{ route('admin.orders.status.update', $order) }}" class="space-y-4 rounded-2xl bg-[#9FC0BD]/15 p-5">
                    @csrf
                    @method('PATCH')
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Pembaruan berikutnya</p>
                        <p class="mt-1 font-semibold capitalize text-[#0B3D42]">{{ str_replace('_', ' ', $nextStatus->value) }}</p>
                    </div>
                    <input type="hidden" name="status" value="{{ $nextStatus->value }}">
                    <label for="notes" class="block text-sm font-semibold text-[#17383A]">Catatan (opsional)</label>
                    <textarea id="notes" name="notes" rows="3" class="form-control"></textarea>
                    @error('status')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                    <button class="btn-primary w-full">Lanjutkan status <span aria-hidden="true">→</span></button>
                </form>
                @else
                <p class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">Pesanan telah selesai.</p>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
