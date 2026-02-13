<?php

namespace App\Providers;

use App\Models\Blog;
use App\Models\Product;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Product::creating(function ($product) {
            $product->created_by = auth()->user()->id;
        });

        Product::updating(function ($product) {
            $product->updated_by = auth()->user()->id;
        });

        Product::deleting(function ($product) {
            $product->where('id', $product->id)->update(['deleted_by' => auth()->user()->id]);
        });

        Blog::creating(function ($blog) {
            $blog->author_id = auth()->user()->id;
        });

        Vite::prefetch(concurrency: 3);
    }
}
