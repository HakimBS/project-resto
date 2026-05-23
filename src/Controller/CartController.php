<?php

namespace App\Controller;

use App\Repository\DishRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * CartController — Panier stocké en SESSION Symfony
 * Format session: ['cart' => [ dishId => qty, ... ]]
 */
#[Route('/panier', name: 'app_cart_')]
class CartController extends AbstractController
{
    private const SESSION_KEY = 'tabouna_cart';

    public function __construct(private readonly RequestStack $requestStack) {}

    private function getSession()
    {
        return $this->requestStack->getSession();
    }

    private function getCart(): array
    {
        return $this->getSession()->get(self::SESSION_KEY, []);
    }

    private function saveCart(array $cart): void
    {
        $this->getSession()->set(self::SESSION_KEY, $cart);
    }

    /**
     * Afficher le panier
     */
    #[Route('', name: 'index')]
    public function index(DishRepository $dishRepo): Response
    {
        $cartData = $this->buildCartData($dishRepo);

        return $this->render('order/cart.html.twig', [
            'cart_items' => $cartData['items'],
            'total'      => $cartData['total'],
        ]);
    }

    /**
     * Ajouter un plat au panier (AJAX)
     */
    #[Route('/ajouter/{id}', name: 'add', methods: ['POST'])]
    public function add(int $id, DishRepository $dishRepo): JsonResponse
    {
        $dish = $dishRepo->find($id);
        if (!$dish || !$dish->isAvailable()) {
            return $this->json(['error' => 'Plat non disponible'], 404);
        }

        $cart = $this->getCart();
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        $this->saveCart($cart);

        return $this->json([
            'message'    => $dish->getName() . ' ajouté au panier !',
            'cart_count' => array_sum($cart),
            'dish_name'  => $dish->getName(),
        ]);
    }

    /**
     * Mettre à jour la quantité (AJAX)
     */
    #[Route('/modifier/{id}', name: 'update', methods: ['POST'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $qty  = (int) $request->request->get('qty', 1);
        $cart = $this->getCart();

        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = $qty;
        }

        $this->saveCart($cart);

        return $this->json([
            'cart_count' => array_sum($cart),
            'success'    => true,
        ]);
    }

    /**
     * Supprimer un plat du panier (AJAX)
     */
    #[Route('/supprimer/{id}', name: 'remove', methods: ['POST'])]
    public function remove(int $id): JsonResponse
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        $this->saveCart($cart);

        return $this->json(['cart_count' => array_sum($cart), 'success' => true]);
    }

    /**
     * Vider le panier
     */
    #[Route('/vider', name: 'clear', methods: ['POST'])]
    public function clear(): JsonResponse
    {
        $this->saveCart([]);
        return $this->json(['success' => true, 'cart_count' => 0]);
    }

    /**
     * API — état du panier pour mise à jour dynamique de l'UI
     */
    #[Route('/data', name: 'data', methods: ['GET'])]
    public function cartData(DishRepository $dishRepo): JsonResponse
    {
        return $this->json($this->buildCartData($dishRepo));
    }

    /**
     * Helper — construire les données du panier avec les infos des plats
     */
    private function buildCartData(DishRepository $dishRepo): array
    {
        $cart  = $this->getCart();
        $items = [];
        $total = 0.0;

        foreach ($cart as $dishId => $qty) {
            $dish = $dishRepo->find($dishId);
            if (!$dish) continue;

            $subtotal = $dish->getPriceFloat() * $qty;
            $total   += $subtotal;

            $items[] = [
                'id'        => $dish->getId(),
                'name'      => $dish->getName(),
                'price'     => $dish->getPriceFloat(),
                'qty'       => $qty,
                'subtotal'  => $subtotal,
                'imageUrl'  => $dish->getImageUrl(),
            ];
        }

        return [
            'items'      => $items,
            'total'      => $total,
            'cart_count' => array_sum($cart),
        ];
    }
}
