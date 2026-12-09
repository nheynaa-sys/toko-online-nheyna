<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'product_id',
    'sku',
    'size',
    'color',
    'image_url',
    'material_or_spec',
    'price_override',
    'stock_quantity',
    'weight_gram',
])]
class ProductVariant extends Model
{
    protected $table = 'product_variants';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_override' => 'decimal:2',
            'stock_quantity' => 'integer',
            'weight_gram' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return HasMany<CartItem, $this>
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Resolve the effective unit price for this variant.
     */
    public function effectivePrice(): float
    {
        if ($this->price_override !== null) {
            return (float) $this->price_override;
        }

        return (float) $this->product->base_price;
    }

    /**
     * Resolve the image URL for this color variant, falling back to the primary product image.
     */
    public function imageUrl(): string
    {
        return $this->image_url ?: $this->product->primaryImageUrl();
    }

    /**
     * Resolve a display hex color swatch from the variant color label.
     */
    public function colorHex(): string
    {
        $label = strtolower(trim((string) $this->color));

        $exactMap = [
            'hitam' => '#141416',
            'hitam putih' => '#18181B',
            'hitam abu' => '#3F3F46',
            'hitam pink' => '#27272A',
            'hitam merah' => '#18181B',
            'hitam biru' => '#1D4ED8',
            'merah' => '#D92027',
            'merah hitam' => '#D92027',
            'pink merah' => '#F472B6',
            'dusty pink' => '#D89CAE',
            'pastel pink' => '#F9A8D4',
            'lilac putih' => '#C084FC',
            'lavender' => '#8B9DC3',
            'biru perak' => '#2563EB',
            'biru hitam' => '#1E3A8A',
            'biru elektrik' => '#2563EB',
            'biru putih' => '#3B82F6',
            'navy putih' => '#1E3A8A',
            'navy gelap' => '#1E3A8A',
            'putih teal' => '#0D9488',
            'putih' => '#F8FAFC',
        ];

        if (isset($exactMap[$label])) {
            return $exactMap[$label];
        }

        return match (true) {
            str_contains($label, 'merah'), str_contains($label, 'red'), str_contains($label, 'crimson') => '#D92027',
            str_contains($label, 'pink'), str_contains($label, 'rose') => '#F472B6',
            str_contains($label, 'lilac'), str_contains($label, 'lavender'), str_contains($label, 'ungu') => '#A78BFA',
            str_contains($label, 'navy') => '#1E3A8A',
            str_contains($label, 'biru'), str_contains($label, 'blue') => '#2563EB',
            str_contains($label, 'teal'), str_contains($label, 'hijau'), str_contains($label, 'green') => '#0D9488',
            str_contains($label, 'putih'), str_contains($label, 'white') => '#F8FAFC',
            str_contains($label, 'abu'), str_contains($label, 'grey'), str_contains($label, 'gray') => '#64748B',
            default => '#141416',
        };
    }

    /**
     * Build a human-readable label describing size, color, and material.
     */
    public function summaryLabel(): string
    {
        return implode(' · ', array_filter([
            $this->size,
            $this->color,
            $this->material_or_spec,
        ]));
    }
}
