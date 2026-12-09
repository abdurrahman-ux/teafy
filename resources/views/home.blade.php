@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">Selamat Datang di Teafy</h1>
        <p class="hero-subtitle">Nikmati berbagai pilihan teh berkualitas tinggi yang akan memanjakan lidah Anda</p>
        <a href="{{ route('products') }}" class="btn btn-primary btn-lg">Lihat Produk</a>
    </div>
</section>

<!-- Categories Section -->
<section class="container mb-5">
    <h2 class="section-title">Kategori Produk</h2>
    <div class="row">
        @foreach($categories as $category)
        <div class="col-md-4">
            <div class="category-card">
                <img src="{{ asset('images/categories/' . ($category->image ?: 'default-category.jpg')) }}" alt="{{ $category->name }}">
                <h4>{{ $category->name }}</h4>
                <p>{{ $category->description }}</p>
                <a href="{{ route('products.category', $category->slug) }}" class="btn btn-outline-primary">Lihat Produk</a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Featured Products Section -->
<section class="container mb-5">
    <h2 class="section-title">Produk Unggulan</h2>
    <div class="row">
        @forelse($featuredProducts as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                @if($product->image)
                <img src="{{ asset('images/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                @else
                <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="{{ $product->name }}">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">{{ Str::limit($product->description, 50) }}</p>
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
            <p class="text-center">Belum ada produk unggulan saat ini.</p>
        </div>
        @endforelse
    </div>
</section>

<!-- KETIGA BAGIAN INI (MILK TEA, SIGNATURE TEA, FRUITY TEA) TELAH DIHAPUS -->
@endsection