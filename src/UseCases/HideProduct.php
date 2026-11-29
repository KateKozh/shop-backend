<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\NotFound;

final class HideProduct
{
    public function __construct(private ProductStorage $products) {}

    public function execute(int $id): void
    {
        $this->products->findById($id, true) ?? throw new NotFound('Товар не найден');
        $this->products->setActive($id, false);
    }
}
