<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'detail', 'image_url', 'price', 'stock', 'is_active', 'is_featured'];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'stock' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlistItems()
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    public function priceInCents(): int
    {
        // Calculate totals using integers, not floating-point prices.
        return (int) round((float) $this->price * 100);
    }

    public function isOutOfStock(): bool
    {
        return $this->stock < 1;
    }

    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= 5;
    }

    public function imageUrl(): string
    {
        $value = trim((string) $this->image_url);

        if ($value !== '') {
            return str_starts_with($value, 'http://') || str_starts_with($value, 'https://')
                ? $value
                : asset(ltrim($value, '/'));
        }

        return $this->fallbackImage();
    }

    public function fallbackImage(): string
    {
        $slug = $this->category?->slug ?: 'pantry';
        $path = 'images/demo/'.$slug.'.svg';

        return File::exists(public_path($path))
            ? asset($path)
            : asset('images/demo/basket.svg');
    }

    public function ratingAttribute(): float
    {
        if (array_key_exists('approved_reviews_avg_rating', $this->attributes)) {
            return round((float) $this->attributes['approved_reviews_avg_rating'], 1);
        }

        return round((float) $this->approvedReviews()->avg('rating'), 1);
    }

    public function reviewCount(): int
    {
        if (array_key_exists('approved_reviews_count', $this->attributes)) {
            return (int) $this->attributes['approved_reviews_count'];
        }

        return $this->approvedReviews()->count();
    }
}
