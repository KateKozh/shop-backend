<?php
declare(strict_types=1);
namespace App\Adapters\Storage;

use App\Entities\CartLine;
use App\UseCases\CartStorage;
use PDO;

final class PdoCartStorage implements CartStorage
{
    public function __construct(private PDO $pdo) {}

    public function lines(int $userId): array
    {
        $st = $this->pdo->prepare(
            'SELECT product_id, name, image_url, (price*100)::bigint AS price_kop, stock, is_active, quantity
             FROM v_cart_lines WHERE user_id = :u ORDER BY product_id'
        );
        $st->execute(['u' => $userId]);
        return array_map(fn ($r) => new CartLine((int)$r['product_id'], $r['name'], $r['image_url'],
            (int)$r['price_kop'], (int)$r['stock'], (bool)$r['is_active'], (int)$r['quantity']), $st->fetchAll());
    }

    public function getQuantity(int $userId, int $productId): int
    {
        $st = $this->pdo->prepare('SELECT quantity FROM cart_items WHERE user_id = :u AND product_id = :p');
        $st->execute(['u' => $userId, 'p' => $productId]);
        return (int)$st->fetchColumn();
    }

    public function setQuantity(int $userId, int $productId, int $qty): void
    {
        $this->pdo->prepare(
            'INSERT INTO cart_items(user_id, product_id, quantity) VALUES (:u, :p, :q)
             ON CONFLICT (user_id, product_id) DO UPDATE SET quantity = EXCLUDED.quantity'
        )->execute(['u' => $userId, 'p' => $productId, 'q' => $qty]);
    }

    public function remove(int $userId, int $productId): void
    {
        $this->pdo->prepare('DELETE FROM cart_items WHERE user_id = :u AND product_id = :p')
            ->execute(['u' => $userId, 'p' => $productId]);
    }
}
