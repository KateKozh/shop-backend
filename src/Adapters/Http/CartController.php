<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\Entities\Exception\ValidationError;
use App\Infrastructure\Session;
use App\UseCases\AddToCart;
use App\UseCases\ChangeCartQuantity;
use App\UseCases\GetCart;
use App\UseCases\RemoveFromCart;

final class CartController
{
    public function __construct(private GetCart $get, private AddToCart $add,
        private ChangeCartQuantity $change, private RemoveFromCart $remove, private Session $session) {}

    public function show(Request $r): JsonResponse
    {
        return JsonResponse::ok(Presenter::cart($this->get->execute($this->session->userId())));
    }

    public function add(Request $r): JsonResponse
    {
        $b = $r->json();
        if (!isset($b['product_id']) || !is_int($b['product_id'])) {
            throw new ValidationError('Укажите product_id');
        }
        $qty = $b['quantity'] ?? 1;
        if (!is_int($qty)) {
            throw new ValidationError('Количество должно быть целым числом');
        }
        return JsonResponse::ok(Presenter::cart($this->add->execute($this->session->userId(), $b['product_id'], $qty)));
    }

    public function change(Request $r): JsonResponse
    {
        $qty = $r->json()['quantity'] ?? null;
        if (!is_int($qty)) {
            throw new ValidationError('Укажите quantity (целое число)');
        }
        return JsonResponse::ok(Presenter::cart(
            $this->change->execute($this->session->userId(), $r->intParam('productId'), $qty)));
    }

    public function remove(Request $r): JsonResponse
    {
        $this->remove->execute($this->session->userId(), $r->intParam('productId'));
        return JsonResponse::empty();
    }
}
