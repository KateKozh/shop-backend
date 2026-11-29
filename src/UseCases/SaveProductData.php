<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\ValidationError;
use App\Entities\Product;

/** общая проверка данных товара для CreateProduct и UpdateProduct */
trait SaveProductData
{
    private function build(?int $id, array $d): Product
    {
        $name = trim((string)($d['name'] ?? ''));
        $price = $d['price_kop'] ?? null;
        $stock = $d['stock'] ?? 0;
        $cat = $d['category_id'] ?? null;
        if ($name === '' || mb_strlen($name) > 200) {
            throw new ValidationError('Укажите название товара');
        }
        if (!is_int($price) || $price < 0) {
            throw new ValidationError('Цена должна быть целым числом копеек не меньше 0');
        }
        if (!is_int($stock) || $stock < 0) {
            throw new ValidationError('Остаток должен быть целым числом не меньше 0');
        }
        if (!is_int($cat)) {
            throw new ValidationError('Укажите категорию');
        }
        return new Product($id, $cat, '', $name, (string)($d['description'] ?? ''), $price, $stock,
            isset($d['image_url']) ? (string)$d['image_url'] : null,
            isset($d['material']) ? (string)$d['material'] : null,
            (bool)($d['is_active'] ?? true));
    }
}
