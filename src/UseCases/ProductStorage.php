<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Product;

interface ProductStorage
{
    /** @return Product[] */
    public function search(ProductFilter $filter): array;
    public function findById(int $id, bool $includeHidden = false): ?Product;
    public function save(Product $product): Product;
    public function setActive(int $id, bool $active): void;
}
