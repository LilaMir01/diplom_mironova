<?php

namespace App\Models;

use App\Support\PublicAsset;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class HomeSlide extends Model
{
    protected $fillable = [
        'slot',
        'image_path',
        'alt_text',
    ];

    protected function casts(): array
    {
        return [
            'slot' => 'integer',
        ];
    }

    /**
     * @return Collection<int, self>
     */
    public static function orderedForHome(): Collection
    {
        return static::query()->orderBy('slot')->get();
    }

    public function getImageUrlAttribute(): ?string
    {
        return PublicAsset::url($this->image_path);
    }
}
