<?php

namespace Modules\CatalogModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use RuntimeException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;
use Modules\CatalogModule\Models\Category;
use Modules\CatalogModule\Models\Product;
use Modules\CatalogModule\Requests\StoreProductRequest;
use Modules\CatalogModule\Requests\UpdateProductRequest;
use Modules\CatalogModule\Exceptions\InsufficientStockException;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categoryId = $request->integer('category');
        $search = trim($request->string('search')->toString());
        $products = Product::query()
            ->where('is_active', true)
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%' . $search . '%'))
            ->when($categoryId > 0, fn ($query) => $query->whereHas(
                'categories',
                fn ($categoryQuery) => $categoryQuery->whereKey($categoryId)
            ))
            ->with('categories')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        $isAdmin = auth()->user()?->roles()->where('slug', 'admin')->exists() ?? false;

        return view('products.index', compact('products', 'categories', 'categoryId', 'search', 'isAdmin'));
    }

    public function create(): View
    {
        return view('products.create', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'product' => null,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $categoryIds = $validated['category_ids'] ?? [];
        unset($validated['category_ids']);
        $imagePath = $request->file('image')?->store('products', 'public');

        if ($request->hasFile('image') && $imagePath === false) {
            throw new RuntimeException('Foto produk gagal disimpan.');
        }

        try {
            DB::transaction(function () use ($validated, $categoryIds, $imagePath): void {
                if ($imagePath !== null) {
                    $validated['image'] = $imagePath;
                }

                $product = Product::create($validated);
                $product->categories()->sync($categoryIds);
            });
        } catch (Throwable $exception) {
            if ($imagePath) {
                $this->deleteImage($imagePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): JsonResponse|Response
    {
        abort_unless($product->is_active, 404);

        if (!request()->expectsJson()) {
            return response()->view('products.show', [
                'product' => $product->load('categories'),
                'isAdmin' => auth()->user()?->roles()->where('slug', 'admin')->exists() ?? false,
            ]);
        }

        return response()->json($product->load('categories'));
    }

    public function edit(Product $product): View
    {
        return view('products.create', [
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'product' => $product->load('categories'),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $categoryIds = $validated['category_ids'] ?? null;
        $syncCategories = array_key_exists('category_ids_present', $validated);
        unset($validated['category_ids']);
        unset($validated['category_ids_present']);
        $oldImage = $product->image;
        $newImage = $request->file('image')?->store('products', 'public');

        if ($request->hasFile('image') && $newImage === false) {
            throw new RuntimeException('Foto produk gagal disimpan.');
        }

        try {
            DB::transaction(function () use ($product, $validated, $categoryIds, $syncCategories, $newImage): void {
                if ($newImage !== null) {
                    $validated['image'] = $newImage;
                }

                $product->update($validated);

                if ($syncCategories) {
                    $product->categories()->sync($categoryIds ?? []);
                }
            });
        } catch (Throwable $exception) {
            if ($newImage) {
                $this->deleteImage($newImage);
            }

            throw $exception;
        }

        if ($newImage && $oldImage) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->image;
        DB::transaction(function () use ($product): void {
            $product->cartItems()->delete();
            $product->delete();
        });

        if ($image) {
            $this->deleteImage($image);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function reduceStock(Product $product, int $quantity): RedirectResponse
    {
        if ($product->stock < $quantity) {
            throw new InsufficientStockException(
                $product->name,
                $product->stock,
                $quantity
            );
        }

        $product->decrement('stock', $quantity);

        return redirect()
            ->route('products.index')
            ->with('success', 'Stok berhasil dikurangi.');
    }

    private function deleteImage(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && !$disk->delete($path)) {
            throw new RuntimeException("Foto produk tidak dapat dihapus: {$path}");
        }
    }
}
