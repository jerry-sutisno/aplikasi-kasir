<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <div class="container py-5 d-flex justify-content-center">
        <div class="card shadow-lg border-0" style="width: 100%; max-width: 400px; border-radius: 15px;">
            <div class="card-body p-4">
                
                {{-- Header Struk --}}
                <div class="text-center mb-4 border-bottom pb-3">
                    <h4 class="fw-bolder mb-0">TOKO KITA</h4>
                    <p class="text-muted small mb-0">Jl. Teknologi No. 24, Bekasi</p>
                    
                    {{-- Ambil dari relasi database, bukan session Auth --}}
                    <p class="text-muted small mt-2 mb-0">Kasir: {{ $transaction->user->name ?? 'Unknown' }}</p>
                    <p class="text-muted small">Waktu: {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
                </div>

                {{-- Detail Transaksi Header --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-muted small">No. Invoice:</span>
                    <span class="fw-bold text-dark">{{ $transaction->invoice_number }}</span>
                </div>

                {{-- Rincian Pembayaran --}}
                <div class="border-top border-bottom py-3 mb-3 border-dashed">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Total Belanja</span>
                        <span class="fw-semibold">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Diskon</span>
                        <span class="text-danger fw-semibold">- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bolder fs-5 mt-3 pt-2 border-top">
                        <span class="text-dark">Total Bayar</span>
                        <span class="text-dark">Rp {{ number_format($transaction->final_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Uang Diterima & Kembalian --}}
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted small">Tunai Diterima</span>
                    <span class="small fw-semibold">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold">
                    <span class="text-muted small">Kembalian</span>
                    <span class="small">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                </div>

                {{-- Tombol Aksi (Otomatis hilang pas di-print) --}}
                <div class="mt-4 pt-3 border-top text-center action-buttons">
                    <p class="fst-italic text-muted small mb-4">Terima kasih atas kunjungan Anda!</p>
                    
                    <div class="d-grid gap-2">
                        <button onclick="window.print()" class="btn btn-primary fw-bold">CETAK STRUK</button>
                        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-outline-secondary fw-bold">KEMBALI KE KASIR</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .border-dashed { border-style: dashed !important; border-width: 1.5px 0 !important; border-color: #dee2e6 !important; }
        
        /* CSS Khusus buat nge-print */
        @media print {
            body * { visibility: hidden; }
            .card, .card * { visibility: visible; }
            .card { 
                position: absolute; 
                left: 0; 
                top: 0; 
                width: 100%; 
                max-width: 100%; 
                box-shadow: none !important; 
                border-radius: 0 !important;
            }
            .action-buttons { display: none !important; } 
            nav, header { display: none !important; } 
        }
    </style>
</x-app-layout>