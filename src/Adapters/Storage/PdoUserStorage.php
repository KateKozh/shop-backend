<?php
declare(strict_types=1);
namespace App\Adapters\Storage;

use App\Entities\Role;
use App\Entities\User;
use App\UseCases\UserStorage;
use PDO;

final class PdoUserStorage implements UserStorage
{
    public function __construct(private PDO $pdo) {}

    public function findById(int $id): ?User
    {
        $st = $this->pdo->prepare('SELECT * FROM users WHERE id = :id');
        $st->execute(['id' => $id]);
        return ($r = $st->fetch()) ? $this->map($r) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $st = $this->pdo->prepare('SELECT * FROM users WHERE email = :e');
        $st->execute(['e' => $email]);
        return ($r = $st->fetch()) ? $this->map($r) : null;
    }

    public function create(string $email, string $hash, string $firstName, string $lastName, Role $role): User
    {
        $st = $this->pdo->prepare(
            'INSERT INTO users(email, password_hash, first_name, last_name, role)
             VALUES (:e, :h, :f, :l, :r) RETURNING *'
        );
        $st->execute(['e' => $email, 'h' => $hash, 'f' => $firstName, 'l' => $lastName, 'r' => $role->value]);
        return $this->map($st->fetch());
    }

    public function updatePasswordHash(int $id, string $hash): void
    {
        $this->pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id')
            ->execute(['h' => $hash, 'id' => $id]);
    }

    private function map(array $r): User
    {
        return new User((int)$r['id'], $r['email'], $r['password_hash'], $r['first_name'], $r['last_name'], Role::from($r['role']));
    }
}
