<?php
declare(strict_types=1);
namespace App\Infrastructure;

/** подключает классы по пространству имён */
final class Autoloader
{
    public static function register(string $srcDir): void
    {
        spl_autoload_register(static function (string $class) use ($srcDir): void {
            if (!str_starts_with($class, 'App\\')) {
                return;
            }
            $file = $srcDir . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';
            if (is_file($file)) {
                require $file;
            }
        });
    }
}
