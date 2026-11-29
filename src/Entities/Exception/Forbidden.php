<?php
declare(strict_types=1);
namespace App\Entities\Exception;

final class Forbidden extends AppError
{
    public function httpStatus(): int
    {
        return 403;
    }
}
