<?php

namespace App\Entity;

use App\Repository\OrderItemRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: OrderItemRepository::class)]
class OrderItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Relation Many-to-One : item → commande parente */
    #[ORM\ManyToOne(inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Order $order = null;

    /** Relation Many-to-One : item → plat */
    #[ORM\ManyToOne(inversedBy: 'orderItems')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Dish $dish = null;

    #[ORM\Column]
    #[Assert\Positive]
    private int $quantity = 1;

    /** Prix unitaire au moment de la commande (historique prix) */
    #[ORM\Column(type: Types::DECIMAL, precision: 8, scale: 3)]
    private ?string $unitPrice = null;

    // ── Getters / Setters ──────────────────────────
    public function getId(): ?int { return $this->id; }

    public function getOrder(): ?Order { return $this->order; }
    public function setOrder(?Order $order): static { $this->order = $order; return $this; }

    public function getDish(): ?Dish { return $this->dish; }
    public function setDish(?Dish $dish): static { $this->dish = $dish; return $this; }

    public function getQuantity(): int { return $this->quantity; }
    public function setQuantity(int $qty): static { $this->quantity = $qty; return $this; }

    public function getUnitPrice(): ?string { return $this->unitPrice; }
    public function getUnitPriceFloat(): float { return (float) $this->unitPrice; }
    public function setUnitPrice(string $price): static { $this->unitPrice = $price; return $this; }

    /** Sous-total : quantité × prix unitaire */
    public function getSubtotal(): float
    {
        return $this->quantity * (float) $this->unitPrice;
    }
}
