<?php
declare(strict_types=1);

//сюда nginx направляет все запросы, которые не являются файлами
require __DIR__ . '/../src/Infrastructure/Autoloader.php';
\App\Infrastructure\Autoloader::register(__DIR__ . '/../src');

use App\Adapters\Http\JsonResponse;
use App\Adapters\Http\Request;
use App\Infrastructure\Container;

$request = Request::fromGlobals();
if (!str_starts_with($request->path, '/api')) {
    http_response_code(404);
    echo 'Страница не найдена';
    return;
}
try {
    (new Container())->router()->dispatch($request)->send();
} catch (\Throwable $e) {
    error_log((string)$e);
    JsonResponse::error(500, 'Внутренняя ошибка сервера')->send();
}
