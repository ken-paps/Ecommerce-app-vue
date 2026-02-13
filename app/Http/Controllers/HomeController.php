<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();
        $blogs = Blog::where('is_visible', true)->latest()->get();
        $blog_date = Blog::where('is_visible', true)->latest()->get()->map(function ($date) {
            return ['created_at' => $date->created_at->format('M d, Y')];
        });
        $categories = Category::where('is_visible', true)->get();

        return Inertia::render('Welcome', compact('products', 'blogs', 'blog_date', 'categories'));
    }
}
