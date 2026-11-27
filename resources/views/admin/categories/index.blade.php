<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Katalog</p>
                <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">Kelola Kategori</h1>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn-primary">Tambah kategori <span aria-hidden="true">＋</span></a>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-5">
            @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            <div class="surface-card overflow-hidden">
                <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#0B3D42]/10">
                    <thead class="bg-[#9FC0BD]/15 text-left text-xs font-semibold uppercase tracking-wide text-[#0B3D42]/70">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4">Nama</th>
                            <th class="whitespace-nowrap px-5 py-4">Slug</th>
                            <th class="whitespace-nowrap px-5 py-4">Induk</th>
                            <th class="whitespace-nowrap px-5 py-4">Produk</th>
                            <th class="whitespace-nowrap px-5 py-4">Status</th>
                            <th class="whitespace-nowrap px-5 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0B3D42]/5 text-sm">
                        @forelse ($categories as $category)
                        <tr class="transition hover:bg-[#9FC0BD]/10">
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#0B3D42]">{{ $category->name }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-gray-500">{{ $category->slug }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $category->parent?->name ?? '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $category->products_count }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex items-center gap-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="font-semibold text-[#0B3D42] hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="font-semibold text-red-700 hover:underline">Hapus</button>
                                </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-gray-500">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
            <div>{{ $categories->links() }}</div>
        </div>
    </div>
</x-app-layout>
