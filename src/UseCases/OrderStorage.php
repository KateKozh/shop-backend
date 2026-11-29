<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Order;
use App\Entities\OrderStatus;

interface OrderStorage
{
    /** сохраняет заказ, списывает остатки и очищает корзину в одной транзакции */
    public function create(Order $order): Order;
    public function findById(int $id): ?Order;
    /** @return Order[] */
    public function findByUser(int $userId): array;
    /** @return Order[] */
    public function findAll(?OrderStatus $status): array;
    public function updateStatus(int $id, OrderStatus $status): void;
}
