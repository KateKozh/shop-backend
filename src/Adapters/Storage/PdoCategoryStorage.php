<?php
declare(strict_types=1);
namespace App\Adapters\Storage;

use App\Entities\Category;
use App\UseCases\CategoryStorage;
use PDO;

final class PdoCategoryStorage implements CategoryStorage
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array
    {
        $rows = $this->pdo->query('SELECT id, name, slug FROM categories ORDER BY id')->fetchAll();
        return array_map(fn ($r) => new Category((int)$r['id'], $r['name'], $r['slug']), $rows);
    }
}
