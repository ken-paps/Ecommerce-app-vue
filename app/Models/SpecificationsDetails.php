<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecificationsDetails extends Model
{
    protected $fillable = ['specification_id', 'description'];

    public function specifications()
    {
        return $this->belongsTo(Specifications::class, 'specification_id');
    }
}
