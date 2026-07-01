<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Custom CSS buat gantiin utility animasi Tailwind yang gak ada di Bootstrap */
        .hover-card { transition: all 0.3s ease; }
        .hover-card:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important; }
        .border-bottom-custom { border-bottom-width: 8px !important; }
        
        /* Efek ganti warna teks pas di-hover */
        .hover-text-primary:hover h5 { color: #0d6efd !important; transition: 0.3s; }
        .hover-text-success:hover h5 { color: #198754 !important; transition: 0.3s; }
        .hover-text-danger:hover h5 { color: #dc3545 !important; transition: 0.3s; }
    </style>

    <div class="container py-5">
        
        {{-- Admin Header Card --}}
        <div class="card bg-primary text-white border-0 shadow-lg rounded-4 mb-5">
            <div class="card-body p-4 p-md-5 d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="display-6 fw-bolder fst-italic mb-2">Halo, {{ Auth::user()->name }}!</h3>
                    <p class="lead mb-0 text-white-50">Semua kendali inventory dan laporan ada di tangan kamu.</p>
                </div>
            </div>
        </div>

        {{-- Navigation Grid --}}
        <div class="row g-4">
            
            {{-- Kelola Kategori --}}
            <div class="col-md-4">
                <a href="{{ route('admin.category.index') }}" class="text-decoration-none hover-text-primary">
                    <div class="card h-100 p-4 bg-white border-0 border-bottom border-primary border-bottom-custom shadow-sm rounded-4 hover-card">
                        <div class="card-body p-0">
                            <h5 class="fw-bolder fs-4 text-dark text-uppercase mt-3">Kelola Kategori</h5>
                            <p class="small text-muted mt-2 mb-0">Atur grup produk biar lebih rapi.</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Kelola Produk --}}
            <div class="col-md-4">
                <a href="{{ route('admin.product.index') }}" class="text-decoration-none hover-text-success">
                    <div class="card h-100 p-4 bg-white border-0 border-bottom border-success border-bottom-custom shadow-sm rounded-4 hover-card">
                        <div class="card-body p-0">
                            <h5 class="fw-bolder fs-4 text-dark text-uppercase mt-3">Kelola Produk</h5>
                            <p class="small text-muted mt-2 mb-0">Update stok, harga, dan barang baru.</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Laporan Penjualan --}}
            <div class="col-md-4">
                <a href="{{ route('admin.laporan.index') }}" class="text-decoration-none hover-text-danger">
                    <div class="card h-100 p-4 bg-white border-0 border-bottom border-danger border-bottom-custom shadow-sm rounded-4 hover-card">
                        <div class="card-body p-0">
                            <h5 class="fw-bolder fs-4 text-dark text-uppercase mt-3">Laporan Penjualan</h5>
                            <p class="small text-muted mt-2 mb-0">Cek omzet dan statistik harian.</p>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>