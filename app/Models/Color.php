<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $fillable = ['name', 'hex', 'lab_l', 'lab_a', 'lab_b'];


    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}
