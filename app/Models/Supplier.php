<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name','phone','address','notes','is_active'];

    public function scopeSearch($query, $value)
    {
        $query->where('name','like',"%{$value}%");
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
