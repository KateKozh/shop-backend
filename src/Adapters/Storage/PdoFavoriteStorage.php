<?php
declare(strict_types=1);
namespace App\Adapters\Storage;

use App\Entities\Product;
use App\UseCases\FavoriteStorage;
use PDO;

final class PdoFavoriteStorage implements FavoriteStorage
{
    public function __construct(private PDO $pdo) {}

    public function list(int $userId): array
    {
        $st = $this->pdo->prepare(
            'SELECT c.id, c.category_id, c.category_name, c.name, c.description,
                    (c.price*100)::bigint AS price_kop, c.stock, c.image_url, c.material, c.is_active
             FROM favorites f JOIN v_catalog c ON c.id = f.product_id
             WHERE f.user_id = :u ORDER BY c.id'
        );
        $st->execute(['u' => $userId]);
        return array_map(fn ($r) => new Product((int)$r['id'], (int)$r['category_id'], $r['category_name'],
            $r['name'], $r['description'], (int)$r['price_kop'], (int)$r['stock'], $r['image_url'],
            $r['material'], (bool)$r['is_active']), $st->fetchAll());
    }

    public function add(int $userId, int $productId): void
    {
        $this->pdo->prepare('INSERT INTO favorites(user_id, product_id) VALUES (:u, :p) ON CONFLICT DO NOTHING')
            ->execute(['u' => $userId, 'p' => $productId]);
    }

    public function remove(int $userId, int $productId): void
    {
        $this->pdo->prepare('DELETE FROM favorites WHERE user_id = :u AND product_id = :p')
            ->execute(['u' => $userId, 'p' => $productId]);
    }
}
