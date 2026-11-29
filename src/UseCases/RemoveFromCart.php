<?php
declare(strict_types=1);
namespace App\UseCases;

final class RemoveFromCart
{
    public function __construct(private CartStorage $cart) {}

    public function execute(int $userId, int $productId): void
    {
        $this->cart->remove($userId, $productId);
    }
}
