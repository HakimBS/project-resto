<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
#[ORM\HasLifecycleCallbacks]
class Order
{
    const STATUS_PENDING   = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_PREPARING = 'preparing';
    const STATUS_DELIVERY  = 'delivery';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    const STATUSES = [
        self::STATUS_PENDING   => 'En attente',
        self::STATUS_CONFIRMED => 'Confirmée',
        self::STATUS_PREPARING => 'En préparation',
        self::STATUS_DELIVERY  => 'En livraison',
        self::STATUS_DELIVERED => 'Livrée',
        self::STATUS_CANCELLED => 'Annulée',
    ];

    const PAYMENT_CASH = 'cash';
    const PAYMENT_CARD = 'card';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $reference = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $customer = null;

    #[ORM\Column(length: 30)]
    private string $status = self::STATUS_PENDING;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 3)]
    private ?string $total = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $deliveryAddress = null;

    #[ORM\Column(length: 20)]
    private string $paymentMethod = self::PAYMENT_CASH;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column(nullable: true)]
    private ?string $promoCode = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $discount = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\OneToMany(mappedBy: 'order', targetEntity: OrderItem::class, cascade: ['persist', 'remove'])]
    private Collection $items;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->items     = new ArrayCollection();
    }

    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getReference(): ?string { return $this->reference; }
    public function setReference(string $ref): static { $this->reference = $ref; return $this; }

    public function getCustomer(): ?User { return $this->customer; }
    public function setCustomer(?User $user): static { $this->customer = $user; return $this; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }
    public function getStatusLabel(): string { return self::STATUSES[$this->status] ?? $this->status; }

    public function getTotal(): ?string { return $this->total; }
    public function getTotalFloat(): float { return (float) $this->total; }
    public function setTotal(string $total): static { $this->total = $total; return $this; }

    public function getDeliveryAddress(): ?string { return $this->deliveryAddress; }
    public function setDeliveryAddress(string $addr): static { $this->deliveryAddress = $addr; return $this; }

    public function getPaymentMethod(): string { return $this->paymentMethod; }
    public function setPaymentMethod(string $m): static { $this->paymentMethod = $m; return $this; }

    public function getNotes(): ?string { return $this->notes; }
    public function setNotes(?string $n): static { $this->notes = $n; return $this; }

    public function getPromoCode(): ?string { return $this->promoCode; }
    public function setPromoCode(?string $code): static { $this->promoCode = $code; return $this; }

    public function getDiscount(): ?string { return $this->discount; }
    public function getDiscountFloat(): float { return (float) $this->discount; }
    public function setDiscount(?string $d): static { $this->discount = $d; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }

    public function getItems(): Collection { return $this->items; }

    public function addItem(OrderItem $item): static
    {
        if (!$this->items->contains($item)) {
            $this->items->add($item);
            $item->setOrder($this);
        }
        return $this;
    }

    public function removeItem(OrderItem $item): static
    {
        if ($this->items->removeElement($item)) {
            if ($item->getOrder() === $this) {
                $item->setOrder(null);
            }
        }
        return $this;
    }

    public function recalculateTotal(): void
    {
        $total = array_reduce(
            $this->items->toArray(),
            fn($carry, OrderItem $item) => $carry + $item->getSubtotal(),
            0.0
        );
        if ($this->promoCode === 'TABOUNA') {
            $this->discount = number_format($total * 0.15, 3);
            $total -= (float) $this->discount;
        }
        $this->total = number_format($total, 3);
    }

    public function isPending(): bool   { return $this->status === self::STATUS_PENDING; }
    public function isCancelled(): bool { return $this->status === self::STATUS_CANCELLED; }
    public function isDelivered(): bool { return $this->status === self::STATUS_DELIVERED; }
}