<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'price', 'stock'];

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}   
