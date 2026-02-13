<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['brand_id', 'category_id', 'name', 'slug', 'excerpt', 'description', 'images', 'quantity', 'price', 'is_visible', 'is_featured', 'in_stock', 'created_by', 'updated_by', 'deleted_by'];

    protected $casts = ['images' => 'array'];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
