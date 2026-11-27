<?php

namespace Modules\Shared\Contracts;

interface ProductServiceInterface
{
    /**
     * Lock a product row, reserve stock, and return its checkout price snapshot.
     *
     * @return array{id: int, name: string, price: string}|null
     */
    public function reserveForOrder(int $productId, int $quantity): ?array;
}