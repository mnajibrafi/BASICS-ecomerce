<?php

namespace Modules\CatalogModule\Services;

use Modules\CatalogModule\Exceptions\InsufficientStockException;
use Modules\CatalogModule\Models\Product;
use Modules\Shared\Contracts\ProductServiceInterface;

class ProductService implements ProductServiceInterface
{
    public function reserveForOrder(int $productId, int $quantity): ?array
    {
        $product = Product::query()->lockForUpdate()->find($productId);

        if (!$product) {
            return null;
        }

        if (!$product->isInStock($quantity)) {
            throw new InsufficientStockException($product->name, $product->stock, $quantity);
        }

        $product->decrement('stock', $quantity);

        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (string) $product->price,
        ];
    }
}