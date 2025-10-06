<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catagory extends Model
{
    protected $fillable = [
        'title',
        'status',
        'slug',
        'icon'
    ];

    function products(){ 
        return $this->hasMany(Product::class);
    }
}
