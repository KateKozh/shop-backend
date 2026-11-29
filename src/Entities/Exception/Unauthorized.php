<?php
declare(strict_types=1);
namespace App\Entities\Exception;

final class Unauthorized extends AppError
{
    public function httpStatus(): int
    {
        return 401;
    }
}
