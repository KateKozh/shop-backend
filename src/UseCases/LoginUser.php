<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\Unauthorized;
use App\Entities\User;

final class LoginUser
{
    public function __construct(private UserStorage $users, private PasswordHasher $hasher) {}

    public function execute(string $email, string $password): User
    {
        $user = $this->users->findByEmail(mb_strtolower(trim($email)));
        //одно и то же сообщение для всех ошибок
        if ($user === null || !$this->hasher->verify($password, $user->passwordHash)) {
            throw new Unauthorized('Неверный e-mail или пароль');
        }
        if ($this->hasher->needsRehash($user->passwordHash)) {
            $this->users->updatePasswordHash($user->id, $this->hasher->hash($password));
        }
        return $user;
    }
}
