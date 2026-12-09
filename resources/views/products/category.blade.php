@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="container mt-4">
    <h1 class="section-title">{{ $category->name }}</h1>
    <p>{{ $category->description }}</p>
    
    <!-- Products Grid -->
    <div class="row mt-4">
        @forelse($products as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                @if($product->image)
                <img src="{{ asset('images/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                @else
                <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="{{ $product->name }}">
                @endif
                @if($product->is_featured)
                <span class="product-badge">Unggulan</span>
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">{{ Str::limit($product->description, 50) }}</p>
                    <p class="card-text"><small class="text-muted">Stok: {{ $product->quantity }}</small></p>
                    <div class="mt-auto">
                        <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @if($product->quantity > 0)
                            <a href="{{ route('products.detail', $product->slug) }}" class="btn btn-primary w-100">Lihat Detail</a>
                        @else
                            <button class="btn btn-secondary w-100" disabled>Habis</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-center">Belum ada produk dalam kategori ini saat ini.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection