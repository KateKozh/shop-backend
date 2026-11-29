<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\NotFound;
use App\Entities\Order;
use App\Entities\User;

final class GetOrder
{
    public function __construct(private OrderStorage $orders) {}

    public function execute(User $viewer, int $orderId): Order
    {
        $order = $this->orders->findById($orderId);
        // чужой заказ скрываем как несуществующий
        if ($order === null || ($order->userId !== $viewer->id && !$viewer->isAdmin())) {
            throw new NotFound('Заказ не найден');
        }
        return $order;
    }
}
