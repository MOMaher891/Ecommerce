<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'compare_at_price',
        'stock_quantity',
        'is_active',
        'featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
            'featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name).'-'.Str::lower(Str::random(5));
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    /**
     * Comprehensive catalog filter scope.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query->when($filters['category'] ?? null, function (Builder $q, string|int $category) {
            $q->where(function (Builder $sub) use ($category) {
                if (is_numeric($category)) {
                    $sub->where('category_id', $category)
                        ->orWhereHas('category', fn ($c) => $c->where('parent_id', $category));
                } else {
                    $sub->whereHas('category', fn ($c) => $c->where('slug', $category)->orWhereHas('parent', fn ($p) => $p->where('slug', $category)));
                }
            });
        });

        $query->when($filters['size'] ?? null, function (Builder $q, string|array $size) {
            $sizes = is_array($size) ? $size : [$size];
            $q->whereHas('variants', fn (Builder $v) => $v->whereIn('size', $sizes));
        });

        $query->when($filters['color'] ?? null, function (Builder $q, string|array $color) {
            $colors = is_array($color) ? $color : [$color];
            $q->whereHas('variants', fn (Builder $v) => $v->whereIn('color_name', $colors));
        });

        $query->when(isset($filters['min_price']), function (Builder $q) use ($filters) {
            $q->where('price', '>=', (float) $filters['min_price']);
        });

        $query->when(isset($filters['max_price']), function (Builder $q) use ($filters) {
            $q->where('price', '<=', (float) $filters['max_price']);
        });

        $query->when($filters['search'] ?? null, function (Builder $q, string $search) {
            $q->where(function (Builder $sq) use ($search) {
                $sq->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        });

        // Sorting
        $sort = $filters['sort'] ?? 'newest';

        return match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'bestseller' => $query->withCount('orderItems')->orderByDesc('order_items_count'),
            default => $query->latest(),
        };
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->compare_at_price && $this->compare_at_price > $this->price) {
            return (int) round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
        }

        return null;
    }

    public function getPrimaryImageUrlAttribute(): ?string
    {
        $primary = $this->relationLoaded('primaryImage') ? $this->primaryImage : $this->primaryImage()->first();
        $image = $primary ?: $this->images->first();

        return $image?->url;
    }
}
