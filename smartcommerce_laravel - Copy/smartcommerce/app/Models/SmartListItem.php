<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmartListItem extends Model
{
    protected $fillable = ['smart_list_id', 'product_id', 'name', 'detail', 'unit_price', 'quantity', 'is_selected'];

    protected $casts = ['unit_price' => 'decimal:2', 'is_selected' => 'boolean'];

    public function smartList()
    {
        return $this->belongsTo(SmartList::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
