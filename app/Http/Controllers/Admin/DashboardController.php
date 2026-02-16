<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::where('email', '!=', 'admin@gmail.com')->count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total');
        
        $lowStockProducts = Product::where('stock', '<', 10)->get();
        $recentUsers = User::where('email', '!=', 'admin@gmail.com')
            ->latest()
            ->take(5)
            ->get();
        
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalUsers',
            'totalOrders',
            'totalRevenue',
            'lowStockProducts',
            'recentUsers',
            'recentOrders'
        ));
    }
}