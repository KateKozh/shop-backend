<?php
declare(strict_types=1);
namespace App\Entities\Exception;

final class NotFound extends AppError
{
    public function httpStatus(): int
    {
        return 404;
    }
}
