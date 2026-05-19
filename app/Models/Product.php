<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'product_code',
        'name',
        'slug',
        'category_id',
        'brand',
        'price',
        'gender',
        'upper_material',
        'sole_material',
        'weight_gram',
        'cushioning_level',
        'color_options',
        'size_range',
        'waterproof',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'weight_gram' => 'integer',
            'waterproof' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Build text representation for embedding generation.
     */
    public function getEmbeddingText(): string
    {
        $parts = [
            "Nama: {$this->name}",
            "Merek: {$this->brand}",
            "Kategori: " . ($this->category?->name ?? ''),
            "Harga: Rp " . number_format($this->price, 0, ',', '.'),
            "Gender: {$this->gender}",
        ];

        if ($this->upper_material) {
            $parts[] = "Material Atas: {$this->upper_material}";
        }
        if ($this->sole_material) {
            $parts[] = "Material Sol: {$this->sole_material}";
        }
        if ($this->weight_gram) {
            $parts[] = "Berat: {$this->weight_gram}g";
        }
        if ($this->cushioning_level) {
            $parts[] = "Level Bantalan: {$this->cushioning_level}";
        }
        if ($this->color_options) {
            $parts[] = "Warna: {$this->color_options}";
        }
        if ($this->size_range) {
            $parts[] = "Ukuran: {$this->size_range}";
        }
        if ($this->waterproof) {
            $parts[] = "Waterproof: Ya";
        }
        if ($this->description) {
            $parts[] = "Deskripsi: {$this->description}";
        }

        return implode('. ', $parts);
    }

    /**
     * Get formatted price in Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // Scopes
    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByBrand(Builder $query, string $brand): Builder
    {
        return $query->where('brand', $brand);
    }

    public function scopeByGender(Builder $query, string $gender): Builder
    {
        return $query->where('gender', $gender);
    }

    public function scopeByPriceRange(Builder $query, ?int $min = null, ?int $max = null): Builder
    {
        if ($min !== null) {
            $query->where('price', '>=', $min);
        }
        if ($max !== null) {
            $query->where('price', '<=', $max);
        }

        return $query;
    }
}
