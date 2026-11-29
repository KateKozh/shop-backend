<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\UseCases\GetCatalog;
use App\UseCases\GetCategories;
use App\UseCases\GetProduct;
use App\UseCases\ProductFilter;

final class CatalogController
{
    public function __construct(private GetCatalog $catalog, private GetProduct $product, private GetCategories $categories) {}

    public function categories(Request $r): JsonResponse
    {
        return JsonResponse::ok(array_map([Presenter::class, 'category'], $this->categories->execute()));
    }

    public function products(Request $r): JsonResponse
    {
        $q = $r->query;
        $filter = new ProductFilter(
            category: isset($q['category']) ? (string)$q['category'] : null,
            minPriceKop: self::rubToKop($q['min'] ?? null),
            maxPriceKop: self::rubToKop($q['max'] ?? null),
            query: isset($q['q']) ? (string)$q['q'] : null,
            sort: (string)($q['sort'] ?? 'new'),
        );
        return JsonResponse::ok(array_map([Presenter::class, 'product'], $this->catalog->execute($filter)));
    }

    public function product(Request $r): JsonResponse
    {
        return JsonResponse::ok(Presenter::product($this->product->execute($r->intParam('id'))));
    }

    /** цена в запросе в рублях, нечисловое значение игнорируется */
    private static function rubToKop(mixed $v): ?int
    {
        if ($v === null || $v === '' || !is_numeric($v) || (float)$v < 0) {
            return null;
        }
        return (int)round((float)$v * 100);
    }
}
