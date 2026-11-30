<?php
declare(strict_types=1);
namespace App\Infrastructure;

/** Обёртка над сессиями PHP. */
class Session
{
    private function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
                'secure' => Config::get('COOKIE_SECURE', '0') === '1',
            ]);
            session_name('SHOPSESSID');
            session_start();
        }
    }

    public function userId(): ?int
    {
        if (!isset($_COOKIE['SHOPSESSID']) && session_status() === PHP_SESSION_NONE) {
            return null;
        }
        $this->start();
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }

    public function login(int $userId): void
    {
        $this->start();
        session_regenerate_id(true); // защита от фиксации сессии
        $_SESSION['user_id'] = $userId;
    }

    public function logout(): void
    {
        $this->start();
        $_SESSION = [];
        session_destroy();
        setcookie('SHOPSESSID', '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    }
}
