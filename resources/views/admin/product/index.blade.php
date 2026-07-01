<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .card-custom { border: none; border-radius: 1.25rem; overflow: hidden; }
        .btn-custom { border-radius: 0.75rem; padding: 0.6rem 1.2rem; font-weight: 700; transition: 0.3s; }
        .table-modern thead th { 
            background-color: #fdfdfd; 
            text-transform: uppercase; 
            font-size: 0.75rem; 
            letter-spacing: 1px; 
            color: #6c757d;
            padding: 1.25rem;
        }
        .price-tag { color: #0d6efd; font-weight: 800; font-family: 'Inter', sans-serif; }
        .stock-badge { min-width: 45px; text-align: center; }
        .product-name { font-size: 1rem; color: #2d3436; margin-bottom: 0; }
    </style>

    <div class="container py-5">
        
        {{-- Header Section --}}
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="fw-black text-dark mb-0">MANAJEMEN PRODUK</h2>
                <p class="text-muted small mb-0">Total ada {{ $products->count() }} item dalam inventory kamu.</p>
            </div>
            <div class="col-auto d-flex gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark btn-custom">
                    <i class="bi bi-grid-1x2 me-2"></i> Dashboard
                </a>
                <a href="{{ route('admin.product.create') }}" class="btn btn-primary btn-custom shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Produk
                </a>
            </div>
        </div>

        {{-- Main Table Card --}}
        <div class="card card-custom shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Produk & Kategori</th>
                            <th>Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $p)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-3 p-2 me-3 d-none d-md-block">
                                        <i class="bi bi-box-seam text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="product-name fw-bold">{{ $p->name }}</h6>
                                        <span class="badge bg-info bg-opacity-10 text-info text-uppercase px-2" style="font-size: 0.65rem;">
                                            {{ $p->category->name ?? 'Tanpa Kategori' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="price-tag">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-3 text-center">
                                @if($p->stock <= 5)
                                    <span class="badge bg-danger rounded-pill px-3 py-2 stock-badge shadow-sm">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $p->stock }}
                                    </span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 stock-badge">
                                        {{ $p->stock }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 text-center px-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.product.edit', $p->id) }}" class="btn btn-sm btn-light border rounded-3 px-3">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.product.destroy', $p->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border rounded-3 px-3" 
                                                onclick="return confirm('Hapus produk {{ $p->name }}?')">
                                            <i class="bi bi-trash3 text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-archive text-muted display-1"></i>
                                    <p class="mt-3 text-muted fst-italic">Belum ada produk nih. Gas tambah sekarang!</p>
                                    <a href="{{ route('admin.product.create') }}" class="btn btn-primary btn-custom btn-sm mt-2">
                                        Tambah Produk Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>