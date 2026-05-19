<?php

namespace App\Support;

use App\Models\Material;
use App\Models\Order;
use App\Models\SiteVisit;
use Carbon\Carbon;

class AnalyticsReport
{
    /**
     * @return array{
     *     chartYear: int,
     *     siteVisitsByMonth: list<array{label: string, visits: int}>,
     *     deviceTypes: list<array{key: string, label: string, percent: float, color: string, count: int}>,
     *     salesByMonth: list<array{label: string, count: int}>,
     *     topProducts: list<array{rank: int, name: string, manufacturer: string, sold_qty: int}>
     * }
     */
    public static function build(?int $year = null): array
    {
        $chartYear = $year ?? (int) Carbon::now()->year;
        $monthLabelsRu = [
            1 => 'янв.', 2 => 'февр.', 3 => 'мар.', 4 => 'апр.', 5 => 'май', 6 => 'июн.',
            7 => 'июл.', 8 => 'авг.', 9 => 'сент.', 10 => 'окт.', 11 => 'нояб.', 12 => 'дек.',
        ];

        $siteVisitsByMonth = self::siteVisitsByMonth($chartYear, $monthLabelsRu);
        $deviceTypes = self::deviceTypes($chartYear);
        $salesByMonth = self::salesByMonth($chartYear, $monthLabelsRu);
        $topProducts = self::topProducts(10);

        return compact('chartYear', 'siteVisitsByMonth', 'deviceTypes', 'salesByMonth', 'topProducts');
    }

    /**
     * @param  array{
     *     chartYear: int,
     *     siteVisitsByMonth: list<array{label: string, visits: int}>,
     *     deviceTypes: list<array{key: string, label: string, percent: float, color: string, count: int}>,
     *     salesByMonth: list<array{label: string, count: int}>,
     *     topProducts: list<array{rank: int, name: string, manufacturer: string, sold_qty: int}>
     * }  $data
     */
    public static function toPlainText(array $data): string
    {
        $lines = [];
        $lines[] = 'Отчёт по аналитике — Альта Дизайн';
        $lines[] = 'Год: '.$data['chartYear'];
        $lines[] = 'Дата формирования: '.now()->format('d.m.Y H:i');
        $lines[] = '';
        $lines[] = '=== Топ-10 самых популярных товаров ===';
        if ($data['topProducts'] === []) {
            $lines[] = 'Нет данных о продажах.';
        } else {
            foreach ($data['topProducts'] as $row) {
                $lines[] = sprintf(
                    '%d. %s | Производитель: %s | Продано: %d шт.',
                    $row['rank'],
                    $row['name'],
                    $row['manufacturer'],
                    $row['sold_qty']
                );
            }
        }
        $lines[] = '';
        $lines[] = '=== Посещаемость сайта (по месяцам) ===';
        foreach ($data['siteVisitsByMonth'] as $row) {
            $lines[] = $row['label'].' — '.$row['visits'].' визитов';
        }
        $lines[] = '';
        $lines[] = '=== Тип устройства ===';
        foreach ($data['deviceTypes'] as $device) {
            $lines[] = sprintf(
                '%s — %d визитов (%.1f%%)',
                $device['label'],
                $device['count'],
                $device['percent']
            );
        }
        $lines[] = '';
        $lines[] = '=== Количество продаж (заказов по месяцам) ===';
        foreach ($data['salesByMonth'] as $row) {
            $lines[] = $row['label'].' — '.$row['count'].' заказов';
        }

        return implode("\n", $lines)."\n";
    }

    /**
     * @return list<array{rank: int, name: string, manufacturer: string, sold_qty: int}>
     */
    public static function topProducts(int $limit = 10): array
    {
        $salesByMaterial = [];
        $nameHintByMaterial = [];

        foreach (Order::query()->select(['items'])->cursor() as $order) {
            foreach ($order->items ?? [] as $item) {
                $id = (int) ($item['id'] ?? 0);
                if ($id < 1) {
                    continue;
                }
                $qty = max(1, (int) ($item['qty'] ?? 0));
                $salesByMaterial[$id] = ($salesByMaterial[$id] ?? 0) + $qty;
                $name = isset($item['name']) ? trim((string) $item['name']) : '';
                if ($name !== '') {
                    $nameHintByMaterial[$id] = $name;
                }
            }
        }

        arsort($salesByMaterial, SORT_NUMERIC);
        $ids = array_slice(array_keys($salesByMaterial), 0, $limit);
        if ($ids === []) {
            return [];
        }

        $materialsById = Material::query()
            ->with('manufacturer')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        $rows = [];
        $rank = 1;
        foreach ($ids as $id) {
            $material = $materialsById->get($id);
            $rows[] = [
                'rank' => $rank,
                'name' => $material?->product_name ?? ($nameHintByMaterial[$id] ?? '—'),
                'manufacturer' => $material?->manufacturer?->name ?? '—',
                'sold_qty' => $salesByMaterial[$id] ?? 0,
            ];
            $rank++;
        }

        return $rows;
    }

    /**
     * @param  array<int, string>  $monthLabelsRu
     * @return list<array{label: string, visits: int}>
     */
    private static function siteVisitsByMonth(int $year, array $monthLabelsRu): array
    {
        $series = [];
        for ($month = 1; $month <= 12; $month++) {
            $series[] = [
                'label' => $monthLabelsRu[$month] ?? (string) $month,
                'visits' => SiteVisit::query()
                    ->whereYear('visited_at', $year)
                    ->whereMonth('visited_at', $month)
                    ->count(),
            ];
        }

        return $series;
    }

    /**
     * @param  array<int, string>  $monthLabelsRu
     * @return list<array{label: string, count: int}>
     */
    private static function salesByMonth(int $year, array $monthLabelsRu): array
    {
        $series = [];
        for ($month = 1; $month <= 12; $month++) {
            $series[] = [
                'label' => $monthLabelsRu[$month] ?? (string) $month,
                'count' => Order::query()
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->count(),
            ];
        }

        return $series;
    }

    /**
     * @return list<array{key: string, label: string, percent: float, color: string, count: int}>
     */
    private static function deviceTypes(int $year): array
    {
        $definitions = [
            'pc' => ['label' => 'ПК', 'color' => '#FF8C6D'],
            'mobile' => ['label' => 'Смартфоны', 'color' => '#FACC15'],
            'tablet' => ['label' => 'Планшеты', 'color' => '#38BDF8'],
            'tv' => ['label' => 'ТВ', 'color' => '#22C55E'],
        ];

        $counts = SiteVisit::query()
            ->whereYear('visited_at', $year)
            ->selectRaw('device_type, COUNT(*) as visits_count')
            ->groupBy('device_type')
            ->pluck('visits_count', 'device_type');

        $total = (int) $counts->sum();
        $result = [];

        foreach ($definitions as $key => $meta) {
            $count = (int) ($counts[$key] ?? 0);
            $percent = $total > 0 ? round($count / $total * 100, 1) : 0.0;
            $result[] = [
                'key' => $key,
                'label' => $meta['label'],
                'color' => $meta['color'],
                'count' => $count,
                'percent' => $percent,
            ];
        }

        return $result;
    }
}
