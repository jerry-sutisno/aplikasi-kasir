<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f4f7f6; }
        .card-product { 
            border: none; 
            border-radius: 1rem; 
            transition: all 0.3s ease; 
            background: #fff;
        }
        .card-product:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        }
        .sticky-cart { 
            position: sticky; 
            top: 20px; 
            z-index: 100;
        }
        .btn-add { border-radius: 0.75rem; font-weight: 700; }
        .cart-item-list::-webkit-scrollbar { width: 5px; }
        .cart-item-list::-webkit-scrollbar-thumb { background: #dee2e6; border-radius: 10px; }
    </style>

    <div class="container py-5">
        <div class="row g-4">
            
            {{-- Produk Grid --}}
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-black text-dark mb-0">DAFTAR MENU</h3>
                    <span class="badge bg-white text-dark shadow-sm border px-3 py-2 rounded-pill">
                        <i class="bi bi-box-seam me-1"></i> {{ count($products) }} Produk Tersedia
                    </span>
                </div>
                
                <div class="row row-cols-2 row-cols-md-3 g-3">
                    @foreach($products as $p)
                    <div class="col">
                        <div class="card h-100 card-product shadow-sm">
                            <div class="card-body d-flex flex-column p-3">
                                <div class="mb-2">
                                    <span class="badge bg-light text-primary text-uppercase mb-2" style="font-size: 0.65rem;">
                                        {{ $p->category->name ?? 'Menu' }}
                                    </span>
                                    <h6 class="fw-bold text-dark mb-1">{{ $p->name }}</h6>
                                    <h5 class="fw-black text-primary mb-2">Rp {{ number_format($p->price, 0, ',', '.') }}</h5>
                                </div>
                                
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                                        <span>Stok: <strong>{{ $p->stock }}</strong></span>
                                        @if($p->stock <= 5 && $p->stock > 0)
                                            <i class="bi bi-exclamation-triangle text-warning"></i>
                                        @endif
                                    </div>

                                    <form action="{{ route('kasir.transaksi.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $p->id }}">
                                        <button type="submit" 
                                                class="btn w-100 btn-add btn-sm {{ $p->stock <= 0 ? 'btn-light disabled' : 'btn-primary shadow-sm' }}">
                                            @if($p->stock <= 0)
                                                <i class="bi bi-x-circle me-1"></i> HABIS
                                            @else
                                                <i class="bi bi-plus-lg me-1"></i> TAMBAH
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Checkout Section --}}
            <div class="col-lg-4">
                <div class="card shadow-lg border-0 rounded-4 sticky-cart">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-black mb-0"><i class="bi bi-cart3 me-2"></i>KERANJANG</h5>
                            <form action="{{ route('kasir.transaksi.clear') }}" method="POST">
                                @csrf 
                                <button class="btn btn-sm btn-outline-danger border-0 fw-bold" style="font-size: 0.75rem;">
                                    <i class="bi bi-trash3 me-1"></i> CLEAR
                                </button>
                            </form>
                        </div>
                        
                        @if(session('error')) 
                            <div class="alert alert-warning border-0 shadow-sm py-2 mb-3 small fw-bold">
                                 <i class="bi bi-exclamation-circle-fill me-1"></i> {{ session('error') }}
                            </div> 
                        @endif

                        <div class="cart-item-list mb-4" style="max-height: 350px; overflow-y: auto;">
                            @forelse($cart as $id => $item)
                                <div class="p-3 bg-light rounded-3 mb-2">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="fw-bold text-dark small" style="max-width: 70%;">{{ $item['name'] }}</span>
                                        <span class="fw-black small text-primary">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</small>
                                        {{-- Optional: Bisa ditambahin tombol +/- quantity di sini --}}
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="bi bi-cart-x display-4 text-light d-block mb-3"></i>
                                    <small class="text-muted fst-italic">Keranjang masih kosong</small>
                                </div>
                            @endforelse
                        </div>

                        <div class="border-top pt-3 mb-4">
                            <div class="d-flex justify-content-between small text-muted mb-2">
                                <span>Diskon</span> 
                                <span class="fw-bold text-danger">-Rp {{ number_format($discount, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-black text-dark h5 mb-0">TOTAL</span> 
                                <h3 class="fw-black text-primary mb-0">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h3>
                            </div>
                        </div>

                        <form action="{{ route('kasir.transaksi.store') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label text-muted fw-bold small text-uppercase mb-2">Uang Pembayaran</label>
                                <div class="input-group input-group-lg shadow-sm">
                                    <span class="input-group-text bg-white border-end-0 text-muted">Rp</span>
                                    <input type="number" name="pay_amount" required min="{{ $grandTotal }}" 
                                           class="form-control border-start-0 fw-black text-primary" 
                                           placeholder="0">
                                </div>
                            </div>
                            
                            <button type="submit" 
                                    class="btn btn-primary w-100 py-3 fw-black rounded-4 shadow {{ count($cart) == 0 ? 'disabled' : '' }}"
                                    style="letter-spacing: 1px;">
                                <i class="bi bi-check-circle-fill me-2"></i> PROSES BAYAR
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>