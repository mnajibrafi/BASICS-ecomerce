<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Manajemen katalog</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">{{ $product ? __('Perbarui Produk') : __('Tambah Produk') }}</h1>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl">
            <div class="surface-card overflow-hidden">
                <div class="p-6 sm:p-8">
                    @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ $product ? route('products.update', $product) : route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @if ($product)
                        @method('PUT')
                        @endif

                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-[#17383A]">Nama Produk</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product?->name) }}" required class="form-control">
                            @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="slug" class="mb-2 block text-sm font-semibold text-[#17383A]">Slug</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $product?->slug) }}" required class="form-control">
                            @error('slug')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sku" class="mb-2 block text-sm font-semibold text-[#17383A]">SKU</label>
                            <input type="text" name="sku" id="sku" value="{{ old('sku', $product?->sku) }}" required class="form-control">
                            @error('sku')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="price" class="mb-2 block text-sm font-semibold text-[#17383A]">Harga</label>
                            <input type="number" name="price" id="price" min="0.01" step="0.01" value="{{ old('price', $product?->price) }}" required class="form-control">
                            @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="stock" class="mb-2 block text-sm font-semibold text-[#17383A]">Stok</label>
                            <input type="number" name="stock" id="stock" min="0" value="{{ old('stock', $product?->stock) }}" required class="form-control">
                            @error('stock')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="mb-2 block text-sm font-semibold text-[#17383A]">Deskripsi</label>
                            <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $product?->description) }}</textarea>
                            @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="image" class="mb-2 block text-sm font-semibold text-[#17383A]">Foto Produk</label>
                            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="form-control file:mr-4 file:rounded-lg file:border-0 file:bg-[#9FC0BD]/25 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#0B3D42]">
                            @if ($product?->image)
                            <div class="mt-4 flex items-center gap-4 rounded-xl bg-[#9FC0BD]/15 p-3">
                                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="h-20 w-16 rounded-lg object-cover">
                                <p class="text-sm text-gray-600">Foto saat ini</p>
                            </div>
                            @endif
                            @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <fieldset class="rounded-2xl border border-[#0B3D42]/10 p-4">
                            <legend class="px-2 text-sm font-semibold text-[#17383A]">Kategori</legend>
                            @if ($product)
                            <input type="hidden" name="category_ids_present" value="1">
                            @endif
                            @foreach ($categories as $category)
                            <label class="flex items-center gap-3 rounded-xl px-2 py-2 text-sm text-gray-700 transition hover:bg-[#9FC0BD]/10">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" class="rounded border-[#0B3D42]/25 text-[#0B3D42] focus:ring-[#0B3D42]/30"
                                    @checked(in_array($category->id, old('category_ids', $product?->categories->modelKeys() ?? [])))>
                                <span>{{ $category->name }}</span>
                            </label>
                            @endforeach
                            @error('category_ids.*')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div class="flex flex-wrap gap-3 border-t border-[#0B3D42]/10 pt-5">
                            <button type="submit" class="btn-primary">{{ $product ? 'Perbarui produk' : 'Simpan produk' }}</button>
                            <a href="{{ route('products.index') }}" class="btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>