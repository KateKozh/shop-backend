<?php
declare(strict_types=1);
namespace App\UseCases;

final class GetCategories
{
    public function __construct(private CategoryStorage $categories) {}

    public function execute(): array
    {
        return $this->categories->findAll();
    }
}
