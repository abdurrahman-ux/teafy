@extends('admin.layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">Detail Kategori</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                @if($category->image)
                <img src="{{ asset('images/categories/' . $category->image) }}" class="img-fluid rounded" alt="{{ $category->name }}">
                @else
                <img src="https://via.placeholder.com/300x300?text=No+Image" class="img-fluid rounded" alt="{{ $category->name }}">
                @endif
            </div>
            <div class="col-md-8">
                <h3>{{ $category->name }}</h3>
                <p><strong>Slug:</strong> {{ $category->slug }}</p>
                <p><strong>Deskripsi:</strong></p>
                <p>{{ $category->description }}</p>
                <p><strong>Jumlah Produk:</strong> {{ $category->products->count() }}</p>
                
                <div class="mt-3">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        @if($category->products->count() > 0)
        <hr>
        <h4 class="mt-4 mb-3">Produk dalam Kategori Ini</h4>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($category->products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                            <img src="{{ asset('images/products/' . $product->image) }}" class="product-image" alt="{{ $product->name }}">
                            @else
                            <img src="https://via.placeholder.com/100x100?text=No+Image" class="product-image" alt="{{ $product->name }}">
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>
                            <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection