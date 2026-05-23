<?php

namespace App\Repository;

use App\Entity\Category;
use App\Entity\Dish;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Dish>
 */
class DishRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Dish::class);
    }

    /**
     * Plats disponibles avec leur catégorie (une seule requête JOIN)
     */
    public function findAvailableWithCategory(): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.category', 'c')
            ->addSelect('c')
            ->where('d.isAvailable = true')
            ->orderBy('d.sortOrder', 'ASC')
            ->addOrderBy('d.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Plats d'une catégorie spécifique
     */
    public function findByCategory(Category $category): array
    {
        return $this->createQueryBuilder('d')
            ->where('d.category = :cat')
            ->andWhere('d.isAvailable = true')
            ->setParameter('cat', $category)
            ->orderBy('d.sortOrder', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Plats mis en avant (featured) pour la page d'accueil
     */
    public function findFeatured(int $limit = 6): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.category', 'c')
            ->addSelect('c')
            ->where('d.isFeatured = true')
            ->andWhere('d.isAvailable = true')
            ->orderBy('d.rating', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche full-text basique par nom ou description
     */
    public function searchByKeyword(string $keyword): array
    {
        return $this->createQueryBuilder('d')
            ->join('d.category', 'c')
            ->addSelect('c')
            ->where('d.name LIKE :kw OR d.description LIKE :kw')
            ->andWhere('d.isAvailable = true')
            ->setParameter('kw', '%' . $keyword . '%')
            ->orderBy('d.rating', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
