<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();
        $categories = Category::where('is_visible', true)->get();
        $blogs = Blog::where('is_visible', true)->latest()->get();
        $blog_date = Blog::where('is_visible', true)->latest()->get()->map(function ($date) {
            return ['created_at' => $date->created_at->format('M d, Y')];
        });

        return Inertia::render('Dashboard', compact('products', 'blogs', 'blog_date', 'categories'));
    }

    public function contact()
    {
        return Inertia::render('Contact');
    }
}
