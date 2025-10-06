<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $guarded = [
    'id'
    


];


 function catagory(){ 
    return $this->belongsTo(catagory::class);
 }

   
    
}
