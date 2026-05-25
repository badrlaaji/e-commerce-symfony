<?php

namespace App\Cart;

use App\Entity\Product;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    public function __construct(private RequestStack $requestStack) {}

    public function add(Product $product, int $quantity): void
    {
        $panier = $this->requestStack->getSession()->get('cart', []);
        $id = $product->getId();

        if (isset($panier[$id])) {
            $panier[$id]['quantity'] += $quantity;
        } else {
            $panier[$id] = [
                'productId' => $id,
                'name'      => $product->getName(),
                'price'     => $product->getPrice(),
                'quantity'  => $quantity,
            ];
        }

        $this->requestStack->getSession()->set('cart', $panier);
    }

    public function remove(int $productId): void
    {
        $panier = $this->requestStack->getSession()->get('cart', []);
        unset($panier[$productId]);
        $this->requestStack->getSession()->set('cart', $panier);
    }

    public function getItems(): array
    {
        return $this->requestStack->getSession()->get('cart', []);
    }

    public function clear(): void
    {
        $this->requestStack->getSession()->set('cart', []);
    }
}
