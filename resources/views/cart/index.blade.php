@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container mt-4">
    <h1 class="section-title">Keranjang Belanja</h1>
    
    @if($cartItems->count() > 0)
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Produk di Keranjang</h5>
                </div>
                <div class="card-body">
                    @foreach($cartItems as $item)
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-2">
                            @if($item->product->image)
                            <img src="{{ asset('images/products/' . $item->product->image) }}" class="img-fluid rounded" alt="{{ $item->product->name }}">
                            @else
                            <img src="https://via.placeholder.com/100x100?text=No+Image" class="img-fluid rounded" alt="{{ $item->product->name }}">
                            @endif
                        </div>
                        <div class="col-md-4">
                            <h5>{{ $item->product->name }}</h5>
                            <p class="text-muted">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-3">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="input-group">
                                    <input type="number" name="quantity" class="form-control" value="{{ $item->quantity }}" min="1" max="{{ $item->product->quantity }}">
                                    <button type="submit" class="btn btn-outline-secondary">Update</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-2 text-end">
                            <p class="fw-bold">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-1 text-end">
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Ringkasan Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal:</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Ongkos Kirim:</span>
                        <span>Rp 15.000</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <h5>Total:</h5>
                        <h5>Rp {{ number_format($total + 15000, 0, ',', '.') }}</h5>
                    </div>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary w-100">Checkout</a>
                    <form action="{{ route('cart.clear') }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Kosongkan Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-shopping-cart fa-3x mb-3" style="color: var(--accent-color);"></i>
            <h4>Keranjang Belanja Anda Kosong</h4>
            <p class="text-muted">Tambahkan produk ke keranjang untuk melanjutkan belanja.</p>
            <a href="{{ route('products') }}" class="btn btn-primary">Lihat Produk</a>
        </div>
    </div>
    @endif
</div>
@endsection