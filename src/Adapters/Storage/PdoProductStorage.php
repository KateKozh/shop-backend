<?php
declare(strict_types=1);
namespace App\Adapters\Storage;

use App\Entities\Product;
use App\UseCases\ProductFilter;
use App\UseCases\ProductStorage;
use PDO;

final class PdoProductStorage implements ProductStorage
{
    /** Белый список: имя сортировки -> фрагмент SQL (в запрос подставляется только он). */
    private const ORDER = [
        'new' => 'id DESC',
        'price_asc' => 'price ASC, id',
        'price_desc' => 'price DESC, id',
        'name' => 'name ASC, id',
    ];

    private const COLS = 'id, category_id, category_name, name, description,
        (price * 100)::bigint AS price_kop, stock, image_url, material, is_active';

    public function __construct(private PDO $pdo) {}

    public function search(ProductFilter $f): array
    {
        $where = [];
        $params = [];
        if ($f->category !== null && $f->category !== '') {
            $where[] = 'category_slug = :cat';
            $params['cat'] = $f->category;
        }
        if ($f->minPriceKop !== null) {
            $where[] = 'price >= :min';
            $params['min'] = number_format($f->minPriceKop / 100, 2, '.', '');
        }
        if ($f->maxPriceKop !== null) {
            $where[] = 'price <= :max';
            $params['max'] = number_format($f->maxPriceKop / 100, 2, '.', '');
        }
        if ($f->query !== null && trim($f->query) !== '') {
            $where[] = '(name ILIKE :q OR description ILIKE :q)';
            $params['q'] = '%' . addcslashes(trim($f->query), '%_\\') . '%';
        }
        $source = $f->includeHidden ? $this->allProductsSql() : 'v_catalog';
        $sql = 'SELECT ' . self::COLS . ' FROM ' . $source
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY ' . self::ORDER[$f->sort];
        $st = $this->pdo->prepare($sql);
        $st->execute($params);
        return array_map([$this, 'map'], $st->fetchAll());
    }

    public function findById(int $id, bool $includeHidden = false): ?Product
    {
        $source = $includeHidden ? $this->allProductsSql() : 'v_catalog';
        $st = $this->pdo->prepare('SELECT ' . self::COLS . " FROM $source WHERE id = :id");
        $st->execute(['id' => $id]);
        return ($r = $st->fetch()) ? $this->map($r) : null;
    }

    public function save(Product $p): Product
    {
        $params = [
            'cat' => $p->categoryId, 'name' => $p->name, 'descr' => $p->description,
            'price' => number_format($p->priceKop / 100, 2, '.', ''), 'stock' => $p->stock,
            'img' => $p->imageUrl, 'mat' => $p->material, 'act' => $p->isActive ? 'true' : 'false',
        ];
        if ($p->id === null) {
            $st = $this->pdo->prepare(
                'INSERT INTO products(category_id, name, description, price, stock, image_url, material, is_active)
                 VALUES (:cat, :name, :descr, :price, :stock, :img, :mat, :act) RETURNING id'
            );
        } else {
            $st = $this->pdo->prepare(
                'UPDATE products SET category_id=:cat, name=:name, description=:descr, price=:price,
                 stock=:stock, image_url=:img, material=:mat, is_active=:act WHERE id=:id RETURNING id'
            );
            $params['id'] = $p->id;
        }
        $st->execute($params);
        $id = (int)$st->fetchColumn();
        return $this->findById($id, true);
    }

    public function setActive(int $id, bool $active): void
    {
        $this->pdo->prepare('UPDATE products SET is_active = :a WHERE id = :id')
            ->execute(['a' => $active ? 'true' : 'false', 'id' => $id]);
    }

    private function allProductsSql(): string
    {
        return '(SELECT p.*, c.name AS category_name, c.slug AS category_slug
                 FROM products p JOIN categories c ON c.id = p.category_id) t';
    }

    private function map(array $r): Product
    {
        return new Product((int)$r['id'], (int)$r['category_id'], $r['category_name'], $r['name'],
            $r['description'], (int)$r['price_kop'], (int)$r['stock'], $r['image_url'], $r['material'],
            (bool)$r['is_active']);
    }
}
