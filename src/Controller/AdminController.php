<?php

namespace App\Controller;

use App\Entity\Order;
use App\Repository\DishRepository;
use App\Repository\OrderRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin', name: 'app_admin_')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    /**
     * Tableau de bord admin
     */
    #[Route('', name: 'dashboard')]
    public function dashboard(
        OrderRepository $orderRepo,
        UserRepository  $userRepo,
        DishRepository  $dishRepo,
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'total_revenue'  => $orderRepo->getTotalRevenue(),
            'orders_by_status' => $orderRepo->countByStatus(),
            'total_users'    => count($userRepo->findAll()),
            'recent_orders'  => $orderRepo->findAllForAdmin(),
            'total_dishes'   => count($dishRepo->findAll()),
        ]);
    }

    /**
     * Liste toutes les commandes
     */
    #[Route('/commandes', name: 'orders')]
    public function orders(OrderRepository $orderRepo): Response
    {
        return $this->render('admin/orders.html.twig', [
            'orders' => $orderRepo->findAllForAdmin(),
        ]);
    }

    /**
     * Changer le statut d'une commande (AJAX)
     */
    #[Route('/commande/{id}/statut', name: 'order_status', methods: ['POST'])]
    public function updateOrderStatus(
        Order                  $order,
        \Symfony\Component\HttpFoundation\Request $request,
        EntityManagerInterface $em,
    ): JsonResponse {
        $status = $request->request->get('status');

        if (!array_key_exists($status, Order::STATUSES)) {
            return $this->json(['error' => 'Statut invalide'], 400);
        }

        $order->setStatus($status);
        $em->flush();

        return $this->json([
            'success' => true,
            'status'  => $status,
            'label'   => Order::STATUSES[$status],
        ]);
    }
}
