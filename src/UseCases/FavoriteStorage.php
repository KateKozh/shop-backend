<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Product;

interface FavoriteStorage
{
    /** @return Product[] */
    public function list(int $userId): array;
    public function add(int $userId, int $productId): void;
    public function remove(int $userId, int $productId): void;
}
