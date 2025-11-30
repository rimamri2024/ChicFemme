<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::paginate(12);
        return view('shop.index', compact('products'));
    }

    public function category($slug)
    {
        $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
        $products = $category->products()->paginate(12);
        return view('shop.index', compact('products', 'category'));
    }

    public function show($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        return view('shop.show', compact('product'));
    }
}
