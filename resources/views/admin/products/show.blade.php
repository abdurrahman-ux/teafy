@extends('admin.layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Detail Produk</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                @if($product->image)
                <img src="{{ asset('images/products/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                @else
                <img src="https://via.placeholder.com/300x300?text=No+Image" class="img-fluid rounded" alt="{{ $product->name }}">
                @endif
            </div>
            <div class="col-md-8">
                <h3>{{ $product->name }}</h3>
                <p><strong>Slug:</strong> {{ $product->slug }}</p>
                <p><strong>Kategori:</strong> {{ $product->category->name }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p><strong>Stok:</strong> {{ $product->quantity }}</p>
                <p><strong>Deskripsi:</strong></p>
                <p>{{ $product->description }}</p>
                <p>
                    <strong>Status Unggulan:</strong>
                    @if($product->is_featured)
                    <span class="badge bg-success">Ya</span>
                    @else
                    <span class="badge bg-secondary">Tidak</span>
                    @endif
                </p>
                
                <div class="mt-3">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection