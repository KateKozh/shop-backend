<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\Conflict;
use App\Entities\Exception\NotFound;
use App\Entities\Exception\ValidationError;

final class ChangeCartQuantity
{
    public function __construct(private CartStorage $cart, private ProductStorage $products) {}

    public function execute(int $userId, int $productId, int $qty): array
    {
        if ($qty < 0 || $qty > 99) {
            throw new ValidationError('Количество от 0 до 99');
        }
        if ($this->cart->getQuantity($userId, $productId) === 0) {
            throw new NotFound('Товара нет в корзине');
        }
        if ($qty === 0) {
            $this->cart->remove($userId, $productId);
        } else {
            $product = $this->products->findById($productId) ?? throw new NotFound('Товар не найден');
            if (!$product->isAvailable($qty)) {
                throw new Conflict('Недостаточно товара на складе');
            }
            $this->cart->setQuantity($userId, $productId, $qty);
        }
        return $this->cart->lines($userId);
    }
}
