<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\Entities\CartLine;
use App\Entities\Category;
use App\Entities\Order;
use App\Entities\Product;
use App\Entities\User;

/** превращает сущности в массивы для JSON */
final class Presenter
{
    public static function user(User $u): array
    {
        return ['id' => $u->id, 'email' => $u->email, 'first_name' => $u->firstName,
            'last_name' => $u->lastName, 'role' => $u->role->value];
    }

    public static function category(Category $c): array
    {
        return ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug];
    }

    public static function product(Product $p): array
    {
        return ['id' => $p->id, 'category_id' => $p->categoryId, 'category' => $p->categoryName,
            'name' => $p->name, 'description' => $p->description, 'price' => $p->priceKop / 100,
            'price_kop' => $p->priceKop, 'stock' => $p->stock, 'image_url' => $p->imageUrl,
            'material' => $p->material, 'is_active' => $p->isActive];
    }

    /** @param CartLine[] $lines */
    public static function cart(array $lines): array
    {
        $total = 0;
        $out = [];
        foreach ($lines as $l) {
            $total += $l->totalKop();
            $out[] = ['product_id' => $l->productId, 'name' => $l->name, 'image_url' => $l->imageUrl,
                'price' => $l->priceKop / 100, 'quantity' => $l->quantity, 'stock' => $l->stock,
                'line_total' => $l->totalKop() / 100];
        }
        return ['items' => $out, 'total' => $total / 100, 'count' => array_sum(array_column($out, 'quantity'))];
    }

    public static function order(Order $o): array
    {
        return ['id' => $o->id, 'user_id' => $o->userId, 'status' => $o->status->value,
            'delivery' => $o->deliveryMethod->value, 'delivery_label' => $o->deliveryMethod->label(),
            'address' => $o->address, 'created_at' => substr($o->createdAt, 0, 16), 'total' => $o->totalKop() / 100,
            'items' => array_map(fn ($i) => ['product_id' => $i->productId, 'name' => $i->productName,
                'quantity' => $i->quantity, 'price' => $i->priceKop / 100, 'total' => $i->totalKop() / 100], $o->items)];
    }
}
