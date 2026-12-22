<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'raw_material_id',
        'user_id',
        'quantity',
        'unit_price',
        'reference_type',
        'reference_id',
        'movement_date',
        'stock_before',
        'stock_after',
        'note'
    ];

    protected $casts = [
        'movement_date' => 'date',
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'stock_before' => 'decimal:2',
        'stock_after' => 'decimal:2',
    ];

    public static $reference_type = [
        'purchase' => 'Pembelian',
        'purchase_return' => 'Retur Pembelian',
        'production' => 'Produksi',
        'production_return' => 'Retur Produksi',
        'adjustment' => 'Penyesuaian',
        'opening' => 'Stok Awal',
        'waste' => 'Limbah',
        'sale' => 'Penjualan',
        'usage' => 'Pemakaian',
    ];


    public function getReferenceTypeLabelAttribute(): string
    {
        return self::$reference_type[$this->reference_type] ?? '-';
    }
    
    public function rawMaterial(){
        return $this->belongsTo(RawMaterial::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function purchase(){
        return $this->belongsTo(Purchase::class, 'reference_id');
    }

    // helper untuk UI
    public function getDirectionAttribute(){
        return $this->quantity >=0 ? 'in' : 'out';
    }

    public function getDirectionClassAttribute(){
        return $this->quantity >=0 ? 'success' : 'danger';
    }
    
    public function getAbsQuantityAttribute(){
        return abs($this->quantity);
    }
}
