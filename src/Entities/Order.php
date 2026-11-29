<?php
declare(strict_types=1);
namespace App\Entities;

use App\Entities\Exception\Conflict;
use App\Entities\Exception\ValidationError;

final class Order
{
    /** @param OrderItem[] $items */
    public function __construct(
        public readonly ?int $id,
        public readonly int $userId,
        public OrderStatus $status,
        public readonly DeliveryMethod $deliveryMethod,
        public readonly string $address,
        public readonly array $items,
        public readonly string $createdAt = '',
    ) {}

    /** @param CartLine[] $lines */
    public static function fromCart(int $userId, array $lines, DeliveryMethod $delivery, string $address): self
    {
        if ($lines === []) {
            throw new ValidationError('Корзина пуста');
        }
        $items = [];
        foreach ($lines as $line) {
            if (!$line->isActive || $line->quantity > $line->stock) {
                throw new Conflict('Товара «' . $line->name . '» недостаточно в наличии');
            }
            $items[] = new OrderItem($line->productId, $line->name, $line->quantity, $line->priceKop);
        }
        return new self(null, $userId, OrderStatus::New, $delivery, $address, $items);
    }

    public function totalKop(): int
    {
        return array_sum(array_map(fn (OrderItem $i) => $i->totalKop(), $this->items));
    }

    public function changeStatus(OrderStatus $to): void
    {
        if (!$this->status->canTransitionTo($to)) {
            throw new Conflict("Нельзя перевести заказ из «{$this->status->value}» в «{$to->value}»");
        }
        $this->status = $to;
    }
}
