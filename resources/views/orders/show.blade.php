@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title mb-0">Detail Pesanan</h1>
        <span class="order-status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Informasi Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>No. Pesanan:</strong></p>
                        </div>
                        <div class="col-md-8">
                            <p class="mb-0">{{ $order->order_number }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Tanggal Pesanan:</strong></p>
                        </div>
                        <div class="col-md-8">
                            <p class="mb-0">{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Status Pembayaran:</strong></p>
                        </div>
                        <div class="col-md-8">
                            <span class="order-status payment-status-{{ $order->payment_status }}">
                                @if($order->payment_status == 'unpaid')
                                    Belum Dibayar
                                @elseif($order->payment_status == 'pending_verification')
                                    Menunggu Verifikasi
                                @elseif($order->payment_status == 'paid')
                                    Sudah Dibayar
                                @elseif($order->payment_status == 'refunded')
                                    Dikembalikan
                                @endif
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Nama Pelanggan:</strong></p>
                        </div>
                        <div class="col-md-8">
                            <p class="mb-0">{{ $order->customer_name }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Email:</strong></p>
                        </div>
                        <div class="col-md-8">
                            <p class="mb-0">{{ $order->customer_email }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Nomor Meja:</strong></p>
                        </div>
                        <div class="col-md-8">
                            <p class="mb-0">{{ $order->table_number }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <p class="mb-0"><strong>Nomor Telepon:</strong></p>
                        </div>
                        <div class="col-md-8">
                            <p class="mb-0">{{ $order->phone_number }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5>Produk yang Dipesan</h5>
                </div>
                <div class="card-body">
                    @foreach($order->orderItems as $item)
                    <div class="order-item">
                        <img src="{{ asset('images/products/' . ($item->product->image ?: 'default-product.jpg')) }}" alt="{{ $item->product->name }}">
                        <div class="flex-grow-1 ms-3">
                            <h6>{{ $item->product->name }}</h6>
                            <p class="mb-0">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-end">
                            <p class="mb-0 fw-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                    <div class="order-total d-flex justify-content-between">
                        <span>Total:</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            @if($order->payment_status == 'unpaid' || $order->payment_status == 'pending_verification')
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Informasi Pembayaran</h5>
                </div>
                <div class="card-body">
                    <p>Silakan transfer ke:</p>
                    <p><strong>Bank:</strong> BCA</p>
                    <p><strong>No. Rekening:</strong> 1234567890</p>
                    <p><strong>Atas Nama:</strong> PT Teafy Indonesia</p>
                    <p><strong>Jumlah:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    
                    @if($order->payment_status == 'pending_verification')
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle me-2"></i>Bukti pembayaran telah diunggah dan sedang dalam proses verifikasi.
                    </div>
                    @endif
                    
                    <form action="{{ route('orders.upload-payment-proof', $order->id) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="payment_proof" class="form-label">Unggah Bukti Pembayaran</label>
                            <input type="file" class="form-control" id="payment_proof" name="payment_proof" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Unggah Bukti Pembayaran</button>
                    </form>
                </div>
            </div>
            @endif
            
            @if($order->payment_proof)
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Bukti Pembayaran</h5>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('images/payments/' . $order->payment_proof) }}" class="payment-proof" alt="Bukti Pembayaran">
                </div>
            </div>
            @endif
            
            @if(auth()->user()->isAdmin())
            <div class="card">
                <div class="card-header">
                    <h5>Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="status" class="form-label">Status Pesanan</label>
                            <select class="form-select" id="status" name="status">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="payment_status" class="form-label">Status Pembayaran</label>
                            <select class="form-select" id="payment_status" name="payment_status">
                                <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="pending_verification" {{ $order->payment_status == 'pending_verification' ? 'selected' : '' }}>Pending Verification</option>
                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection