<?php
declare(strict_types=1);
namespace App\UseCases;

use App\Entities\Exception\ValidationError;

final class GetSalesReport
{
    public function __construct(private ReportStorage $reports) {}

    public function execute(string $from, string $to): array
    {
        foreach ([$from, $to] as $d) {
            $dt = \DateTimeImmutable::createFromFormat('Y-m-d', $d);
            if (!$dt || $dt->format('Y-m-d') !== $d) {
                throw new ValidationError('Даты в формате ГГГГ-ММ-ДД');
            }
        }
        if ($from > $to) {
            throw new ValidationError('Начало периода позже конца');
        }
        return $this->reports->salesByCategory($from, $to);
    }
}
