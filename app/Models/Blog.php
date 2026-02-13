<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = ['title', 'content', 'is_visible', 'images', 'author_id'];

    protected $casts = ['images' => 'array'];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
