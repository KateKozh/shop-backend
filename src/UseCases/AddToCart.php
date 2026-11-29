<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\Conflict;
use App\Entities\Exception\NotFound;
use App\Entities\Exception\ValidationError;

final class AddToCart
{
    public function __construct(private CartStorage $cart, private ProductStorage $products) {}

    public function execute(int $userId, int $productId, int $qty = 1): array
    {
        if ($qty < 1 || $qty > 99) {
            throw new ValidationError('Количество от 1 до 99');
        }
        $product = $this->products->findById($productId) ?? throw new NotFound('Товар не найден');
        $total = $this->cart->getQuantity($userId, $productId) + $qty;
        if (!$product->isAvailable($total)) {
            throw new Conflict('Недостаточно товара на складе');
        }
        $this->cart->setQuantity($userId, $productId, $total);
        return $this->cart->lines($userId);
    }
}
