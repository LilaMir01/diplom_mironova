<?php

namespace App\Models;

use App\Support\PublicAsset;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $fillable = [
        'material_type_id',
        'manufacturer_id',
        'product_name',
        'color',
        'dimensions',
        'dimensions_unit',
        'description',
        'image_path',
        'gallery_paths',
        'stock_mode',
        'stock_text',
        'stock_qty',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'gallery_paths' => 'array',
        'stock_qty' => 'integer',
    ];

    public function materialType(): BelongsTo
    {
        return $this->belongsTo(MaterialType::class, 'material_type_id');
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class, 'manufacturer_id');
    }

    /** Краткое описание для вывода в таблицах */
    public function getDisplayNameAttribute(): string
    {
        $type = $this->materialType?->name ?? '—';
        $manuf = $this->manufacturer?->name ?? '—';
        $priceLabel = number_format((float) $this->price, 0, '.', ',');

        return "{$type}, {$manuf}, {$this->product_name}".($this->dimensions_label ? ", {$this->dimensions_label}" : '').", {$priceLabel} ₽";
    }

    public function getDimensionsLabelAttribute(): ?string
    {
        $dims = trim((string) ($this->dimensions ?? ''));
        if ($dims === '') {
            return null;
        }

        $unit = trim((string) ($this->dimensions_unit ?? ''));

        return $unit !== '' ? "{$dims} {$unit}" : $dims;
    }

    /** URL основного фото */
    public function getImageUrlAttribute(): ?string
    {
        return PublicAsset::url($this->image_path);
    }

    /** URL дополнительных фото (порядок как в БД) */
    public function getGalleryUrlsAttribute(): array
    {
        $out = [];
        foreach ($this->gallery_paths ?? [] as $rel) {
            $u = PublicAsset::url(is_string($rel) ? $rel : null);
            if ($u !== null) {
                $out[] = $u;
            }
        }

        return $out;
    }

    /**
     * Все URL для галереи в модалке: основное + дополнительные (без дубликатов).
     *
     * @return list<string>
     */
    public function allImageUrls(): array
    {
        $urls = [];
        $main = $this->image_url;
        if ($main !== null && $main !== '') {
            $urls[] = $main;
        }
        foreach ($this->gallery_urls as $u) {
            if ($u !== '' && ! in_array($u, $urls, true)) {
                $urls[] = $u;
            }
        }

        return $urls;
    }

    public function getAvailabilityDisplayAttribute(): string
    {
        return $this->availabilityLineForCatalog();
    }

    /**
     * Строка наличия для каталога и модального окна (с «шт.» для числового остатка).
     */
    public function isOnOrder(): bool
    {
        return ($this->stock_mode ?? 'text') === 'on_order';
    }

    public function availabilityLineForCatalog(): string
    {
        if ($this->isOnOrder()) {
            return 'Под заказ';
        }

        $qty = $this->stock_qty;
        if ($qty !== null && $qty > 0) {
            return ((int) $qty).' шт.';
        }

        $t = trim((string) ($this->stock_text ?? ''));
        if ($t === '') {
            return '—';
        }

        if (preg_match('/^\d+$/', $t)) {
            return $t.' шт.';
        }

        return $t;
    }

    public function hasFiniteStock(): bool
    {
        if ($this->isOnOrder()) {
            return false;
        }

        return $this->stock_qty !== null;
    }

    public function maxPurchasableQty(): ?int
    {
        return $this->hasFiniteStock() ? (int) $this->stock_qty : null;
    }
}
