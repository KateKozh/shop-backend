<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\Entities\Exception\AppError;
use App\Entities\Exception\Forbidden;
use App\Entities\Exception\Unauthorized;
use App\Infrastructure\Session;
use App\Entities\Exception\Conflict;
use App\Entities\Exception\NotFound;
use App\Entities\Exception\ValidationError;

final class Router
{
    /** @var array<int, array{string,string,callable,string}> */
    private array $routes = [];

    public function __construct(private Session $session, private $userLoader) {}

    /** access: guest | user | admin */
    public function add(string $method, string $pattern, callable $handler, string $access = 'guest'): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = [$method, $regex, $handler, $access];
    }

    public function dispatch(Request $req): JsonResponse
    {
        try {
            $pathMatched = false;
            foreach ($this->routes as [$method, $regex, $handler, $access]) {
                if (!preg_match($regex, $req->path, $m)) {
                    continue;
                }
                $pathMatched = true;
                if ($method !== $req->method) {
                    continue;
                }
                $this->checkCsrf($req);
                $req->params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->checkAccess($access);
                return $handler($req);
            }
            return $pathMatched
                ? JsonResponse::error(405, 'Метод не поддерживается')
                : JsonResponse::error(404, 'Маршрут не найден');
        } catch (AppError $e) {
            return JsonResponse::error($this->statusFor($e), $e->getMessage());
        } catch (\PDOException $e) {
            error_log('DB error: ' . $e->getMessage());
            // нарушение уникальности (гонка при регистрации) -> 409
            if ($e->getCode() === '23505') {
                return JsonResponse::error(409, 'Такая запись уже существует');
            }
            return JsonResponse::error(500, 'Внутренняя ошибка сервера');
        } catch (\Throwable $e) {
            error_log('Error: ' . $e);
            return JsonResponse::error(500, 'Внутренняя ошибка сервера');
        }
    }

    /** Защита от CSRF: изменяющие запросы должны нести служебный заголовок */
    private function checkCsrf(Request $req): void
    {
        if (in_array($req->method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)
            && $req->header('X-Requested-With') !== 'shop') {
            throw new Forbidden('Запрос отклонён');
        }
    }

    private function checkAccess(string $access): void
    {
        if ($access === 'guest') {
            return;
        }
        $id = $this->session->userId();
        if ($id === null) {
            throw new Unauthorized('Войдите в аккаунт');
        }
        if ($access === 'admin') {
            $user = ($this->userLoader)($id);
            if ($user === null || !$user->isAdmin()) {
                throw new Forbidden('Недостаточно прав');
            }
        }
    }

    /** Соответствие ошибка предметной области - код HTTP */
    private function statusFor(AppError $e): int
    {
        return match (true) {
            $e instanceof ValidationError => 400,
            $e instanceof Unauthorized => 401,
            $e instanceof Forbidden => 403,
            $e instanceof NotFound => 404,
            $e instanceof Conflict => 409,
            default => 500,
        };
    }
}
