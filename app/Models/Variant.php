<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Variant extends Model
{
    protected $fillable = ['name','slug'];
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    public function product_details()
    {
        return $this->hasMany(ProductDetail::class);
    }
}
