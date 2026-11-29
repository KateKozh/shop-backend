<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Role;
use App\Entities\User;

interface UserStorage
{
    public function findById(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function create(string $email, string $hash, string $firstName, string $lastName, Role $role): User;
    public function updatePasswordHash(int $id, string $hash): void;
}
