<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\Infrastructure\Session;
use App\UseCases\GetCurrentUser;
use App\UseCases\LoginUser;
use App\UseCases\RegisterUser;

final class AuthController
{
    public function __construct(private RegisterUser $register, private LoginUser $login,
        private GetCurrentUser $current, private Session $session) {}

    public function register(Request $r): JsonResponse
    {
        $b = $r->json();
        $user = $this->register->execute((string)($b['email'] ?? ''), (string)($b['password'] ?? ''),
            (string)($b['first_name'] ?? ''), (string)($b['last_name'] ?? ''));
        $this->session->login($user->id);
        return JsonResponse::created(Presenter::user($user));
    }

    public function login(Request $r): JsonResponse
    {
        $b = $r->json();
        $user = $this->login->execute((string)($b['email'] ?? ''), (string)($b['password'] ?? ''));
        $this->session->login($user->id);
        return JsonResponse::ok(Presenter::user($user));
    }

    public function logout(Request $r): JsonResponse
    {
        $this->session->logout();
        return JsonResponse::empty();
    }

    public function me(Request $r): JsonResponse
    {
        return JsonResponse::ok(Presenter::user($this->current->execute($this->session->userId())));
    }
}
