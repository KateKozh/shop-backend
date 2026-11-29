<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\Infrastructure\Session;
use App\UseCases\AddToFavorites;
use App\UseCases\GetFavorites;
use App\UseCases\RemoveFromFavorites;

final class FavoriteController
{
    public function __construct(private GetFavorites $get, private AddToFavorites $add,
        private RemoveFromFavorites $remove, private Session $session) {}

    public function list(Request $r): JsonResponse
    {
        return JsonResponse::ok(array_map([Presenter::class, 'product'], $this->get->execute($this->session->userId())));
    }

    public function add(Request $r): JsonResponse
    {
        $this->add->execute($this->session->userId(), $r->intParam('productId'));
        return JsonResponse::empty();
    }

    public function remove(Request $r): JsonResponse
    {
        $this->remove->execute($this->session->userId(), $r->intParam('productId'));
        return JsonResponse::empty();
    }
}
