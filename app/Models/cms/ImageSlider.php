<?php

namespace App\Models\cms;

use Illuminate\Database\Eloquent\Model;

class ImageSlider extends Model
{
    protected $fillable = [
        'title',
        'image',
        'description',
    ];
}
