<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\Infrastructure\Session;
use App\UseCases\GetCurrentUser;
use App\UseCases\GetMyOrders;
use App\UseCases\GetOrder;
use App\UseCases\PlaceOrder;

final class OrderController
{
    public function __construct(private PlaceOrder $place, private GetMyOrders $mine, private GetOrder $one,
        private GetCurrentUser $current, private Session $session) {}

    public function create(Request $r): JsonResponse
    {
        $b = $r->json();
        $order = $this->place->execute($this->session->userId(), (string)($b['delivery'] ?? ''), (string)($b['address'] ?? ''));
        return JsonResponse::created(Presenter::order($order));
    }

    public function list(Request $r): JsonResponse
    {
        return JsonResponse::ok(array_map([Presenter::class, 'order'], $this->mine->execute($this->session->userId())));
    }

    public function show(Request $r): JsonResponse
    {
        $user = $this->current->execute($this->session->userId());
        return JsonResponse::ok(Presenter::order($this->one->execute($user, $r->intParam('id'))));
    }
}
