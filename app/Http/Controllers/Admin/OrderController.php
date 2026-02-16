<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'orderItems.product'])
            ->latest()
            ->paginate(10);
            
        return view('admin.orders.index', compact('orders'));
    }
    
    public function deliver(Order $order)
    {
        if ($order->status == 'shipped') {
            $order->update(['status' => 'delivered']);
            
            return redirect()->route('admin.orders.index')
                ->with('success', 'Pesanan #' . $order->order_number . ' berhasil ditandai sebagai delivered!');
        }
        
        return redirect()->route('admin.orders.index')
            ->with('error', 'Pesanan sudah delivered atau status tidak valid');
    }
}