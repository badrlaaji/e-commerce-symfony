<?php

namespace App\Cart;

use App\Entity\Product;

class ApiCart implements CartInterface
{
    public function add(Product $product, int $quantity): void
    {
        dd('ApiCart::add - ' . $product->getName() . ' x' . $quantity);
    }

    public function remove(int $productId): void
    {
        dd('ApiCart::remove - productId: ' . $productId);
    }

    public function getItems(): array
    {
        dd('ApiCart::getItems');
    }

    public function clear(): void
    {
        dd('ApiCart::clear');
    }
}
