<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Specifications;
use App\Models\SpecificationsDetails;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $brands = Brand::where('is_visible', true)->get();
        $categories = Category::where('is_visible', true)->get();
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();

        return Inertia::render('Products', compact('brands', 'categories', 'products'));
    }

    public function productDetails(Product $product)
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();
        $specifications = Specifications::where('product_id', $product->id)->get();
        $details = SpecificationsDetails::all();
        $reviews = Review::where(['product_id' => $product->id, 'is_approved' => true])->latest()->with(['product', 'user'])->get();

        $review_date = Review::latest()->get()->map(function ($date) {
            return ['created_at' => $date->created_at->format('M d, Y')];
        });

        return Inertia::render('ProductDetails', compact('product', 'products', 'specifications', 'details', 'reviews', 'review_date'));
    }
}
