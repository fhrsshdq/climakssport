@extends('admin.layout')

@section('title', 'Tambah Supercar Baru')

@section('content')
<div class="container-fluid px-0 pb-5 supercar-form-wrap">

    <!-- Top Action & Title Header (Clean & Flat, Tanpa Card/Grid Pembungkus) -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pt-1">
        <div>
            <h1 class="font-jakarta mb-0" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.75rem); line-height: 1.1; color: #0f172a;">
                Tambah Supercar Baru {{ !empty($selectedBrand) ? '— ' . $selectedBrand : '' }}
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2 font-jakarta">
            <a href="{{ route('admin.kendaraan.index', !empty($selectedBrand) ? ['brand' => $selectedBrand] : []) }}" class="btn btn-white d-inline-flex align-items-center gap-1.5 fw-semibold shadow-xs" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 40px; padding: 0 16px; font-size: 0.85rem; color: #334155;">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar</span>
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

    @if(!empty($selectedBrand))
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #181920 0%, #0d0e12 100%); border: 1px solid #2d3039 !important;">
            <div class="card-body p-4 text-white d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center text-white shadow-xs" style="width: 44px; height: 44px; background: #0f172a; border: 1px solid rgba(255,255,255,0.15);">
                        <i class="bi bi-shield-lock-fill fs-5"></i>
                    </div>
                    <div>
                        <span class="text-white-50 fw-bold text-uppercase font-monospace" style="font-size: 0.72rem; letter-spacing: 0.08em;">Garasi Terpilih</span>
                        <h6 class="mb-0 fw-bold text-white font-jakarta">Menambahkan Unit ke Brand: {{ $selectedBrand }}</h6>
                        <small class="text-white-50">Unit baru akan otomatis tersimpan dalam portofolio garasi <strong>{{ $selectedBrand }}</strong>.</small>
                    </div>
                </div>
                <a href="{{ route('admin.kendaraan.index', ['brand' => $selectedBrand]) }}" class="btn btn-outline-light btn-sm px-3.5 py-1.5 rounded-2 fw-semibold" style="font-size: 0.85rem;">
                    <i class="bi bi-grid me-1"></i> Buka Garasi {{ $selectedBrand }}
                </a>
            </div>
        </div>
    @endif

    <form id="createSupercarForm" action="{{ route('admin.kendaraan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(!empty($selectedBrand))
            <input type="hidden" name="return_brand" value="{{ $selectedBrand }}">
        @endif
        <!-- Hidden input for designated main thumbnail URL -->
        <input type="hidden" name="image_url_input" id="designatedMainImageUrl" value="">

        <div class="font-jakarta">

            <!-- ======================================================== -->
            <!-- PRESET CEPAT 24 MODEL SUPERCAR (6 BRAND x 4 MODEL)       -->
            <!-- ======================================================== -->
            @if(!empty($supercarPresets))
            @php
                $presetBrands = ['All', 'Mercedes-Benz', 'Porsche', 'Ferrari', 'Lamborghini', 'McLaren', 'BMW'];
                $defaultPresetBrand = (!empty($selectedBrand) && in_array($selectedBrand, $presetBrands)) ? $selectedBrand : 'All';
            @endphp
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: #f1f5f9 !important;">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 36px; height: 36px; background: #0f172a;">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.95rem; letter-spacing: -0.01em;">
                                Preset Cepat Katalog Supercar (24 Model)
                            </h6>
                            <small class="text-muted" style="font-size: 0.76rem;">
                                Klik salah satu model untuk mengisi otomatis seluruh spesifikasi &amp; foto. Anda tetap bisa mengedit teks atau upload foto manual dari komputer.
                            </small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold px-3" onclick="resetPresetForm()" style="font-size: 0.76rem; border-color: #cbd5e1; color: #475569;">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Form
                        </button>
                        <button type="button" class="btn btn-sm btn-white border rounded-3 fw-semibold px-3" data-bs-toggle="collapse" data-bs-target="#presetCatalogCollapse" aria-expanded="true" style="font-size: 0.76rem; border-color: #e2e8f0 !important; color: #0f172a;">
                            <i class="bi bi-chevron-down me-1"></i> Tampilkan / Sembunyikan
                        </button>
                    </div>
                </div>

                <div class="collapse show" id="presetCatalogCollapse">
                    <div class="card-body p-3.5" style="background: #f8fafc;">
                        <!-- Feedback Banner saat Preset Dipilih -->
                        <div id="presetAppliedBanner" class="alert alert-success border-0 rounded-3 py-2 px-3 mb-3 d-none align-items-center justify-content-between gap-2" style="background: #ecfdf5; border: 1px solid #a7f3d0 !important; color: #065f46; font-size: 0.82rem;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success fs-6"></i>
                                <span id="presetAppliedText">Preset berhasil diterapkan.</span>
                            </div>
                            <span class="badge bg-success-subtle text-success-emphasis font-monospace" style="font-size: 0.68rem;">Siap Diedit / Upload Manual</span>
                        </div>

                        <!-- Brand Filter Pills -->
                        <div class="d-flex flex-wrap align-items-center gap-1.5 mb-3" id="presetBrandTabs">
                            @foreach($presetBrands as $pb)
                                @php
                                    $countForBrand = $pb === 'All'
                                        ? count($supercarPresets)
                                        : collect($supercarPresets)->where('brand', $pb)->count();
                                    $isActiveTab = ($pb === $defaultPresetBrand);
                                @endphp
                                <button
                                    type="button"
                                    class="btn btn-sm preset-brand-tab {{ $isActiveTab ? 'active' : '' }}"
                                    data-brand="{{ $pb }}"
                                    onclick="filterPresetBrand('{{ $pb }}', this)"
                                >
                                    <span>{{ $pb === 'All' ? 'Semua Brand' : $pb }}</span>
                                    <span class="preset-tab-count">{{ $countForBrand }}</span>
                                </button>
                            @endforeach
                        </div>

                        <!-- Grid 24 Preset Cards -->
                        <div class="row g-2.5" id="presetCardsGrid" style="max-height: 320px; overflow-y: auto; padding-right: 4px;">
                            @foreach($supercarPresets as $pIdx => $preset)
                                @php
                                    $isVisible = ($defaultPresetBrand === 'All' || $preset['brand'] === $defaultPresetBrand);
                                @endphp
                                <div class="col-12 col-sm-6 col-lg-4 col-xl-3 preset-card-col {{ $isVisible ? '' : 'd-none' }}" data-brand="{{ $preset['brand'] }}">
                                    <button
                                        type="button"
                                        class="preset-car-card w-100 text-start"
                                        id="preset-card-btn-{{ $pIdx }}"
                                        onclick="applySupercarPreset({{ $pIdx }})"
                                    >
                                        <div class="preset-car-thumb">
                                            <img src="{{ asset($preset['image']) }}" alt="{{ $preset['name'] }}" loading="lazy">
                                            <span class="preset-car-year">{{ $preset['year'] }}</span>
                                        </div>
                                        <div class="preset-car-info">
                                            <div class="d-flex align-items-center justify-content-between gap-1 mb-0.5">
                                                <span class="preset-car-brand">{{ $preset['brand'] }}</span>
                                                <span class="preset-car-price">Rp {{ number_format($preset['price'] / 1000000000, 1, ',', '.') }} M</span>
                                            </div>
                                            <div class="preset-car-name text-truncate" title="{{ $preset['name'] }}">{{ $preset['name'] }}</div>
                                            <div class="preset-car-specs text-truncate">
                                                {{ $preset['power'] }} &bull; {{ $preset['top_speed'] }}
                                            </div>
                                        </div>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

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
                        <img id="mainImagePreview" src="" alt="Preview Supercar" class="d-none" style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.25s ease;">
                        
                        <!-- Empty State: Ditampilkan saat belum ada foto terpilih -->
                        <div id="mainImageEmptyState" class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-center p-4" style="background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%); min-height: 280px;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-3 shadow-xs" style="width: 56px; height: 56px; background: rgba(255,255,255,0.06); border: 1px dashed rgba(255,255,255,0.2);">
                                <i class="bi bi-camera text-white-50 fs-4"></i>
                            </div>
                            <span class="fw-bold text-white font-jakarta" style="font-size: 0.95rem; letter-spacing: -0.01em;">Belum Ada Foto Supercar</span>
                            <small class="text-white-50 text-xs mt-1">Silakan upload file foto atau masukkan link URL galeri di bawah</small>
                        </div>

                        <!-- Top Floating Badges (Left) -->
                        <div class="position-absolute top-0 start-0 p-3 align-items-center gap-2 z-2" id="createPreviewBadgeGroup" style="display: none;">
                            <span class="badge text-white font-monospace px-3 py-1.5 rounded-pill shadow-sm" style="background: rgba(15,23,42,0.85); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2); font-size: 0.75rem;">
                                <i class="bi bi-eye-fill me-1.5"></i> PREVIEW SHOWROOM
                            </span>
                            <span id="activePreviewLabel" class="badge text-white font-monospace px-2.5 py-1.5 rounded-pill" style="background: rgba(0,0,0,0.65); backdrop-filter: blur(8px); font-size: 0.72rem;">
                                Foto #1 (Thumbnail Utama)
                            </span>
                        </div>

                        <!-- Top Floating Button (Right) -->
                        <div class="position-absolute top-0 end-0 p-3 z-2" id="createResetBtnGroup" style="display: none;">
                            <button type="button" class="btn btn-sm btn-white px-3 py-1.5 rounded-pill fw-semibold shadow-sm" style="background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.3); font-size: 0.78rem; color: #0f172a;" onclick="resetToFirstPhoto()">
                                <i class="bi bi-star-fill text-warning me-1"></i> Tampilkan Foto Utama (#1)
                            </button>
                        </div>
                    </div>

                    <!-- 2. BILAH KONTROL (NAIK KE ATAS): LABEL DERETAN FOTO & TOMBOL AKSI -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2.5 mb-2.5 pt-1 font-jakarta">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold small text-uppercase text-dark" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                Deretan Semua Foto:
                            </span>
                            <span class="badge font-monospace" style="background: #0f172a; color: #ffffff; font-size: 0.7rem;" id="stripCountBadge">
                                0 Foto
                            </span>
                        </div>

                        <div class="d-flex align-items-center gap-2 ms-auto">
                            <!-- Tombol Upload Foto (Desain Kotak Modern, Non-Capsule) -->
                            <button type="button" class="btn btn-white d-inline-flex align-items-center gap-2 fw-semibold text-dark shadow-xs" 
                                    style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 38px; padding: 0 16px; font-size: 0.82rem; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                                    onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)';" 
                                    onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)';" 
                                    onclick="document.getElementById('gallery_files').click()">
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

                    <!-- Hidden File Input for Multi-Photo Upload -->
                    <input type="file" id="gallery_files" name="gallery_files[]" accept="image/*" multiple style="display: none;" onchange="handleSingleGalleryUpload(this)">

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
                        <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1" id="thumbnailStripContainer" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; min-height: 58px;">
                            <div class="text-muted small py-2 px-3 fst-italic" id="emptyStripHint">
                                <i class="bi bi-images me-1.5 text-muted"></i> Belum ada foto yang dimasukkan. Pilih file foto atau isi daftar URL di atas.
                            </div>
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
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" placeholder="Tuliskan latar belakang keistimewaan unit ini, silsilah balap, homologasi, opsi bespoke, dan cerita eksklusif lainnya...">{{ old('description') }}</textarea>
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
                                <!-- 1. Nama Model Supercar (50%) -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-between mb-2" style="height: 22px;">
                                        <label for="name" class="form-label fw-semibold text-dark small mb-0">
                                            Nama Model Supercar <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <input type="text" class="form-control px-3.5 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Mercedes-AMG ONE / 911 GT3 RS" oninput="document.getElementById('bigPreviewTitle').textContent = this.value || 'Preview Supercar Baru'" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                </div>

                                <!-- 2. Merk / Brand (50%) -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-between mb-2" style="height: 22px;">
                                        <label for="brand" class="form-label fw-semibold text-dark small mb-0">
                                            Merk / Brand Pabrikan <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    <input type="text" class="form-control px-3.5 @error('brand') is-invalid @enderror" id="brand" name="brand" value="{{ old('brand', $selectedBrand ?? '') }}" list="brandPresets" placeholder="Pilih atau ketik merk..." style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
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
                                        <label for="selectKatCreate" class="form-label fw-semibold text-dark small mb-0 text-nowrap">
                                            Kategori Koleksi <span class="text-danger">*</span>
                                        </label>
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <!-- Tombol Hapus / Kelola Kategori (Icon 20px) -->
                                            <button type="button" class="btn btn-white border p-0 d-inline-flex align-items-center justify-content-center text-danger shadow-2xs" onclick="openCategoryManagerModal()" style="width: 20px; height: 20px; border-radius: 5px; border-color: #fecaca !important; background: #fffbfb; line-height: 1; transition: all 0.15s ease;" title="Hapus / Kelola Kategori" onmouseover="this.style.background='#fee2e2'; this.style.borderColor='#fca5a5';" onmouseout="this.style.background='#fffbfb'; this.style.borderColor='#fecaca';">
                                                <i class="bi bi-trash3" style="font-size: 0.65rem;"></i>
                                            </button>
                                            <!-- Tombol Tambah Kategori Baru (Icon 20px) -->
                                            <button type="button" class="btn btn-white border p-0 d-inline-flex align-items-center justify-content-center text-dark shadow-2xs" id="btnToggleKatCreate" onclick="toggleKatInputCreate()" style="width: 20px; height: 20px; border-radius: 5px; border-color: #cbd5e1 !important; background: #ffffff; line-height: 1; transition: all 0.15s ease;" title="Tambah Kategori Baru" onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#94a3b8';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1';">
                                                <i class="bi bi-plus-lg" style="font-size: 0.65rem;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div id="boxSelectKatCreate">
                                        <select class="form-select px-3.5 fw-medium text-dark @error('kategori_kendaraan_id') is-invalid @enderror" id="selectKatCreate" name="kategori_kendaraan_id" onchange="checkSelectKatCreate(this)" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach($kategoriList as $kat)
                                                <option value="{{ $kat->id }}" {{ old('kategori_kendaraan_id') == $kat->id ? 'selected' : '' }}>
                                                    {{ $kat->name }}
                                                </option>
                                            @endforeach
                                            <option value="__NEW__" class="fw-bold text-dark">+ Ketik Kategori Baru...</option>
                                        </select>
                                    </div>
                                    <div id="boxInputKatCreate" class="d-none">
                                        <div class="input-group input-group-seamless">
                                            <input type="text" class="form-control px-3.5" name="kategori_baru" id="inputKatBaruCreate" placeholder="Nama kategori baru..." list="listKatDatalistCreate" style="height: 46px; font-size: 0.92rem;">
                                            <button type="button" class="btn btn-light px-3 border-start" onclick="toggleKatInputCreate()" style="border-color: #e2e8f0 !important;" title="Kembali ke Pilihan Kategori">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </div>
                                        <datalist id="listKatDatalistCreate">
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
                                    <input type="text" class="form-control px-3.5 @error('body_type') is-invalid @enderror" id="body_type" name="body_type" value="{{ old('body_type', 'Coupe') }}" list="bodyStyles" placeholder="Coupe, Spider, Hypercar..." style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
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
                                <input type="text" class="form-control px-3.5 @error('model') is-invalid @enderror" id="model" name="model" value="{{ old('model') }}" placeholder="Contoh: 3.0L M TwinPower Turbo 460 HP RWD Pure Compact / 2.9L V6 Turbo Hybrid 830 HP" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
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
                                    <input type="text" inputmode="numeric" maxlength="4" class="form-control font-monospace fw-bold text-center @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year', date('Y')) }}" placeholder="2024" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.95rem;" required>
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
                                        <input type="number" step="1000" class="form-control fw-bold font-monospace ps-2 @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" placeholder="Contoh: 48500000000" style="height: 46px; font-size: 0.95rem;" required>
                                    </div>
                                </div>

                                <!-- 7. Status Ketersediaan (3 Bawah - 42%: Luas & Tidak Terpotong) -->
                                <div class="col-md-5 col-sm-5 col-12">
                                    <div class="d-flex align-items-center mb-2" style="height: 24px;">
                                        <label for="status" class="form-label fw-semibold text-dark small mb-0">
                                            Status Ketersediaan <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                    @php $curStatus = old('status', 'Available CBU Allocation'); @endphp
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
                                        <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" id="power" name="power" value="{{ old('power') }}" placeholder="Contoh: 1.063 HP" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                    </div>
                                </div>

                                <!-- Torsi Nm -->
                                <div class="col-6 d-flex flex-column">
                                    <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">TORSI</span>
                                            <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-gear-fill me-0.5"></i> Nm</span>
                                        </div>
                                        <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" id="torque" name="torque" value="{{ old('torque') }}" placeholder="Contoh: 1.050+ Nm" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                    </div>
                                </div>

                                <!-- Top Speed -->
                                <div class="col-6 d-flex flex-column">
                                    <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">TOP SPEED</span>
                                            <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-speedometer2 me-0.5"></i> km/h</span>
                                        </div>
                                        <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" id="top_speed" name="top_speed" value="{{ old('top_speed') }}" placeholder="Contoh: 352 km/h" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                    </div>
                                </div>

                                <!-- Akselerasi 0-100 -->
                                <div class="col-6 d-flex flex-column">
                                    <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">0-100 KM/H</span>
                                            <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-stopwatch me-0.5"></i> Sec</span>
                                        </div>
                                        <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" id="acceleration" name="acceleration" value="{{ old('acceleration') }}" placeholder="Contoh: 2.9 Detik" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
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
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="engine" name="engine" value="{{ old('engine') }}" placeholder="Contoh: 1.6L Turbocharged V6 Hybrid" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="fuel_type" class="form-label fw-semibold text-dark small mb-1.5">Bahan Bakar (FUEL TYPE)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-fuel-pump"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="fuel_type" name="fuel_type" value="{{ old('fuel_type') }}" list="fuelPresets" placeholder="PHEV / Bensin / EV" style="height: 44px; font-size: 0.88rem;">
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
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="transmission" name="transmission" value="{{ old('transmission') }}" placeholder="7-Speed Automated Manual" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12">
                                <label for="drive_type" class="form-label fw-semibold text-dark small mb-1.5">Sistem Penggerak (DRIVE)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-compass"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="drive_type" name="drive_type" value="{{ old('drive_type') }}" placeholder="AMG Performance 4MATIC+" style="height: 44px; font-size: 0.88rem;">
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
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="exterior_color" name="exterior_color" value="{{ old('exterior_color') }}" placeholder="High-Tech Silver / Petronas Cyan" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <label for="interior_color" class="form-label fw-semibold text-dark small mb-1.5">Warna & Bahan Interior (INTERIOR)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-gem"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="interior_color" name="interior_color" value="{{ old('interior_color') }}" placeholder="Black Microfiber / Leather with Contrast Stitching" style="height: 44px; font-size: 0.88rem;">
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
                                    <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" id="kilometer" name="kilometer" value="{{ old('kilometer', '0 KM') }}" placeholder="0 KM (Brand New Delivery)" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <label for="warranty" class="form-label fw-semibold text-dark small mb-1.5">Garansi (WARRANTY)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-shield-check"></i></span>
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="warranty" name="warranty" value="{{ old('warranty', '2 Tahun Garansi Resmi Climax Sport') }}" placeholder="2 Tahun Garansi Resmi Climax Sport" style="height: 44px; font-size: 0.88rem;">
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
                                    <input type="text" class="form-control fw-medium text-dark ps-2" id="limited_to" name="limited_to" value="{{ old('limited_to') }}" placeholder="1 of 275 Worldwide" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <label for="specs_origin" class="form-label fw-semibold text-dark small mb-1.5">Spesifikasi Pasar (SPECS)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-globe2"></i></span>
                                    <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" id="specs_origin" name="specs_origin" value="{{ old('specs_origin', 'EUROPE SPECS') }}" placeholder="EUROPE / GCC / JAPAN" style="height: 44px; font-size: 0.88rem;">
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <label for="car_id_code" class="form-label fw-semibold text-dark small mb-1.5">Kode ID Mobil (CAR ID)</label>
                                <div class="input-group input-group-seamless">
                                    <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-upc-scan"></i></span>
                                    <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" id="car_id_code" name="car_id_code" value="{{ old('car_id_code', 'CS-' . rand(1000, 9999)) }}" placeholder="CS-1001" style="height: 44px; font-size: 0.88rem;">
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
                            <span class="badge font-monospace text-xs" style="background: #f1f5f9; color: #475569; font-size: 0.7rem;">1 Baris per Fitur</span>
                        </div>
                        <p class="text-muted small mb-2" style="font-size: 0.8rem;">
                            Tuliskan opsi bespoke, aerodinamika, atau spesifikasi eksklusif (akan ditampilkan sebagai poin keunggulan di showroom):
                        </p>
                        <textarea class="form-control font-jakarta bg-white mb-2" id="key_features" name="key_features" rows="4" placeholder="Sasis & Bodi Monocoque Full Carbon Fiber&#10;Drag Reduction System (DRS) Aktif&#10;Sistem Rem Karbon Keramik 398mm&#10;Interior Kokpit Balap F1 dengan Setir Alcantara Display&#10;Velg Forged Magnesium Baut Tengah" style="border-color: #cbd5e1; border-radius: 10px; font-size: 0.88rem; line-height: 1.6;">{{ old('key_features') }}</textarea>
                        
                        <!-- Quick Add Feature Pills -->
                        <div class="d-flex flex-wrap align-items-center gap-1.5 pt-1">
                            <span class="text-muted small me-1" style="font-size: 0.74rem;">Preset Cepat:</span>
                            <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.72rem; color: #334155;" onclick="appendKeyFeature('Sistem Rem Karbon Keramik')">+ Rem Keramik</button>
                            <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.72rem; color: #334155;" onclick="appendKeyFeature('Hydraulic Front Axle Lift System')">+ Front Axle Lift</button>
                            <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.72rem; color: #334155;" onclick="appendKeyFeature('Aerodinamika Serat Karbon Aktif (DRS)')">+ Carbon Aerokit</button>
                            <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.72rem; color: #334155;" onclick="appendKeyFeature('Sistem Knalpot Titanium Akrapovic / Sport Exhaust')">+ Knalpot Titanium</button>
                            <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.72rem; color: #334155;" onclick="appendKeyFeature('Lampu Depan Laserlight / Matrix LED')">+ Matrix Laserlight</button>
                            <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.72rem; color: #334155;" onclick="appendKeyFeature('Interior Full Alcantara & Contrast Stitching')">+ Alcantara Cabin</button>
                            <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.72rem; color: #334155;" onclick="appendKeyFeature('Sound System Burmester High-End 3D Surround')">+ Burmester 3D Sound</button>
                        </div>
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
                            <i class="bi bi-rocket-takeoff-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark font-jakarta">Siap Mempublikasikan Unit?</h6>
                            <p class="text-muted small mb-0">Pastikan seluruh data harga, foto galeri, serta spesifikasi teknis sudah lengkap dan akurat.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2.5 ms-auto">
                        <a href="{{ route('admin.kendaraan.index', !empty($selectedBrand) ? ['brand' => $selectedBrand] : []) }}" class="btn btn-outline-secondary py-2.5 px-4 rounded-3 fw-semibold" style="border-color: #e2e8f0; color: #475569; background: #ffffff;">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-dark py-2.5 px-4 fw-bold font-jakarta text-uppercase rounded-3 shadow-sm d-flex align-items-center gap-2" style="background: #0f172a; border: none; letter-spacing: 0.04em; font-size: 0.9rem;">
                            <i class="bi bi-check2-circle fs-5"></i> Simpan & Publikasikan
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
    .thumb-card:hover, .thumb-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2) !important;
    }
    .thumb-card.active-preview, .thumb-item.active-thumb {
        border: 2.5px solid #0f172a !important;
        box-shadow: 0 0 0 2px rgba(15,23,42,0.35), 0 4px 10px rgba(0,0,0,0.2) !important;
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

    /* Preset Cepat 24 Model Styles */
    .preset-brand-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #475569;
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 0.76rem;
        font-weight: 600;
        transition: all 0.18s ease;
    }
    .preset-brand-tab:hover {
        border-color: #94a3b8;
        color: #0f172a;
        background: #ffffff;
    }
    .preset-brand-tab.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    .preset-tab-count {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.66rem;
        padding: 1px 6px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.08);
    }
    .preset-brand-tab.active .preset-tab-count {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }
    .preset-car-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
    }
    .preset-car-card:hover {
        border-color: #0f172a;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.09);
    }
    .preset-car-card.is-selected {
        border: 2px solid #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.12);
    }
    .preset-car-thumb {
        position: relative;
        width: 100%;
        height: 92px;
        background: #0f172a;
        overflow: hidden;
    }
    .preset-car-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .preset-car-year {
        position: absolute;
        top: 6px;
        right: 6px;
        background: rgba(15, 23, 42, 0.85);
        color: #ffffff;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.64rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }
    .preset-car-info {
        padding: 9px 11px;
    }
    .preset-car-brand {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.64rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
    }
    .preset-car-price {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.68rem;
        font-weight: 700;
        color: #0f172a;
    }
    .preset-car-name {
        font-size: 0.82rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .preset-car-specs {
        font-size: 0.69rem;
        color: #64748b;
    }
</style>

<script>
    let currentUploadedFiles = [];
    let currentUrls = [];
    let activeCardElement = null;

    function showEmptyPreview() {
        const bigImg = document.getElementById('mainImagePreview');
        const emptyState = document.getElementById('mainImageEmptyState');
        const badgeGroup = document.getElementById('createPreviewBadgeGroup');
        const resetBtn = document.getElementById('createResetBtnGroup');
        const previewLbl = document.getElementById('activePreviewLabel');
        const designated = document.getElementById('designatedMainImageUrl');

        if (bigImg) {
            bigImg.classList.add('d-none');
            bigImg.src = '';
        }
        if (emptyState) {
            emptyState.classList.remove('d-none');
        }
        if (badgeGroup) badgeGroup.style.display = 'none';
        if (resetBtn) resetBtn.style.display = 'none';
        if (previewLbl) previewLbl.textContent = 'Belum Ada Foto';
        if (designated) designated.value = '';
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

    // Preview image on click
    function previewThisThumbnail(el, srcUrl, labelText) {
        document.querySelectorAll('#thumbnailStripContainer .thumb-card').forEach(item => {
            item.classList.remove('active-preview');
        });
        if (el) {
            el.classList.add('active-preview');
            activeCardElement = el;
        }

        const bigImg = document.getElementById('mainImagePreview');
        const emptyState = document.getElementById('mainImageEmptyState');
        const badgeGroup = document.getElementById('createPreviewBadgeGroup');
        const resetBtn = document.getElementById('createResetBtnGroup');
        const previewLbl = document.getElementById('activePreviewLabel');

        if (emptyState) emptyState.classList.add('d-none');
        if (badgeGroup) badgeGroup.style.display = 'flex';
        if (resetBtn) resetBtn.style.display = 'block';

        if (bigImg) {
            bigImg.classList.remove('d-none');
            bigImg.style.opacity = '0.5';
            setTimeout(() => {
                bigImg.src = srcUrl;
                bigImg.style.opacity = '1';
                if (previewLbl) previewLbl.textContent = labelText || 'Preview Foto';
            }, 80);
        }
    }

    // Reset big preview back to the first photo (#1)
    function resetToFirstPhoto() {
        const container = document.getElementById('thumbnailStripContainer');
        const firstCard = container.querySelector('.thumb-card');
        if (firstCard) {
            const src = firstCard.getAttribute('data-src');
            const isCover = firstCard.classList.contains('is-cover-thumb');
            previewThisThumbnail(firstCard, src, isCover ? 'Foto #1 (Thumbnail Utama)' : 'Preview Foto');
        } else {
            showEmptyPreview();
        }
    }

    // Delete active currently viewed photo
    function deleteActivePhoto() {
        if (!activeCardElement) {
            activeCardElement = document.querySelector('#thumbnailStripContainer .thumb-card');
        }

        if (activeCardElement) {
            if (activeCardElement.hasAttribute('data-file-idx')) {
                const idx = parseInt(activeCardElement.getAttribute('data-file-idx'));
                removeFileByIndex(idx);
            } else if (activeCardElement.id && activeCardElement.id.startsWith('thumb-url-')) {
                const idx = parseInt(activeCardElement.id.replace('thumb-url-', ''));
                removeUrlByIndex(idx);
            } else {
                activeCardElement.remove();
                resetToFirstPhoto();
            }
            activeCardElement = null;
        } else {
            alert('Tidak ada foto yang dipilih untuk dihapus.');
        }
    }

    // Live Handle Multi-File Upload
    function handleSingleGalleryUpload(input) {
        if (!input.files || input.files.length === 0) return;
        currentUploadedFiles = Array.from(input.files);
        // Clear preset/manual URLs & hidden main image URL so uploaded file takes priority
        currentUrls = [];
        const urlArea = document.getElementById('gallery_urls');
        if (urlArea) urlArea.value = '';
        const designated = document.getElementById('designatedMainImageUrl');
        if (designated) designated.value = '';
        renderFileThumbnails();
    }

    function renderFileThumbnails() {
        const container = document.getElementById('thumbnailStripContainer');
        container.innerHTML = '';

        if (currentUploadedFiles.length === 0) {
            container.innerHTML = `
                <div class="text-muted small py-2 px-3 fst-italic" id="emptyStripHint">
                    <i class="bi bi-images me-1.5 text-muted"></i> Belum ada foto yang dimasukkan. Pilih file foto atau isi daftar URL di bawah.
                </div>
            `;
            showEmptyPreview();
            updateTotalCount(0);
            return;
        }

        const readPromises = currentUploadedFiles.map(file => {
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onload = (e) => resolve({ file, dataUrl: e.target.result });
                reader.readAsDataURL(file);
            });
        });

        Promise.all(readPromises).then(results => {
            container.innerHTML = '';
            const total = results.length;
            results.forEach((item, idx) => {
                const isCover = (idx === 0);
                const thumbDiv = document.createElement('div');
                thumbDiv.className = `thumb-card position-relative ${isCover ? 'is-cover-thumb' : ''}`;
                thumbDiv.id = `thumb-file-${idx}`;
                thumbDiv.style.flex = '0 0 104px';
                thumbDiv.style.height = '70px';
                thumbDiv.style.borderRadius = '8px';
                thumbDiv.style.overflow = 'hidden';
                thumbDiv.style.cursor = 'grab';
                thumbDiv.style.border = isCover ? '2.5px solid #0f172a' : '1.5px solid #cbd5e1';
                thumbDiv.style.transition = 'all 0.2s ease';
                thumbDiv.setAttribute('draggable', 'true');
                thumbDiv.setAttribute('data-src', item.dataUrl);
                thumbDiv.setAttribute('data-file-idx', idx);
                thumbDiv.onclick = function() {
                    previewThisThumbnail(thumbDiv, item.dataUrl, isCover ? 'Foto #1 (Thumbnail Utama)' : `Foto #${idx + 1}`);
                };

                attachCreateDragHandlers(thumbDiv, idx, 'file');

                let starBtnHtml = '';
                if (!isCover) {
                    starBtnHtml = `
                        <button type="button" class="btn-make-cover" 
                                style="width: 18px; height: 18px; border-radius: 50%; background: #0f172a; color: #facc15; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: transform 0.15s ease;" 
                                onmouseover="this.style.transform='scale(1.15)';" 
                                onmouseout="this.style.transform='scale(1)';"
                                onclick="event.stopPropagation(); setCoverFile(${idx})" 
                                title="Jadikan Thumbnail Utama">
                            <i class="bi bi-star-fill" style="font-size: 0.54rem;"></i>
                        </button>
                    `;
                }

                thumbDiv.innerHTML = `
                    <img src="${item.dataUrl}" draggable="false" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    
                    <div class="position-absolute top-0 end-0 p-1 d-flex align-items-center gap-1 top-actions" style="z-index: 30;">
                        ${starBtnHtml}
                        <button type="button" class="btn-delete-thumb" 
                                style="width: 18px; height: 18px; border-radius: 50%; background: #ef4444; color: #ffffff; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: all 0.15s ease;" 
                                onmouseover="this.style.transform='scale(1.15)'; this.style.background='#dc2626';" 
                                onmouseout="this.style.transform='scale(1)'; this.style.background='#ef4444';"
                                onclick="event.stopPropagation(); removeFileByIndex(${idx})" 
                                title="Hapus foto ini">
                            <i class="bi bi-x-lg" style="font-size: 0.56rem; -webkit-text-stroke: 0.3px;"></i>
                        </button>
                    </div>

                    <div class="position-absolute bottom-0 start-0 end-0 d-flex align-items-center justify-content-between px-1 thumb-bottom-bar"
                         style="background: ${isCover ? 'rgba(15,23,42,0.92)' : 'rgba(0,0,0,0.78)'}; height: 21px; z-index: 25;">
                        <button type="button" class="border-0 bg-transparent text-white p-0 d-flex align-items-center justify-content-center"
                                style="width: 16px; height: 16px; font-size: 0.65rem; cursor: pointer; visibility: ${idx === 0 ? 'hidden' : 'visible'};"
                                ${idx === 0 ? 'disabled' : ''}
                                onclick="event.stopPropagation(); moveFileItem(${idx}, -1)" title="Geser ke Kiri">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <span class="text-white text-center thumb-badge-lbl text-truncate"
                              style="font-size: 0.54rem; font-family: monospace; line-height: 1.1; font-weight: 600;">
                            ${isCover ? '★ Thumbnail' : 'Foto #' + (idx + 1)}
                        </span>
                        <button type="button" class="border-0 bg-transparent text-white p-0 d-flex align-items-center justify-content-center"
                                style="width: 16px; height: 16px; font-size: 0.65rem; cursor: pointer; visibility: ${idx === total - 1 ? 'hidden' : 'visible'};"
                                ${idx === total - 1 ? 'disabled' : ''}
                                onclick="event.stopPropagation(); moveFileItem(${idx}, 1)" title="Geser ke Kanan">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                    <input type="hidden" name="gallery_base64[]" value="${item.dataUrl}">
                `;
                container.appendChild(thumbDiv);

                if (isCover) {
                    previewThisThumbnail(thumbDiv, item.dataUrl, 'Foto #1 (Thumbnail Utama)');
                }
            });

            syncFileInputFiles();
            updateTotalCount(results.length);
        });
    }

    let createDraggedInfo = null;
    function attachCreateDragHandlers(card, idx, mode) {
        card.addEventListener('dragstart', function (e) {
            createDraggedInfo = { idx, mode };
            card.style.opacity = '0.45';
            if (e.dataTransfer) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', String(idx));
            }
        });
        card.addEventListener('dragend', function () {
            card.style.opacity = '1';
            createDraggedInfo = null;
            document.querySelectorAll('#thumbnailStripContainer .thumb-card').forEach(c => c.style.outline = '');
        });
        card.addEventListener('dragover', function (e) {
            e.preventDefault();
            if (createDraggedInfo && createDraggedInfo.mode === mode && createDraggedInfo.idx !== idx) {
                card.style.outline = '2px dashed #0f172a';
            }
        });
        card.addEventListener('dragleave', function () {
            card.style.outline = '';
        });
        card.addEventListener('drop', function (e) {
            e.preventDefault();
            card.style.outline = '';
            if (!createDraggedInfo || createDraggedInfo.mode !== mode || createDraggedInfo.idx === idx) return;
            const fromIdx = createDraggedInfo.idx;
            if (mode === 'file') {
                const moved = currentUploadedFiles.splice(fromIdx, 1)[0];
                currentUploadedFiles.splice(idx, 0, moved);
                renderFileThumbnails();
            } else {
                const moved = currentUrls.splice(fromIdx, 1)[0];
                currentUrls.splice(idx, 0, moved);
                syncTextareaUrls();
                renderUrlThumbnails();
            }
        });
    }

    function moveFileItem(idx, delta) {
        const target = idx + delta;
        if (idx < 0 || target < 0 || target >= currentUploadedFiles.length) return;
        const temp = currentUploadedFiles[idx];
        currentUploadedFiles[idx] = currentUploadedFiles[target];
        currentUploadedFiles[target] = temp;
        renderFileThumbnails();
    }

    function setCoverFile(idx) {
        if (idx > 0 && idx < currentUploadedFiles.length) {
            const chosen = currentUploadedFiles.splice(idx, 1)[0];
            currentUploadedFiles.unshift(chosen); // pindah ke paling depan (urutan 1)
            renderFileThumbnails();
        }
    }

    function removeFileByIndex(idx) {
        if (idx >= 0 && idx < currentUploadedFiles.length) {
            currentUploadedFiles.splice(idx, 1);
            renderFileThumbnails();
            resetToFirstPhoto();
        }
    }

    function syncFileInputFiles() {
        const input = document.getElementById('gallery_files');
        if (!input) return;
        try {
            const dt = new DataTransfer();
            currentUploadedFiles.forEach(f => dt.items.add(f));
            input.files = dt.files;
        } catch(err) {
            console.warn('DataTransfer sync warning:', err);
        }
    }

    // Live Handle Newly Entered Gallery URLs
    function handleSingleGalleryUrls(val) {
        const fileInput = document.getElementById('gallery_files');
        if (fileInput && fileInput.files && fileInput.files.length > 0) return;

        if (!val || !val.trim()) {
            currentUrls = [];
            renderUrlThumbnails();
            return;
        }

        currentUrls = val.split(/\r?\n/).map(l => l.trim()).filter(l => l.startsWith('http://') || l.startsWith('https://') || l.startsWith('/'));
        renderUrlThumbnails();
    }

    function renderUrlThumbnails() {
        const container = document.getElementById('thumbnailStripContainer');
        container.innerHTML = '';

        if (currentUrls.length === 0) {
            container.innerHTML = `
                <div class="text-muted small py-2 px-3 fst-italic" id="emptyStripHint">
                    <i class="bi bi-images me-1.5 text-muted"></i> Belum ada foto yang dimasukkan. Pilih file foto atau isi daftar URL di bawah.
                </div>
            `;
            showEmptyPreview();
            updateTotalCount(0);
            return;
        }

        const totalUrls = currentUrls.length;
        currentUrls.forEach((url, idx) => {
            const isCover = (idx === 0);
            const thumbDiv = document.createElement('div');
            thumbDiv.className = `thumb-card position-relative ${isCover ? 'is-cover-thumb' : ''}`;
            thumbDiv.id = `thumb-url-${idx}`;
            thumbDiv.style.flex = '0 0 104px';
            thumbDiv.style.height = '70px';
            thumbDiv.style.borderRadius = '8px';
            thumbDiv.style.overflow = 'hidden';
            thumbDiv.style.cursor = 'grab';
            thumbDiv.style.border = isCover ? '2.5px solid #0f172a' : '1.5px solid #cbd5e1';
            thumbDiv.style.transition = 'all 0.2s ease';
            thumbDiv.setAttribute('draggable', 'true');
            thumbDiv.setAttribute('data-src', url);
            thumbDiv.onclick = function() {
                previewThisThumbnail(thumbDiv, url, isCover ? 'Foto #1 (Thumbnail Utama)' : `Foto #${idx + 1}`);
            };

            attachCreateDragHandlers(thumbDiv, idx, 'url');

            let starBtnHtml = '';
            if (!isCover) {
                starBtnHtml = `
                    <button type="button" class="btn-make-cover" 
                            style="width: 18px; height: 18px; border-radius: 50%; background: #0f172a; color: #facc15; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: transform 0.15s ease;" 
                            onmouseover="this.style.transform='scale(1.15)';" 
                            onmouseout="this.style.transform='scale(1)';"
                            onclick="event.stopPropagation(); setCoverUrl(${idx})" 
                            title="Jadikan Thumbnail Utama">
                        <i class="bi bi-star-fill" style="font-size: 0.54rem;"></i>
                    </button>
                `;
            }

            thumbDiv.innerHTML = `
                <img src="${url}" draggable="false" style="width: 100%; height: 100%; object-fit: cover; display: block;" onerror="this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=200';">
                
                <div class="position-absolute top-0 end-0 p-1 d-flex align-items-center gap-1 top-actions" style="z-index: 30;">
                    ${starBtnHtml}
                    <button type="button" class="btn-delete-thumb" 
                            style="width: 18px; height: 18px; border-radius: 50%; background: #ef4444; color: #ffffff; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: all 0.15s ease;" 
                            onmouseover="this.style.transform='scale(1.15)'; this.style.background='#dc2626';" 
                            onmouseout="this.style.transform='scale(1)'; this.style.background='#ef4444';"
                            onclick="event.stopPropagation(); removeUrlByIndex(${idx})" 
                            title="Hapus foto ini">
                        <i class="bi bi-x-lg" style="font-size: 0.56rem; -webkit-text-stroke: 0.3px;"></i>
                    </button>
                </div>

                <div class="position-absolute bottom-0 start-0 end-0 d-flex align-items-center justify-content-between px-1 thumb-bottom-bar"
                     style="background: ${isCover ? 'rgba(15,23,42,0.92)' : 'rgba(0,0,0,0.78)'}; height: 21px; z-index: 25;">
                    <button type="button" class="border-0 bg-transparent text-white p-0 d-flex align-items-center justify-content-center"
                            style="width: 16px; height: 16px; font-size: 0.65rem; cursor: pointer; visibility: ${idx === 0 ? 'hidden' : 'visible'};"
                            ${idx === 0 ? 'disabled' : ''}
                            onclick="event.stopPropagation(); moveUrlItem(${idx}, -1)" title="Geser ke Kiri">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <span class="text-white text-center thumb-badge-lbl text-truncate"
                          style="font-size: 0.54rem; font-family: monospace; line-height: 1.1; font-weight: 600;">
                        ${isCover ? '★ Thumbnail' : 'Foto #' + (idx + 1)}
                    </span>
                    <button type="button" class="border-0 bg-transparent text-white p-0 d-flex align-items-center justify-content-center"
                            style="width: 16px; height: 16px; font-size: 0.65rem; cursor: pointer; visibility: ${idx === totalUrls - 1 ? 'hidden' : 'visible'};"
                            ${idx === totalUrls - 1 ? 'disabled' : ''}
                            onclick="event.stopPropagation(); moveUrlItem(${idx}, 1)" title="Geser ke Kanan">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            `;
            container.appendChild(thumbDiv);

            if (isCover) {
                previewThisThumbnail(thumbDiv, url, 'Foto #1 (Thumbnail Utama)');
                document.getElementById('designatedMainImageUrl').value = url;
            }
        });

        syncTextareaUrls();
        updateTotalCount(currentUrls.length);
    }

    function moveUrlItem(idx, delta) {
        const target = idx + delta;
        if (idx < 0 || target < 0 || target >= currentUrls.length) return;
        const temp = currentUrls[idx];
        currentUrls[idx] = currentUrls[target];
        currentUrls[target] = temp;
        syncTextareaUrls();
        renderUrlThumbnails();
    }

    function setCoverUrl(idx) {
        if (idx > 0 && idx < currentUrls.length) {
            const chosen = currentUrls.splice(idx, 1)[0];
            currentUrls.unshift(chosen);
            syncTextareaUrls();
            renderUrlThumbnails();
        }
    }

    function removeUrlByIndex(idx) {
        if (idx >= 0 && idx < currentUrls.length) {
            currentUrls.splice(idx, 1);
            syncTextareaUrls();
            renderUrlThumbnails();
            resetToFirstPhoto();
        }
    }

    function syncTextareaUrls() {
        const area = document.getElementById('gallery_urls');
        if (area) {
            area.value = currentUrls.join('\n');
        }
        const hidden = document.getElementById('designatedMainImageUrl');
        if (hidden) {
            hidden.value = currentUrls.length > 0 ? currentUrls[0] : '';
        }
    }

    function updateTotalCount(count) {
        const countBadge = document.getElementById('stripCountBadge');
        if (countBadge) {
            countBadge.textContent = count + ' Foto';
        }
    }

    // Dynamic Title preview sync
    const nameInput = document.getElementById('name');
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            const bigTitle = document.getElementById('bigPreviewTitle');
            if (bigTitle) {
                bigTitle.textContent = this.value.trim() ? this.value.trim() : 'Unit Supercar Baru';
            }
        });
    }

    // Format Price helper text in real-time
    function formatPricePreview(val) {
        const helper = document.getElementById('priceDisplayHelper');
        if (!helper) return;
        if (!val || isNaN(val)) {
            helper.textContent = 'Rp 0 (Masukkan nominal murni tanpa titik)';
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
    function toggleKatInputCreate() {
        const boxSelect = document.getElementById('boxSelectKatCreate');
        const boxInput = document.getElementById('boxInputKatCreate');
        const select = document.getElementById('selectKatCreate');
        const input = document.getElementById('inputKatBaruCreate');
        const btn = document.getElementById('btnToggleKatCreate');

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

    function checkSelectKatCreate(sel) {
        if (sel.value === '__NEW__') {
            toggleKatInputCreate();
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

    // =========================================================================
    // PRESET CEPAT 24 MODEL SUPERCAR (AUTO-FILL SEMUA SPESIFIKASI & GALERI)
    // =========================================================================
    const SUPERCAR_PRESETS = @json($supercarPresets ?? []);
    const PRESET_CATEGORIES = @json($presetCategories ?? []);

    function filterPresetBrand(brand, btn) {
        document.querySelectorAll('#presetBrandTabs .preset-brand-tab').forEach(el => el.classList.remove('active'));
        if (btn) btn.classList.add('active');

        document.querySelectorAll('#presetCardsGrid .preset-card-col').forEach(col => {
            const colBrand = col.getAttribute('data-brand');
            if (brand === 'All' || colBrand === brand) {
                col.classList.remove('d-none');
            } else {
                col.classList.add('d-none');
            }
        });
    }

    function setFieldValue(id, value) {
        const el = document.getElementById(id);
        if (!el || value === undefined || value === null) return;
        el.value = value;
    }

    function selectMatchingCategory(categoryKey) {
        const select = document.getElementById('selectKatCreate');
        const boxInput = document.getElementById('boxInputKatCreate');
        if (!select) return;

        // Jika mode input kategori baru sedang aktif, kembalikan ke dropdown dulu
        if (boxInput && !boxInput.classList.contains('d-none')) {
            toggleKatInputCreate();
        }

        const targetName = (PRESET_CATEGORIES[categoryKey]?.name || '').toLowerCase();
        const keywordMap = {
            hypercar: ['hypercar', 'limited'],
            track: ['track', 'performance'],
            luxury: ['luxury', 'grand tourer', 'executive'],
            suv: ['suv', 'offroad'],
            ev: ['electric', 'hybrid', 'ev'],
        };
        const keywords = keywordMap[categoryKey] || [];

        let matchedValue = '';
        for (let i = 0; i < select.options.length; i++) {
            const opt = select.options[i];
            if (!opt.value || opt.value === '__NEW__') continue;
            const txt = opt.text.trim().toLowerCase();
            if (targetName && txt === targetName) {
                matchedValue = opt.value;
                break;
            }
            if (!matchedValue && keywords.some(kw => txt.includes(kw))) {
                matchedValue = opt.value;
            }
        }

        if (!matchedValue && select.options.length > 1) {
            matchedValue = select.options[1].value;
        }
        if (matchedValue) {
            select.value = matchedValue;
        }
    }

    function applySupercarPreset(index) {
        const preset = SUPERCAR_PRESETS[index];
        if (!preset) return;

        // Highlight preset card terpilih
        document.querySelectorAll('.preset-car-card').forEach(c => c.classList.remove('is-selected'));
        const activeBtn = document.getElementById(`preset-card-btn-${index}`);
        if (activeBtn) activeBtn.classList.add('is-selected');

        // 1. Isi Identitas Pokok & Harga
        setFieldValue('name', preset.name);
        setFieldValue('brand', preset.brand);
        selectMatchingCategory(preset.category_key);
        setFieldValue('body_type', preset.body_type || 'Coupe');
        setFieldValue('model', preset.model);
        setFieldValue('year', preset.year);
        setFieldValue('price', preset.price);
        setFieldValue('status', preset.status || 'Available CBU Allocation');

        // 2. Isi Performa Utama
        setFieldValue('power', preset.power);
        setFieldValue('torque', preset.torque);
        setFieldValue('top_speed', preset.top_speed);
        setFieldValue('acceleration', preset.acceleration);

        // 3. Isi Detail Spesifikasi Teknis
        setFieldValue('engine', preset.engine);
        setFieldValue('fuel_type', preset.fuel_type);
        setFieldValue('transmission', preset.transmission);
        setFieldValue('drive_type', preset.drive_type);
        setFieldValue('exterior_color', preset.exterior_color);
        setFieldValue('interior_color', preset.interior_color);
        setFieldValue('kilometer', preset.kilometer || '0 KM');
        setFieldValue('warranty', preset.warranty || '3 Tahun Garansi Resmi Climax Sport');
        setFieldValue('limited_to', preset.limited_to || '');
        setFieldValue('specs_origin', preset.specs_origin || 'EUROPE SPECS');
        setFieldValue('car_id_code', preset.car_id_code || ('CS-' + Math.floor(1000 + Math.random() * 9000)));

        // 4. Isi Narasi & Fitur Unggulan
        setFieldValue('description', preset.description);
        if (Array.isArray(preset.key_features)) {
            setFieldValue('key_features', preset.key_features.join('\n'));
        }

        // 5. Reset file manual sebelumnya agar foto preset langsung tampil di preview & strip
        currentUploadedFiles = [];
        const fileInput = document.getElementById('gallery_files');
        if (fileInput) {
            fileInput.value = '';
        }

        const galleryList = Array.isArray(preset.gallery) && preset.gallery.length > 0
            ? preset.gallery
            : (preset.image ? ['/' + preset.image.replace(/^\/+/, '')] : []);

        currentUrls = [...galleryList];
        syncTextareaUrls();
        renderUrlThumbnails();

        // 6. Tampilkan banner feedback
        const banner = document.getElementById('presetAppliedBanner');
        const bannerText = document.getElementById('presetAppliedText');
        if (banner && bannerText) {
            bannerText.innerHTML = `Preset <strong>${preset.name}</strong> (${preset.brand}) berhasil diterapkan! Anda tetap dapat mengedit spesifikasi atau klik <strong>Upload Foto</strong> untuk mengganti foto dari komputer.`;
            banner.classList.remove('d-none');
            banner.classList.add('d-flex');
        }

        // Scroll halus ke preview foto
        const previewEl = document.getElementById('mainImagePreview')?.parentElement;
        if (previewEl) {
            previewEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function resetPresetForm() {
        const form = document.getElementById('createSupercarForm');
        if (form) form.reset();
        document.querySelectorAll('.preset-car-card').forEach(c => c.classList.remove('is-selected'));
        const banner = document.getElementById('presetAppliedBanner');
        if (banner) {
            banner.classList.add('d-none');
            banner.classList.remove('d-flex');
        }
        currentUploadedFiles = [];
        currentUrls = [];
        const fileInput = document.getElementById('gallery_files');
        if (fileInput) fileInput.value = '';
        syncTextareaUrls();
        renderUrlThumbnails();
    }
</script>
@include('admin.kendaraan.partials.modal_manage_categories')
@endsection