<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(ProductRepository $productRepository): Response
    {
        $produits = $productRepository->findAll();

        return $this->render('home.html.twig', [
            'produits' => $produits,
        ]);
    }

    #[Route('/product/{id}', name: 'product_details')]
    public function productDetails(int $id, ProductRepository $productRepository): Response
    {
        $produit = $productRepository->find($id);

        if (!$produit) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        return $this->render('product_details.html.twig', [
            'produit' => $produit,
        ]);
    }

    #[Route('/categories', name: 'categories')]
    public function categories(CategoryRepository $categoryRepository): Response
    {
        $categories = $categoryRepository->findAll();

        return $this->render('categories.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/category/{id}', name: 'products_by_category')]
    public function productsByCategory(int $id, CategoryRepository $categoryRepository): Response
    {
        $categorie = $categoryRepository->find($id);

        if (!$categorie) {
            throw $this->createNotFoundException('Catégorie introuvable');
        }

        return $this->render('products_by_category.html.twig', [
            'categorie' => $categorie,
            'produits'  => $categorie->getProducts(),
        ]);
    }

    #[Route('/cart', name: 'cart')]
    public function cart(CartHandler $cartHandler): Response
    {
        $items = $cartHandler->getItems();
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $this->render('cart.html.twig', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'add_to_cart', methods: ['POST'])]
    public function addToCart(int $id, Request $request, ProductRepository $productRepository, CartHandler $cartHandler): Response
    {
        $produit = $productRepository->find($id);

        if (!$produit) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        $quantity = (int) $request->request->get('quantity', 1);
        $cartHandler->add($produit, $quantity);

        $this->addFlash('success', $produit->getName() . ' ajouté au panier !');

        return $this->redirectToRoute('cart');
    }

    #[Route('/cart/remove/{id}', name: 'remove_from_cart')]
    public function removeFromCart(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->remove($id);

        return $this->redirectToRoute('cart');
    }

    #[Route('/profile', name: 'profile')]
    public function profile(): Response
    {
        return $this->render('profile.html.twig');
    }
}
