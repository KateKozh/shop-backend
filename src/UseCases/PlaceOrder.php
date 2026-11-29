<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\DeliveryMethod;
use App\Entities\Exception\ValidationError;
use App\Entities\Order;

final class PlaceOrder
{
    public function __construct(private CartStorage $cart, private OrderStorage $orders) {}

    public function execute(int $userId, string $delivery, string $address): Order
    {
        $method = DeliveryMethod::tryFrom($delivery) ?? throw new ValidationError('Выберите способ доставки');
        $address = trim($address);
        if ($address === '' || mb_strlen($address) > 500) {
            throw new ValidationError('Укажите адрес или пункт выдачи');
        }
        $order = Order::fromCart($userId, $this->cart->lines($userId), $method, $address);
        return $this->orders->create($order);
    }
}
