<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Product;

final class CreateProduct
{
    use SaveProductData;

    public function __construct(private ProductStorage $products) {}

    public function execute(array $data): Product
    {
        return $this->products->save($this->build(null, $data));
    }
}
