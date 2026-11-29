<?php
declare(strict_types=1);
namespace App\Entities\Exception;

/** Базовое исключение сценариев; статус HTTP подбирает адаптер. */
abstract class AppError extends \RuntimeException
{
    abstract public function httpStatus(): int;
}
