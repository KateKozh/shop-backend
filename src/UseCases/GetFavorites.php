<?php
declare(strict_types=1);
namespace App\UseCases;

final class GetFavorites
{
    public function __construct(private FavoriteStorage $favorites) {}

    public function execute(int $userId): array
    {
        return $this->favorites->list($userId);
    }
}
