<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Order;
use App\Support\AnalyticsReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $monthLabelsRu = $this->monthLabelsRu();
        $chartYear = (int) Carbon::now()->year;

        $report = AnalyticsReport::build($chartYear);
        $siteVisitsByMonth = $report['siteVisitsByMonth'];
        $maxSiteVisits = max(1, ...array_map(fn ($row) => (int) $row['visits'], $siteVisitsByMonth));
        $deviceTypes = $report['deviceTypes'];
        $salesByMonth = $report['salesByMonth'];
        $maxMonthlySales = max(1, ...array_map(fn ($row) => (int) $row['count'], $salesByMonth));

        $salesByMaterial = [];
        $nameHintByMaterial = [];

        foreach (Order::query()->select(['items'])->cursor() as $order) {
            foreach ($order->items ?? [] as $item) {
                $id = (int) ($item['id'] ?? 0);
                if ($id < 1) {
                    continue;
                }
                $qty = (int) ($item['qty'] ?? 0);
                if ($qty < 1) {
                    $qty = 1;
                }
                $salesByMaterial[$id] = ($salesByMaterial[$id] ?? 0) + $qty;
                $name = isset($item['name']) ? trim((string) $item['name']) : '';
                if ($name !== '') {
                    $nameHintByMaterial[$id] = $name;
                }
            }
        }

        arsort($salesByMaterial, SORT_NUMERIC);
        $sortedIds = array_keys($salesByMaterial);
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $totalProducts = count($sortedIds);
        $offset = ($currentPage - 1) * $perPage;
        $pageIds = array_slice($sortedIds, $offset, $perPage);

        $materialsById = Material::query()
            ->with(['manufacturer', 'materialType'])
            ->whereIn('id', $pageIds)
            ->get()
            ->keyBy('id');

        $popularRows = collect($pageIds)->map(function (int $id) use ($salesByMaterial, $materialsById, $nameHintByMaterial) {
            return [
                'material' => $materialsById->get($id),
                'sold_qty' => $salesByMaterial[$id] ?? 0,
                'label' => $nameHintByMaterial[$id] ?? null,
            ];
        });

        $popularProducts = new LengthAwarePaginator(
            $popularRows,
            $totalProducts,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => 'page',
            ]
        );
        $popularProducts->withQueryString();

        return view('analytics', compact(
            'siteVisitsByMonth',
            'maxSiteVisits',
            'deviceTypes',
            'salesByMonth',
            'maxMonthlySales',
            'popularProducts',
            'chartYear',
        ));
    }

    public function exportReport(): StreamedResponse
    {
        $report = AnalyticsReport::build();
        $content = AnalyticsReport::toPlainText($report);
        $filename = 'analytics-report-'.$report['chartYear'].'.txt';

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function monthLabelsRu(): array
    {
        return [
            1 => 'янв.', 2 => 'февр.', 3 => 'мар.', 4 => 'апр.', 5 => 'май', 6 => 'июн.',
            7 => 'июл.', 8 => 'авг.', 9 => 'сент.', 10 => 'окт.', 11 => 'нояб.', 12 => 'дек.',
        ];
    }
}
