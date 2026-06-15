<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Testimonial;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all(); // Soft-deleted items are excluded automatically
        $testimonials = Testimonial::where('is_visible', true)->get();
        $productsCount = Product::where('is_active', true)->count();

        return view('index', compact('categories', 'testimonials', 'productsCount'));
    }

    public function about()
    {
        return view('about');
    }

    public function products(Request $request)
    {
        $categories = Category::all();
        $products = Product::where('is_active', true)->with('category')->get();

        return view('product', compact('categories', 'products'));
    }
}
