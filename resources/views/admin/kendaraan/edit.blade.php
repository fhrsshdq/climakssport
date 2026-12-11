@extends('admin.layout')

@section('title', 'Edit Supercar - ' . $kendaraan->name)

@section('content')
<div class="container-fluid px-0 pb-5 supercar-form-wrap">

    <!-- Top Action & Title Header (Clean & Flat, Tanpa Card/Grid Pembungkus) -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pt-1">
        <div>
            <h1 class="font-jakarta mb-0" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.75rem); line-height: 1.1; color: #0f172a;">
                {{ $kendaraan->name }}
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2 font-jakarta">
            <a href="{{ route('car.show', $kendaraan->id) }}" target="_blank" class="btn btn-white d-inline-flex align-items-center gap-1.5 fw-semibold shadow-xs" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 40px; padding: 0 16px; font-size: 0.85rem; color: #334155;">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>Lihat di Web</span>
            </a>
            <a href="{{ route('admin.kendaraan.index', ['brand' => request('return_brand', $kendaraan->brand)]) }}" class="btn btn-white d-inline-flex align-items-center gap-1.5 fw-semibold shadow-xs" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 40px; padding: 0 16px; font-size: 0.85rem; color: #334155;">
                <i class="bi bi-arrow-left"></i>
                <span>Garasi {{ request('return_brand', $kendaraan->brand) }}</span>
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

    <form id="editSupercarForm" action="{{ route('admin.kendaraan.update', $kendaraan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="return_brand" value="{{ request('return_brand', $kendaraan->brand) }}">
        <!-- Hidden input for designated main thumbnail URL -->
        <input type="hidden" name="image_url_input" id="designatedMainImageUrl" value="{{ $kendaraan->image_url }}">
        <input type="hidden" name="cover_new_file_index" id="coverNewFileIndex" value="">
        <input type="hidden" name="gallery_order" id="galleryOrderInput" value="">

        <div class="font-jakarta">

            <!-- ======================================================== -->
            <!-- SECTION 01: FOTO & GALERI KENDARAAN (FOTO 1 = THUMBNAIL) -->
            <!-- ======================================================== -->
            <div class="mb-4 pb-1">
                <!-- Header Section 01: Flat langsung di halaman (Tanpa Grid Card) -->
                <div class="d-flex align-items-center justify-content-between mb-3 px-1">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.98rem; letter-spacing: -0.01em;">
                            Foto Kendaraan & Galeri Slider
                        </h6>
                    </div>
                    <span class="badge font-monospace px-2.5 py-1" style="background: #ffffff; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem;" id="totalPhotoBadge">
                        Showcase Galeri
                    </span>
                </div>

                <!-- 1. GAMBAR GEDE FULL WIDTH (CINEMATIC SHOWCASE PREVIEW) -->
                    <div class="position-relative w-100 rounded-4 overflow-hidden bg-dark shadow-sm mb-3" style="aspect-ratio: 16/9; max-height: 480px;">
                        <img id="mainImagePreview" src="{{ $kendaraan->image_url }}" alt="{{ $kendaraan->name }}" style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.25s ease;">
                        
                        <!-- Top Floating Badges (Left) -->
                        <div class="position-absolute top-0 start-0 p-3 d-flex align-items-center gap-2 z-2">
                            <span class="badge text-white font-monospace px-3 py-1.5 rounded-pill shadow-sm" style="background: rgba(15,23,42,0.85); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2); font-size: 0.75rem;">
                                <i class="bi bi-eye-fill me-1.5"></i> PREVIEW SHOWROOM
                            </span>
                            <span id="activePreviewLabel" class="badge text-white font-monospace px-2.5 py-1.5 rounded-pill" style="background: rgba(0,0,0,0.65); backdrop-filter: blur(8px); font-size: 0.72rem;">
                                Foto #1 (Thumbnail Utama)
                            </span>
                        </div>

                        <!-- Top Floating Button (Right) -->
                        <div class="position-absolute top-0 end-0 p-3 z-2">
                            <button type="button" class="btn btn-sm btn-white px-3 py-1.5 rounded-pill fw-semibold shadow-sm" style="background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.3); font-size: 0.78rem; color: #0f172a;" onclick="resetToFirstPhoto()">
                                <i class="bi bi-star-fill text-warning me-1"></i> Tampilkan Foto Utama (#1)
                            </button>
                        </div>
                    </div>

                    <!-- 2. BILAH KONTROL (NAIK KE ATAS): LABEL DERETAN FOTO & TOMBOL AKSI -->
                    @php
                        // Ambil deretan foto galeri bebas duplikasi dengan urutan foto utama di indeks pertama
                        $allExisting = $kendaraan->unique_gallery_urls;
                    @endphp
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2.5 mb-2.5 pt-1 font-jakarta">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold small text-uppercase text-dark" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                Deretan Semua Foto:
                            </span>
                            <span class="badge font-monospace" style="background: #0f172a; color: #ffffff; font-size: 0.7rem;" id="stripCountBadge">
                                {{ count($allExisting) }} Foto
                            </span>
                        </div>

                        <div class="d-flex align-items-center gap-2 ms-auto">
                            <!-- Tombol Upload Foto (Desain Kotak Modern, Non-Capsule) -->
                            <button type="button" class="btn btn-white d-inline-flex align-items-center gap-2 fw-semibold text-dark shadow-xs" 
                                    style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 38px; padding: 0 16px; font-size: 0.82rem; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                                    onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)';" 
                                    onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)';" 
                                    onclick="openNativeFilePicker()">
                                <i class="bi bi-cloud-arrow-up text-secondary" style="font-size: 1rem;"></i>
                                <span>Upload Foto</span>
                            </button>

                            <!-- Tombol Input URL (Collapsible Ringkas) -->
                            <button type="button" class="btn btn-white d-inline-flex align-items-center gap-2 fw-semibold text-dark shadow-xs" 
                                    style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 38px; padding: 0 15px; font-size: 0.82rem; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                                    onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)';" 
                                    onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)';" 
                                    onclick="toggleUrlInputBar()">
                                <i class="bi bi-link-45deg text-secondary" style="font-size: 1rem;"></i>
                                <span>Input URL</span>
                            </button>

                            <!-- Tombol Hapus Foto (Clean & Modern, Soft Danger on Hover) -->
                            <button type="button" class="btn btn-white d-inline-flex align-items-center gap-2 fw-semibold shadow-xs" 
                                    style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 38px; padding: 0 16px; font-size: 0.82rem; color: #64748b; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                                    onmouseover="this.style.background='#fef2f2'; this.style.borderColor='#fecaca'; this.style.color='#dc2626'; this.style.transform='translateY(-1px)';" 
                                    onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; this.style.transform='translateY(0)';" 
                                    onclick="deleteActivePhoto()" 
                                    title="Hapus foto yang sedang aktif ditampilkan">
                                <i class="bi bi-trash3" style="font-size: 0.9rem;"></i>
                                <span>Hapus Foto</span>
                            </button>
                        </div>
                    </div>

                    <!-- Container input file NATIVE langsung di dalam <form> (tanpa disabled & tanpa mutasi DataTransfer) -->
                    <div id="nativeGalleryInputsWrap" style="display: none;"></div>

                    <!-- Indikator status file baru yang siap diunggah -->
                    <div id="pendingUploadStatusBar" class="d-none align-items-center justify-content-between gap-2 mb-2 px-3 py-2 rounded-3" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.78rem;">
                        <div class="d-flex align-items-center gap-2 text-truncate">
                            <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
                            <span id="pendingUploadStatusText" class="fw-semibold text-truncate"></span>
                        </div>
                        <span class="badge bg-success-subtle text-success-emphasis font-monospace flex-shrink-0" style="font-size: 0.68rem;">Siap Disimpan</span>
                    </div>

                    <!-- Collapsible Sleek URL Input Bar (Tampil hanya jika tombol Input URL diklik) -->
                    <div id="collapsibleUrlBar" class="d-none mb-3 p-3 rounded-3 border bg-white shadow-xs" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                            <label for="gallery_urls" class="form-label fw-bold text-dark text-xs mb-0">
                                <i class="bi bi-link-45deg me-1"></i>Masukkan Daftar URL Gambar (1 tautan per baris):
                            </label>
                            <button type="button" class="btn-close" style="font-size: 0.7rem;" onclick="toggleUrlInputBar()"></button>
                        </div>
                        <textarea class="form-control font-monospace text-xs bg-white" id="gallery_urls" name="gallery_urls" rows="2" placeholder="https://images.unsplash.com/photo-1...&#10;https://images.unsplash.com/photo-2..." oninput="handleSingleGalleryUrls(this.value)">{{ old('gallery_urls') }}</textarea>
                    </div>

                    <!-- 3. DERETAN THUMBNAIL STRIP DI BAWAH (SCROLLABLE JIKA PENUH) -->
                    <div class="py-1">
                        <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1" id="thumbnailStripContainer" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; min-height: 74px;">
                            
                            @foreach($allExisting as $idx => $photo)
                                <div class="thumb-card position-relative {{ $idx === 0 ? 'is-cover-thumb' : '' }}" 
                                     id="thumb-card-{{ $idx }}" 
                                     data-src="{{ $photo }}" 
                                     draggable="true"
                                     onclick="previewThisThumbnail(this, '{{ $photo }}')" 
                                     style="flex: 0 0 104px; height: 70px; border-radius: 8px; overflow: hidden; cursor: grab; border: {{ $idx === 0 ? '2px solid #0f172a' : '1px solid #cbd5e1' }}; transition: all 0.2s ease;">
                                    
                                    <img src="{{ $photo }}" draggable="false" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                    
                                    <!-- Top action buttons: Set Cover & Red Delete Button -->
                                    <div class="position-absolute top-0 end-0 p-1 d-flex align-items-center gap-1 top-actions" style="z-index: 30;">
                                        @if($idx !== 0)
                                            <button type="button" class="btn-make-cover" 
                                                    style="width: 18px; height: 18px; border-radius: 50%; background: #0f172a; color: #facc15; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: transform 0.15s ease;" 
                                                    onmouseover="this.style.transform='scale(1.15)';" 
                                                    onmouseout="this.style.transform='scale(1)';"
                                                    onclick="event.stopPropagation(); setAsCover(this)" 
                                                    title="Jadikan Thumbnail Utama">
                                                <i class="bi bi-star-fill" style="font-size: 0.54rem;"></i>
                                            </button>
                                        @endif
                                        <button type="button" class="btn-delete-thumb" 
                                                style="width: 18px; height: 18px; border-radius: 50%; background: #ef4444; color: #ffffff; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: all 0.15s ease;" 
                                                onmouseover="this.style.transform='scale(1.15)'; this.style.background='#dc2626';" 
                                                onmouseout="this.style.transform='scale(1)'; this.style.background='#ef4444';"
                                                onclick="event.stopPropagation(); deleteGalleryItem('thumb-card-{{ $idx }}')" 
                                                title="Hapus foto ini">
                                            <i class="bi bi-x-lg" style="font-size: 0.56rem; -webkit-text-stroke: 0.3px;"></i>
                                        </button>
                                    </div>

                                    <!-- Bottom Bar: Move Left (←) + Label + Move Right (→) -->
                                    <div class="position-absolute bottom-0 start-0 end-0 d-flex align-items-center justify-content-between px-1 thumb-bottom-bar"
                                         style="background: {{ $idx === 0 ? 'rgba(15,23,42,0.92)' : 'rgba(0,0,0,0.78)' }}; height: 21px; z-index: 25;">
                                        <button type="button" class="btn-move-left border-0 bg-transparent text-white p-0 d-flex align-items-center justify-content-center"
                                                style="width: 16px; height: 16px; font-size: 0.65rem; cursor: pointer;"
                                                onclick="event.stopPropagation(); moveThumb(this, -1)" title="Geser ke Kiri">
                                            <i class="bi bi-chevron-left"></i>
                                        </button>
                                        <span class="text-white text-center thumb-badge-lbl text-truncate"
                                              style="font-size: 0.54rem; font-family: monospace; line-height: 1.1; font-weight: 600;">
                                            {{ $idx === 0 ? '★ Thumbnail' : 'Foto #' . ($idx + 1) }}
                                        </span>
                                        <button type="button" class="btn-move-right border-0 bg-transparent text-white p-0 d-flex align-items-center justify-content-center"
                                                style="width: 16px; height: 16px; font-size: 0.65rem; cursor: pointer;"
                                                onclick="event.stopPropagation(); moveThumb(this, 1)" title="Geser ke Kanan">
                                            <i class="bi bi-chevron-right"></i>
                                        </button>
                                    </div>

                                    <input type="hidden" name="existing_gallery[]" value="{{ $photo }}">
                                </div>
                            @endforeach

                            <!-- Container untuk thumbnail baru yang diupload live via URL -->
                            <div id="liveNewThumbsContainer" class="d-flex align-items-center gap-2"></div>

                        </div>
                    </div>

            </div>

            <!-- ======================================================== -->
            <!-- SECTION 02: NARASI & CERITA EKSKLUSIF SUPERCAR             -->
            <!-- ======================================================== -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.98rem; letter-spacing: -0.01em;">
                            Narasi & Cerita Eksklusif Supercar (Description)
                        </h6>
                    </div>
                    <span class="text-muted small" style="font-size: 0.8rem;">Deskripsi Profil Unit</span>
                </div>

                <div class="card-body p-4">
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" placeholder="Tuliskan latar belakang keistimewaan unit ini, silsilah balap, homologasi, opsi bespoke, dan cerita eksklusif lainnya...">{{ old('description', $kendaraan->description) }}</textarea>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- ROW: SECTION 03 (IDENTITAS POKOK) & SECTION 04 (PERFORMA UTAMA) -->
            <!-- ======================================================== -->
            <div class="row g-4 mb-4 align-items-stretch">

                <!-- SECTION 03: IDENTITAS POKOK & PENJUALAN (COL-LG-7) -->
                <div class="col-lg-7 col-12 d-flex flex-column">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                        <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.98rem; letter-spacing: -0.01em;">
                                    Identitas Pokok & Penjualan (Price & Core Specs)
                                </h6>
                            </div>
                            <span class="badge font-monospace px-2.5 py-1" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem;">Wajib Diisi</span>
                        </div>

                        <div class="card-body p-3.5">

                            <!-- Baris 1: 2 Atas (50% : 50%) -->
                            <div class="row g-3" style="margin-bottom: 18px !important;">
                                <!-- 1. Nama Model Mobil (50%) -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-between mb-2" style="height: 22px;">
                                        <label for="name" class="form-label fw-semibold text-dark small mb-0">
                                            Nama Model Mobil <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <input type="text" class="form-control px-3.5 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $kendaraan->name) }}" placeholder="Contoh: Mercedes-AMG ONE / 911 GT3 RS" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                </div>

                                <!-- 2. Merk / Brand (50%) -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-between mb-2" style="height: 22px;">
                                        <label for="brand" class="form-label fw-semibold text-dark small mb-0">
                                            Merk / Brand Pabrikan <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <input type="text" class="form-control px-3.5 @error('brand') is-invalid @enderror" id="brand" name="brand" value="{{ old('brand', $kendaraan->brand) }}" list="brandPresets" placeholder="Pilih atau ketik merk..." style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                    <datalist id="brandPresets">
                                        <option value="Mercedes-Benz">
                                            <option value="Porsche">
                                            <option value="Ferrari">
                                            <option value="Lamborghini">
                                            <option value="McLaren">
                                            <option value="BMW">
                                            <option value="Aston Martin">
                                            <option value="Rolls-Royce">
                                            <option value="Bentley">
                                    </datalist>
                                </div>
                            </div>

                            <!-- Baris 2: 2 Tengah (50% : 50% - Lurus Sempurna) -->
                            <div class="row g-3" style="margin-bottom: 18px !important;">
                                <!-- 3. Kategori Koleksi (2 Tengah - 50%) -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-2 mb-2" style="height: 22px;">
                                        <label for="selectKatEdit" class="form-label fw-semibold text-dark small mb-0 text-nowrap">
                                            Kategori Koleksi <span class="text-danger">*</span>
                                        </label>
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <!-- Tombol Hapus / Kelola Kategori (Icon 20px) -->
                                            <button type="button" class="btn btn-white border p-0 d-inline-flex align-items-center justify-content-center text-danger shadow-2xs" onclick="openCategoryManagerModal()" style="width: 20px; height: 20px; border-radius: 5px; border-color: #fecaca !important; background: #fffbfb; line-height: 1; transition: all 0.15s ease;" title="Hapus / Kelola Kategori" onmouseover="this.style.background='#fee2e2'; this.style.borderColor='#fca5a5';" onmouseout="this.style.background='#fffbfb'; this.style.borderColor='#fecaca';">
                                                <i class="bi bi-trash3" style="font-size: 0.65rem;"></i>
                                            </button>
                                            <!-- Tombol Tambah Kategori Baru (Icon 20px) -->
                                            <button type="button" class="btn btn-white border p-0 d-inline-flex align-items-center justify-content-center text-dark shadow-2xs" id="btnToggleKatEdit" onclick="toggleKatInputEdit()" style="width: 20px; height: 20px; border-radius: 5px; border-color: #cbd5e1 !important; background: #ffffff; line-height: 1; transition: all 0.15s ease;" title="Tambah Kategori Baru" onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#94a3b8';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1';">
                                                <i class="bi bi-plus-lg" style="font-size: 0.65rem;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div id="boxSelectKatEdit">
                                        <select class="form-select px-3.5 fw-medium text-dark @error('kategori_kendaraan_id') is-invalid @enderror" id="selectKatEdit" name="kategori_kendaraan_id" onchange="checkSelectKatEdit(this)" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                            @foreach($kategoriList as $kat)
                                                <option value="{{ $kat->id }}" {{ old('kategori_kendaraan_id', $kendaraan->kategori_kendaraan_id) == $kat->id ? 'selected' : '' }}>
                                                    {{ $kat->name }}
                                                </option>
                                            @endforeach
                                            <option value="__NEW__" class="fw-bold text-dark">+ Ketik Kategori Baru...</option>
                                        </select>
                                    </div>
                                    <div id="boxInputKatEdit" class="d-none">
                                        <div class="input-group input-group-seamless">
                                            <input type="text" class="form-control px-3.5" name="kategori_baru" id="inputKatBaruEdit" placeholder="Nama kategori baru..." list="listKatDatalistEdit" style="height: 46px; font-size: 0.92rem;">
                                            <button type="button" class="btn btn-light px-3 border-start" onclick="toggleKatInputEdit()" style="border-color: #e2e8f0 !important;" title="Kembali ke Pilihan Kategori">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </div>
                                        <datalist id="listKatDatalistEdit">
                                            @foreach($kategoriList as $kat)
                                                <option value="{{ $kat->name }}">
                                            @endforeach
                                        </datalist>
                                    </div>
                                </div>

                                <!-- 4. Bentuk Bodi / Style (BODY) (50%) -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-between mb-2" style="height: 22px;">
                                        <label for="body_type" class="form-label fw-semibold text-dark small mb-0">
                                            Bentuk Bodi (BODY STYLE) <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <input type="text" class="form-control px-3.5 @error('body_type') is-invalid @enderror" id="body_type" name="body_type" value="{{ old('body_type', $kendaraan->body_type ?? ($kendaraan->features['body_type'] ?? 'Coupe')) }}" list="bodyStyles" placeholder="Coupe, Spider, Hypercar..." style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                    <datalist id="bodyStyles">
                                        <option value="Coupe">
                                        <option value="Hypercar">
                                        <option value="Spider / Roadster">
                                        <option value="Convertible / Cabriolet">
                                        <option value="SUV Supercar">
                                        <option value="Sedan / Gran Coupe">
                                        <option value="Targa">
                                    </datalist>
                                </div>
                            </div>

                            <!-- Baris 2.5: Varian & Ringkasan Tenaga (Model Subtext Kartu) -->
                            <div class="mb-3">
                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                    <label for="model" class="form-label fw-semibold text-dark small mb-0">
                                        Varian / Ringkasan Mesin (Tampil di Subtitle Kartu Showroom) <span class="text-danger">*</span>
                                    </label>
                                    <span class="badge font-monospace text-xs" style="background: #f1f5f9; color: #475569; font-size: 0.7rem;">Subtitle Kartu</span>
                                </div>
                                <input type="text" class="form-control px-3.5 @error('model') is-invalid @enderror" id="model" name="model" value="{{ old('model', $kendaraan->model) }}" placeholder="Contoh: 3.0L M TwinPower Turbo 460 HP RWD Pure Compact / 2.9L V6 Turbo Hybrid 830 HP" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                <small class="text-muted text-xs mt-1 d-block">
                                    <i class="bi bi-info-circle me-1"></i>Teks ini akan tampil di bawah nama mobil pada kartu katalog showroom dan armada test drive.
                                </small>
                            </div>

                            <!-- Baris 3: 3 Bawah (25% : 33% : 42%) -->
                            <div class="row g-3">
                                <!-- 5. Tahun Pembuatan (3 Bawah - 25%: Luas & Kelihatan Jelas) -->
                                <div class="col-md-3 col-sm-3 col-12">
                                    <div class="d-flex align-items-center mb-2" style="height: 24px;">
                                        <label for="year" class="form-label fw-semibold text-dark small mb-0">
                                            Tahun <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <input type="text" inputmode="numeric" maxlength="4" class="form-control font-monospace fw-bold text-center @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year', $kendaraan->year) }}" placeholder="2024" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.95rem;" required>
                                </div>

                                <!-- 6. Harga OTR / CBU (3 Bawah - 33%) -->
                                <div class="col-md-4 col-sm-4 col-12">
                                    <div class="d-flex align-items-center mb-2" style="height: 24px;">
                                        <label for="price" class="form-label fw-semibold text-dark small mb-0">
                                            Harga OTR / CBU <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <div class="input-group input-group-seamless">
                                        <span class="input-group-text bg-light fw-bold font-monospace text-dark ps-3 pe-2" style="font-size: 0.88rem;">Rp</span>
                                        <input type="number" step="1000" class="form-control fw-bold font-monospace ps-2 @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', (int)$kendaraan->price) }}" placeholder="48500000000" style="height: 46px; font-size: 0.95rem;" required>
                                    </div>
                                </div>

                                <!-- 7. Status Ketersediaan (3 Bawah - 42%: Luas & Tidak Terpotong) -->
                                <div class="col-md-5 col-sm-5 col-12">
                                    <div class="d-flex align-items-center mb-2" style="height: 24px;">
                                        <label for="status" class="form-label fw-semibold text-dark small mb-0">
                                            Status Ketersediaan <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    @php $curStatus = old('status', $kendaraan->status); @endphp
                                    <select class="form-select fw-medium text-dark px-3" id="status" name="status" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.88rem; background-color: #ffffff;">
                                        <option value="Available CBU Allocation" {{ $curStatus == 'Available CBU Allocation' ? 'selected' : '' }}>🟢 Available CBU Allocation</option>
                                        <option value="Ready Stock PIK" {{ $curStatus == 'Ready Stock PIK' ? 'selected' : '' }}>🟢 Ready Stock Showroom PIK</option>
                                        <option value="Incoming Shipment" {{ $curStatus == 'Incoming Shipment' ? 'selected' : '' }}>🔵 Incoming Shipment Eropa</option>
                                        <option value="Reserved" {{ $curStatus == 'Reserved' ? 'selected' : '' }}>🟡 Reserved (DP Diterima)</option>
                                        <option value="Sold Out" {{ $curStatus == 'Sold Out' ? 'selected' : '' }}>⚪ Sold Out (Terjual)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 04: PERFORMA UTAMA (COL-LG-5) -->
                <div class="col-lg-5 col-12 d-flex flex-column">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                        <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.98rem; letter-spacing: -0.01em;">
                                    Performa Utama
                                </h6>
                            </div>
                            <span class="badge font-monospace px-2.5 py-1 d-none d-sm-inline-block" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem;">Cockpit</span>
                        </div>

                        <div class="card-body p-3.5 d-flex flex-column">
                            <div class="row g-3 flex-grow-1">
                                
                                <!-- Tenaga HP -->
                                <div class="col-6 d-flex flex-column">
                                    <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">TENAGA</span>
                                            <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-lightning-charge-fill me-0.5"></i> HP</span>
                                        </div>
                                        <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" id="power" name="power" value="{{ old('power', $kendaraan->power) }}" placeholder="Contoh: 1.063 HP" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                    </div>
                                </div>

                                <!-- Torsi Nm -->
                                <div class="col-6 d-flex flex-column">
                                    <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">TORSI</span>
                                            <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-gear-fill me-0.5"></i> Nm</span>
                                        </div>
                                        <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" id="torque" name="torque" value="{{ old('torque', $kendaraan->torque) }}" placeholder="Contoh: 1.050+ Nm" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                    </div>
                                </div>

                                <!-- Top Speed -->
                                <div class="col-6 d-flex flex-column">
                                    <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">TOP SPEED</span>
                                            <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-speedometer2 me-0.5"></i> km/h</span>
                                        </div>
                                        <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" id="top_speed" name="top_speed" value="{{ old('top_speed', $kendaraan->top_speed) }}" placeholder="Contoh: 352 km/h" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                    </div>
                                </div>

                                <!-- Akselerasi 0-100 -->
                                <div class="col-6 d-flex flex-column">
                                    <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">0-100 KM/H</span>
                                            <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-stopwatch me-0.5"></i> Sec</span>
                                        </div>
                                        <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" id="acceleration" name="acceleration" value="{{ old('acceleration', $kendaraan->acceleration) }}" placeholder="Contoh: 2.9 Detik" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ======================================================== -->
            <!-- SECTION 05: DETAIL SPESIFIKASI TEKNIS (DETAILS BLOCK)      -->
            <!-- ======================================================== -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.98rem; letter-spacing: -0.01em;">
                            Detail Spesifikasi Teknis (Engine, Gearbox, Color & Warranty)
                        </h6>
                    </div>
                    <span class="text-muted small" style="font-size: 0.8rem;">Tampil pada Bagian DETAILS</span>
                </div>

                <div class="card-body p-4 font-jakarta">
                    
                    <!-- Subsection A: Powertrain & Drivetrain (4 Kolom Seimbang) -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                            <i class="bi bi-cpu-fill text-dark"></i>
                            <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em;">Mesin & Sistem Penggerak</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="engine" class="form-label fw-semibold text-dark small mb-1.5">Tipe Mesin (ENGINE)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-gear-wide"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="engine" name="engine" value="{{ old('engine', $kendaraan->engine) }}" placeholder="Contoh: 1.6L Turbocharged V6 Hybrid" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="fuel_type" class="form-label fw-semibold text-dark small mb-1.5">Bahan Bakar (FUEL TYPE)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-fuel-pump"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="fuel_type" name="fuel_type" value="{{ old('fuel_type', $kendaraan->fuel_type) }}" list="fuelPresets" placeholder="PHEV / Bensin / EV" style="height: 44px; font-size: 0.88rem;">
                                    <datalist id="fuelPresets">
                                        <option value="Bensin High Performance (Euro 6)">
                                        <option value="Plug-in Hybrid (PHEV E-Performance)">
                                        <option value="100% Listrik (EV All-Electric)">
                                        <option value="Bensin V8/V12 Twin-Turbo High-Octane">
                                        <option value="Bensin Naturally Aspirated (V10/V12)">
                                    </datalist>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="transmission" class="form-label fw-semibold text-dark small mb-1.5">Transmisi (TRANSMISSION)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-sliders"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="transmission" name="transmission" value="{{ old('transmission', $kendaraan->transmission) }}" placeholder="7-Speed Automated Manual" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="drive_type" class="form-label fw-semibold text-dark small mb-1.5">Sistem Penggerak (DRIVE)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-compass"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="drive_type" name="drive_type" value="{{ old('drive_type', $kendaraan->drive_type) }}" placeholder="AMG Performance 4MATIC+" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subsection B: Estetika & Interior (2 Kolom Seimbang) -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                            <i class="bi bi-palette-fill text-dark"></i>
                            <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em;">Warna & Finishing Interior</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 col-12">
                                <label for="exterior_color" class="form-label fw-semibold text-dark small mb-1.5">Warna Eksterior (EXTERIOR)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-paint-bucket"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="exterior_color" name="exterior_color" value="{{ old('exterior_color', $kendaraan->exterior_color) }}" placeholder="High-Tech Silver / Petronas Cyan" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <label for="interior_color" class="form-label fw-semibold text-dark small mb-1.5">Warna & Bahan Interior (INTERIOR)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-gem"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="interior_color" name="interior_color" value="{{ old('interior_color', $kendaraan->interior_color) }}" placeholder="Black Microfiber / Leather with Contrast Stitching" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subsection C: Jarak Tempuh & Garansi (2 Kolom Seimbang) -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                            <i class="bi bi-speedometer2 text-dark"></i>
                            <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em;">Odometer & Jaminan Garansi</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 col-12">
                                <label for="kilometer" class="form-label fw-semibold text-dark small mb-1.5">Jarak Tempuh (ODOMETER)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-speedometer"></i></span>
                                    <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" id="kilometer" name="kilometer" value="{{ old('kilometer', $kendaraan->kilometer) }}" placeholder="0 KM (Brand New Delivery)" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <label for="warranty" class="form-label fw-semibold text-dark small mb-1.5">Garansi (WARRANTY)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-shield-check"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="warranty" name="warranty" value="{{ old('warranty', $kendaraan->warranty) }}" placeholder="2 Tahun Garansi Resmi Climax Sport" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subsection D: Alokasi Kuota & Spesifikasi Unit (3 Kolom Seimbang) -->
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                            <i class="bi bi-award-fill text-dark"></i>
                            <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em;">Alokasi Kuota & Spesifikasi Unit</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4 col-12">
                                <label for="limited_to" class="form-label fw-semibold text-dark small mb-1.5">Alokasi Kuota (LIMITED TO)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-award"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="limited_to" name="limited_to" value="{{ old('limited_to', $kendaraan->limited_to) }}" placeholder="1 of 275 Worldwide" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <label for="specs_origin" class="form-label fw-semibold text-dark small mb-1.5">Spesifikasi Pasar (SPECS)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-globe2"></i></span>
                                    <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" id="specs_origin" name="specs_origin" value="{{ old('specs_origin', $kendaraan->specs_origin) }}" placeholder="EUROPE / GCC / JAPAN" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <label for="car_id_code" class="form-label fw-semibold text-dark small mb-1.5">Kode ID Mobil (CAR ID)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-upc-scan"></i></span>
                                    <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" id="car_id_code" name="car_id_code" value="{{ old('car_id_code', $kendaraan->car_id_code) }}" placeholder="CS-{{ $kendaraan->id ?? rand(1000, 9999) }}" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                        </div>
                    <!-- Subsection E: Fitur Unggulan Supercar (Key Highlights) -->
                    <div class="mt-4 pt-3 border-top" style="border-color: #f1f5f9 !important;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-stars text-warning fs-6"></i>
                                <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em;">Fitur Unggulan & Highlights Supercar (KEY FEATURES)</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-dark fw-semibold" onclick="addKeyFeatureInput()" style="border-radius: 8px; font-size: 0.75rem;">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Fitur
                            </button>
                        </div>
                        <p class="text-muted small mb-3" style="font-size: 0.8rem;">
                            Tuliskan opsi bespoke, aerodinamika, atau spesifikasi eksklusif satu per satu di kolom berikut:
                        </p>
                        @php
                            $existingFeats = is_array($kendaraan->key_features) ? $kendaraan->key_features : [];
                            if (old('key_features')) {
                                $existingFeats = array_values(array_filter(array_map('trim', explode("\n", old('key_features')))));
                            }
                            $totalSlots = max(6, count($existingFeats));
                        @endphp
                        <input type="hidden" name="key_features" id="key_features" value="{{ old('key_features', implode("\n", $existingFeats)) }}">
                        <div class="row g-3" id="keyFeaturesGrid">
                            @for($i = 0; $i < $totalSlots; $i++)
                                <div class="col-md-6">
                                    <div class="input-group input-group-seamless">
                                        <span class="input-group-text bg-light text-muted ps-3 pe-2 fw-bold" style="font-size: 0.78rem;">{{ $i + 1 }}</span>
                                        <input type="text" class="form-control fw-medium text-dark ps-2 key-feature-item" value="{{ $existingFeats[$i] ?? '' }}" placeholder="Contoh: Sistem Rem Karbon Keramik 398mm" oninput="syncKeyFeatures()" style="height: 44px; font-size: 0.88rem;">
                                    </div>
                                </div>
                            @endfor
                        </div>
                        <script>
                            function syncKeyFeatures() {
                                const vals = Array.from(document.querySelectorAll('.key-feature-item'))
                                    .map(el => el.value.trim())
                                    .filter(v => v.length > 0);
                                document.getElementById('key_features').value = vals.join('\n');
                            }
                            function addKeyFeatureInput() {
                                const grid = document.getElementById('keyFeaturesGrid');
                                const idx = grid.querySelectorAll('.key-feature-item').length + 1;
                                const col = document.createElement('div');
                                col.className = 'col-md-6';
                                col.innerHTML = `<div class="input-group input-group-seamless"><span class="input-group-text bg-light text-muted ps-3 pe-2 fw-bold" style="font-size: 0.78rem;">${idx}</span><input type="text" class="form-control fw-medium text-dark ps-2 key-feature-item" placeholder="Fitur unggulan lainnya..." oninput="syncKeyFeatures()" style="height: 44px; font-size: 0.88rem;"></div>`;
                                grid.appendChild(col);
                            }
                        </script>
                    </div>

                </div>
            </div>

            <!-- ======================================================== -->
            <!-- BOTTOM ACTION CARD                                       -->
            <!-- ======================================================== -->
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-5" style="border: 1px solid #e2e8f0 !important;">
                <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 p-2.5 d-flex align-items-center justify-content-center text-white" style="background: #0f172a; width: 44px; height: 44px;">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark font-jakarta">Simpan Seluruh Perubahan?</h6>
                            <p class="text-muted small mb-0">Foto utama, galeri slider, harga, serta spesifikasi teknis akan langsung disinkronkan ke web showroom.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2.5 ms-auto">
                        <a href="{{ route('admin.kendaraan.index', ['brand' => request('return_brand', $kendaraan->brand)]) }}" class="btn btn-outline-secondary py-2.5 px-4 rounded-3 fw-semibold" style="border-color: #e2e8f0; color: #475569; background: #ffffff;">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-dark py-2.5 px-4 fw-bold font-jakarta text-uppercase rounded-3 shadow-sm d-flex align-items-center gap-2" style="background: #0f172a; border: none; letter-spacing: 0.04em; font-size: 0.9rem;">
                            <i class="bi bi-check2-circle fs-5"></i> Perbarui Data Supercar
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
    .hover-border-dark:hover {
        border-color: #0f172a !important;
        background-color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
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
    .thumb-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2) !important;
    }
    .thumb-card.active-preview {
        box-shadow: 0 0 0 2px rgba(15,23,42,0.35), 0 4px 10px rgba(0,0,0,0.2) !important;
    }
    .thumb-card.is-cover-thumb {
        border: 2.5px solid #0f172a !important;
    }
    #thumbnailStripContainer::-webkit-scrollbar {
        height: 5px;
    }
    #thumbnailStripContainer::-webkit-scrollbar-track {
        background: transparent;
    }
    #thumbnailStripContainer::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }
    #thumbnailStripContainer::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

