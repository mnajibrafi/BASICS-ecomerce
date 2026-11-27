<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0B3D42]/55">Katalog / Kategori</p>
            <h1 class="mt-1 text-2xl font-semibold text-[#0B3D42]">{{ $category ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl">
            <form method="POST" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="surface-card space-y-5 p-6 sm:p-8">
                @csrf
                @if ($category)
                @method('PUT')
                @endif
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#17383A]">Nama kategori</label>
                    <input id="name" name="name" value="{{ old('name', $category?->name) }}" required class="form-control">
                    @error('name')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="slug" class="mb-2 block text-sm font-semibold text-[#17383A]">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $category?->slug) }}" required class="form-control">
                    @error('slug')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-[#17383A]">Deskripsi</label>
                    <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $category?->description) }}</textarea>
                    @error('description')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="parent_id" class="mb-2 block text-sm font-semibold text-[#17383A]">Kategori induk</label>
                    <select id="parent_id" name="parent_id" class="form-control">
                        <option value="">Tanpa induk</option>
                        @foreach ($parentCategories as $parentCategory)
                        <option value="{{ $parentCategory->id }}" @selected((string) old('parent_id', $category?->parent_id) === (string) $parentCategory->id)>{{ $parentCategory->name }}</option>
                        @endforeach
                    </select>
                </div>
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-3 rounded-xl bg-[#9FC0BD]/15 p-4">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-[#0B3D42]/25 text-[#0B3D42] focus:ring-[#0B3D42]/30" @checked(old('is_active', $category?->is_active ?? true))>
                    <span class="text-sm font-medium text-[#17383A]">Kategori aktif</span>
                </label>
                <div class="flex flex-wrap gap-3 pt-1">
                    <button class="btn-primary">Simpan kategori</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
