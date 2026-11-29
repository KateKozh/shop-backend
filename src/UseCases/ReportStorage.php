<?php
declare(strict_types=1);
namespace App\UseCases;

interface ReportStorage
{
    /** @return array<int, array{category: string, items_sold: int, revenue_kop: int}> */
    public function salesByCategory(string $from, string $to): array;
}
