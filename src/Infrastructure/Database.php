<?php
declare(strict_types=1);
namespace App\Infrastructure;

use PDO;

final class Database
{
    private ?PDO $pdo = null;

    public function connection(): PDO
    {
        if ($this->pdo === null) {
            $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', Config::get('DB_HOST', 'db'),
                Config::get('DB_PORT', '5432'), Config::get('DB_NAME', 'shop'));
            $this->pdo = new PDO($dsn, Config::get('DB_USER', 'shop'), Config::get('DB_PASS', ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return $this->pdo;
    }
}
