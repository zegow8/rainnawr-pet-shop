<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->latest()->paginate(10);
        return view('user.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        // Pastikan order milik user yang login
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        
        $order->load('orderItems.product');
        return view('user.orders.show', compact('order'));
    }
    
   public function checkout()
{
    $cartItems = Auth::user()->carts()->with('product')->get();
    
    if ($cartItems->isEmpty()) {
        return redirect()->route('user.cart.index')
            ->with('error', 'Keranjang belanja kosong!');
    }
    
    // Validasi stock
    foreach ($cartItems as $item) {
        if ($item->product->stock < $item->quantity) {
            return redirect()->route('user.cart.index')
                ->with('error', 'Stock produk "' . $item->product->name . '" tidak cukup. Stock tersedia: ' . $item->product->stock);
        }
    }
    
    $total = $cartItems->sum(function ($item) {
        return $item->product->price * $item->quantity;
    });
    
    return view('user.orders.checkout', compact('cartItems', 'total'));
}

 public function processCheckout(Request $request)
{
    $request->validate([
        'payment_method' => 'required|in:shopeepay,qris,bank,dana,gopay,ovo,transfer',
        'customer_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
        'payment_amount' => 'required|numeric'
    ]);
    
    $cartItems = Auth::user()->carts()->with('product')->get();
    
    if ($cartItems->isEmpty()) {
        return redirect()->route('user.cart.index')
            ->with('error', 'Keranjang belanja kosong!');
    }
    
    // Hitung total
    $total = $cartItems->sum(function ($item) {
        return $item->product->price * $item->quantity;
    });
    
    // Validasi payment amount
    if ($request->payment_amount != $total) {
        $difference = $request->payment_amount - $total;
        $message = $difference > 0 
            ? "Kelebihan Rp " . number_format($difference, 0, ',', '.') . ", masukkan nominal yang tepat!"
            : "Kurang Rp " . number_format(abs($difference), 0, ',', '.') . ", masukkan nominal yang tepat!";
        
        return back()->withInput()->with('error', $message);
    }
    
    // Validasi stock
    foreach ($cartItems as $item) {
        if ($item->product->stock < $item->quantity) {
            return back()->withInput()->with('error', 'Stock produk "' . $item->product->name . '" tidak cukup');
        }
    }
    
    // Create order
    $order = Order::create([
        'order_number' => 'ORD-' . Str::upper(Str::random(10)),
        'user_id' => Auth::id(),
        'total' => $total,
        'payment_method' => $request->payment_method,
        'customer_name' => $request->customer_name,
        'phone' => $request->phone,
        'address' => $request->address,
        'status' => 'shipped'
    ]);
    
    // Create order items dan update stock
    foreach ($cartItems as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'price_at_order' => $item->product->price
        ]);
        
        // Update product stock dan sold_count
        $product = $item->product;
        $product->decrement('stock', $item->quantity);
        $product->increment('sold_count', $item->quantity);
    }
    
    // Clear cart
    Auth::user()->carts()->delete();
    
    return redirect()->route('user.orders.show', $order)
        ->with('success', 'Pesanan berhasil dibuat! No. Order: ' . $order->order_number);
}
    
    public function rate(Order $order, Request $request)
    {
        // Pastikan order milik user yang login dan status delivered
        if ($order->user_id !== Auth::id() || $order->status !== 'delivered') {
            abort(403);
        }
        
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5'
        ]);
        
        // Cek apakah user sudah rating produk ini di order ini
        $existingRating = Rating::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('order_id', $order->id)
            ->first();
        
        if ($existingRating) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memberikan rating untuk produk ini'
            ]);
        }
        
        // Create rating
        Rating::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'order_id' => $order->id,
            'rating' => $request->rating
        ]);
        
        // Update product rating average
        $product = Product::find($request->product_id);
        $ratings = $product->ratings();
        $average = $ratings->avg('rating');
        $product->update(['rating_avg' => round($average, 2)]);
        
        return response()->json([
            'success' => true,
            'message' => 'Rating berhasil disimpan'
        ]);
    }
}