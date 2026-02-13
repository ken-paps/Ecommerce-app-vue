<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Inertia\Inertia;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::where('is_visible', true)->get();

        return Inertia::render('Brands', compact('brands'));
    }
}
