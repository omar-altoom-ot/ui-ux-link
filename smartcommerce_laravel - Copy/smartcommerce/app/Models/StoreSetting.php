<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

class StoreSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Return the merged settings array (defaults + database overrides).
     */
    public static function values(array $defaults = []): array
    {
        $defaults = array_merge(config('store', []), $defaults);

        try {
            $saved = Cache::remember('store.settings', 3600, function () {
                return static::query()->pluck('value', 'key')->all();
            });
        } catch (Throwable) {
            $saved = [];
        }

        $saved = array_filter($saved, fn ($value) => $value !== null && $value !== '');

        return array_merge($defaults, $saved);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::values()[$key] ?? $default;
    }

    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('store.settings');
    }
}
