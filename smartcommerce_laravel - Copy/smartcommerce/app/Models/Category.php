<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function activeProducts()
    {
        return $this->hasMany(Product::class)->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('name');
    }

    public function imageUrl(): string
    {
        $path = 'images/demo/'.$this->slug.'.svg';

        return File::exists(public_path($path))
            ? asset($path)
            : asset('images/demo/basket.svg');
    }

    public function iconName(): string
    {
        return match ($this->slug) {
            'dairy' => 'droplet',
            'meat' => 'beef',
            'fresh' => 'leaf',
            'drinks' => 'cup',
            'bakery' => 'bread',
            'frozen' => 'snow',
            'snacks' => 'cookie',
            default => 'box',
        };
    }

    public static function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $counter = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
