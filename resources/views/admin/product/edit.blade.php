<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .card-edit { border: none; border-radius: 1.5rem; max-width: 850px; margin: auto; }
        .input-custom { border-radius: 0.75rem !important; border: 2px solid #eee; transition: 0.3s; padding: 0.75rem 1rem; }
        .input-custom:focus { border-color: #0d6efd; box-shadow: none; background-color: #fff; }
        .btn-custom { border-radius: 0.75rem; padding: 0.75rem 1.5rem; font-weight: 700; transition: 0.3s; }
        .label-custom { font-size: 0.75rem; font-weight: 800; color: #6c757d; letter-spacing: 1px; margin-bottom: 0.5rem; }
        .input-group-text-custom { border: 2px solid #eee; border-right: none; border-radius: 0.75rem 0 0 0.75rem !important; background: #f8f9fa; color: #6c757d; font-weight: bold; }
        .has-prefix .input-custom { border-radius: 0 0.75rem 0.75rem 0 !important; }
    </style>

    <div class="container py-5">
        
        {{-- Header Section --}}
        <div class="text-center mb-5">
            <h2 class="fw-black text-dark mb-1 text-uppercase">Edit Produk</h2>
            <p class="text-muted small">Update informasi untuk produk: <span class="text-primary fw-bold">{{ $product->name }}</span></p>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-edit shadow-lg p-3 p-md-4">
                    <div class="card-body">
                        
                        <form action="{{ route('admin.product.update', $product->id) }}" method="POST">
                            @csrf 
                            @method('PUT')
                            
                            <div class="row g-4">
                                {{-- Nama Produk --}}
                                <div class="col-12">
                                    <label class="label-custom text-uppercase">Nama Produk</label>
                                    <input type="text" name="name" 
                                           value="{{ old('name', $product->name) }}" 
                                           class="form-control form-control-lg input-custom @error('name') is-invalid @enderror" 
                                           placeholder="Masukkan nama produk..." required>
                                    @error('name') <div class="invalid-feedback fw-bold mt-2">⚠️ {{ $message }}</div> @enderror
                                </div>

                                {{-- Kategori --}}
                                <div class="col-md-6">
                                    <label class="label-custom text-uppercase">Kategori</label>
                                    <select name="category_id" class="form-select form-select-lg input-custom" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Stok --}}
                                <div class="col-md-6">
                                    <label class="label-custom text-uppercase">Jumlah Stok</label>
                                    <div class="input-group">
                                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" 
                                               class="form-control form-control-lg input-custom" min="0" required>
                                    </div>
                                </div>

                                {{-- Harga --}}
                                <div class="col-12">
                                    <label class="label-custom text-uppercase">Harga Jual</label>
                                    <div class="input-group has-prefix">
                                        <span class="input-group-text input-group-text-custom px-3">Rp</span>
                                        <input type="number" name="price" value="{{ old('price', $product->price) }}" 
                                               class="form-control form-control-lg input-custom" min="0" required>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-5 opacity-25">

                            {{-- Action Buttons --}}
                            <div class="d-flex flex-column flex-md-row justify-content-md-end gap-2">
                                <a href="{{ route('admin.product.index') }}" class="btn btn-light btn-custom px-4 text-secondary order-2 order-md-1">
                                    <i class="bi bi-arrow-left me-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary btn-custom shadow-md px-5 order-1 order-md-2">
                                    <i class="bi bi-cloud-arrow-up me-1"></i> Update Produk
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