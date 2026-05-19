<?php

namespace App\Support;

use App\Models\Material;
use App\Models\Order;
use Illuminate\Support\Collection;

class PopularMaterials
{
    /**
     * Топ продаваемых товаров по количеству единиц во всех заказах.
     *
     * @return Collection<int, array{material: Material, sold_qty: int}>
     */
    public static function top(int $limit = 5): Collection
    {
        $salesByMaterial = [];
        $sortedIds = self::sortedMaterialIdsBySales($salesByMaterial);

        $picked = collect();
        foreach ($sortedIds as $id) {
            if ($picked->count() >= $limit) {
                break;
            }
            $picked->push(['id' => $id, 'sold_qty' => $salesByMaterial[$id]]);
        }

        if ($picked->count() < $limit) {
            $exclude = $picked->pluck('id')->all();
            Material::query()
                ->whereNotIn('id', $exclude)
                ->whereNotNull('description')
                ->where('description', '!=', '')
                ->orderByDesc('id')
                ->limit($limit - $picked->count())
                ->pluck('id')
                ->each(function (int $id) use ($picked) {
                    $picked->push(['id' => $id, 'sold_qty' => 0]);
                });
        }

        if ($picked->isEmpty()) {
            return collect();
        }

        $ids = $picked->pluck('id')->all();
        $materialsById = Material::query()
            ->with(['manufacturer', 'materialType'])
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return $picked
            ->map(function (array $row) use ($materialsById) {
                $material = $materialsById->get($row['id']);
                if ($material === null) {
                    return null;
                }

                return [
                    'material' => $material,
                    'sold_qty' => (int) $row['sold_qty'],
                ];
            })
            ->filter()
            ->values();
    }

    /**
     * @param  array<int, int>  $salesByMaterial
     * @return list<int>
     */
    private static function sortedMaterialIdsBySales(array &$salesByMaterial): array
    {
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
            }
        }

        arsort($salesByMaterial, SORT_NUMERIC);

        return array_keys($salesByMaterial);
    }

    public static function excerpt(?string $text, int $maxLength = 180): string
    {
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)) ?? '');

        if ($plain === '') {
            return '';
        }

        if (mb_strlen($plain) <= $maxLength) {
            return $plain;
        }

        return mb_substr($plain, 0, $maxLength - 1).'…';
    }
}
