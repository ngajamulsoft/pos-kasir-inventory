<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'invoice',
        'transaction_date',
        'total',
        'bayar',
        'kembalian',
        'payment_method'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function transaction_details(){
        return $this->hasMany(TransactionDetail::class);
    }

    public function scopeSearch($query, $value)
    {
        $query->where('invoice','like',"%{$value}%");
    }

    protected $casts = [
        'transaction_date' => 'date',
    ];
}
