<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-dark"><i class="bi bi-receipt me-2"></i>Detail Transaksi</h3>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white p-4 border-0">
                        <div class="row">
                            <div class="col-6">
                                <p class="small text-white-50 mb-1 text-uppercase fw-bold">Nomor Invoice</p>
                                <h4 class="mb-0 fw-black">{{ $transaction->invoice_number }}</h4>
                            </div>
                            <div class="col-6 text-end">
                                <p class="small text-white-50 mb-1 text-uppercase fw-bold">Tanggal</p>
                                <h4 class="mb-0 fw-bold">{{ $transaction->created_at->format('d M Y, H:i') }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        {{-- Info Kasir --}}
                        <div class="mb-4">
                            <h6 class="text-muted text-uppercase small fw-bold mb-3">Informasi Kasir</h6>
                            <div class="d-flex align-items-center bg-light p-3 rounded-3">
                                <i class="bi bi-person-circle fs-3 text-primary me-3"></i>
                                <div>
                                    <p class="mb-0 fw-bold">{{ $transaction->user->name }}</p>
                                    <p class="mb-0 small text-muted">{{ $transaction->user->email }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Item List --}}
                        <div class="table-responsive mb-4">
                            <table class="table table-borderless align-middle">
                                <thead class="border-bottom">
                                    <tr class="text-muted small fw-bold text-uppercase">
                                        <th class="py-3">Produk</th>
                                        <th class="py-3 text-center">Qty</th>
                                        <th class="py-3 text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaction->details as $item)
                                    <tr class="border-bottom">
                                        <td class="py-3">
                                            <span class="fw-bold text-dark d-block">{{ $item->product->name }}</span>
                                            <small class="text-muted">Rp {{ number_format($item->product->price, 0, ',', '.') }} / unit</small>
                                        </td>
                                        <td class="py-3 text-center fw-bold">{{ $item->qty }}</td>
                                        <td class="py-3 text-end fw-black text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Payment Summary --}}
                        <div class="bg-light p-4 rounded-4">
                            <div class="d-flex justify-content-between mb-2 text-muted">
                                <span>Total Harga</span>
                                <span>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 text-danger fw-bold">
                                <span>Diskon</span>
                                <span>- Rp {{ number_format($transaction->discount ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <h4 class="fw-black mb-0">TOTAL AKHIR</h4>
                                <h4 class="fw-black mb-0 text-primary">Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</h4>
                            </div>
                            <div class="row pt-2 border-top border-secondary-subtle small text-muted g-2">
                                <div class="col-6 text-uppercase fw-bold">Bayar</div>
                                <div class="col-6 text-end fw-bold">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</div>
                                <div class="col-6 text-uppercase fw-bold">Kembali</div>
                                <div class="col-6 text-end fw-bold text-success">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4 text-center">
                        <button onclick="window.print()" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                            <i class="bi bi-printer me-2"></i> Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>