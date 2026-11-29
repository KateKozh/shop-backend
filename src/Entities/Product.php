<?php
declare(strict_types=1);
namespace App\Entities;

final class Product
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $categoryId,
        public readonly string $categoryName,
        public readonly string $name,
        public readonly string $description,
        public readonly int $priceKop,
        public readonly int $stock,
        public readonly ?string $imageUrl,
        public readonly ?string $material,
        public readonly bool $isActive,
    ) {}

    public function isAvailable(int $qty): bool
    {
        return $this->isActive && $qty > 0 && $this->stock >= $qty;
    }
}
