<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\DishRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    /**
     * Page d'accueil — fidèle à l'original HTML avec toutes les sections
     */
    #[Route('/', name: 'app_home')]
    public function index(
        DishRepository    $dishRepo,
        CategoryRepository $catRepo,
    ): Response {
        return $this->render('home/index.html.twig', [
            'featured_dishes' => $dishRepo->findFeatured(6),
            'categories'      => $catRepo->findAllOrdered(),
        ]);
    }
}
