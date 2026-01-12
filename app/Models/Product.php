<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price'];


    public function images()
    {
    return $this->hasMany(ProductImage::class);
    }


    // helper: first image only
    public function mainImage()
    {
    return $this->images()->first();
    }

    public function serviceUsages()
    {
        return $this->hasMany(ServiceSpare::class);
    }

}
