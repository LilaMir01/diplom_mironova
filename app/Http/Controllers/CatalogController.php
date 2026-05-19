<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialType;
use App\Support\PublicAsset;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    /**
     * Фон карточки на странице «Продукция»: файл в public/images/catalog/{slug}.(jpg|jpeg|png|webp).
     *
     * @return string|null путь относительно public для asset(), либо null
     */
    public static function catalogCardBackgroundRelativePath(string $slug): ?string
    {
        $dir = 'images/catalog';
        foreach (['.jpg', '.jpeg', '.png', '.webp'] as $ext) {
            $relative = $dir.'/'.$slug.$ext;
            if (is_file(public_path($relative))) {
                return $relative;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public static function facadeSectionNames(): array
    {
        return [
            'Сайдинг ПВХ',
            'Панели ПВХ',
            'Сайдинг металлический',
            'Битумная плитка',
            'Искусственный камень',
            'Система отделки углов и окон',
            'Фиброцементный сайдинг',
            'Система крепления фасадов ПВХ',
            'Термопанели',
            'Система крепления фасадов',
        ];
    }

    /**
     * @return list<array{slug: string, name: string}>
     */
    public static function otherCategoryDefinitions(): array
    {
        return [
            ['slug' => 'floor', 'name' => 'Напольные покрытия'],
            ['slug' => 'terrace', 'name' => 'Террасная доска'],
            ['slug' => 'drainage', 'name' => 'Водосточные системы'],
            ['slug' => 'ventilation', 'name' => 'Вентиляция'],
            ['slug' => 'insulation', 'name' => 'Утеплитель и изоляция'],
        ];
    }

    public function index(Request $request)
    {
        $cards = $this->buildProductPageCards();
        $perPage = 16;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $total = $cards->count();
        $pageItems = $cards->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $productCards = new LengthAwarePaginator(
            $pageItems,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => 'page',
            ]
        );
        $productCards->withQueryString();

        return view('catalog.index', compact('productCards'));
    }

    /**
     * @return Collection<int, array{name: string, slug: string, image_url: string|null, url: string}>
     */
    private function buildProductPageCards(): Collection
    {
        $cards = collect();
        $usedSlugs = collect();

        foreach (self::facadeSectionNames() as $name) {
            $slug = Str::slug($name);
            $type = MaterialType::query()->where('slug', $slug)->first();
            $cards->push($this->cardPayload(
                $name,
                $slug,
                route('catalog.section', ['category' => 'facade', 'sectionSlug' => $slug]),
                $this->resolveCardImageUrl($name, $slug, $type?->image_path),
            ));
            $usedSlugs->push($slug);
        }

        foreach (self::otherCategoryDefinitions() as $row) {
            $cards->push($this->cardPayload(
                $row['name'],
                $row['slug'],
                route('catalog.category', $row['slug']),
                $this->resolveCardImageUrl($row['name'], $row['slug'], null),
            ));
            $usedSlugs->push($row['slug']);
        }

        MaterialType::query()
            ->where('show_on_products_page', true)
            ->orderBy('id')
            ->get()
            ->each(function (MaterialType $type) use ($cards, $usedSlugs) {
                if ($usedSlugs->contains($type->slug)) {
                    return;
                }
                $cards->push($this->cardPayload(
                    $type->name,
                    $type->slug,
                    route('catalog.section', ['category' => 'facade', 'sectionSlug' => $type->slug]),
                    $this->resolveCardImageUrl($type->name, $type->slug, $type->image_path),
                ));
                $usedSlugs->push($type->slug);
            });

        return $cards;
    }

    /**
     * @return array{name: string, slug: string, image_url: string|null, url: string}
     */
    private function cardPayload(string $name, string $slug, string $url, ?string $imageUrl): array
    {
        return [
            'name' => $name,
            'slug' => $slug,
            'url' => $url,
            'image_url' => $imageUrl,
        ];
    }

    private function resolveCardImageUrl(string $name, string $slug, ?string $imagePath): ?string
    {
        $fromDb = PublicAsset::url($imagePath);
        if ($fromDb !== null) {
            return $fromDb;
        }

        $byName = self::catalogImageFilesByName();
        if (isset($byName[$name])) {
            return asset($byName[$name]);
        }

        $relative = self::catalogCardBackgroundRelativePath($slug);

        return $relative !== null ? asset($relative) : null;
    }

    /**
     * @return array<string, string>
     */
    private static function catalogImageFilesByName(): array
    {
        return [
            'Сайдинг ПВХ' => 'images/catalog/sajding-pvh.png',
            'Панели ПВХ' => 'images/catalog/facsdes_pvh.png',
            'Сайдинг металлический' => 'images/catalog/metal.png',
            'Битумная плитка' => 'images/catalog/bitum.png',
            'Искусственный камень' => 'images/catalog/kamen.png',
            'Система отделки углов и окон' => 'images/catalog/windowsandygol.png',
            'Фиброцементный сайдинг' => 'images/catalog/fibro.png',
            'Система крепления фасадов ПВХ' => 'images/catalog/sistem.png',
            'Термопанели' => 'images/catalog/termo.png',
            'Система крепления фасадов' => 'images/catalog/sistmenal.png',
            'Напольные покрытия' => 'images/catalog/pol.png',
            'Террасная доска' => 'images/catalog/terr.png',
            'Водосточные системы' => 'images/catalog/vodos.png',
            'Вентиляция' => 'images/catalog/vent.png',
            'Утеплитель и изоляция' => 'images/catalog/izo.png',
        ];
    }

    public function category(Request $request, string $category)
    {
        if ($category === 'facade') {
            return redirect()->route('catalog.index');
        }

        $titles = [
            'floor' => 'Напольные покрытия',
            'terrace' => 'Террасная доска',
            'drainage' => 'Водосточные системы',
            'ventilation' => 'Вентиляция',
            'insulation' => 'Утеплитель и изоляция',
        ];

        $categoryTitle = $titles[$category] ?? ucfirst($category);

        $minPrice = 0;
        $maxPrice = 100000;
        $priceFrom = (int) $request->get('price_from', $minPrice);
        $priceTo = (int) $request->get('price_to', $maxPrice);

        $priceFrom = max($minPrice, min($priceFrom, $maxPrice));
        $priceTo = max($minPrice, min($priceTo, $maxPrice));
        if ($priceFrom > $priceTo) {
            [$priceFrom, $priceTo] = [$priceTo, $priceFrom];
        }

        $materials = collect();

        return view('catalog.category-products', compact(
            'categoryTitle',
            'materials',
            'priceFrom',
            'priceTo',
            'minPrice',
            'maxPrice'
        ));
    }

    public function section(Request $request, string $category, string $sectionSlug)
    {
        abort_unless($category === 'facade', 404);

        $section = MaterialType::where('slug', $sectionSlug)->firstOrFail();
        $baseQuery = Material::where('material_type_id', $section->id);

        $minPrice = (int) ($baseQuery->min('price') ?? 0);
        $maxPrice = (int) ($baseQuery->max('price') ?? 100000);
        if ($maxPrice < $minPrice) {
            $minPrice = 0;
            $maxPrice = 100000;
        }

        $priceFrom = (int) $request->get('price_from', $minPrice);
        $priceTo = (int) $request->get('price_to', $maxPrice);
        $manufacturerId = $request->get('manufacturer_id') ? (int) $request->get('manufacturer_id') : null;

        $priceFrom = max($minPrice, min($priceFrom, $maxPrice));
        $priceTo = max($minPrice, min($priceTo, $maxPrice));
        if ($priceFrom > $priceTo) {
            [$priceFrom, $priceTo] = [$priceTo, $priceFrom];
        }

        $materialsQuery = Material::with('manufacturer')
            ->where('material_type_id', $section->id)
            ->whereBetween('price', [$priceFrom, $priceTo]);

        if ($manufacturerId) {
            $materialsQuery->where('manufacturer_id', $manufacturerId);
        }

        $materials = $materialsQuery->orderBy('product_name')->get();

        $catalogProductsModalData = $materials->map(function (Material $m) {
            $images = $m->allImageUrls();
            $mainImage = $images[0] ?? null;

            return [
                'id' => $m->id,
                'name' => $m->product_name,
                'priceFormatted' => number_format((float) $m->price, 0, '.', ',').' ₽',
                'color' => $m->color ?? '',
                'manufacturer' => $m->manufacturer?->name ?? '',
                'description' => $m->description ?? '',
                'image' => $mainImage,
                'images' => $images,
                'availability' => $m->availability_display,
                'stockQty' => $m->stock_qty,
                'stockOnOrder' => $m->isOnOrder(),
                'dimensions' => $m->dimensions_label ?? '',
                'cartUrl' => route('cart.add', $m),
                'buyNowUrl' => route('cart.buy_now', $m),
            ];
        })->values()->all();

        $manufacturers = \App\Models\Manufacturer::whereIn('id', function ($query) use ($section) {
            $query->select('manufacturer_id')
                ->from('materials')
                ->where('material_type_id', $section->id)
                ->distinct();
        })->orderBy('name')->get();

        return view('catalog.section-products', compact(
            'section',
            'materials',
            'catalogProductsModalData',
            'manufacturers',
            'priceFrom',
            'priceTo',
            'minPrice',
            'maxPrice',
            'manufacturerId'
        ));
    }
}
