<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .card-edit { border: none; border-radius: 1.5rem; max-width: 600px; margin: auto; }
        .input-custom { border-radius: 0.75rem !important; border: 2px solid #eee; transition: 0.3s; padding: 0.75rem 1rem; }
        .input-custom:focus { border-color: #0d6efd; box-shadow: none; background-color: #fff; }
        .btn-custom { border-radius: 0.75rem; padding: 0.75rem 1.5rem; font-weight: 700; transition: 0.3s; }
        .label-custom { font-size: 0.8rem; font-weight: 800; color: #6c757d; letter-spacing: 0.5px; margin-bottom: 0.5rem; }

        .bi {
            display: inline-block;
            font-family: bootstrap-icons !important;
            font-style: normal;
            font-weight: normal !important;
            font-variant: normal;
            text-transform: none;
            line-height: 1;
            vertical-align: -.125em;
            -webkit-font-smoothing: antialiased;
        }
    </style>

    <div class="container py-5">
        
        {{-- Header Section --}}
        <div class="text-center mb-5">
            <h2 class="fw-black text-dark mb-1">EDIT KATEGORI</h2>
            <p class="text-muted">ID Kategori: <span class="badge bg-light text-dark border">#{{ str_pad($category->id, 4, '0', STR_PAD_LEFT) }}</span></p>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card card-edit shadow-lg p-3 p-md-4">
                    <div class="card-body">
                        
                        <form action="{{ route('admin.category.update', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT') 
                            
                            {{-- Input Nama --}}
                            <div class="mb-4">
                                <label class="label-custom text-uppercase d-block">Nama Kategori Baru</label>
                                <input type="text" name="name" 
                                       value="{{ old('name', $category->name) }}" 
                                       class="form-control form-control-lg input-custom @error('name') is-invalid @enderror" 
                                       placeholder="Masukkan nama kategori..."
                                       required autofocus>
                                
                                @error('name')
                                    <div class="invalid-feedback fw-bold mt-2">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <hr class="my-4 opacity-25">

                            {{-- Action Buttons --}}
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('admin.category.index') }}" class="btn btn-light btn-custom px-4 text-secondary">
                                    <i class="bi bi-x-lg me-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary btn-custom shadow-sm px-5">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        {{-- Tips Section (Optional) --}}
        <div class="text-center mt-4">
            <p class="small text-muted">
                <i class="bi bi-info-circle me-1"></i> 
                Perubahan nama kategori akan langsung berdampak pada semua produk terkait.
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>