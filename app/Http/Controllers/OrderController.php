<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class OrderController extends Controller
{
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            $orders = Order::with('user', 'orderItems.product')->orderBy('created_at', 'desc')->get();
        } else {
            $orders = Order::where('user_id', Auth::id())->with('orderItems.product')->orderBy('created_at', 'desc')->get();
        }
        
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $total = 0;
        
        foreach ($cartItems as $item) {
            $total += $item->product->price * $item->quantity;
        }
        
        return view('orders.create', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'customer_email' => 'required|email',
            'table_number' => 'required|string',
            'phone_number' => 'required|string',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong!');
        }

        // Periksa stok produk
        foreach ($cartItems as $item) {
            if ($item->product->quantity < $item->quantity) {
                return redirect()->route('cart.index')->with('error', 'Stok produk "' . $item->product->name . '" tidak mencukupi!');
            }
        }

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->product->price * $item->quantity;
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'total_amount' => $total,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'table_number' => $request->table_number,
            'phone_number' => $request->phone_number,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);

            // Kurangi stok produk
            $product = $item->product;
            $product->quantity -= $item->quantity;
            $product->save();
        }

        // Kosongkan keranjang
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function show($id)
    {
        $order = Order::with('user', 'orderItems.product')->findOrFail($id);
        
        // Periksa apakah user memiliki akses ke order ini
        if (!Auth::user()->isAdmin() && $order->user_id != Auth::id()) {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini!');
        }
        
        return view('orders.show', compact('order'));
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $order = Order::findOrFail($id);
        
        // Periksa apakah user memiliki akses ke order ini
        if (!Auth::user()->isAdmin() && $order->user_id != Auth::id()) {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini!');
        }

        if ($request->hasFile('payment_proof')) {
            $image = $request->file('payment_proof');
            $filename = 'payment_' . $order->order_number . '_' . time() . '.' . $image->getClientOriginalExtension();
            $location = public_path('images/payments/' . $filename);
            
            // Buat direktori jika belum ada
            if (!file_exists(public_path('images/payments'))) {
                mkdir(public_path('images/payments'), 0755, true);
            }

            // Hapus bukti pembayaran lama jika ada
            if ($order->payment_proof) {
                $oldImagePath = public_path('images/payments/' . $order->payment_proof);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            
            $order->payment_proof = $filename;
            $order->payment_status = 'pending_verification';
            $order->save();
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'payment_status' => 'required|in:unpaid,pending_verification,paid,refunded',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->payment_status = $request->payment_status;
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}