<?php
declare(strict_types=1);
namespace App\UseCases;

final class RemoveFromFavorites
{
    public function __construct(private FavoriteStorage $favorites) {}

    public function execute(int $userId, int $productId): void
    {
        $this->favorites->remove($userId, $productId);
    }
}
