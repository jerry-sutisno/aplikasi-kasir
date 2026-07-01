<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .card-add { border: none; border-radius: 1.5rem; max-width: 850px; margin: auto; }
        .input-custom { border-radius: 0.75rem !important; border: 2px solid #eee; transition: 0.3s; padding: 0.75rem 1rem; }
        .input-custom:focus { border-color: #198754; box-shadow: none; background-color: #fff; }
        .btn-custom { border-radius: 0.75rem; padding: 0.75rem 1.5rem; font-weight: 700; transition: 0.3s; }
        .label-custom { font-size: 0.75rem; font-weight: 800; color: #6c757d; letter-spacing: 1px; margin-bottom: 0.5rem; }
        .input-group-text-custom { border: 2px solid #eee; border-right: none; border-radius: 0.75rem 0 0 0.75rem !important; background: #f8f9fa; color: #6c757d; font-weight: bold; }
    </style>

    <div class="container py-5">
        
        {{-- Header Section --}}
        <div class="text-center mb-5">
            <h2 class="fw-black text-dark mb-1 text-uppercase">Tambah Produk Baru</h2>
            <p class="text-muted small">Isi detail di bawah ini buat nambahin koleksi barang kamu.</p>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-add shadow-lg p-3 p-md-4">
                    <div class="card-body">
                        
                        <form action="{{ route('admin.product.store') }}" method="POST">
                            @csrf 
                            
                            <div class="row g-4">
                                {{-- Nama Produk --}}
                                <div class="col-12">
                                    <label class="label-custom text-uppercase">Nama Produk</label>
                                    <input type="text" name="name" 
                                           value="{{ old('name') }}" 
                                           class="form-control form-control-lg input-custom @error('name') is-invalid @enderror" 
                                           placeholder="Contoh: Kopi Susu Gula Aren" required autofocus>
                                    @error('name') <div class="invalid-feedback fw-bold mt-2"> {{ $message }}</div> @enderror
                                </div>

                                {{-- Kategori --}}
                                <div class="col-md-6">
                                    <label class="label-custom text-uppercase">Pilih Kategori</label>
                                    <select name="category_id" class="form-select form-select-lg input-custom @error('category_id') is-invalid @enderror" required>
                                        <option value="" selected disabled>-- Pilih Kategori --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <div class="invalid-feedback fw-bold mt-2"> {{ $message }}</div> @enderror
                                </div>

                                {{-- Stok Awal --}}
                                <div class="col-md-6">
                                    <label class="label-custom text-uppercase">Stok Awal</label>
                                    <input type="number" name="stock" value="{{ old('stock', 0) }}" 
                                           class="form-control form-control-lg input-custom @error('stock') is-invalid @enderror" 
                                           min="0" placeholder="0" required>
                                    @error('stock') <div class="invalid-feedback fw-bold mt-2"> {{ $message }}</div> @enderror
                                </div>

                                {{-- Harga --}}
                                <div class="col-12">
                                    <label class="label-custom text-uppercase">Harga Jual</label>
                                    <div class="input-group">
                                        <span class="input-group-text input-group-text-custom px-3">Rp</span>
                                        <input type="number" name="price" value="{{ old('price') }}" 
                                               class="form-control form-control-lg input-custom @error('price') is-invalid @enderror" 
                                               min="0" placeholder="0" style="border-radius: 0 0.75rem 0.75rem 0 !important;" required>
                                    </div>
                                    @error('price') <div class="text-danger small fw-bold mt-2"> {{ $message }}</div> @enderror
                                </div>
                            </div>

                            <hr class="my-5 opacity-25">

                            {{-- Action Buttons --}}
                            <div class="d-flex flex-column flex-md-row justify-content-md-end gap-2">
                                <a href="{{ route('admin.product.index') }}" class="btn btn-light btn-custom px-4 text-secondary order-2 order-md-1">
                                    <i class="bi bi-arrow-left me-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-success btn-custom shadow-md px-5 order-1 order-md-2">
                                    <i class="bi bi-plus-circle me-1"></i> Simpan Produk
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>