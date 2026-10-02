<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name', 'slug', 'description','is_favorite','image','is_active','category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function product_details()
    {
        return $this->hasMany(ProductDetail::class);
    }

    public function scopeSearch($query, $value)
    {
        $query->where('name','like',"%{$value}%");
    }
}
