<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .stat-card { border: none; border-radius: 1.25rem; transition: 0.3s; }
        .table-container { border: none; border-radius: 1.25rem; overflow: hidden; background: white; }
        .text-label { font-size: 0.75rem; font-weight: 800; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; }
        .icon-box { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
    </style>

    <div class="container py-5">
        
        {{-- Header Section --}}
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="fw-black text-dark mb-0">LAPORAN PENJUALAN</h2>
                <p class="text-muted small mb-0 fst-italic">Data transaksi yang tercatat hari ini.</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-house-door me-2"></i> Dashboard
                </a>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-box bg-success bg-opacity-10 text-success me-4">
                            <i class="bi bi-currency-dollar fs-3"></i>
                        </div>
                        <div>
                            <p class="text-label mb-1">Total Pendapatan</p>
                            <h2 class="fw-black text-dark mb-0 text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary me-4">
                            <i class="bi bi-cart-check fs-3"></i>
                        </div>
                        <div>
                            <p class="text-label mb-1">Total Transaksi</p>
                            <h2 class="fw-black text-dark mb-0 text-primary">{{ $transactions->count() }} <small class="fs-6 fw-normal text-muted">Pesanan</small></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Table --}}
        <div class="table-container shadow-sm p-3 p-md-4">
            <h5 class="fw-bold mb-4 px-2">Rincian Transaksi</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-label">
                            <th class="px-3 py-3">ID Transaksi</th>
                            <th class="py-3">Kasir</th>
                            <th class="py-3">Total Bayar</th>
                            <th class="py-3 text-center">Waktu</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                        <tr>
                            <td class="px-3 fw-bold text-dark">#{{ $t->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-2 me-2">
                                        <i class="bi bi-person text-secondary"></i>
                                    </div>
                                    <span class="fw-semibold text-secondary">{{ $t->user->name }}</span>
                                </div>
                            </td>
                            <td class="fw-bold text-dark">Rp {{ number_format($t->total_price, 0, ',', '.') }}</td>
                            <td class="text-center text-muted small">{{ $t->created_at->format('H:i:s') }}</td>
                            <td class="text-center">
                                {{-- Ganti dari kasir.report.show jadi admin.laporan.show --}}
                                <a href="{{ route('admin.laporan.show', $t->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                <span class="text-muted fst-italic">Belum ada transaksi hari ini, yuk semangat jualannya!</span>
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