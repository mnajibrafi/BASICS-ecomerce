<?php

namespace Modules\OrderModule\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\CatalogModule\Models\Product;
use Modules\OrderModule\Models\CartItem;
use Modules\OrderModule\Requests\AddCartItemRequest;
use Modules\OrderModule\Requests\UpdateCartItemRequest;

class CartController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $cartItems = $request->user()->cartItems()->with('product')->orderBy('product_id')->get();

        return $request->expectsJson()
            ? response()->json($cartItems)
            : view('cart.index', compact('cartItems'));
    }

    public function store(AddCartItemRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $product = Product::query()->available()->findOrFail($validated['product_id']);
        $cartItem = CartItem::query()->firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);
        $quantity = $cartItem->quantity + $validated['quantity'];

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok {$product->name} hanya tersisa {$product->stock}.",
            ]);
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return $request->expectsJson()
            ? response()->json($cartItem->load('product'), $cartItem->wasRecentlyCreated ? 201 : 200)
            : redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(UpdateCartItemRequest $request, Product $product): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $cartItem = $request->user()->cartItems()->whereBelongsTo($product)->firstOrFail();

        if (!$product->isInStock($validated['quantity'])) {
            throw ValidationException::withMessages([
                'quantity' => "Stok {$product->name} hanya tersisa {$product->stock}.",
            ]);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return $request->expectsJson()
            ? response()->json($cartItem->fresh('product'))
            : redirect()->route('cart.index')->with('success', 'Jumlah produk diperbarui.');
    }

    public function destroy(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $request->user()->cartItems()->whereBelongsTo($product)->firstOrFail()->delete();

        return $request->expectsJson()
            ? response()->json(status: 204)
            : redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
