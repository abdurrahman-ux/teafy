@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            @if($product->image)
            <img src="{{ asset('images/products/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
            @else
            <img src="https://via.placeholder.com/600x600?text=No+Image" class="img-fluid rounded" alt="{{ $product->name }}">
            @endif
        </div>
        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            <p class="text-muted">Kategori: {{ $product->category->name }}</p>
            <p class="product-price fs-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p>Stok: {{ $product->quantity }}</p>
            <p>{{ $product->description }}</p>
            
            @auth
            @if($product->quantity > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-4">
                @csrf
                <div class="d-flex align-items-center mb-3">
                    <label for="quantity" class="me-2">Jumlah:</label>
                    <div class="quantity-control">
                        <button type="button" class="btn btn-outline-secondary" id="decrease-quantity">-</button>
                        <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->quantity }}">
                        <button type="button" class="btn btn-outline-secondary" id="increase-quantity">+</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-shopping-cart me-2"></i>Tambah ke Keranjang
                </button>
            </form>
            @else
            <div class="alert alert-warning mt-4">
                <i class="fas fa-exclamation-triangle me-2"></i>Produk ini sedang habis.
            </div>
            @endif
            @else
            <div class="mt-4">
                <a href="{{ route('login') }}" class="btn btn-primary me-2">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary">Daftar</a>
                <p class="mt-2 text-muted">Silakan masuk atau daftar untuk memesan produk ini.</p>
            </div>
            @endauth
        </div>
    </div>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="section-title">Produk Terkait</h2>
        </div>
        @foreach($relatedProducts as $relatedProduct)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                @if($relatedProduct->image)
                <img src="{{ asset('images/products/' . $relatedProduct->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}">
                @else
                <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="{{ $relatedProduct->name }}">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $relatedProduct->name }}</h5>
                    <p class="card-text">{{ Str::limit($relatedProduct->description, 50) }}</p>
                    <div class="mt-auto">
                        <p class="product-price">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</p>
                        @if($relatedProduct->quantity > 0)
                            <a href="{{ route('products.detail', $relatedProduct->slug) }}" class="btn btn-primary w-100">Lihat Detail</a>
                        @else
                            <button class="btn btn-secondary w-100" disabled>Habis</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInput = document.getElementById('quantity');
        const decreaseBtn = document.getElementById('decrease-quantity');
        const increaseBtn = document.getElementById('increase-quantity');
        const maxQuantity = parseInt(quantityInput.getAttribute('max'));
        
        decreaseBtn.addEventListener('click', function() {
            let currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        });
        
        increaseBtn.addEventListener('click', function() {
            let currentValue = parseInt(quantityInput.value);
            if (currentValue < maxQuantity) {
                quantityInput.value = currentValue + 1;
            }
        });
    });
</script>
@endsection