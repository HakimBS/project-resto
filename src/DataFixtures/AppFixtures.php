<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Dish;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Fixtures — données de démo Tabouna Express
 * Reproduit exactement les 12 plats du script.js original
 */
class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // ── 1. Catégories ─────────────────────────────────────
        $categories = [];
        foreach ([
            ['Plats principaux', 'plats',    '🍲', 0],
            ['Entrées',          'entrees',   '🥗', 1],
            ['Soupes',           'soupes',    '🍜', 2],
            ['Desserts',         'desserts',  '🍮', 3],
        ] as [$name, $slug, $icon, $order]) {
            $cat = new Category();
            $cat->setName($name)->setSlug($slug)->setIcon($icon)->setSortOrder($order);
            $manager->persist($cat);
            $categories[$slug] = $cat;
        }

        // ── 2. Plats (identiques au menuData JS) ──────────────
        $dishes = [
            ['Couscous au Mouton',   'Couscous fin, mijoté avec viande de mouton, légumes de saison et bouillon épicé.',             18, 'https://ffcuisine.fr/wp-content/uploads/2025/04/1745397302-couscous-au-mouton-recette-traditionnelle-a-decouvrir-1024x585.jpg',                                                    'plats',    'Best Seller', 4.9, 284, true],
            ['Brik à l\'Oeuf',       'Crêpe croustillante farcie d\'un oeuf coulant, thon, câpres et persil.',                        6,  'https://assets.afcdn.com/recipe/20170531/48511_w1024h768c1cx2880cy1920.jpg',                                                                                                      'entrees',  'Populaire',   4.8, 156, true],
            ['Lablabi',              'Soupe de pois chiches à la harissa, cumin, pain rassis et huile d\'olive.',                      8,  'https://www.themediterraneandish.com/wp-content/uploads/2023/02/Lablabi-recipe-4.jpg',                                                                                          'soupes',   null,          4.7, 98,  true],
            ['Ojja Merguez',         'Oeufs brouillés en sauce tomate pimentée avec des merguez grillées.',                           14, 'https://www.socopa.fr/wp-content/uploads/2025/03/Ojja-Merguez-Recette-Traditionnelle-Tunisienne.jpg',                                                                            'plats',    null,          4.6, 73,  false],
            ['Fricassée Tunisienne', 'Sandwich de pain artisanal tunisien garni de thon, harissa, câpres, olives.',                   5,  'https://www.tunisienumerique.com/wp-content/uploads/2020/03/makloub.jpg',                                                                                                        'entrees',  'Nouveau',     4.5, 42,  false],
            ['Chorba Frik',          'Soupe traditionnelle au blé vert concassé, viande d\'agneau et tomates.',                       9,  'https://www.amourdecuisine.fr/wp-content/uploads/2015/06/Chorba-frik.jpg',                                                                                                      'soupes',   null,          4.8, 127, true],
            ['Salade Mechouia',      'Salade grillée de tomates, poivrons, piments, ail et thon.',                                    10, 'https://revistamenu.com.br/wp-content/uploads/sites/24/2025/01/mechouia.jpg',                                                                                                    'entrees',  null,          4.7, 89,  false],
            ['Makroudh',             'Gâteau semoule fourré de dattes, frit et imprégné de miel fleur d\'oranger.',                   4,  'https://www.bennasafi.com/media/large/1556931864_photo.makroudh.02.jpg',                                                                                                        'desserts', 'Maison',      4.9, 201, true],
            ['Tajine Tunisien',      'Gratin aux oeufs, viande hachée, fromage et persil, une institution.',                          16, 'https://i.pinimg.com/originals/f9/80/e1/f980e1f581aa411304e7362cf371e90e.jpg',                                                                                                  'plats',    null,          4.6, 65,  false],
            ['Baklawa',              'Pâtisserie feuilletée aux pistaches et amandes, sirop de fleur d\'oranger.',                     3,  'https://falasteenifoodie.com/wp-content/uploads/2023/02/walnut-baklava-recipe.jpeg',                                                                                            'desserts', 'Populaire',   4.8, 178, true],
            ['Kamounia',             'Ragoût de foie de veau aux épices, cumin et tomates fraîches.',                                 13, 'https://voyage-tunisie.info/wp-content/uploads/2017/12/Kammounia-1-768x577.jpg',                                                                                                 'plats',    null,          4.5, 54,  false],
            ['Mlabbes Douceurs',     'Amandes enrobées de sucre coloré, la friandise tunisienne par excellence.',                     5,  'http://masmoudi.tn/cdn/shop/articles/Le-Mlabes_1024x1024.jpg?v=1676966765',                                                                                                     'desserts', null,          4.4, 31,  false],
        ];

        foreach ($dishes as $i => [$name, $desc, $price, $img, $cat, $badge, $rating, $reviews, $featured]) {
            $dish = new Dish();
            $dish->setName($name)
                 ->setDescription($desc)
                 ->setPrice((string)$price)
                 ->setImageUrl($img)
                 ->setCategory($categories[$cat])
                 ->setBadge($badge)
                 ->setRating((string)$rating)
                 ->setReviewCount($reviews)
                 ->setIsAvailable(true)
                 ->setIsFeatured($featured)
                 ->setSortOrder($i);
            $manager->persist($dish);
        }

        // ── 3. Utilisateurs de démo ───────────────────────────

        // Admin
        $admin = new User();
        $admin->setEmail('admin@tabouna.tn')
              ->setFullName('Admin Tabouna')
              ->setPhone('+216 71 000 000')
              ->setRoles(['ROLE_ADMIN'])
              ->setIsVerified(true)
              ->setPassword($this->hasher->hashPassword($admin, 'Admin@1234'));
        $manager->persist($admin);

        // Client démo
        $client = new User();
        $client->setEmail('ahmed@example.com')
               ->setFullName('Ahmed Ben Salah')
               ->setPhone('+216 55 123 456')
               ->setAddress('12 Rue de la République, Tunis Centre')
               ->setRoles(['ROLE_USER'])
               ->setIsVerified(true)
               ->setPassword($this->hasher->hashPassword($client, 'Ahmed@1234'));
        $manager->persist($client);

        $manager->flush();
    }
}
