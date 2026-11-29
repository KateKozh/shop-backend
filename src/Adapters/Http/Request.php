<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\Entities\Exception\ValidationError;

final class Request
{
    /** @param array<string,string> $query @param array<string,string> $headers */
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $query,
        private string $rawBody,
        private array $headers,
        public array $params = [],
    ) {}

    public static function fromGlobals(): self
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $headers = [];
        foreach ($_SERVER as $k => $v) {
            if (str_starts_with($k, 'HTTP_')) {
                $headers[strtolower(str_replace('_', '-', substr($k, 5)))] = (string)$v;
            }
        }
        return new self($_SERVER['REQUEST_METHOD'] ?? 'GET', rtrim($path, '/') ?: '/', $_GET,
            (string)file_get_contents('php://input'), $headers);
    }

    public function header(string $name): ?string
    {
        return $this->headers[strtolower($name)] ?? null;
    }

    /** Тело запроса как JSON-объект. */
    public function json(): array
    {
        if (trim($this->rawBody) === '') {
            return [];
        }
        $data = json_decode($this->rawBody, true);
        if (!is_array($data)) {
            throw new ValidationError('Тело запроса должно быть JSON-объектом');
        }
        return $data;
    }

    public function param(string $name): ?string
    {
        return $this->params[$name] ?? null;
    }

    public function intParam(string $name): int
    {
        return (int)($this->params[$name] ?? 0);
    }
}
