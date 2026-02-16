<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $latestProducts = Product::where('stock', '>', 0)
            ->latest()
            ->limit(3)
            ->get();
            
        $bestSellerProducts = Product::where('stock', '>', 0)
            ->orderBy('sold_count', 'desc')
            ->limit(3)
            ->get();
        
        return view('user.dashboard', compact('latestProducts', 'bestSellerProducts'));
    }
}