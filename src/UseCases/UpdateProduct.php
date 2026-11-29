<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\NotFound;
use App\Entities\Product;

final class UpdateProduct
{
    use SaveProductData;

    public function __construct(private ProductStorage $products) {}

    public function execute(int $id, array $data): Product
    {
        $this->products->findById($id, true) ?? throw new NotFound('Товар не найден');
        return $this->products->save($this->build($id, $data));
    }
}
