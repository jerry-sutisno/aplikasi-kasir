<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .hover-card { 
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            border: none !important;
        }
        .hover-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 1rem 3rem rgba(0,0,0,.1) !important; 
        }
        .icon-shape {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
        }
        .banner-gradient {
            background: linear-gradient(45deg, #198754, #20c997);
            border: none;
        }
    </style>

    <div class="container py-5">
        
        {{-- Welcome Banner --}}
        <div class="card banner-gradient text-white shadow-lg rounded-4 mb-5">
            <div class="card-body p-4 p-md-5 d-flex align-items-center justify-content-between">
                <div>
                    <h2 class="fw-black mb-2 text-uppercase tracking-tight">Ready to Sell, {{ Auth::user()->name }}?</h2>
                    <p class="mb-0 opacity-75 fs-5">Semangat melayani! Klik menu di bawah buat mulai transaksi atau cek riwayat.</p>
                </div>
                <div class="d-none d-lg-block">
                    <i class="bi bi-shop-window display-1 opacity-25"></i>
                </div>
            </div>
        </div>

        {{-- Action Cards --}}
        <div class="row g-4">
            
            {{-- Button Buka Kasir --}}
            <div class="col-md-6">
                <a href="{{ route('kasir.transaksi.index') }}" class="text-decoration-none">
                    <div class="card shadow-sm rounded-4 h-100 hover-card p-3 border-start border-success border-5">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-shape bg-success bg-opacity-10 text-success me-4">
                                <i class="bi bi-cart-plus-fill fs-1"></i>
                            </div>
                            <div>
                                <h4 class="fw-black text-dark text-uppercase mb-1">Buka Kasir</h4>
                                <p class="text-muted mb-0">Mulai input pesanan & transaksi baru.</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Button Riwayat --}}
            <div class="col-md-6">
                <a href="{{ route('kasir.report.index') }}" class="text-decoration-none">
                    <div class="card shadow-sm rounded-4 h-100 hover-card p-3 border-start border-primary border-5">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-shape bg-primary bg-opacity-10 text-primary me-4">
                                <i class="bi bi-clock-history fs-1"></i>
                            </div>
                            <div>
                                <h4 class="fw-black text-dark text-uppercase mb-1">Riwayat Saya</h4>
                                <p class="text-muted mb-0">Cek total penjualan hari ini.</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
        
        {{-- Tips Section --}}
        <div class="mt-5 text-center">
            <div class="alert bg-white shadow-sm border-0 rounded-4 d-inline-block px-4 py-3">
                <span class="text-muted small fw-bold">
                    <i class="bi bi-info-circle text-primary me-2"></i> 
                    Jangan lupa logout setelah shift berakhir buat keamanan data ya!
                </span>
            </div>
        </div>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>