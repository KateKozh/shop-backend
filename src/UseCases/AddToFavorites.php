<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\NotFound;

final class AddToFavorites
{
    public function __construct(private FavoriteStorage $favorites, private ProductStorage $products) {}

    public function execute(int $userId, int $productId): void
    {
        $this->products->findById($productId) ?? throw new NotFound('Товар не найден');
        $this->favorites->add($userId, $productId);
    }
}
