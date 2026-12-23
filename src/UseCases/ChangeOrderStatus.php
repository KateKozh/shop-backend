<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\NotFound;
use App\Entities\Exception\ValidationError;
use App\Entities\Order;
use App\Entities\OrderStatus;

final class ChangeOrderStatus
{
    public function __construct(private OrderStorage $orders) {}

    public function execute(int $orderId, string $status): Order
    {
        $order = $this->orders->findById($orderId) ?? throw new NotFound('Заказ не найден');
        $from = $order->status;
        $order->changeStatus($to);
        $this->orders->updateStatus($orderId, $from, $to);
        return $order;
    }
}
