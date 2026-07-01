<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bolder text-dark mb-0 text-uppercase">Laporan Penjualan Harian</h2>
        </div>

        <div class="card shadow-sm border-0 mb-4 rounded-4">
            <div class="card-body p-4">
                
                {{-- Summary Cards --}}
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <div class="card bg-success bg-opacity-10 border-success border-opacity-25 h-100 rounded-4">
                            <div class="card-body">
                                <p class="text-success fw-bold text-uppercase small mb-1">Total Pendapatan Hari Ini</p>
                                <h2 class="fw-black text-success mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-primary bg-opacity-10 border-primary border-opacity-25 h-100 rounded-4">
                            <div class="card-body">
                                <p class="text-primary fw-bold text-uppercase small mb-1">Total Transaksi</p>
                                <h2 class="fw-black text-primary mb-0">{{ $transactions->count() }} Transaksi</h2>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabel Laporan --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle border">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase text-muted small fw-bold py-3">ID Invoice</th>
                                <th class="text-uppercase text-muted small fw-bold py-3">Kasir</th>
                                <th class="text-uppercase text-muted small fw-bold py-3">Total Bayar</th>
                                <th class="text-uppercase text-muted small fw-bold py-3">Waktu</th>
                                <th class="text-uppercase text-muted small fw-bold py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $t)
                            <tr>
                                <td class="fw-bold text-secondary">{{ $t->invoice_number ?? '#'.$t->id }}</td>
                                <td>{{ $t->user->name ?? 'Unknown' }}</td>
                                <td class="fw-bold text-dark">
                                    Rp {{ number_format($t->final_price ?? $t->total_price, 0, ',', '.') }}
                                </td>
                                <td>{{ $t->created_at->format('H:i:s') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('kasir.report.show', $t->id) }}" class="btn btn-sm btn-outline-primary fw-bold px-3">
                                        Lihat Struk
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5 fst-italic">
                                    Belum ada transaksi sama sekali hari ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>