<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f8f9fa; }
        .card-custom { border: none; border-radius: 1.25rem; }
        .input-custom { border-radius: 0.75rem !important; border: 2px solid #eee; transition: 0.3s; }
        .input-custom:focus { border-color: #198754; box-shadow: none; }
        .btn-custom { border-radius: 0.75rem; padding: 0.6rem 1.5rem; transition: 0.3s; }
        .table-modern thead th { background-color: #fdfdfd; border-bottom: 2px solid #f1f1f1; color: #6c757d; font-size: 0.8rem; }
        .badge-id { font-family: monospace; color: #adb5bd; }
        .category-name { font-size: 1.1rem; color: #2d3436; }
    </style>

    <div class="container py-5">
        
        {{-- Header Section --}}
        <div class="row align-items-center mb-4">
            <div class="col">
                <h2 class="fw-black text-dark mb-0 tracking-tight">MANAJEMEN KATEGORI</h2>
                <p class="text-muted small mb-0">Organisir produk lo biar lebih gampang dicari.</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark btn-custom fw-bold">
                    <i class="bi bi-arrow-left me-2"></i> Dashboard
                </a>
            </div>
        </div>

        <div class="row g-4">
            {{-- Form Section --}}
            <div class="col-lg-4">
                <div class="card card-custom shadow-sm p-3">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">Tambah Kategori</h5>
                        <form action="{{ route('admin.category.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">NAMA KATEGORI</label>
                                <input type="text" name="name" 
                                       class="form-control form-control-lg input-custom @error('name') is-invalid @enderror" 
                                       placeholder="Contoh: Elektronik" required>
                                @error('name')
                                    <div class="invalid-feedback fw-bold">⚠️ {{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-success btn-custom w-100 fw-bold">
                                <i class="bi bi-plus-lg me-1"></i> Simpan Kategori
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- List Section --}}
            <div class="col-lg-8">
                <div class="card card-custom shadow-sm overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3">DETAIL KATEGORI</th>
                                    <th class="text-center py-3" style="width: 150px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $c)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-soft bg-light rounded-3 p-2 me-3 d-none d-md-block">
                                                <i class="bi bi-tag text-success"></i>
                                            </div>
                                            <div>
                                                <div class="category-name fw-bold">{{ $c->name }}</div>
                                                <div class="badge-id small">ID: #{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm rounded-3" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                                                <li>
                                                    <a class="dropdown-item py-2" href="{{ route('admin.category.edit', $c->id) }}">
                                                        <i class="bi bi-pencil me-2 text-primary"></i> Edit
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider opacity-50"></li>
                                                <li>
                                                    <form action="{{ route('admin.category.destroy', $c->id) }}" method="POST">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="dropdown-item py-2 text-danger" 
                                                                onclick="return confirm('Yakin mau hapus?')">
                                                            <i class="bi bi-trash me-2"></i> Hapus
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center py-5">
                                        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                        <span class="text-muted fst-italic">Kosong melompong, belum ada kategori.</span>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>