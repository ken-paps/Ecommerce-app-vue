<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $fillable = ['customer_id', 'country_id', 'address', 'city', 'state', 'zip_code', 'phone'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
