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

    public function rawMaterial(){
        return $this->belongsTo(RawMaterial::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function purchase(){
        return $this->belongsTo(Purchase::class, 'reference_id')->where('reference_type', 'purchase');
    }

    // helper untuk UI
    public function getDirectionAttribute(){
        return $this->quantity >=0 ? 'in' : 'out';
    }
    
    public function getAbsQuantityAttribute(){
        return abs($this->quantity);
    }
}
