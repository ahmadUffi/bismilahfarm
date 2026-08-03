<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Kambing extends Model
{
    protected $fillable = [
        'name',
        'category',
        'weight',
        'age',
        'price',
        'stock',
        'image',
        'is_premium',
        'is_active',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
        'is_premium' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * URL gambar: pakai apa adanya bila URL eksternal, jika tidak resolve dari storage.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image)) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }

    /**
     * Harga terformat: Rp 3.500.000
     */
    public function getPriceFormattedAttribute(): string
    {
        return 'Rp '.number_format((int) $this->price, 0, ',', '.');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
