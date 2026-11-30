<?php
declare(strict_types=1);
// Создание администратора: php bin/create-admin.php email пароль Имя Фамилия
require __DIR__ . '/../src/Infrastructure/Autoloader.php';
\App\Infrastructure\Autoloader::register(__DIR__ . '/../src');

use App\Adapters\Storage\{PdoUserStorage, PhpPasswordHasher};
use App\Entities\Role;
use App\Infrastructure\Database;
use App\UseCases\RegisterUser;

[, $email, $password, $first, $last] = $argv + [null, null, null, 'Админ', 'Магазина'];
if (!$email || !$password) {
    fwrite(STDERR, "Использование: php bin/create-admin.php email пароль [Имя Фамилия]\n");
    exit(1);
}
$uc = new RegisterUser(new PdoUserStorage((new Database())->connection()), new PhpPasswordHasher());
$user = $uc->execute($email, $password, $first, $last, Role::Admin);
echo "Администратор создан, id = {$user->id}\n";
