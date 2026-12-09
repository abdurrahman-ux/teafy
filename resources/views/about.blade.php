@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title">Tentang Teafy</h1>
        <p class="hero-subtitle">Menyajikan teh berkualitas tinggi untuk kesempurnaan momen Anda</p>
    </div>
</section>

<section class="about-section container">
    <div class="row">
        <div class="col-md-6">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1544787219-7f47ccb76574?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Tentang Teafy">
            </div>
        </div>
        <div class="col-md-6">
            <h2 class="section-title">Cerita Kami</h2>
            <p>Teafy didirikan pada tahun 2020 dengan visi untuk menyajikan teh berkualitas tinggi kepada masyarakat Indonesia. Kami percaya bahwa secangkir teh yang sempurna dapat meningkatkan kualitas hidup dan memberikan momen relaksasi di tengah kesibukan sehari-hari.</p>
            <p>Kami bekerja sama dengan petani teh lokal untuk memastikan setiap produk yang kami tawarkan memiliki kualitas terbaik. Dari perkebunan teh hingga cangkir Anda, kami menjaga standar kualitas yang tinggi untuk memberikan pengalaman teh yang tak terlupakan.</p>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-6 order-md-2">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Produk Teafy">
            </div>
        </div>
        <div class="col-md-6 order-md-1">
            <h2 class="section-title">Produk Kami</h2>
            <p>Di Teafy, kami menawarkan berbagai pilihan teh untuk memenuhi selera berbeda:</p>
            <ul>
                <li><strong>Milk Tea:</strong> Teh susu yang creamy dan lezat dengan berbagai pilihan rasa.</li>
                <li><strong>Signature Tea:</strong> Teh khas Teafy dengan resep rahasia yang telah disempurnakan selama bertahun-tahun.</li>
                <li><strong>Fruity Tea:</strong> Teh dengan paduan buah segar yang menyegarkan.</li>
            </ul>
            <p>Semua produk kami dibuat dengan bahan-bahan alami tanpa pengawet buatan, memastikan Anda mendapatkan manfaat kesehatan maksimal dari setiap cangkir teh.</p>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-12 text-center">
            <h2 class="section-title">Nilai-Nilai Kami</h2>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-leaf fa-3x mb-3" style="color: var(--accent-color);"></i>
                            <h5>Berkualitas</h5>
                            <p>Kami hanya menggunakan bahan-bahan berkualitas tinggi untuk setiap produk kami.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-heart fa-3x mb-3" style="color: var(--accent-color);"></i>
                            <h5>Dibuat dengan Cinta</h5>
                            <p>Setiap produk dibuat dengan perhatian dan cinta untuk memberikan pengalaman terbaik.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x mb-3" style="color: var(--accent-color);"></i>
                            <h5>Pelanggan Prioritas</h5>
                            <p>Kepuasan pelanggan adalah prioritas utama kami dalam setiap aspek bisnis.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection