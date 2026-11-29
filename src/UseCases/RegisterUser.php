<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\Conflict;
use App\Entities\Exception\ValidationError;
use App\Entities\Role;
use App\Entities\User;

final class RegisterUser
{
    public function __construct(private UserStorage $users, private PasswordHasher $hasher) {}

    public function execute(string $email, string $password, string $firstName, string $lastName, Role $role = Role::Customer): User
    {
        $email = mb_strtolower(trim($email));
        $firstName = trim($firstName);
        $lastName = trim($lastName);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            throw new ValidationError('Некорректный e-mail');
        }
        if (mb_strlen($password) < 8 || mb_strlen($password) > 200) {
            throw new ValidationError('Пароль должен содержать от 8 символов');
        }
        if ($firstName === '' || $lastName === '' || mb_strlen($firstName) > 100 || mb_strlen($lastName) > 100) {
            throw new ValidationError('Укажите имя и фамилию');
        }
        if ($this->users->findByEmail($email) !== null) {
            throw new Conflict('Этот e-mail уже зарегистрирован');
        }
        return $this->users->create($email, $this->hasher->hash($password), $firstName, $lastName, $role);
    }
}
