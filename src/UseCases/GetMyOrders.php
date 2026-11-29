<?php
declare(strict_types=1);
namespace App\UseCases;

final class GetMyOrders
{
    public function __construct(private OrderStorage $orders) {}

    public function execute(int $userId): array
    {
        return $this->orders->findByUser($userId);
    }
}
