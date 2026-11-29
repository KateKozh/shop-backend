<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\Unauthorized;
use App\Entities\User;

final class GetCurrentUser
{
    public function __construct(private UserStorage $users) {}

    public function execute(?int $userId): User
    {
        $user = $userId === null ? null : $this->users->findById($userId);
        return $user ?? throw new Unauthorized('Войдите в аккаунт');
    }
}
