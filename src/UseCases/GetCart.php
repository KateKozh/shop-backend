<?php
declare(strict_types=1);
namespace App\UseCases;

final class GetCart
{
    public function __construct(private CartStorage $cart) {}

    public function execute(int $userId): array
    {
        return $this->cart->lines($userId);
    }
}
