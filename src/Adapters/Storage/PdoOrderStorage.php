<?php
declare(strict_types=1);
namespace App\Adapters\Storage;

use App\Entities\DeliveryMethod;
use App\Entities\Exception\Conflict;
use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\OrderStatus;
use App\UseCases\OrderStorage;
use PDO;

final class PdoOrderStorage implements OrderStorage
{
    public function __construct(private PDO $pdo) {}

    public function create(Order $order): Order
    {
        $this->pdo->beginTransaction();
        try {
            $st = $this->pdo->prepare(
                'INSERT INTO orders(user_id, status, total, delivery_method, address)
                 VALUES (:u, :s, :t, :d, :a) RETURNING id'
            );
            $st->execute([
                'u' => $order->userId, 's' => $order->status->value,
                't' => number_format($order->totalKop() / 100, 2, '.', ''),
                'd' => $order->deliveryMethod->value, 'a' => $order->address,
            ]);
            $id = (int)$st->fetchColumn();
            $ins = $this->pdo->prepare(
                'INSERT INTO order_items(order_id, product_id, quantity, price_at_purchase) VALUES (:o, :p, :q, :pr)'
            );
            // условное списание: при нехватке остатка строк не затронуто -> откат
            $dec = $this->pdo->prepare(
                'UPDATE products SET stock = stock - :q WHERE id = :p AND stock >= :q AND is_active'
            );
            foreach ($order->items as $i) {
                $ins->execute(['o' => $id, 'p' => $i->productId, 'q' => $i->quantity,
                    'pr' => number_format($i->priceKop / 100, 2, '.', '')]);
                $dec->execute(['q' => $i->quantity, 'p' => $i->productId]);
                if ($dec->rowCount() !== 1) {
                    throw new Conflict('Товара «' . $i->productName . '» уже недостаточно в наличии');
                }
            }
            $this->pdo->prepare('DELETE FROM cart_items WHERE user_id = :u')->execute(['u' => $order->userId]);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
        return $this->findById($id);
    }

    public function findById(int $id): ?Order
    {
        $st = $this->pdo->prepare('SELECT * FROM orders WHERE id = :id');
        $st->execute(['id' => $id]);
        $r = $st->fetch();
        return $r ? $this->load([$r])[0] : null;
    }

    public function findByUser(int $userId): array
    {
        $st = $this->pdo->prepare('SELECT * FROM orders WHERE user_id = :u ORDER BY id DESC');
        $st->execute(['u' => $userId]);
        return $this->load($st->fetchAll());
    }

    public function findAll(?OrderStatus $status): array
    {
        if ($status === null) {
            $rows = $this->pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
        } else {
            $st = $this->pdo->prepare('SELECT * FROM orders WHERE status = :s ORDER BY id DESC');
            $st->execute(['s' => $status->value]);
            $rows = $st->fetchAll();
        }
        return $this->load($rows);
    }

  
    public function updateStatus(int $id, OrderStatus $from, OrderStatus $to): void
    {
        //статус меняется, только если в момент записи он всё ещё $from
        //если параллельный запрос успел изменить заказ - 409
        //история и возврат на склад при отмене — в триггере БД
        $st = $this->pdo->prepare('UPDATE orders SET status = :new WHERE id = :id AND status = :old');
        $st->execute(['new' => $to->value, 'id' => $id, 'old' => $from->value]);
        if ($st->rowCount() !== 1) {
            throw new Conflict('Статус заказа уже изменён другим запросом, обновите страницу');
        }
    }
    /** @param array[] $rows */
    private function load(array $rows): array
    {
        if ($rows === []) {
            return [];
        }
        $ids = array_map(fn ($r) => (int)$r['id'], $rows);
        $ph = implode(',', array_fill(0, count($ids), '?'));
        $st = $this->pdo->prepare(
            "SELECT oi.order_id, oi.product_id, p.name, oi.quantity, (oi.price_at_purchase*100)::bigint AS price_kop
             FROM order_items oi JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id IN ($ph) ORDER BY oi.product_id"
        );
        $st->execute($ids);
        $items = [];
        foreach ($st->fetchAll() as $r) {
            $items[(int)$r['order_id']][] = new OrderItem((int)$r['product_id'], $r['name'], (int)$r['quantity'], (int)$r['price_kop']);
        }
        return array_map(fn ($r) => new Order((int)$r['id'], (int)$r['user_id'], OrderStatus::from($r['status']),
            DeliveryMethod::from($r['delivery_method']), $r['address'], $items[(int)$r['id']] ?? [], $r['created_at']), $rows);
    }
}
