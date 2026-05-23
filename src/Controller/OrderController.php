<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Form\OrderType;
use App\Repository\DishRepository;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/commande', name: 'app_order_')]
class OrderController extends AbstractController
{
    private const SESSION_KEY = 'tabouna_cart';

    public function __construct(private readonly RequestStack $requestStack) {}

    /**
     * Récapitulatif + formulaire de commande
     * Accessible seulement aux utilisateurs connectés (IsGranted)
     */
    #[Route('/valider', name: 'checkout')]
    #[IsGranted('ROLE_USER')]
    public function checkout(
        Request                $request,
        DishRepository         $dishRepo,
        EntityManagerInterface $em,
    ): Response {
        $session = $this->requestStack->getSession();
        $cart    = $session->get(self::SESSION_KEY, []);

        if (empty($cart)) {
            $this->addFlash('warning', 'Votre panier est vide.');
            return $this->redirectToRoute('app_cart_index');
        }

        // Construire l'entité Order
        $order = new Order();
        // Pré-remplir l'adresse avec celle du profil
        if ($this->getUser()->getAddress()) {
            $order->setDeliveryAddress($this->getUser()->getAddress());
        }

        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Associer à l'utilisateur connecté
            $order->setCustomer($this->getUser());

            // Créer les OrderItems depuis le panier
            foreach ($cart as $dishId => $qty) {
                $dish = $dishRepo->find($dishId);
                if (!$dish || !$dish->isAvailable()) continue;

                $item = new OrderItem();
                $item->setDish($dish);
                $item->setQuantity($qty);
                $item->setUnitPrice($dish->getPrice()); // snapshot du prix
                $order->addItem($item);
            }

            // Calculer total (avec réduction code promo)
            $order->recalculateTotal();

            // Générer référence unique
            $order->setReference($this->generateReference());

            $em->persist($order);
            $em->flush();

            // Vider le panier après commande
            $session->remove(self::SESSION_KEY);

            $this->addFlash('success', '🎉 Commande ' . $order->getReference() . ' confirmée ! Livraison en 30 min.');

            return $this->redirectToRoute('app_order_confirmation', ['id' => $order->getId()]);
        }

        // Construire preview du panier pour affichage
        $cartItems = [];
        $subtotal  = 0.0;
        foreach ($cart as $dishId => $qty) {
            $dish = $dishRepo->find($dishId);
            if (!$dish) continue;
            $cartItems[] = ['dish' => $dish, 'qty' => $qty, 'sub' => $dish->getPriceFloat() * $qty];
            $subtotal   += $dish->getPriceFloat() * $qty;
        }

        return $this->render('order/checkout.html.twig', [
            'form'       => $form->createView(),
            'cart_items' => $cartItems,
            'subtotal'   => $subtotal,
        ]);
    }

    /**
     * Page de confirmation après commande réussie
     */
    #[Route('/confirmation/{id}', name: 'confirmation')]
    #[IsGranted('ROLE_USER')]
    public function confirmation(Order $order): Response
    {
        // Sécurité : vérifier que la commande appartient à l'utilisateur
        if ($order->getCustomer() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('order/confirmation.html.twig', [
            'order' => $order,
        ]);
    }

    /**
     * Historique des commandes de l'utilisateur connecté
     */
    #[Route('/mes-commandes', name: 'history')]
    #[IsGranted('ROLE_USER')]
    public function history(OrderRepository $orderRepo): Response
    {
        return $this->render('order/history.html.twig', [
            'orders' => $orderRepo->findByCustomerWithItems($this->getUser()),
        ]);
    }

    /**
     * Générer une référence unique lisible
     */
    private function generateReference(): string
    {
        return 'TAB-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
    }
}
