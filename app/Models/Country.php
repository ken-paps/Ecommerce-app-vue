<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = ['region_id', 'name', 'standard', 'express'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }
}
