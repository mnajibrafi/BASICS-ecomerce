<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Transaksi</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">Pesanan Masuk</h1>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-5">
            <form method="GET" class="surface-card flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
                <label for="status" class="text-sm font-semibold text-[#0B3D42]">Filter status</label>
                <select id="status" name="status" class="form-control sm:max-w-xs">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ str_replace('_', ' ', $status->value) }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button class="btn-primary">Terapkan</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Reset</a>
                </div>
            </form>
            <div class="surface-card overflow-hidden">
                <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0B3D42]/10">
                    <thead class="bg-[#9FC0BD]/15 text-left text-xs font-semibold uppercase tracking-wide text-[#0B3D42]/70">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4">Pesanan</th>
                            <th class="whitespace-nowrap px-5 py-4">Pelanggan</th>
                            <th class="whitespace-nowrap px-5 py-4">Tanggal</th>
                            <th class="whitespace-nowrap px-5 py-4">Status</th>
                            <th class="whitespace-nowrap px-5 py-4">Total</th>
                            <th class="whitespace-nowrap px-5 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0B3D42]/5 text-sm">
                        @forelse ($orders as $order)
                        @php($statusClasses = match ($order->status->value) {
                            'menunggu_pembayaran' => 'bg-amber-50 text-amber-800 ring-amber-200',
                            'di_gudang' => 'bg-sky-50 text-sky-800 ring-sky-200',
                            'di_jalan' => 'bg-violet-50 text-violet-800 ring-violet-200',
                            default => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
                        })
                        <tr class="transition hover:bg-[#9FC0BD]/10">
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#0B3D42]">{{ $order->order_number }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-medium text-gray-800">{{ $order->user->name }}</span>
                                <span class="mt-1 block text-xs text-gray-500">{{ $order->user->email }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $order->ordered_at->format('d M Y, H:i') }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses }}">{{ str_replace('_', ' ', $order->status->value) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-4"><a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-[#0B3D42] hover:underline">Detail <span aria-hidden="true">→</span></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-gray-500">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>
