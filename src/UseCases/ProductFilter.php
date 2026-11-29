<?php
declare(strict_types=1);
namespace App\UseCases;

/** параметры выборки каталога (фильтры и сортировка выполняются на сервере) */
final class ProductFilter
{
    public const SORTS = ['new', 'price_asc', 'price_desc', 'name'];

    public function __construct(
        public readonly ?string $category = null,
        public readonly ?int $minPriceKop = null,
        public readonly ?int $maxPriceKop = null,
        public readonly ?string $query = null,
        public readonly string $sort = 'new',
        public readonly bool $includeHidden = false,
    ) {}
}
