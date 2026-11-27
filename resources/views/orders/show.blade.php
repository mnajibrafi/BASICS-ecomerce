<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Lacak pesanan</p>
                <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">{{ $order->order_number }}</h1>
            </div>
            <a href="{{ route('orders.index') }}" class="btn-secondary">← Kembali ke riwayat</a>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[1.4fr_1fr]">
            <section class="surface-card space-y-6 p-5 sm:p-7">
                @php($statusClasses = match ($order->status->value) {
                    'menunggu_pembayaran' => 'bg-amber-50 text-amber-800 ring-amber-200',
                    'di_gudang' => 'bg-sky-50 text-sky-800 ring-sky-200',
                    'di_jalan' => 'bg-violet-50 text-violet-800 ring-violet-200',
                    default => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
                })
                <div class="flex flex-wrap items-start justify-between gap-3 rounded-2xl bg-[#9FC0BD]/15 p-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Status pesanan</p>
                        <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses }}">{{ str_replace('_', ' ', $order->status->value) }}</span>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Dibuat</p>
                        <p class="mt-2 text-sm font-medium text-gray-700">{{ $order->ordered_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                @php($statusSteps = \Modules\OrderModule\Enums\OrderStatus::cases())
                @php($currentStep = array_search($order->status, $statusSteps, true))
                <div>
                    <h2 class="mb-5 font-semibold text-[#0B3D42]">Progres pesanan</h2>
                    <ol class="border-s-2 border-[#9FC0BD]/70">
                        @foreach ($statusSteps as $index => $statusStep)
                            @php($stepComplete = $index <= $currentStep)
                            <li class="relative pb-7 ps-7 last:pb-0">
                                <span class="absolute -start-[0.58rem] top-0 flex h-4 w-4 items-center justify-center rounded-full border-2 border-white {{ $stepComplete ? 'bg-[#0B3D42] ring-2 ring-[#9FC0BD]' : 'bg-[#9FC0BD]/40 ring-2 ring-white' }}">
                                    @if ($index < $currentStep)<span class="text-[9px] font-bold text-white">✓</span>@endif
                                </span>
                                <p class="font-semibold {{ $stepComplete ? 'text-[#0B3D42]' : 'text-gray-400' }}">{{ str_replace('_', ' ', $statusStep->value) }}</p>
                                @if ($index === $currentStep)
                                    <p class="mt-1 text-xs font-medium text-[#0B3D42]/65">Status saat ini</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="border-t border-[#0B3D42]/10 pt-5">
                    <h2 class="mb-4 font-semibold text-[#0B3D42]">Pembaruan pesanan</h2>
                    <ol class="space-y-4">
                        @foreach ($order->statusHistories as $history)
                            <li class="rounded-xl bg-[#9FC0BD]/10 p-4">
                                <p class="font-semibold capitalize text-[#0B3D42]">{{ str_replace('_', ' ', $history->status) }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ $history->created_at->format('d M Y, H:i') }}</p>
                                @if ($history->notes)<p class="mt-2 text-sm text-gray-600">{{ $history->notes }}</p>@endif
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            <aside class="surface-card h-fit space-y-5 p-5 sm:sticky sm:top-24 sm:p-6">
                <h2 class="font-semibold text-[#0B3D42]">Rincian pesanan</h2>
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-4 border-b border-[#0B3D42]/5 pb-3 text-sm">
                        <span class="text-gray-600">{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span class="whitespace-nowrap font-medium text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="border-t border-[#0B3D42]/10 pt-4 text-sm">
                    <p class="flex justify-between gap-3"><span class="text-gray-500">Pembayaran</span><span class="font-medium capitalize text-gray-800">{{ str_replace('_', ' ', $order->payment_method) }}</span></p>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-gray-500">Alamat pengiriman</p>
                    <p class="mt-2 whitespace-pre-line leading-6 text-gray-600">{{ $order->shipping_address }}</p>
                </div>
                <div class="flex justify-between border-t border-[#0B3D42]/10 pt-4 font-semibold text-[#0B3D42]">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
