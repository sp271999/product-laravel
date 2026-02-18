<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

     protected $fillable = [
        'title',
        'description',
        'price',
        'status',
         'image'
     ];

   protected $casts = [
        'status' => Status::class,
    ];

     public function carts()
    {
        return $this->hasMany(Cart::class);

    }

    public function favorites()
{
    return $this->hasMany(Favorite::class);
}


}
