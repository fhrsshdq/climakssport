@extends('admin.layout')

@section('title', 'Tambah Sales')

@section('content')
<div class="card col-lg-7 mx-auto">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-danger"></i> Tambah Sales Executive Baru</h5>
        <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.sales.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Contoh: Alexander Pratama">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required placeholder="{{ config('services.whatsapp.local_number') }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ old('whatsapp') }}" placeholder="{{ config('services.whatsapp.local_number') }}">
                    @error('whatsapp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check form-switch mb-4">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>
                <label class="form-check-label fw-semibold" for="is_active">Status Sales Aktif</label>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.sales.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary-red">Simpan Sales</button>
            </div>
        </form>
    </div>
</div>
@endsection
