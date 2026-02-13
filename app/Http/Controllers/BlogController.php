<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index()
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();
        $blogs = Blog::where('is_visible', true)->latest()->get();
        $blog_date = Blog::where('is_visible', true)->latest()->get()->map(function ($date) {
            return ['created_at' => $date->created_at->format('M d, Y')];
        });

        return Inertia::render('Blog', compact('blogs', 'blog_date', 'products'));
    }

    public function blogDetails(Blog $blog)
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();
        $blog_date = Blog::where('is_visible', true)->latest()->get()->map(function ($date) {
            return ['created_at' => $date->created_at->format('M d, Y')];
        });

        return Inertia::render('BlogDetails', compact('blog', 'blog_date', 'products'));
    }
}
