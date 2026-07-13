<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable =[
        'image','address','phone'
    ];

    public function users()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
