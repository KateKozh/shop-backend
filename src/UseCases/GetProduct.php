<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\NotFound;
use App\Entities\Product;

final class GetProduct
{
    public function __construct(private ProductStorage $products) {}

    public function execute(int $id): Product
    {
        return $this->products->findById($id) ?? throw new NotFound('Товар не найден');
    }
}
