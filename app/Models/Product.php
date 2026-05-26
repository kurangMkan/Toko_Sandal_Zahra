<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    public function getTotalStockAttribute()
    {
        return $this->sizes()->sum('stock');
    }

    public function restocks()
    {
        return $this->hasMany(Restock::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
