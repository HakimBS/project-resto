<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\DishRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MenuController extends AbstractController
{
    /**
     * Page menu principale — tous les plats avec onglets par catégorie
     */
    #[Route('/menu', name: 'app_menu')]
    public function index(
        DishRepository     $dishRepo,
        CategoryRepository $catRepo,
    ): Response {
        return $this->render('menu/index.html.twig', [
            'dishes'     => $dishRepo->findAvailableWithCategory(),
            'categories' => $catRepo->findAllOrdered(),
        ]);
    }

    /**
     * API JSON — filtre les plats par catégorie (appelé en AJAX)
     */
    #[Route('/menu/filter/{slug}', name: 'app_menu_filter', methods: ['GET'])]
    public function filter(
        string             $slug,
        DishRepository     $dishRepo,
        CategoryRepository $catRepo,
    ): JsonResponse {
        if ($slug === 'all') {
            $dishes = $dishRepo->findAvailableWithCategory();
        } else {
            $category = $catRepo->findOneBy(['slug' => $slug]);
            if (!$category) {
                return $this->json(['error' => 'Catégorie introuvable'], 404);
            }
            $dishes = $dishRepo->findByCategory($category);
        }

        $data = array_map(fn($d) => [
            'id'          => $d->getId(),
            'name'        => $d->getName(),
            'description' => $d->getDescription(),
            'price'       => $d->getPriceFloat(),
            'imageUrl'    => $d->getImageUrl(),
            'badge'       => $d->getBadge(),
            'rating'      => $d->getRatingFloat(),
            'reviewCount' => $d->getReviewCount(),
            'category'    => $d->getCategory()->getName(),
        ], $dishes);

        return $this->json($data);
    }

    /**
     * Recherche de plats par mot-clé
     */
    #[Route('/menu/search', name: 'app_menu_search', methods: ['GET'])]
    public function search(
        Request        $request,
        DishRepository $dishRepo,
    ): Response {
        $keyword = $request->query->get('q', '');
        $dishes  = $keyword ? $dishRepo->searchByKeyword($keyword) : [];

        return $this->render('menu/search.html.twig', [
            'dishes'  => $dishes,
            'keyword' => $keyword,
        ]);
    }
}
