<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specifications extends Model
{
    protected $fillable = ['product_id', 'name', 'description'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
