<?php
declare(strict_types=1);
namespace App\Entities;

final class OrderItem
{
    public function __construct(
        public readonly int $productId,
        public readonly string $productName,
        public readonly int $quantity,
        public readonly int $priceKop,
    ) {}

    public function totalKop(): int
    {
        return $this->priceKop * $this->quantity;
    }
}
