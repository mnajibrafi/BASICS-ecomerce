<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Profil pelanggan</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">Alamat Pengiriman</h1>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[0.9fr_1.1fr]">
            <form method="POST" action="{{ route('addresses.store') }}" class="surface-card h-fit space-y-4 p-5 sm:p-6">
                @csrf
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#0B3D42]/55">Alamat baru</p>
                    <h2 class="mt-1 text-lg font-semibold text-[#0B3D42]">Tambah alamat</h2>
                </div>
                @foreach (['recipient_name' => 'Nama penerima', 'phone' => 'Nomor telepon', 'address_line' => 'Alamat lengkap', 'city' => 'Kota', 'province' => 'Provinsi', 'postal_code' => 'Kode pos'] as $field => $label)
                    <div>
                        <label for="{{ $field }}" class="mb-2 block text-sm font-semibold text-[#17383A]">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" required class="form-control">
                        @error($field)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <label class="flex items-center gap-3 rounded-xl bg-[#9FC0BD]/15 p-4">
                    <input type="checkbox" name="is_default" value="1" class="rounded border-[#0B3D42]/25 text-[#0B3D42] focus:ring-[#0B3D42]/30" @checked(old('is_default'))>
                    <span class="text-sm font-medium text-[#17383A]">Jadikan alamat utama</span>
                </label>
                <button class="btn-primary w-full">Simpan alamat <span aria-hidden="true">→</span></button>
            </form>

            <section class="space-y-4">
                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
                @endif
                @forelse ($addresses as $address)
                    <form method="POST" action="{{ route('addresses.update', $address) }}" class="surface-card space-y-4 p-5 sm:p-6">
                        @csrf
                        @method('PUT')
                        <div class="flex items-start justify-between gap-3 border-b border-[#0B3D42]/10 pb-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#0B3D42]/55">Alamat tersimpan</p>
                                <h2 class="mt-1 font-semibold text-[#0B3D42]">{{ $address->recipient_name }}</h2>
                            </div>
                            @if ($address->is_default)
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Utama</span>
                            @endif
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach (['recipient_name' => 'Nama penerima', 'phone' => 'Nomor telepon', 'address_line' => 'Alamat lengkap', 'city' => 'Kota', 'province' => 'Provinsi', 'postal_code' => 'Kode pos'] as $field => $label)
                                <div class="{{ $field === 'address_line' ? 'sm:col-span-2' : '' }}">
                                    <label for="{{ $field }}-{{ $address->id }}" class="mb-2 block text-xs font-semibold text-gray-600">{{ $label }}</label>
                                    <input id="{{ $field }}-{{ $address->id }}" name="{{ $field }}" value="{{ $address->$field }}" required class="form-control">
                                </div>
                            @endforeach
                        </div>
                        <label class="flex items-center gap-3 rounded-xl bg-[#9FC0BD]/15 p-3">
                            <input type="checkbox" name="is_default" value="1" class="rounded border-[#0B3D42]/25 text-[#0B3D42] focus:ring-[#0B3D42]/30" @checked($address->is_default)>
                            <span class="text-sm font-medium text-[#17383A]">Jadikan alamat utama</span>
                        </label>
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#0B3D42]/10 pt-4">
                            <button class="btn-secondary">Simpan perubahan</button>
                            <button type="submit" form="delete-address-{{ $address->id }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50">Hapus alamat</button>
                        </div>
                    </form>
                    <form id="delete-address-{{ $address->id }}" method="POST" action="{{ route('addresses.destroy', $address) }}">
                        @csrf
                        @method('DELETE')
                    </form>
                @empty
                    <div class="surface-card px-6 py-12 text-center">
                        <h2 class="font-semibold text-[#0B3D42]">Belum ada alamat tersimpan.</h2>
                        <p class="mt-2 text-sm text-gray-500">Tambahkan alamat agar checkout lebih praktis.</p>
                    </div>
                @endforelse
            </section>
        </div>
    </div>
</x-app-layout>
