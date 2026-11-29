<?php
declare(strict_types=1);
namespace App\Adapters\Http;

final class JsonResponse
{
    private function __construct(public readonly int $status, public readonly mixed $payload) {}

    public static function ok(mixed $data, int $status = 200): self
    {
        return new self($status, ['data' => $data]);
    }

    public static function created(mixed $data): self
    {
        return self::ok($data, 201);
    }

    public static function empty(): self
    {
        return new self(204, null);
    }

    public static function error(int $status, string $message): self
    {
        return new self($status, ['error' => $message]);
    }

    public function send(): void
    {
        http_response_code($this->status);
        if ($this->payload === null) {
            return;
        }
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($this->payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
