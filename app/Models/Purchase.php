<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use SoftDeletes;

    public static $STATUS = [
        'paid' => 'Lunas',
        'unpaid' => 'Belum Lunas',
        'partial' => 'Sebagian',
        'canceled' => 'Dibatalkan'
    ];
    public static $PAYMENT = [
        'cash' => 'Cash',
        'transfer' => 'Transfer',
        'credit' => 'Credit'
    ];

    protected $fillable = [
        'number',
        'supplier_id',
        'supplier_name',
        'purchase_date',
        'payment_method',
        'status',
        'total',
        'notes',
        'user_id'
    ];

    protected $cast = [
        'purchase_date' => 'date',
        'total' => 'decimal:2',
        'status' => 'string'
    ];
     public function scopeSearch($query, $value)
    {
        $query->where(function($q) use ($value) {
        $q->where('supplier_name', 'like', "%{$value}%")
          ->orWhere('number', 'like', "%{$value}%")
          ->orWhere('purchase_date', 'like', "%{$value}%");
        });
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'reference_id')
                    ->where('stock_movements.reference_type', 'purchase');
    }
}
