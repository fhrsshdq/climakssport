@extends('admin.layout')

@section('title', 'Edit Sparepart - ' . $sparepart->name)

@section('content')
<div class="container-fluid px-0 pb-5 supercar-form-wrap">

    <!-- Top Action & Title Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pt-1">
        <div>
            <h1 class="font-jakarta mb-0" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.75rem); line-height: 1.1; color: #0f172a;">
                {{ $sparepart->name }}
            </h1>
            <p class="text-muted small mb-0 font-jakarta mt-1">
                Perbarui rincian harga, stok inventaris, spesifikasi teknis, atau ubah kategori komponen.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 font-jakarta">
            <a href="{{ route('admin.sparepart.index') }}" class="btn btn-white d-inline-flex align-items-center gap-1.5 fw-semibold shadow-xs" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 40px; padding: 0 16px; font-size: 0.85rem; color: #334155;">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Katalog</span>
            </a>
        </div>
    </div>

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3.5" role="alert" style="background: #fef2f2; border: 1px solid #fecaca !important;">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-danger flex-shrink-0 mt-0.5"></i>
                <div class="flex-grow-1 font-jakarta">
                    <strong class="d-block mb-1 text-danger fw-bold">Periksa Kembali Data yang Dimasukkan:</strong>
                    <ul class="mb-0 small ps-3 text-danger-emphasis">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <form id="editSparepartForm" action="{{ route('admin.sparepart.update', $sparepart->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @php
            $currentImg = $sparepart->image 
                ? (str_starts_with($sparepart->image, 'http') ? $sparepart->image : asset('storage/' . $sparepart->image))
                : 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?q=80&w=1200&auto=format&fit=crop';
        @endphp

        <!-- Hidden inputs for image -->
        <input type="hidden" name="image_url_input" id="designatedMainImageUrl" value="{{ $sparepart->image }}">
        <input type="file" id="sp_gallery_file" name="image" accept="image/*" style="display: none;" onchange="handleSingleFileUpload(this)">

        <div class="font-jakarta">

            <!-- ======================================================== -->
            <!-- TATA LETAK 2 KOLOM (SEJAJAR SEIMBANG SAMPAI BAWAH)       -->
            <!-- ======================================================== -->
            <div class="row g-4 align-items-stretch mb-4">
                
                <!-- KOLOM KIRI: FOTO KOMPONEN (STRETCH SEJAJAR KE BAWAH) -->
                <div class="col-12 col-lg-5 d-flex flex-column">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white h-100 d-flex flex-column" style="border: 1px solid #e2e8f0 !important;">
                        <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.98rem; letter-spacing: -0.01em;">
                                    Foto Komponen Sparepart
                                </h6>
                            </div>
                            <span class="badge font-monospace px-2.5 py-1" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem;">
                                Foto Utama
                            </span>
                        </div>

                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            <!-- Bilah Aksi Tombol (Upload, Input URL, Hapus) -->
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <!-- Tombol Upload Foto -->
                                <button type="button" class="btn btn-white d-inline-flex align-items-center justify-content-center gap-1.5 fw-semibold text-dark shadow-xs flex-grow-1" 
                                        style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 38px; font-size: 0.82rem; transition: all 0.2s ease;" 
                                        onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1';" 
                                        onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0';" 
                                        onclick="document.getElementById('sp_gallery_file').click()">
                                    <i class="bi bi-cloud-arrow-up text-secondary" style="font-size: 1rem;"></i>
                                    <span>Upload</span>
                                </button>

                                <!-- Tombol Input URL -->
                                <button type="button" class="btn btn-white d-inline-flex align-items-center justify-content-center gap-1.5 fw-semibold text-dark shadow-xs flex-grow-1" 
                                        style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 38px; padding: 0 12px; font-size: 0.82rem; transition: all 0.2s ease;" 
                                        onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1';" 
                                        onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0';" 
                                        onclick="toggleUrlInputBar()">
                                    <i class="bi bi-link-45deg text-secondary" style="font-size: 1rem;"></i>
                                    <span>Link URL</span>
                                </button>

                                <!-- Tombol Hapus Foto -->
                                <button type="button" class="btn btn-white d-inline-flex align-items-center justify-content-center gap-1.5 fw-semibold shadow-xs" 
                                        style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 38px; padding: 0 14px; font-size: 0.82rem; color: #64748b; transition: all 0.2s ease;" 
                                        onmouseover="this.style.background='#fef2f2'; this.style.borderColor='#fecaca'; this.style.color='#dc2626';" 
                                        onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.color='#64748b';" 
                                        onclick="deleteActivePhoto()" 
                                        title="Hapus foto produk">
                                    <i class="bi bi-trash3 text-danger" style="font-size: 0.9rem;"></i>
                                </button>
                            </div>

                            <!-- Collapsible Sleek URL Input Bar -->
                            <div id="collapsibleUrlBar" class="d-none mb-3 p-3 rounded-3 border bg-light shadow-2xs" style="border-color: #e2e8f0 !important;">
                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                    <label for="sp_url_input" class="form-label fw-bold text-dark text-xs mb-0">
                                        <i class="bi bi-link-45deg me-1"></i>URL Gambar Komponen:
                                    </label>
                                    <button type="button" class="btn-close" style="font-size: 0.7rem;" onclick="toggleUrlInputBar()"></button>
                                </div>
                                <input type="url" class="form-control font-monospace text-xs bg-white" id="sp_url_input" name="image_url" placeholder="https://images.unsplash.com/photo-..." value="{{ str_starts_with($sparepart->image ?? '', 'http') ? $sparepart->image : '' }}" oninput="handleSingleUrlInput(this.value)">
                            </div>

                            <!-- Box Display Gambar (Flex-Grow 1: Pas & Sejajar Sampai Bawah) -->
                            <div class="position-relative w-100 rounded-4 overflow-hidden bg-dark shadow-xs flex-grow-1 d-flex flex-column" style="min-height: 320px;">
                                <img id="mainImagePreview" src="{{ $currentImg }}" alt="{{ $sparepart->name }}" style="width: 100%; height: 100%; min-height: 320px; object-fit: cover; flex-grow: 1; transition: opacity 0.25s ease;" onerror="this.src='https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?q=80&w=1200&auto=format&fit=crop';">
                                
                                <!-- Floating Badge -->
                                <div class="position-absolute top-0 start-0 p-3 z-2">
                                    <span class="badge text-white font-monospace px-3 py-1.5 rounded-pill shadow-sm" style="background: rgba(15,23,42,0.85); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2); font-size: 0.72rem;">
                                        <i class="bi bi-eye-fill me-1.5"></i> PREVIEW PRODUK
                                    </span>
                                </div>
                            </div>

                            <div class="mt-3 text-center text-muted small" style="font-size: 0.78rem;">
                                <i class="bi bi-info-circle me-1"></i> Mendukung format JPG, PNG, WEBP hingga 4MB.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: IDENTITAS POKOK & DESKRIPSI (COL-LG-7) -->
                <div class="col-12 col-lg-7 d-flex flex-column">
                    
                    <!-- 1. IDENTITAS POKOK & INVENTARIS CARD -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                        <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.98rem; letter-spacing: -0.01em;">
                                    Identitas Pokok &amp; Inventaris
                                </h6>
                            </div>
                            <span class="badge font-monospace px-2.5 py-1" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem;">Wajib Diisi</span>
                        </div>

                        <div class="card-body p-4">
                            <input type="hidden" name="sku" value="{{ old('sku', $sparepart->sku) }}">

                            <!-- Nama Komponen -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold text-dark small mb-2">
                                    Nama Komponen / Sparepart <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control px-3.5 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $sparepart->name) }}" placeholder="Contoh: DUNLOP SP TOURING 165/65R14" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Baris 1: Kategori & Merek Produk -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-2 mb-2" style="height: 22px;">
                                        <label for="selectKatSpEdit" class="form-label fw-semibold text-dark small mb-0 text-nowrap">
                                            Kategori Sparepart <span class="text-danger">*</span>
                                        </label>
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <button type="button" class="btn btn-white border p-0 d-inline-flex align-items-center justify-content-center text-danger shadow-2xs" onclick="openSparepartCategoryManagerModal()" style="width: 20px; height: 20px; border-radius: 5px; border-color: #fecaca !important; background: #fffbfb; line-height: 1; transition: all 0.15s ease;" title="Hapus / Kelola Kategori" onmouseover="this.style.background='#fee2e2'; this.style.borderColor='#fca5a5';" onmouseout="this.style.background='#fffbfb'; this.style.borderColor='#fecaca';">
                                                <i class="bi bi-trash3" style="font-size: 0.65rem;"></i>
                                            </button>
                                            <button type="button" class="btn btn-white border p-0 d-inline-flex align-items-center justify-content-center text-dark shadow-2xs" id="btnToggleKatSpEdit" onclick="toggleKatInputSpEdit()" style="width: 20px; height: 20px; border-radius: 5px; border-color: #cbd5e1 !important; background: #ffffff; line-height: 1; transition: all 0.15s ease;" title="Tambah Kategori Baru" onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#94a3b8';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1';">
                                                <i class="bi bi-plus-lg" style="font-size: 0.65rem;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div id="boxSelectKatSpEdit">
                                        <select class="form-select px-3.5 fw-medium text-dark @error('kategori_sparepart_id') is-invalid @enderror" id="selectKatSpEdit" name="kategori_sparepart_id" onchange="checkSelectKatSpEdit(this)" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                            @foreach($kategoriList as $kat)
                                                <option value="{{ $kat->id }}" {{ old('kategori_sparepart_id', $sparepart->kategori_sparepart_id) == $kat->id ? 'selected' : '' }}>
                                                    {{ $kat->name }}
                                                </option>
                                            @endforeach
                                            <option value="__NEW__" class="fw-bold text-dark">+ Ketik Kategori Baru...</option>
                                        </select>
                                    </div>
                                    <div id="boxInputKatSpEdit" class="d-none">
                                        <div class="input-group input-group-seamless">
                                            <input type="text" class="form-control px-3.5" name="kategori_baru" id="inputKatBaruSpEdit" placeholder="Nama kategori baru..." list="listKatSpDatalistEdit" style="height: 46px; font-size: 0.92rem;">
                                            <button type="button" class="btn btn-light px-3 border-start" onclick="toggleKatInputSpEdit()" style="border-color: #e2e8f0 !important;" title="Kembali ke Pilihan Kategori">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </div>
                                        <datalist id="listKatSpDatalistEdit">
                                            @foreach($kategoriList as $kat)
                                                <option value="{{ $kat->name }}">
                                            @endforeach
                                        </datalist>
                                    </div>
                                    @error('kategori_sparepart_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark small mb-2">Merek Produk</label>
                                    <select id="spBrandInputEdit" class="form-select px-3.5" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;">
                                        <option value="">-- Pilih Merek Produk --</option>
                                    </select>
                                    <script>
                                        function updateEditBrandOptionsByCategory() {
                                            const katSel = document.getElementById('selectKatSpEdit');
                                            const brandSel = document.getElementById('spBrandInputEdit');
                                            if (!katSel || !brandSel) return;
                                            const katText = (katSel.options[katSel.selectedIndex]?.text || '').toLowerCase();
                                            let brands = ['BRIDGESTONE', 'DUNLOP', 'HANKOOK', 'MICHELIN', 'PIRELLI', 'SHELL', 'MOTUL', 'KIXX'];
                                            if (katText.includes('ban')) {
                                                brands = ['BRIDGESTONE', 'DUNLOP', 'HANKOOK', 'MICHELIN', 'PIRELLI'];
                                            } else if (katText.includes('oli')) {
                                                brands = ['SHELL', 'MOTUL', 'KIXX'];
                                            }
                                            brandSel.innerHTML = '<option value="">-- Pilih Merek Produk --</option>' +
                                                brands.map(b => `<option value="${b}">${b}</option>`).join('');
                                        }
                                        document.addEventListener('DOMContentLoaded', updateEditBrandOptionsByCategory);
                                        document.getElementById('selectKatSpEdit')?.addEventListener('change', updateEditBrandOptionsByCategory);
                                    </script>
                                </div>
                            </div>

                            <!-- Baris 2: Harga & Stok -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="price" class="form-label fw-semibold text-dark small mb-2">
                                        Harga Satuan (Rp) <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group input-group-seamless">
                                        <span class="input-group-text bg-light fw-bold font-monospace text-dark ps-3 pe-2" style="font-size: 0.88rem;">Rp</span>
                                        <input type="number" step="1000" class="form-control fw-bold font-monospace ps-2 text-dark @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', (int)$sparepart->price) }}" placeholder="385000" style="height: 46px; font-size: 0.95rem; color: #0f172a !important;" required>
                                    </div>
                                    @error('price')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="stock" class="form-label fw-semibold text-dark small mb-2">
                                        Jumlah Stok Unit <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group input-group-seamless">
                                        <input type="number" class="form-control fw-bold font-monospace ps-3 text-dark @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $sparepart->stock) }}" min="0" placeholder="10" style="height: 46px; font-size: 0.95rem; color: #0f172a !important;" required>
                                        <span class="input-group-text bg-light fw-semibold text-muted pe-3" style="font-size: 0.85rem;">Unit</span>
                                    </div>
                                    @error('stock')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <hr class="my-4" style="border-color: #f1f5f9;">

                            <!-- Spesifikasi Pencarian Showroom (2 Kolom) -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Lebar (mm)</label>
                                    <select id="spLebarEdit" class="form-select form-select-sm" style="height: 42px; border-radius: 10px;">
                                        <option value="">-- Pilih Lebar --</option>
                                        @foreach(['245','255','265','275','285','295','305','315','325'] as $w)
                                            <option value="{{ $w }}">{{ $w }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Aspek Rasio</label>
                                    <select id="spRasioEdit" class="form-select form-select-sm" style="height: 42px; border-radius: 10px;">
                                        <option value="">-- Pilih Rasio --</option>
                                        @foreach(['25','30','35','40','45'] as $r)
                                            <option value="{{ $r }}">{{ $r }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Diameter Ring</label>
                                    <select id="spRingEdit" class="form-select form-select-sm" style="height: 42px; border-radius: 10px;">
                                        <option value="">-- Pilih Ring --</option>
                                        @foreach(['19','20','21','22'] as $d)
                                            <option value="{{ $d }}">{{ $d }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark mb-1">Kecocokan Mobil</label>
                                    <select id="spCarInputEdit" class="form-select form-select-sm" style="height: 42px; border-radius: 10px;">
                                        <option value="">-- Pilih Kecocokan Mobil --</option>
                                        <option value="Semua Mobil (Universal)">Semua Mobil (Universal)</option>
                                        <option value="Porsche 911 GT3 RS">Porsche 911 GT3 RS</option>
                                        <option value="Ferrari SF90 Stradale">Ferrari SF90 Stradale</option>
                                        <option value="Lamborghini Revuelto">Lamborghini Revuelto</option>
                                        <option value="Mercedes-AMG GT Black Series">Mercedes-AMG GT Black Series</option>
                                        <option value="BMW M4 CSL">BMW M4 CSL</option>
                                        <option value="McLaren 750S">McLaren 750S</option>
                                    </select>
                                </div>
                            </div>

                            <input type="hidden" id="description" name="description" value="{{ old('description', $sparepart->description) }}">
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const descVal = document.getElementById('description')?.value || '';
                                    const spekMatch = descVal.match(/Spek:\s*([^|\n]+)/i);
                                    const mobilMatch = descVal.match(/Mobil:\s*([^|\n]+)/i);
                                    const merekMatch = descVal.match(/Merek:\s*([^|\n]+)/i);

                                    if (spekMatch) {
                                        const parts = spekMatch[1].trim().split('/');
                                        if (parts[0] && document.getElementById('spLebarEdit')) document.getElementById('spLebarEdit').value = parts[0].trim();
                                        if (parts[1] && document.getElementById('spRasioEdit')) document.getElementById('spRasioEdit').value = parts[1].trim();
                                        if (parts[2] && document.getElementById('spRingEdit')) document.getElementById('spRingEdit').value = parts[2].trim();
                                    }
                                    if (mobilMatch && document.getElementById('spCarInputEdit')) {
                                        document.getElementById('spCarInputEdit').value = mobilMatch[1].trim();
                                    }
                                    if (merekMatch && document.getElementById('spBrandInputEdit')) {
                                        document.getElementById('spBrandInputEdit').value = merekMatch[1].trim();
                                    }
                                });

                                document.getElementById('editSparepartForm')?.addEventListener('submit', function () {
                                    const w = document.getElementById('spLebarEdit')?.value.trim();
                                    const r = document.getElementById('spRasioEdit')?.value.trim();
                                    const d = document.getElementById('spRingEdit')?.value.trim();
                                    const spec = [w, r, d].filter(Boolean).join('/');
                                    const car = document.getElementById('spCarInputEdit')?.value.trim();
                                    const brand = document.getElementById('spBrandInputEdit')?.value.trim();
                                    const desc = document.getElementById('description');
                                    const tags = [spec ? `Spek: ${spec}` : '', car ? `Mobil: ${car}` : '', brand ? `Merek: ${brand}` : ''].filter(Boolean).join(' | ');
                                    if (desc) desc.value = tags;
                                });
                            </script>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

            </div>

            <!-- ======================================================== -->
            <!-- ACTION SUBMIT BAR (FULL WIDTH DI BAWAH)                  -->
            <!-- ======================================================== -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white" style="border: 1px solid #e2e8f0 !important;">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i> Pastikan rincian harga, SKU, dan jumlah stok inventaris sudah sesuai sebelum disimpan.
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <a href="{{ route('admin.sparepart.index') }}" class="btn btn-outline-secondary py-2.5 px-4 rounded-3 fw-semibold" style="border-color: #e2e8f0; color: #475569; background: #ffffff;">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-dark py-2.5 px-4 fw-bold font-jakarta text-uppercase rounded-3 shadow-sm d-flex align-items-center gap-2" style="background: #0f172a; border: none; letter-spacing: 0.04em; font-size: 0.9rem;">
                            <i class="bi bi-check2-circle fs-5"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </form>

</div>

<style>
    .supercar-form-wrap .card {
        border: 1px solid #e2e8f0 !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #0f172a !important;
        box-shadow: 0 0 0 0.2rem rgba(15, 23, 42, 0.08) !important;
    }
    .input-group-seamless {
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    .input-group-seamless:focus-within {
        border-color: #0f172a !important;
        box-shadow: 0 0 0 0.2rem rgba(15, 23, 42, 0.08) !important;
    }
    .input-group-seamless .form-control {
        border: none !important;
        box-shadow: none !important;
    }
    .input-group-seamless .input-group-text {
        border: none !important;
    }
</style>

@push('scripts')
<script>
    const defaultPlaceholder = "https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?q=80&w=1200&auto=format&fit=crop";

    // Toggle Collapsible URL Bar
    function toggleUrlInputBar() {
        const bar = document.getElementById('collapsibleUrlBar');
        if (bar) {
            bar.classList.toggle('d-none');
            if (!bar.classList.contains('d-none')) {
                document.getElementById('sp_url_input').focus();
            }
        }
    }

    // Handle Upload via File Input
    function handleSingleFileUpload(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                updateActivePhotoDisplay(e.target.result);
                document.getElementById('designatedMainImageUrl').value = '';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Handle Input via URL
    function handleSingleUrlInput(url) {
        if (url && (url.startsWith('http://') || url.startsWith('https://'))) {
            updateActivePhotoDisplay(url);
            document.getElementById('designatedMainImageUrl').value = url;
        }
    }

    function updateActivePhotoDisplay(src) {
        const bigImg = document.getElementById('mainImagePreview');
        bigImg.style.opacity = '0.5';
        setTimeout(() => {
            bigImg.src = src;
            bigImg.style.opacity = '1';
        }, 80);
    }

    // Delete active photo
    function deleteActivePhoto() {
        const bigImg = document.getElementById('mainImagePreview');
        const fileInput = document.getElementById('sp_gallery_file');
        const urlInput = document.getElementById('sp_url_input');

        bigImg.src = defaultPlaceholder;
        if (fileInput) fileInput.value = '';
        if (urlInput) urlInput.value = '';
        document.getElementById('designatedMainImageUrl').value = '';
    }

    // Category Toggle functions
    function toggleKatInputSpEdit() {
        const boxSelect = document.getElementById('boxSelectKatSpEdit');
        const boxInput = document.getElementById('boxInputKatSpEdit');
        const select = document.getElementById('selectKatSpEdit');
        const input = document.getElementById('inputKatBaruSpEdit');
        const btn = document.getElementById('btnToggleKatSpEdit');

        if (boxInput.classList.contains('d-none')) {
            boxInput.classList.remove('d-none');
            boxSelect.classList.add('d-none');
            select.removeAttribute('required');
            input.setAttribute('required', 'required');
            input.focus();
            if (btn) {
                btn.innerHTML = '<i class="bi bi-arrow-counterclockwise" style="font-size: 0.65rem;"></i>';
                btn.title = 'Kembali ke Pilihan Kategori';
            }
        } else {
            boxInput.classList.add('d-none');
            boxSelect.classList.remove('d-none');
            input.removeAttribute('required');
            input.value = '';
            select.setAttribute('required', 'required');
            if (btn) {
                btn.innerHTML = '<i class="bi bi-plus-lg" style="font-size: 0.65rem;"></i>';
                btn.title = 'Tambah Kategori Baru';
            }
        }
    }

    function checkSelectKatSpEdit(sel) {
        if (sel.value === '__NEW__') {
            toggleKatInputSpEdit();
        }
    }
</script>
@include('admin.sparepart.partials.modal_manage_sparepart_categories')
@endpush
@endsection
