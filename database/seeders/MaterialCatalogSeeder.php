<?php

namespace Database\Seeders;

use App\Models\Manufacturer;
use App\Models\Material;
use App\Models\MaterialType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MaterialCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $typeNames = [
            'Битумная плитка',
            'Искусственный камень',
            'Панели ПВХ',
            'Сайдинг металлический',
            'Сайдинг ПВХ',
            'Система отделки углов и окон',
            'Фиброцементный сайдинг',
            'Система крепления фасадов ПВХ',
            'Термопанели',
            'Система крепления фасадов',
        ];

        $types = collect($typeNames)->map(function (string $name) {
            return MaterialType::updateOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name), 'category_slug' => 'facade']
            );
        })->all();

        $manufacturers = [
            Manufacturer::updateOrCreate(['name' => 'Альта Профиль'], ['logo_path' => 'images/catalog/bitum.png']),
            Manufacturer::updateOrCreate(['name' => 'Docke'], ['logo_path' => null]),
            Manufacturer::updateOrCreate(['name' => 'Гранд Лайн'], ['logo_path' => null]),
        ];

        $alta = $manufacturers[0];

        $demoImage = 'images/catalog/bitum.png';

        Material::updateOrCreate(
            [
                'material_type_id' => $types[0]->id,
                'manufacturer_id' => $alta->id,
                'product_name' => 'Аляска Ивори',
            ],
            [
                'color' => 'Ивори',
                'dimensions' => '3 x 0,205 м',
                'image_path' => $demoImage,
                'gallery_paths' => null,
                'stock_mode' => 'text',
                'stock_text' => null,
                'stock_qty' => 120,
                'price' => 240,
            ]
        );

        Material::updateOrCreate(
            [
                'material_type_id' => $types[0]->id,
                'manufacturer_id' => $alta->id,
                'product_name' => 'Гарден',
            ],
            [
                'color' => 'Гарден',
                'dimensions' => '3 x 0,205 м',
                'image_path' => $demoImage,
                'gallery_paths' => null,
                'stock_mode' => 'on_order',
                'stock_text' => null,
                'stock_qty' => null,
                'price' => 240,
            ]
        );
    }
}
