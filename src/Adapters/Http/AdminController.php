<?php
declare(strict_types=1);
namespace App\Adapters\Http;

use App\UseCases\ChangeOrderStatus;
use App\UseCases\CreateProduct;
use App\UseCases\GetAllOrders;
use App\UseCases\GetSalesReport;
use App\UseCases\HideProduct;
use App\UseCases\UpdateProduct;

final class AdminController
{
    public function __construct(private CreateProduct $create, private UpdateProduct $update,
        private HideProduct $hide, private GetAllOrders $orders, private ChangeOrderStatus $status,
        private GetSalesReport $report) {}

    public function createProduct(Request $r): JsonResponse
    {
        return JsonResponse::created(Presenter::product($this->create->execute($r->json())));
    }

    public function updateProduct(Request $r): JsonResponse
    {
        return JsonResponse::ok(Presenter::product($this->update->execute($r->intParam('id'), $r->json())));
    }

    public function hideProduct(Request $r): JsonResponse
    {
        $this->hide->execute($r->intParam('id'));
        return JsonResponse::empty();
    }

    public function orders(Request $r): JsonResponse
    {
        $status = isset($r->query['status']) ? (string)$r->query['status'] : null;
        return JsonResponse::ok(array_map([Presenter::class, 'order'], $this->orders->execute($status)));
    }

    public function changeStatus(Request $r): JsonResponse
    {
        $order = $this->status->execute($r->intParam('id'), (string)($r->json()['status'] ?? ''));
        return JsonResponse::ok(Presenter::order($order));
    }

    public function salesReport(Request $r): JsonResponse
    {
        $from = (string)($r->query['from'] ?? date('Y-m-01'));
        $to = (string)($r->query['to'] ?? date('Y-m-d'));
        $rows = $this->report->execute($from, $to);
        return JsonResponse::ok(array_map(fn ($x) => ['category' => $x['category'],
            'items_sold' => $x['items_sold'], 'revenue' => $x['revenue_kop'] / 100], $rows));
    }
}
