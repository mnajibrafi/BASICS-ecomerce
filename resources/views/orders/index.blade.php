<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Belanja Anda</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">Riwayat Pesanan</h1>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl space-y-5">
            @if (session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @forelse ($orders as $order)
                @php($statusClasses = match ($order->status->value) {
                    'menunggu_pembayaran' => 'bg-amber-50 text-amber-800 ring-amber-200',
                    'di_gudang' => 'bg-sky-50 text-sky-800 ring-sky-200',
                    'di_jalan' => 'bg-violet-50 text-violet-800 ring-violet-200',
                    default => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
                })
                <a href="{{ route('orders.show', $order) }}" class="surface-card group block p-5 transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-[#0B3D42]">{{ $order->order_number }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ $order->ordered_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses }}">{{ str_replace('_', ' ', $order->status->value) }}</span>
                    </div>
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-[#0B3D42]/10 pt-4 text-sm">
                        <span class="text-gray-500">{{ $order->items->sum('quantity') }} item</span>
                        <span class="font-semibold text-[#0B3D42]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <p class="mt-4 text-xs font-semibold text-[#0B3D42]/70 group-hover:text-[#0B3D42]">Lacak pesanan <span aria-hidden="true">→</span></p>
                </a>
            @empty
                <div class="surface-card px-6 py-14 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#9FC0BD]/20 text-2xl text-[#0B3D42]" aria-hidden="true">⌁</span>
                    <h2 class="mt-4 font-semibold text-[#0B3D42]">Belum ada pesanan.</h2>
                    <p class="mt-2 text-sm text-gray-500">Pesanan Anda akan tampil di sini setelah checkout.</p>
                    <a href="{{ route('products.index') }}" class="btn-primary mt-5">Mulai belanja</a>
                </div>
            @endforelse
            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>
