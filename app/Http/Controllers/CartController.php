<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $total = 0;
        
        foreach ($cartItems as $item) {
            $total += $item->product->price * $item->quantity;
        }
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        if ($product->quantity <= 0) {
            return redirect()->back()->with('error', 'Produk sedang habis!');
        }
        
        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('product_id', $productId)
                        ->first();
        
        if ($cartItem) {
            // Periksa apakah jumlah yang diminta melebihi stok
            if ($cartItem->quantity >= $product->quantity) {
                return redirect()->back()->with('error', 'Jumlah produk melebihi stok yang tersedia!');
            }
            
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => 1,
            ]);
        }
        
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $cartItem = Cart::findOrFail($id);
        $product = Product::findOrFail($cartItem->product_id);
        
        // Periksa apakah jumlah yang diminta melebihi stok
        if ($request->quantity > $product->quantity) {
            return redirect()->back()->with('error', 'Jumlah produk melebihi stok yang tersedia!');
        }
        
        $cartItem->quantity = $request->quantity;
        $cartItem->save();
        
        return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    public function remove($id)
    {
        $cartItem = Cart::findOrFail($id);
        $cartItem->delete();
        
        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }

    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();
        
        return redirect()->back()->with('success', 'Keranjang berhasil dikosongkan!');
    }
}