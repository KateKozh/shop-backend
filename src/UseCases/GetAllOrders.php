<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\ValidationError;
use App\Entities\OrderStatus;

final class GetAllOrders
{
    public function __construct(private OrderStorage $orders) {}

    public function execute(?string $status): array
    {
        $s = null;
        if ($status !== null && $status !== '') {
            $s = OrderStatus::tryFrom($status) ?? throw new ValidationError('Неизвестный статус');
        }
        return $this->orders->findAll($s);
    }
}
