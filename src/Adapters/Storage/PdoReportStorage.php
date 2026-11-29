<?php
declare(strict_types=1);
namespace App\Adapters\Storage;

use App\UseCases\ReportStorage;
use PDO;

final class PdoReportStorage implements ReportStorage
{
    public function __construct(private PDO $pdo) {}

    public function salesByCategory(string $from, string $to): array
    {
        $st = $this->pdo->prepare(
            'SELECT category_name, items_sold, (revenue*100)::bigint AS revenue_kop FROM sales_by_category(:f, :t)'
        );
        $st->execute(['f' => $from, 't' => $to]);
        return array_map(fn ($r) => [
            'category' => $r['category_name'], 'items_sold' => (int)$r['items_sold'], 'revenue_kop' => (int)$r['revenue_kop'],
        ], $st->fetchAll());
    }
}
