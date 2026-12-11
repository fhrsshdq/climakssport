@extends('admin.layout')

@section('title', 'Edit Kategori Sparepart')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        
        <!-- Header Nav Back -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="font-jakarta fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">
                    Edit Kategori Sparepart
                </h3>
                <p class="text-muted small mb-0 font-jakarta">
                    Ubah nama kategori suku cadang: {{ $kategoriSparepart->name }}
                </p>
            </div>
            <a href="{{ route('admin.kategori-sparepart.index') }}" class="btn btn-outline-secondary font-jakarta fw-semibold d-inline-flex align-items-center gap-2" style="height: 40px; border-radius: 10px; font-size: 0.85rem; background: #ffffff; border-color: #e2e8f0;">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff; border: 1px solid #edf2f7 !important;">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('admin.kategori-sparepart.update', $kategoriSparepart->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold small text-uppercase font-outfit">
                            Nama Kategori Suku Cadang / Servis <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $kategoriSparepart->name) }}" 
                               placeholder="Contoh: Oli Mesin & Pelumas, Sistem Pendingin & Radiator..." 
                               required
                               style="height: 46px; border-radius: 10px; border-color: #e2e8f0;">
                        <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">
                            Perubahan nama kategori akan langsung memperbarui seluruh produk sparepart terkait di submenu sidebar.
                        </small>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.kategori-sparepart.index') }}" class="btn btn-light fw-semibold px-4" style="height: 42px; border-radius: 10px;">Batal</a>
                        <button type="submit" class="btn btn-dark fw-bold px-4 font-jakarta shadow-sm" style="background: #0f172a; border: none; border-radius: 10px; height: 42px;">
                            <i class="bi bi-check2-circle me-1 text-danger"></i> Perbarui Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
