@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container checkout-section">
    <h1 class="section-title">Checkout</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Informasi Pengiriman</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ Auth::user()->name ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="customer_email" name="customer_email" value="{{ Auth::user()->email ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="table_number" class="form-label">Nomor Meja</label>
                            <input type="text" class="form-control" id="table_number" name="table_number" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control" id="phone_number" name="phone_number" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Buat Pesanan</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="order-summary">
                <h5 class="mb-3">Ringkasan Pesanan</h5>
                @foreach($cartItems as $item)
                <div class="order-item">
                    <img src="{{ asset('images/products/' . ($item->product->image ?: 'default-product.jpg')) }}" alt="{{ $item->product->name }}">
                    <div class="flex-grow-1 ms-3">
                        <h6>{{ $item->product->name }}</h6>
                        <p class="mb-0">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-end">
                        <p class="mb-0 fw-bold">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Ongkos Kirim:</span>
                    <span>Rp 15.000</span>
                </div>
                <div class="order-total d-flex justify-content-between">
                    <span>Total:</span>
                    <span>Rp {{ number_format($total + 15000, 0, ',', '.') }}</span>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5>Informasi Pembayaran</h5>
                </div>
                <div class="card-body">
                    <p>Silakan transfer ke:</p>
                    <p><strong>Bank:</strong> BCA</p>
                    <p><strong>No. Rekening:</strong> 1234567890</p>
                    <p><strong>Atas Nama:</strong> PT Teafy Indonesia</p>
                    <p class="text-muted">Setelah melakukan pembayaran, silakan unggah bukti pembayaran di halaman detail pesanan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection