<?php

namespace App\Models;

use App\Support\PublicAsset;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category_slug',
        'image_path',
        'show_on_products_page',
    ];

    protected $casts = [
        'show_on_products_page' => 'boolean',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return PublicAsset::url($this->image_path);
    }

    /** Связь: один тип — много материалов (внешний ключ material_type_id в materials) */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'material_type_id');
    }
}
