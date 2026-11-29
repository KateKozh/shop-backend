<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Category;

interface CategoryStorage
{
    /** @return Category[] */
    public function findAll(): array;
}
