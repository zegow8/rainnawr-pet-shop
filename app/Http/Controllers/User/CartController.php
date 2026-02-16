<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Auth::user()->carts()->with('product')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('user.cart.index', compact('cartItems', 'total'));
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stock tidak cukup. Stock tersedia: ' . $product->stock
            ]);
        }
        
        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();
        
        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($product->stock < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock tidak cukup untuk menambah jumlah ini'
                ]);
            }
            
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang'
        ]);
    }
    
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id != Auth::id()) {
            return redirect()->route('user.cart.index')->with('error', 'Unauthorized');
        }
        
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        if ($cart->product->stock < $request->quantity) {
            return redirect()->route('user.cart.index')
                ->with('error', 'Stock tidak cukup. Stock tersedia: ' . $cart->product->stock);
        }
        
        $cart->update(['quantity' => $request->quantity]);
        
        return redirect()->route('user.cart.index')
            ->with('success', 'Jumlah berhasil diupdate');
    }
    
    public function destroy(Cart $cart)
    {
        if ($cart->user_id != Auth::id()) {
            return redirect()->route('user.cart.index')->with('error', 'Unauthorized');
        }
        
        $cart->delete();
        
        return redirect()->route('user.cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang');
    }
}