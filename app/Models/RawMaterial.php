<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RawMaterial extends Model
{
    use SoftDeletes;
    public static $UNIT = [
        'kg' => 'Kilogram',
        'g' => 'Gram',
        'l' => 'Liter',
        'ml' => 'Milliliter',
        'pcs' => 'Pieces',
        'box' => 'Box',
        'item' => 'Item',
    ];
    
    protected $fillable = [
        'name',
        'code',
        'unit',
        'stock',
        'min_stock',
        'last_purchase_price',
        'notes',
        'is_active'
    ];

    public function scopeSearch($query, $value)
    {
        $query->where(function($q) use ($value) {
        $q->where('name', 'like', "%{$value}%")
          ->orWhere('code', 'like', "%{$value}%");
        });
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }


    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<', 'min_stock');
    }
}
