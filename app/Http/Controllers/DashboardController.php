<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $paidOrders = Order::where('payment_status', 'paid')->count();
        $pendingOrders = Order::where('payment_status', 'pending')->count();
        $lowStockProducts = Product::where('stock', '<=', 5)->orderBy('stock')->get();
        $totalProducts = Product::count();

        return view('dashboard', compact('totalOrders', 'paidOrders', 'pendingOrders', 'totalProducts', 'lowStockProducts'));
    }
}
