<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\CartLine;

interface CartStorage
{
    /** @return CartLine[] */
    public function lines(int $userId): array;
    public function getQuantity(int $userId, int $productId): int;
    public function setQuantity(int $userId, int $productId, int $qty): void;
    public function remove(int $userId, int $productId): void;
}
