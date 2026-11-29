<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\ValidationError;

final class GetCatalog
{
    public function __construct(private ProductStorage $products) {}

    public function execute(ProductFilter $filter): array
    {
        if (!in_array($filter->sort, ProductFilter::SORTS, true)) {
            throw new ValidationError('Неизвестная сортировка');
        }
        if ($filter->minPriceKop !== null && $filter->maxPriceKop !== null && $filter->minPriceKop > $filter->maxPriceKop) {
            throw new ValidationError('Минимальная цена больше максимальной');
        }
        return $this->products->search($filter);
    }
}
