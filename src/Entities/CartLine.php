<?php
declare(strict_types=1);
namespace App\Entities;

final class CartLine
{
    public function __construct(
        public readonly int $productId,
        public readonly string $name,
        public readonly ?string $imageUrl,
        public readonly int $priceKop,
        public readonly int $stock,
        public readonly bool $isActive,
        public readonly int $quantity,
    ) {}

    public function totalKop(): int
    {
        return $this->priceKop * $this->quantity;
    }
}
