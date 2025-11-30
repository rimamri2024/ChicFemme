<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = \App\Models\Product::inRandomOrder()->take(4)->get();
        return view('home', compact('featuredProducts'));
    }

    public function about()
    {
        return view('about');
    }
}
