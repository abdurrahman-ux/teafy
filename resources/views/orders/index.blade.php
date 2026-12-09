@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="container mt-4">
    <h1 class="section-title">
        @if(auth()->user()->isAdmin())
        Semua Pesanan
        @else
        Pesanan Saya
        @endif
    </h1>
    
    @if($orders->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            @if(auth()->user()->isAdmin())
                            <th>Pelanggan</th>
                            @endif
                            <th>Total</th>
                            <th>Status</th>
                            <th>Status Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            @if(auth()->user()->isAdmin())
                            <td>{{ $order->user->name }}</td>
                            @endif
                            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="order-status status-{{ $order->status }}">
                                    @if($order->status == 'pending')
                                        Pending
                                    @elseif($order->status == 'processing')
                                        Processing
                                    @elseif($order->status == 'completed')
                                        Completed
                                    @elseif($order->status == 'cancelled')
                                        Cancelled
                                    @endif
                                </span>
                            </td>
                            <td>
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
                            </td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-shopping-bag fa-3x mb-3" style="color: var(--accent-color);"></i>
            <h4>
                @if(auth()->user()->isAdmin())
                Belum ada pesanan
                @else
                Anda belum memiliki pesanan
                @endif
            </h4>
            <p class="text-muted">
                @if(auth()->user()->isAdmin())
                Tidak ada pesanan yang masuk saat ini.
                @else
                Mulai belanja untuk membuat pesanan pertama Anda.
                @endif
            </p>
            @if(!auth()->user()->isAdmin())
            <a href="{{ route('products') }}" class="btn btn-primary">Lihat Produk</a>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection