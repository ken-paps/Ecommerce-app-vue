<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();
        $categories = Category::where('is_visible', true)->get();

        return Inertia::render('Categories', compact('categories', 'products'));
    }

    public function categories(Category $category)
    {
        $products = Product::where(['is_visible' => true, 'category_id' => $category->id])->get();
        $brands = Brand::where('is_visible', true)->get();

        return Inertia::render('ProductCategories', compact('products', 'brands'));
    }
}
