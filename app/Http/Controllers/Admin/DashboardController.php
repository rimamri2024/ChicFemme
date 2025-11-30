<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = \App\Models\Product::count();
        $totalOrders = \App\Models\Order::count();
        $totalClients = \App\Models\User::where('is_admin', false)->count();

        // Top selling products (mock logic for now as we don't have order items populated yet)
        $topProducts = \App\Models\Product::take(5)->get();

        $recentOrders = \App\Models\Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalClients', 'topProducts', 'recentOrders'));
    }
}