<script>
    let activeCardElement = null;

    // Preview image on click
    function previewThisThumbnail(el, srcUrl) {
        document.querySelectorAll('.thumb-card').forEach(item => item.classList.remove('active-preview'));
        if (el) {
            el.classList.add('active-preview');
            activeCardElement = el;
        }

        const bigImg = document.getElementById('mainImagePreview');
        const previewLbl = document.getElementById('activePreviewLabel');
        const isCover = el && el.classList.contains('is-cover-thumb');

        bigImg.style.opacity = '0.5';
        setTimeout(() => {
            bigImg.src = srcUrl;
            bigImg.style.opacity = '1';
            previewLbl.textContent = isCover ? 'Foto #1 (Thumbnail Utama)' : 'Foto Galeri';
        }, 80);
    }

    // Toggle Collapsible URL Bar
    function toggleUrlInputBar() {
        const bar = document.getElementById('collapsibleUrlBar');
        if (bar) {
            bar.classList.toggle('d-none');
            if (!bar.classList.contains('d-none')) {
                document.getElementById('gallery_urls').focus();
            }
        }
    }

    // Delete active currently viewed photo
    function deleteActivePhoto() {
        if (!activeCardElement) {
            activeCardElement = document.querySelector('#thumbnailStripContainer .thumb-card');
        }

        if (activeCardElement) {
            if (activeCardElement.hasAttribute('data-new-uid')) {
                const uid = activeCardElement.getAttribute('data-new-uid');
                activeCardElement = null;
                removeNewUploadedItem(uid);
                return;
            }
            activeCardElement.remove();
            activeCardElement = null;
            reindexThumbnails();
            resetToFirstPhoto();
        } else {
            alert('Tidak ada foto yang dipilih untuk dihapus.');
        }
    }

    // Set a specific thumbnail as Cover / Thumbnail Utama (move to index 0)
    function setAsCover(btnEl) {
        const card = btnEl.closest('.thumb-card');
        const container = document.getElementById('thumbnailStripContainer');
        const src = card.getAttribute('data-src');

        // Move to first position in container
        container.insertBefore(card, container.firstElementChild);

        // Update all badges and borders (also updates designatedMainImageUrl / coverNewFileIndex)
        reindexThumbnails();

        // Update big preview to this cover photo
        previewThisThumbnail(card, src);
    }

    // Reset big preview back to the first photo (#1)
    function resetToFirstPhoto() {
        const container = document.getElementById('thumbnailStripContainer');
        const firstCard = container.querySelector('.thumb-card');
        if (firstCard) {
            const src = firstCard.getAttribute('data-src');
            previewThisThumbnail(firstCard, src);
        } else {
            document.getElementById('mainImagePreview').src = "https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop";
            document.getElementById('activePreviewLabel').textContent = 'Preview Kosong';
            document.getElementById('designatedMainImageUrl').value = '';
        }
    }

    // Move a thumbnail card Left (-1) or Right (+1) within the strip
    function moveThumb(btnEl, direction) {
        const card = btnEl.closest('.thumb-card');
        const container = document.getElementById('thumbnailStripContainer');
        if (!card || !container) return;

        const cards = Array.from(container.querySelectorAll(':scope > .thumb-card'));
        const idx = cards.indexOf(card);
        const targetIdx = idx + direction;
        if (idx === -1 || targetIdx < 0 || targetIdx >= cards.length) return;

        if (direction < 0) {
            container.insertBefore(card, cards[targetIdx]);
        } else {
            container.insertBefore(card, cards[targetIdx].nextSibling);
        }

        reindexThumbnails();
        if (targetIdx === 0 || idx === 0) {
            const firstCard = container.querySelector(':scope > .thumb-card');
            if (firstCard) previewThisThumbnail(firstCard, firstCard.getAttribute('data-src'));
        }
    }

    // Drag-and-Drop Reordering for Thumbnail Cards
    let draggedThumbCard = null;
    function attachThumbDragHandlers(card) {
        if (!card || card.dataset.dragBound === '1') return;
        card.dataset.dragBound = '1';
        card.setAttribute('draggable', 'true');

        card.addEventListener('dragstart', function (e) {
            draggedThumbCard = card;
            card.style.opacity = '0.45';
            if (e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', card.id || 'thumb');
            }
        });

        card.addEventListener('dragend', function () {
            card.style.opacity = '1';
            draggedThumbCard = null;
            document.querySelectorAll('#thumbnailStripContainer .thumb-card').forEach(c => {
                c.style.outline = '';
            });
        });

        card.addEventListener('dragover', function (e) {
            e.preventDefault();
            if (draggedThumbCard && draggedThumbCard !== card) {
                card.style.outline = '2px dashed #0f172a';
            }
        });

        card.addEventListener('dragleave', function () {
            card.style.outline = '';
        });

        card.addEventListener('drop', function (e) {
            e.preventDefault();
            card.style.outline = '';
            if (!draggedThumbCard || draggedThumbCard === card) return;

            const container = document.getElementById('thumbnailStripContainer');
            if (!container) return;

            const cards = Array.from(container.querySelectorAll(':scope > .thumb-card'));
            const fromIdx = cards.indexOf(draggedThumbCard);
            const toIdx = cards.indexOf(card);
            if (fromIdx === -1 || toIdx === -1) return;

            if (fromIdx < toIdx) {
                container.insertBefore(draggedThumbCard, card.nextSibling);
            } else {
                container.insertBefore(draggedThumbCard, card);
            }

            reindexThumbnails();
            if (fromIdx === 0 || toIdx === 0) {
                const firstCard = container.querySelector(':scope > .thumb-card');
                if (firstCard) previewThisThumbnail(firstCard, firstCard.getAttribute('data-src'));
            }
        });
    }

    // Reindex thumbnails in strip & sync exact order to hidden gallery_order input
    function reindexThumbnails() {
        const container = document.getElementById('thumbnailStripContainer');
        const cards = container ? Array.from(container.querySelectorAll('.thumb-card')) : [];
        const total = cards.length;
        const orderTokens = [];

        cards.forEach((c, idx) => {
            attachThumbDragHandlers(c);
            c.classList.remove('is-cover-thumb');
            c.style.border = '1.5px solid #cbd5e1';
            const badge = c.querySelector('.thumb-badge-lbl');
            const bottomBar = c.querySelector('.thumb-bottom-bar');
            const leftBtn = c.querySelector('.btn-move-left');
            const rightBtn = c.querySelector('.btn-move-right');
            let starBtn = c.querySelector('.btn-make-cover');
            const actionsWrap = c.querySelector('.top-actions');

            if (leftBtn) {
                leftBtn.style.visibility = idx === 0 ? 'hidden' : 'visible';
                leftBtn.disabled = idx === 0;
            }
            if (rightBtn) {
                rightBtn.style.visibility = idx === total - 1 ? 'hidden' : 'visible';
                rightBtn.disabled = idx === total - 1;
            }

            if (c.hasAttribute('data-new-uid')) {
                const uid = c.getAttribute('data-new-uid');
                const actualIndex = getFlatNewFileIndex(uid);
                if (actualIndex >= 0) {
                    orderTokens.push('new:' + actualIndex);
                }
            } else {
                const srcVal = c.getAttribute('data-src') || '';
                if (srcVal) {
                    orderTokens.push('existing:' + srcVal);
                }
            }

            if (idx === 0) {
                c.classList.add('is-cover-thumb');
                c.style.border = '2.5px solid #0f172a';
                if (badge) badge.textContent = '★ Thumbnail';
                if (bottomBar) bottomBar.style.background = 'rgba(15,23,42,0.92)';
                if (starBtn) starBtn.remove();
                const coverIdxInput = document.getElementById('coverNewFileIndex');
                const designatedInput = document.getElementById('designatedMainImageUrl');
                if (c.hasAttribute('data-new-uid')) {
                    const uid = c.getAttribute('data-new-uid');
                    const actualIndex = getFlatNewFileIndex(uid);
                    if (coverIdxInput) coverIdxInput.value = actualIndex >= 0 ? String(actualIndex) : '0';
                    if (designatedInput) designatedInput.value = '';
                } else {
                    if (coverIdxInput) coverIdxInput.value = '';
                    if (designatedInput) designatedInput.value = c.getAttribute('data-src') || '';
                }
            } else {
                if (badge) badge.textContent = 'Foto #' + (idx + 1);
                if (bottomBar) bottomBar.style.background = 'rgba(0,0,0,0.78)';
                if (!starBtn && actionsWrap) {
                    const newStarBtn = document.createElement('button');
                    newStarBtn.type = 'button';
                    newStarBtn.className = 'btn-make-cover';
                    newStarBtn.style = 'width: 18px; height: 18px; border-radius: 50%; background: #0f172a; color: #facc15; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: transform 0.15s ease;';
                    newStarBtn.title = 'Jadikan Thumbnail Utama';
                    newStarBtn.onclick = function(e) { e.stopPropagation(); setAsCover(this); };
                    newStarBtn.innerHTML = '<i class="bi bi-star-fill" style="font-size: 0.54rem;"></i>';
                    actionsWrap.insertBefore(newStarBtn, actionsWrap.firstElementChild);
                }
            }
        });

        const orderInput = document.getElementById('galleryOrderInput');
        if (orderInput) {
            orderInput.value = JSON.stringify(orderTokens);
        }

        const countBadge = document.getElementById('stripCountBadge');
        if (countBadge) countBadge.textContent = cards.length + ' Foto';
    }

    document.addEventListener('DOMContentLoaded', function () {
        reindexThumbnails();
    });

    // Delete a gallery item from strip
    function deleteGalleryItem(cardId) {
        const card = document.getElementById(cardId);
        if (card) {
            card.remove();
            reindexThumbnails();
            resetToFirstPhoto();
        }
    }

    // =========================================================================
    // NATIVE FILE UPLOAD MANAGEMENT (TANPA DATATRANSFER / TANPA DISABLED)
    // Setiap klik "Upload Foto" membuat <input type="file" name="gallery_files[]">
    // native langsung di dalam <form> sehingga 100% pasti ikut terkirim ke server.
    // =========================================================================
    let nativeUploadBatches = []; // [{ batchId, inputEl, items: [{ uid, file, fileIndexInInput }] }]
    let nextBatchSeq = 1;
    let nextItemSeq = 1;

    function openNativeFilePicker() {
        const wrap = document.getElementById('nativeGalleryInputsWrap');
        if (!wrap) return;

        // Bersihkan input kosong sisa klik sebelumnya jika user sempat cancel
        wrap.querySelectorAll('input[type="file"]').forEach(inp => {
            if (!inp.files || inp.files.length === 0) {
                inp.remove();
            }
        });

        const batchId = nextBatchSeq++;
        const nativeInput = document.createElement('input');
        nativeInput.type = 'file';
        nativeInput.name = 'gallery_files[]';
        nativeInput.accept = 'image/jpeg,image/png,image/webp,image/avif,image/gif,image/*';
        nativeInput.multiple = true;
        nativeInput.setAttribute('data-batch-id', String(batchId));

        nativeInput.addEventListener('change', function () {
            if (!this.files || this.files.length === 0) {
                this.remove();
                return;
            }

            const batchItems = Array.from(this.files).map((file, idx) => ({
                uid: `new-${batchId}-${nextItemSeq++}`,
                file: file,
                fileIndexInInput: idx,
            }));

            nativeUploadBatches.push({
                batchId: batchId,
                inputEl: this,
                items: batchItems,
            });

            renderNewUploadedFiles();
        });

        wrap.appendChild(nativeInput);
        nativeInput.click();
    }

    function getAllNewFileItems() {
        const flat = [];
        nativeUploadBatches.forEach(batch => {
            batch.items.forEach(item => {
                flat.push({ ...item, batchId: batch.batchId });
            });
        });
        return flat;
    }

    function getFlatNewFileIndex(uid) {
        const flat = getAllNewFileItems();
        return flat.findIndex(item => item.uid === uid);
    }

    function updatePendingUploadStatusBar() {
        const bar = document.getElementById('pendingUploadStatusBar');
        const txt = document.getElementById('pendingUploadStatusText');
        if (!bar || !txt) return;

        const allItems = getAllNewFileItems();
        if (allItems.length === 0) {
            bar.classList.add('d-none');
            bar.classList.remove('d-flex');
            txt.textContent = '';
            return;
        }

        const totalKb = allItems.reduce((sum, it) => sum + Math.max(1, Math.round(it.file.size / 1024)), 0);
        const names = allItems.map(it => it.file.name).join(', ');
        txt.textContent = `${allItems.length} file foto baru siap diunggah (${totalKb} KB): ${names}`;
        bar.classList.remove('d-none');
        bar.classList.add('d-flex');
    }

    function renderNewUploadedFiles() {
        const strip = document.getElementById('thumbnailStripContainer');
        const allItems = getAllNewFileItems();

        if (strip) {
            strip.querySelectorAll('.thumb-card[data-new-uid]').forEach(el => el.remove());
            // Jika ada foto baru yang diunggah, bersihkan kartu preset bawaan (/images/cars/ atau unsplash)
            // agar foto baru langsung tampil di urutan pertama sebagai Thumbnail Utama
            if (allItems.length > 0) {
                strip.querySelectorAll('.thumb-card:not([data-new-uid])').forEach(el => {
                    const src = (el.getAttribute('data-src') || '').toLowerCase();
                    if (src.includes('/images/cars/') || src.startsWith('images/cars/') || src.includes('images.unsplash.com')) {
                        el.remove();
                    }
                });
            }
        }

        const liveWrap = document.getElementById('liveNewThumbsContainer');
        if (liveWrap) liveWrap.innerHTML = '';

        updatePendingUploadStatusBar();

        if (allItems.length === 0) {
            reindexThumbnails();
            return;
        }

        const readPromises = allItems.map(item => {
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onload = (e) => resolve({ ...item, dataUrl: e.target.result });
                reader.readAsDataURL(item.file);
            });
        });

        Promise.all(readPromises).then(results => {
            const targetStrip = document.getElementById('thumbnailStripContainer');
            const liveAnchor = document.getElementById('liveNewThumbsContainer');
            const firstExisting = targetStrip ? targetStrip.querySelector(':scope > .thumb-card') : null;
            const insertAnchor = firstExisting || liveAnchor;

            results.forEach(({ uid, dataUrl }) => {
                const thumbDiv = document.createElement('div');
                thumbDiv.className = 'thumb-card position-relative';
                thumbDiv.id = `thumb-${uid}`;
                thumbDiv.style.flex = '0 0 104px';
                thumbDiv.style.height = '70px';
                thumbDiv.style.borderRadius = '8px';
                thumbDiv.style.overflow = 'hidden';
                thumbDiv.style.cursor = 'grab';
                thumbDiv.style.border = '1px solid #cbd5e1';
                thumbDiv.style.transition = 'all 0.2s ease';
                thumbDiv.setAttribute('draggable', 'true');
                thumbDiv.setAttribute('data-src', dataUrl);
                thumbDiv.setAttribute('data-new-uid', uid);
                thumbDiv.onclick = function() { previewThisThumbnail(this, dataUrl); };

                thumbDiv.innerHTML = `
                    <img src="${dataUrl}" draggable="false" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    
                    <div class="position-absolute top-0 end-0 p-1 d-flex align-items-center gap-1 top-actions" style="z-index: 30;">
                        <button type="button" class="btn-make-cover" 
                                style="width: 18px; height: 18px; border-radius: 50%; background: #0f172a; color: #facc15; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: transform 0.15s ease;" 
                                onmouseover="this.style.transform='scale(1.15)';" 
                                onmouseout="this.style.transform='scale(1)';"
                                onclick="event.stopPropagation(); setAsCover(this)" 
                                title="Jadikan Thumbnail Utama">
                            <i class="bi bi-star-fill" style="font-size: 0.54rem;"></i>
                        </button>
                        <button type="button" class="btn-delete-thumb" 
                                style="width: 18px; height: 18px; border-radius: 50%; background: #ef4444; color: #ffffff; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: all 0.15s ease;" 
                                onmouseover="this.style.transform='scale(1.15)'; this.style.background='#dc2626';" 
                                onmouseout="this.style.transform='scale(1)'; this.style.background='#ef4444';"
                                onclick="event.stopPropagation(); removeNewUploadedItem('${uid}')" 
                                title="Hapus foto ini">
                            <i class="bi bi-x-lg" style="font-size: 0.56rem; -webkit-text-stroke: 0.3px;"></i>
                        </button>
                    </div>

                    <div class="position-absolute bottom-0 start-0 end-0 d-flex align-items-center justify-content-between px-1 thumb-bottom-bar"
                         style="background: rgba(0,0,0,0.78); height: 21px; z-index: 25;">
                        <button type="button" class="btn-move-left border-0 bg-transparent text-white p-0 d-flex align-items-center justify-content-center"
                                style="width: 16px; height: 16px; font-size: 0.65rem; cursor: pointer;"
                                onclick="event.stopPropagation(); moveThumb(this, -1)" title="Geser ke Kiri">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <span class="text-white text-center thumb-badge-lbl text-truncate"
                              style="font-size: 0.54rem; font-family: monospace; line-height: 1.1; font-weight: 600;">
                            + Baru
                        </span>
                        <button type="button" class="btn-move-right border-0 bg-transparent text-white p-0 d-flex align-items-center justify-content-center"
                                style="width: 16px; height: 16px; font-size: 0.65rem; cursor: pointer;"
                                onclick="event.stopPropagation(); moveThumb(this, 1)" title="Geser ke Kanan">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                    <input type="hidden" name="gallery_base64[]" value="${dataUrl}">
                `;

                if (targetStrip && insertAnchor) {
                    targetStrip.insertBefore(thumbDiv, insertAnchor);
                } else if (targetStrip) {
                    targetStrip.appendChild(thumbDiv);
                }
            });

            reindexThumbnails();
            resetToFirstPhoto();
        });
    }

    function removeNewUploadedItem(uid) {
        for (let bIdx = 0; bIdx < nativeUploadBatches.length; bIdx++) {
            const batch = nativeUploadBatches[bIdx];
            const itemPos = batch.items.findIndex(it => it.uid === uid);
            if (itemPos === -1) continue;

            batch.items.splice(itemPos, 1);

            if (batch.items.length === 0) {
                // Semua file pada batch ini dihapus -> hapus elemen <input> native-nya
                batch.inputEl.remove();
                nativeUploadBatches.splice(bIdx, 1);
            } else {
                // Hanya sebagian file dalam 1 batch yang dihapus -> perbarui FileList batch tsb
                try {
                    const dt = new DataTransfer();
                    batch.items.forEach(it => dt.items.add(it.file));
                    batch.inputEl.files = dt.files;
                } catch (err) {
                    console.warn('Partial batch removal warning:', err);
                }
            }
            break;
        }

        renderNewUploadedFiles();
        resetToFirstPhoto();
    }

    // Handle new URLs input
    function handleSingleGalleryUrls(val) {
        const liveWrap = document.getElementById('liveNewThumbsContainer');
        if (getAllNewFileItems().length > 0) return;

        liveWrap.innerHTML = '';
        if (!val) {
            reindexThumbnails();
            return;
        }

        const lines = val.split(/\r?\n/).map(l => l.trim()).filter(l => l.startsWith('http://') || l.startsWith('https://') || l.startsWith('/'));
        lines.forEach((url, idx) => {
            const thumbDiv = document.createElement('div');
            thumbDiv.className = 'thumb-card position-relative';
            thumbDiv.style.flex = '0 0 78px';
            thumbDiv.style.height = '52px';
            thumbDiv.style.borderRadius = '8px';
            thumbDiv.style.overflow = 'hidden';
            thumbDiv.style.cursor = 'pointer';
            thumbDiv.style.border = '1px solid #cbd5e1';
            thumbDiv.style.transition = 'all 0.2s ease';
            thumbDiv.setAttribute('data-src', url);
            thumbDiv.onclick = function() { previewThisThumbnail(this, url); };

            thumbDiv.innerHTML = `
                <img src="${url}" style="width: 100%; height: 100%; object-fit: cover; display: block;" onerror="this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=200';">
                
                <div class="position-absolute top-0 end-0 p-1 d-flex align-items-center gap-1 top-actions" style="z-index: 30;">
                    <button type="button" class="btn-make-cover" 
                            style="width: 17px; height: 17px; border-radius: 50%; background: #0f172a; color: #facc15; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: transform 0.15s ease;" 
                            onmouseover="this.style.transform='scale(1.15)';" 
                            onmouseout="this.style.transform='scale(1)';"
                            onclick="event.stopPropagation(); setAsCover(this)" 
                            title="Jadikan Thumbnail Utama">
                        <i class="bi bi-star-fill" style="font-size: 0.52rem;"></i>
                    </button>
                    <button type="button" class="btn-delete-thumb" 
                            style="width: 17px; height: 17px; border-radius: 50%; background: #ef4444; color: #ffffff; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: all 0.15s ease;" 
                            onmouseover="this.style.transform='scale(1.15)'; this.style.background='#dc2626';" 
                            onmouseout="this.style.transform='scale(1)'; this.style.background='#ef4444';"
                            onclick="event.stopPropagation(); thumbDiv.remove(); reindexThumbnails(); resetToFirstPhoto();" 
                            title="Hapus foto ini">
                        <i class="bi bi-x-lg" style="font-size: 0.55rem; -webkit-text-stroke: 0.3px;"></i>
                    </button>
                </div>

                <span class="badge text-white position-absolute bottom-0 start-0 end-0 text-center py-0.5 thumb-badge-lbl" 
                      style="background: rgba(16,185,129,0.92); font-size: 0.52rem; font-family: monospace; z-index: 20; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px; line-height: 1.1;">
                    + URL
                </span>
            `;
            liveWrap.appendChild(thumbDiv);
        });
        reindexThumbnails();
    }

    function updateCountDisplay() {
        const count = document.querySelectorAll('#thumbnailStripContainer .thumb-card').length;
        const countBadge = document.getElementById('stripCountBadge');
        if (countBadge) countBadge.textContent = count + ' Foto';
    }

    // Format Price helper text in real-time
    function formatPricePreview(val) {
        const helper = document.getElementById('priceDisplayHelper');
        if (!helper) return;
        if (!val || isNaN(val)) {
            helper.textContent = 'Rp 0';
            return;
        }
        const num = parseFloat(val);
        const formatted = new Intl.NumberFormat('id-ID').format(num);
        let inWords = '';
        if (num >= 1000000000) {
            inWords = ' (' + (num / 1000000000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Miliar)';
        } else if (num >= 1000000) {
            inWords = ' (' + (num / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Juta)';
        }
        helper.textContent = 'Rp ' + formatted + inWords;
    }

    // Toggle Category Input
    function toggleKatInputEdit() {
        const boxSelect = document.getElementById('boxSelectKatEdit');
        const boxInput = document.getElementById('boxInputKatEdit');
        const select = document.getElementById('selectKatEdit');
        const input = document.getElementById('inputKatBaruEdit');
        const btn = document.getElementById('btnToggleKatEdit');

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
            select.value = '';
            if (btn) {
                btn.innerHTML = '<i class="bi bi-plus-lg" style="font-size: 0.65rem;"></i>';
                btn.title = 'Tambah Kategori Baru';
            }
        }
    }

    function checkSelectKatEdit(sel) {
        if (sel.value === '__NEW__') {
            toggleKatInputEdit();
        }
    }
    function appendKeyFeature(text) {
        const ta = document.getElementById('key_features');
        if (!ta) return;
        const currentVal = ta.value.trim();
        if (currentVal.length === 0) {
            ta.value = text;
        } else {
            const lines = currentVal.split('\n').map(l => l.trim());
            if (!lines.includes(text)) {
                ta.value = currentVal + '\n' + text;
            }
        }
        ta.focus();
    }
</script>
@include('admin.kendaraan.partials.modal_manage_categories')
@endsection