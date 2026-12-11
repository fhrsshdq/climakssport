@extends('customer.layout')

@section('content')
<style>
    /* Brand Hero — Full Viewport Cinematic (like Home page) */
    .brand-hero-section {
        position: relative;
        width: 100%;
        height: 100vh; height: 100dvh;
        min-height: 580px;
        overflow: hidden;
        background: #08080a;
    }

    .brand-hero-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: 1;
        transition: transform 12s ease;
    }

    .brand-hero-section:hover .brand-hero-bg {
        transform: scale(1.04);
    }

    .brand-hero-video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
    }

    .brand-hero-gradient {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            180deg,
            rgba(0,0,0,0.55) 0%,
            rgba(0,0,0,0.10) 35%,
            rgba(0,0,0,0.10) 55%,
            rgba(0,0,0,0.72) 80%,
            rgba(8,8,10,0.97) 100%
        );
        z-index: 2;
    }

    .brand-hero-content {
        position: absolute;
        inset: 0;
        z-index: 3;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding-bottom: 56px;
    }

    .brand-hero-headline {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(3rem, 7vw, 6.5rem);
        font-weight: 900;
        letter-spacing: -0.03em;
        line-height: 0.95;
        text-transform: uppercase;
        color: #ffffff;
        text-shadow: 0 6px 40px rgba(0,0,0,0.8);
        margin-bottom: 0;
    }

    .brand-hero-sub {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: rgba(255,255,255,0.6);
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-top: 10px;
    }

    .brand-hero-breadcrumb {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        z-index: 4;
        padding-top: 90px;
    }


    /* Brand Switcher Bar */
    .brand-switcher-wrapper {
        background: #0f0f13;
        border-bottom: 1px solid var(--porsche-border);
        position: sticky;
        top: 60px;
        z-index: 20;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }

    .brand-switcher-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 24px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #8e8e93;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.25s ease;
    }

    .brand-switcher-pill:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.25);
        transform: translateY(-1px);
    }

    .brand-switcher-pill.active {
        color: #ffffff;
        background: #ffffff;
        color: #000000;
        border-color: #ffffff;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.25);
    }

    .brand-switcher-pill.active-brand {
        background: #ffffff;
        color: #000000;
        border-color: #ffffff;
    }

    /* Supercar Cards */
    .supercar-card {
        background: #111114;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 6px;
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .supercar-card:hover {
        transform: translateY(-6px);
        border-color: rgba(255, 255, 255, 0.28);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.6);
    }

    .card-img-wrapper {
        position: relative;
        height: 250px;
        overflow: hidden;
        background-color: #050505;
    }

    .card-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .supercar-card:hover .card-img-wrapper img {
        transform: scale(1.06);
    }

    .tag-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(0, 0, 0, 0.85);
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 1.5px;
        padding: 5px 12px;
        border-radius: 3px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        text-transform: uppercase;
    }

    .category-badge-tag {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        color: #ffffff;
        font-family: 'Inter', sans-serif;
        font-size: 0.68rem;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 3px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        text-transform: uppercase;
    }

    .price-tag {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: #ffffff;
        color: #0a0a0a;
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 0.86rem;
        padding: 6px 14px;
        border-radius: 3px;
        letter-spacing: 0.3px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.5);
    }

    .card-body-content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .model-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.4rem;
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: -0.01em;
    }

    .model-subtitle {
        font-size: 0.82rem;
        color: var(--porsche-muted);
        margin-bottom: 18px;
        font-family: 'Inter', sans-serif;
    }

    .specs-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 4px;
        padding: 10px 6px;
        margin-bottom: 18px;
        text-align: center;
    }

    .spec-box .spec-val {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 0.88rem;
        color: #ffffff;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .spec-box .spec-lbl {
        font-size: 0.65rem;
        color: #71717a;
        text-transform: uppercase;
        font-family: 'Inter', sans-serif;
        letter-spacing: 0.5px;
    }

    .model-desc-excerpt {
        font-size: 0.84rem;
        color: #a1a1aa;
        line-height: 1.5;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Category Filter Pills */
    .brand-cat-pill {
        background: rgba(255, 255, 255, 0.05);
        color: #a1a1aa;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 600;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .brand-cat-pill:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
    }

    .brand-cat-pill.active {
        background: {{ $brandConfig['accent_color'] ?? '#ffffff' }};
        color: {{ ($brandConfig['accent_color'] ?? '#ffffff') === '#eab308' || ($brandConfig['accent_color'] ?? '#ffffff') === '#e5e5ea' ? '#000000' : '#ffffff' }};
        border-color: transparent;
        font-weight: 700;
    }

    /* Modal Spec Badge */
    .modal-spec-badge {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 4px;
        padding: 10px;
        text-align: center;
    }

    .modal-spec-badge .spec-title {
        font-size: 0.65rem;
        color: var(--porsche-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .modal-spec-badge .spec-value {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 0.95rem;
        color: #ffffff;
    }
</style>

<!-- Brand Hero — Fullscreen Cinematic Photo -->
<section class="brand-hero-section">

    {{-- Background photo --}}
    <img src="{{ $brandConfig['hero_img'] ?? 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1600&auto=format&fit=crop' }}"
         alt="{{ $brandConfig['name'] }}"
         class="brand-hero-bg"
         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1600&auto=format&fit=crop';">

    {{-- Gradient vignette --}}
    <div class="brand-hero-gradient"></div>

    {{-- Breadcrumb top-left --}}
    <div class="brand-hero-breadcrumb">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small text-uppercase font-monospace" style="--bs-breadcrumb-divider-color: rgba(255,255,255,0.4);">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none"><i class="fa-solid fa-house me-1"></i>HOME</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('home') }}#models-section" class="text-white-50 text-decoration-none">BRANDS</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ strtoupper($brandConfig['name']) }}</li>
                    </ol>
                </nav>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 font-monospace" style="font-size:0.72rem;">
                    <i class="fa-solid fa-arrow-left me-1"></i> HOME
                </a>
            </div>
        </div>
    </div>

    {{-- Bottom headline --}}
    <div class="brand-hero-content">
        <div class="container">
            <p class="brand-hero-sub">{{ $brandConfig['subtitle'] ?? 'Official Collection' }} &bull; {{ count($kendaraans) }} Models</p>
            <h1 class="brand-hero-headline">{{ $brandConfig['name'] }}</h1>
        </div>
    </div>

</section>


<!-- Brand Switcher Pill Bar (Sticky) -->
<div class="brand-switcher-wrapper py-3">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2 overflow-x-auto py-1 w-100" style="scrollbar-width: none;">
                <span class="text-white-50 font-monospace fs-7 text-uppercase tracking-wider me-2 d-none d-md-inline" style="white-space: nowrap;">
                    Pilih Merek Lain:
                </span>
                
                <a href="{{ route('home') }}#models-section" class="brand-switcher-pill">
                    <i class="fa-solid fa-shapes"></i> Semua Brand
                </a>

                @foreach($allBrands as $bSlug => $bData)
                    <a href="{{ route('brand.show', $bSlug) }}" class="brand-switcher-pill {{ $brandConfig['key'] === $bSlug ? 'active active-brand' : '' }}">
                        {{ $bData['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Main Cars Section (Hanya Merek Tersebut - White Background) -->
<section class="py-5" style="background-color: #ffffff; min-height: 60vh;">
    <div class="container py-3">
        
        <!-- Filter & Search Bar for This Brand -->
        <div class="p-3 rounded-3 border mb-4" style="background: #f8fafc; border-color: #e2e8f0 !important;">
            <div class="row g-3 align-items-center justify-content-between">
                
                <!-- Category Filter Pills -->
                <div class="col-md-7">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="small font-monospace text-uppercase me-1" style="color: #64748b;">Kategori:</span>
                        <button type="button" class="brand-cat-pill active" data-cat="all" onclick="filterBrandCategory('all', this)" style="background: #0f172a; color: #ffffff;">
                            Semua Kategori ({{ count($kendaraans) }})
                        </button>
                        
                        @foreach($brandCategories as $cat)
                            <button type="button" class="brand-cat-pill" data-cat="{{ Str::slug($cat->name) }}" onclick="filterBrandCategory('{{ Str::slug($cat->name) }}', this)" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Instant Search Input -->
                <div class="col-md-5 col-lg-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-muted" style="border-color: #cbd5e1;">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" id="brandCarSearchInput" class="form-control bg-white text-dark" style="border-color: #cbd5e1;" placeholder="Cari model {{ $brandConfig['name'] }}..." onkeyup="searchBrandCars()">
                    </div>
                </div>

            </div>
        </div>

        <!-- Result Counter -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="fw-bold mb-0 font-monospace text-uppercase fs-5" style="color: #0f172a;">
                KOLEKSI {{ strtoupper($brandConfig['name']) }} (CLIMAX SPORT)
            </h4>
            <span class="badge font-monospace px-3 py-2 fs-7" id="brand-cars-count" style="background: #0f172a; color: #ffffff;">
                Menampilkan {{ count($kendaraans) }} Model {{ $brandConfig['name'] }}
            </span>
        </div>

        <!-- Supercar Cards Grid (ONLY Cars of This Brand) -->
        <div class="row g-4" id="brand-cars-grid">
            @forelse($kendaraans as $car)
                @php
                    $catSlug = Str::slug($car->kategori->name ?? 'supercar');
                    $imgUrl = $car->image_url;

                    // Spec values
                    $powerVal = $car->power ?? '500+ HP';
                    $accelVal = $car->acceleration ?? '3.2s';
                    $topSpeedVal = $car->top_speed ?? '300+ km/h';

                    preg_match('/(\d+[\.\,]?\d*)\s*HP/i', $powerVal, $pMatches);
                    $shortPower = !empty($pMatches[0]) ? $pMatches[0] : $powerVal;

                    preg_match('/(\d+[\.\,]?\d*)\s*(Detik|s)/i', $accelVal, $aMatches);
                    $shortAccel = !empty($aMatches[1]) ? $aMatches[1] . 's' : $accelVal;
                @endphp

                <div class="col-lg-4 col-md-6 brand-car-card" 
                     data-cat="{{ $catSlug }}"
                     data-name="{{ strtolower($car->name) }}"
                     data-model="{{ strtolower($car->model) }}"
                     data-engine="{{ strtolower($car->engine ?? '') }}">
                    
                    <div class="supercar-card">
                        <div class="card-img-wrapper">
                            <img src="{{ $imgUrl }}" alt="{{ $car->name }}" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop';">
                            <span class="tag-badge">{{ $car->brand }}</span>
                            <span class="category-badge-tag">{{ $car->kategori->name ?? 'SUPERCAR' }}</span>
                            <span class="price-tag">Rp {{ number_format($car->price, 0, ',', '.') }} OTR</span>
                        </div>

                        <div class="card-body-content">
                            <h3 class="model-title">{{ $car->name }}</h3>
                            <div class="model-subtitle">{{ $car->model }} — {{ $car->year }}</div>

                            <!-- 4-Pillar Spec Grid -->
                            <div class="specs-grid">
                                <div class="spec-box">
                                    <span class="spec-val">{{ $shortPower }}</span>
                                    <span class="spec-lbl">Power</span>
                                </div>
                                <div class="spec-box border-start border-secondary border-opacity-50">
                                    <span class="spec-val">{{ $shortAccel }}</span>
                                    <span class="spec-lbl">0-100</span>
                                </div>
                                <div class="spec-box border-start border-secondary border-opacity-50">
                                    <span class="spec-val">{{ $topSpeedVal }}</span>
                                    <span class="spec-lbl">Top Speed</span>
                                </div>
                                <div class="spec-box border-start border-secondary border-opacity-50">
                                    <span class="spec-val">{{ $car->status ?? 'Ready' }}</span>
                                    <span class="spec-lbl">Status</span>
                                </div>
                            </div>

                            <p class="model-desc-excerpt">
                                {{ $car->description ?? 'Deskripsi kendaraan belum diinput.' }}
                            </p>

                            <!-- Action Buttons -->
                            <div class="mt-auto d-flex flex-column gap-2">
                                <button type="button" class="btn btn-outline-light w-100 py-2 fs-7 fw-semibold font-monospace text-uppercase" onclick='openCarDetailModal(@json($car))'>
                                    <i class="fa-solid fa-circle-info me-2"></i>BACA DETAIL &amp; SPESIFIKASI
                                </button>
                                
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-light w-100 py-2 fs-7 fw-bold font-monospace text-uppercase" onclick="openTestDriveForCar('{{ $car->name }}')">
                                        <i class="fa-solid fa-calendar-check me-2"></i>TEST DRIVE
                                    </button>
                                    <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Climax Sport, saya tertarik dengan unit ' . $car->brand . ' ' . $car->name . '. Boleh minta simulasi harga dan jadwal viewing unit?') }}" target="_blank" class="btn btn-outline-success px-3 py-2 d-flex align-items-center justify-content-center" title="Chat WhatsApp VIP">
                                        <i class="fa-brands fa-whatsapp fs-5"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 py-5 text-center">
                    <div class="p-5 rounded-3 border border-secondary bg-dark text-muted" style="max-width: 600px; margin: 0 auto;">
                        <i class="fa-solid fa-car-tunnel fs-1 text-white-50 mb-3 d-block"></i>
                        <h4 class="text-white font-monospace text-uppercase">Belum Ada Unit {{ $brandConfig['name'] }} yang Tersedia</h4>
                        <p class="small mb-4">Unit untuk brand ini sedang dalam proses alokasi pengiriman CBU resmi Eropa. Hubungi Sales Specialist kami untuk pre-order atau alokasi indent khusus.</p>
                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text=Halo%20Climax%20Sport,%20saya%20ingin%20menanyakan%20kuota%20alokasi%20indent%20{{ urlencode($brandConfig['name']) }}" target="_blank" class="btn btn-light font-monospace text-uppercase fw-bold">
                            <i class="fa-brands fa-whatsapp text-success me-2"></i>Tanya Kuota Indent CBU
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>

<!-- MODAL DETAIL LENGKAP & SPESIFIKASI MOBIL -->
<div class="modal fade" id="carDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content bg-dark text-white border-secondary shadow-2xl">
            <div class="modal-header border-secondary py-3 px-4" style="background: #111114;">
                <div>
                    <span id="detailCarBrand" class="text-white-50 font-monospace fs-7 text-uppercase tracking-wider">MERCEDES-BENZ</span>
                    <h3 id="detailCarTitle" class="modal-title font-monospace text-uppercase text-white fw-bold mb-0">MODEL TITLE</h3>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span id="detailCarStatusBadge" class="badge bg-success text-white font-monospace px-3 py-2 text-uppercase">READY SHOWROOM</span>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-4" style="background: #0d0d10;">
                <div class="row g-4">
                    <!-- Left Column: Photo & Price -->
                    <div class="col-lg-5">
                        <div class="position-relative rounded overflow-hidden mb-3 border border-secondary" style="height: 320px; background: #000;">
                            <img id="detailCarImage" src="" alt="Car Image" class="w-100 h-100 object-fit-cover">
                            <span id="detailCarPrice" class="price-tag position-absolute bottom-0 end-0 m-3 fs-6">Rp 0 OTR</span>
                        </div>

                        <!-- 4 Spec Pillars -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="modal-spec-badge">
                                    <div class="spec-title">Tenaga Mesin</div>
                                    <div class="spec-value" id="detailModalPower">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="modal-spec-badge">
                                    <div class="spec-title">Akselerasi 0-100</div>
                                    <div class="spec-value" id="detailModalAccel">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="modal-spec-badge">
                                    <div class="spec-title">Kecepatan Puncak</div>
                                    <div class="spec-value" id="detailModalTopSpeed">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="modal-spec-badge">
                                    <div class="spec-title">Tahun Pembuatan</div>
                                    <div class="spec-value" id="detailModalYear">2024</div>
                                </div>
                            </div>
                        </div>

                        <!-- VIP Privileges -->
                        <div class="p-3 rounded" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                            <h6 class="text-white text-uppercase font-monospace fs-7 mb-2"><i class="fa-solid fa-certificate text-white me-2"></i>Fasilitas Resmi Climax Sport:</h6>
                            <ul class="list-unstyled text-muted small mb-0 d-flex flex-column gap-1">
                                <li><i class="fa-solid fa-check text-success me-2"></i>Garansi Resmi Pabrikan &amp; Spareparts Original</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Fasilitas Towing VIP 24 Jam Emergency se-Jabodetabek</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Dokumen CBU Resmi (Form A, BPKB, STNK OTR Lengkap)</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Opsi Kustomisasi Interior &amp; Bespoke Paint Protection</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Right Column: Specs & Features -->
                    <div class="col-lg-7 d-flex flex-column">
                        <ul class="nav nav-pills mb-3 border-bottom border-secondary pb-2" id="carModalTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active py-2 px-3 fs-7" id="tab-specs-btn" data-bs-toggle="pill" data-bs-target="#tab-specs" type="button" role="tab"><i class="fa-solid fa-sliders me-2"></i>Spesifikasi Lengkap</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link py-2 px-3 fs-7" id="tab-desc-btn" data-bs-toggle="pill" data-bs-target="#tab-desc" type="button" role="tab"><i class="fa-solid fa-file-lines me-2"></i>Deskripsi &amp; Narasi Mobil</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link py-2 px-3 fs-7" id="tab-features-btn" data-bs-toggle="pill" data-bs-target="#tab-features" type="button" role="tab"><i class="fa-solid fa-wand-magic-sparkles me-2"></i>Fitur Unggulan</button>
                            </li>
                        </ul>

                        <div class="tab-content flex-grow-1" id="carModalTabsContent">
                            <div class="tab-pane fade show active" id="tab-specs" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-dark table-striped table-bordered border-secondary small mb-0 align-middle">
                                        <tbody>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace" style="width: 38%;">Mesin / Engine</th>
                                                <td id="detailSpecEngine" class="fw-bold text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Tenaga Maksimal (Power)</th>
                                                <td id="detailSpecPower" class="text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Torsi Puncak (Torque)</th>
                                                <td id="detailSpecTorque" class="text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Akselerasi 0-100 km/h</th>
                                                <td id="detailSpecAccel" class="text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Kecepatan Puncak (Top Speed)</th>
                                                <td id="detailSpecTopSpeed" class="text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Transmisi / Gearbox</th>
                                                <td id="detailSpecTransmission" class="text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Sistem Penggerak (Drive Type)</th>
                                                <td id="detailSpecDrive" class="text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Bahan Bakar / Tipe Daya</th>
                                                <td id="detailSpecFuel" class="text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Kategori Supercar</th>
                                                <td id="detailSpecCategory" class="text-white">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted text-uppercase font-monospace">Estimasi DP (20%)</th>
                                                <td id="detailSpecDp" class="text-warning fw-bold">-</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab-desc" role="tabpanel">
                                <div class="p-3 rounded bg-black border border-secondary mb-3">
                                    <p id="detailCarDesc" class="text-light small mb-0" style="line-height: 1.8; font-size: 0.9rem;">
                                        Deskripsi kendaraan akan tampil di sini.
                                    </p>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab-features" role="tabpanel">
                                <div class="p-3 rounded bg-black border border-secondary" id="detailFeaturesContainer">
                                    <ul id="detailFeaturesList" class="list-unstyled text-light small mb-0 d-flex flex-column gap-2"></ul>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons in Modal -->
                        <div class="mt-4 pt-3 border-top border-secondary d-flex flex-column flex-sm-row gap-2">
                            <a id="detailWaBtn" href="#" target="_blank" class="btn btn-light flex-grow-1 text-center py-2 fs-7 fw-bold font-monospace text-uppercase">
                                <i class="fa-brands fa-whatsapp me-2 fs-6 text-success"></i>TANYA SALES VIA WHATSAPP
                            </a>
                            <button type="button" class="btn btn-outline-light flex-grow-1 text-center py-2 fs-7 font-monospace text-uppercase" onclick="openTestDriveFromDetail()">
                                <i class="fa-solid fa-flag-checkered me-2 text-danger"></i>RESERVASI TEST DRIVE
                            </button>
                            <button type="button" class="btn btn-outline-light flex-grow-1 text-center py-2 fs-7 font-monospace text-uppercase" onclick="openBookingFromDetail()">
                                <i class="fa-solid fa-wrench me-2 text-danger"></i>BOOKING SERVICE
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentBrandActiveCat = 'all';
    let currentDetailCarName = '';

    function filterBrandCategory(catSlug, btn) {
        currentBrandActiveCat = catSlug;
        document.querySelectorAll('.brand-cat-pill').forEach(p => p.classList.remove('active'));
        if (btn) btn.classList.add('active');
        applyBrandFilters();
    }

    function searchBrandCars() {
        applyBrandFilters();
    }

    function applyBrandFilters() {
        const query = (document.getElementById('brandCarSearchInput')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.brand-car-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const cat = card.getAttribute('data-cat') || '';
            const name = card.getAttribute('data-name') || '';
            const model = card.getAttribute('data-model') || '';
            const engine = card.getAttribute('data-engine') || '';

            const matchCat = (currentBrandActiveCat === 'all' || cat === currentBrandActiveCat);
            const matchQuery = (query === '' || name.includes(query) || model.includes(query) || engine.includes(query));

            if (matchCat && matchQuery) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const countBadge = document.getElementById('brand-cars-count');
        if (countBadge) {
            countBadge.innerText = `Menampilkan ${visibleCount} Model {{ $brandConfig['name'] }}`;
        }
    }

    function openCarDetailModal(car) {
        currentDetailCarName = car.name;
        
        // Header
        document.getElementById('detailCarBrand').innerText = car.brand || 'SUPERCAR';
        document.getElementById('detailCarTitle').innerText = (car.brand + ' ' + car.name) || 'MODEL TITLE';
        document.getElementById('detailCarStatusBadge').innerText = car.status || 'READY SHOWROOM';
        
        // Left Column
        const formattedPrice = 'Rp ' + Number(car.price || 0).toLocaleString('id-ID') + ' OTR';
        document.getElementById('detailCarPrice').innerText = formattedPrice;
        
        const imgEl = document.getElementById('detailCarImage');
        let imgUrl = car.image_url || car.image;
        if (imgUrl && !imgUrl.startsWith('http') && !imgUrl.startsWith('/')) {
            imgUrl = '{{ asset("") }}' + imgUrl;
        }
        imgEl.src = imgUrl || 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop';

        // 4 Spec Badges
        document.getElementById('detailModalPower').innerText = car.power || '-';
        document.getElementById('detailModalAccel').innerText = car.acceleration || '-';
        document.getElementById('detailModalTopSpeed').innerText = car.top_speed || '-';
        document.getElementById('detailModalYear').innerText = car.year || '2024';

        // Full Specifications Table
        document.getElementById('detailSpecEngine').innerText = car.engine || car.model || '-';
        document.getElementById('detailSpecPower').innerText = car.power || '-';
        document.getElementById('detailSpecTorque').innerText = car.torque || '-';
        document.getElementById('detailSpecAccel').innerText = car.acceleration || '-';
        document.getElementById('detailSpecTopSpeed').innerText = car.top_speed || '-';
        document.getElementById('detailSpecTransmission').innerText = car.transmission || '-';
        document.getElementById('detailSpecDrive').innerText = car.drive_type || '-';
        document.getElementById('detailSpecFuel').innerText = car.fuel_type || '-';
        document.getElementById('detailSpecCategory').innerText = (car.kategori ? car.kategori.name : 'Supercar');

        // DP 20% calculation
        const dpVal = Number(car.price || 0) * 0.2;
        document.getElementById('detailSpecDp').innerText = 'Rp ' + dpVal.toLocaleString('id-ID') + ' (DP 20%)';

        // Description
        document.getElementById('detailCarDesc').innerText = car.description || 'Tidak ada deskripsi.';

        // Features list
        const featListEl = document.getElementById('detailFeaturesList');
        featListEl.innerHTML = '';
        let feats = car.features;
        if (typeof feats === 'string') {
            try { feats = JSON.parse(feats); } catch(e) { feats = [feats]; }
        }
        if (Array.isArray(feats) && feats.length > 0) {
            feats.forEach(f => {
                const li = document.createElement('li');
                li.innerHTML = `<i class="fa-solid fa-circle-check text-success me-2"></i><strong>${f}</strong>`;
                featListEl.appendChild(li);
            });
        } else {
            featListEl.innerHTML = '<li><i class="fa-solid fa-circle-check text-success me-2"></i>Spesifikasi standar pabrikan resmi Climax Sport.</li>';
        }

        // WhatsApp direct link
        const waMsg = encodeURIComponent(`Halo Climax Sport, saya berminat dan ingin konsultasi mengenai unit ${car.brand} ${car.name} (${car.model}) seharga ${formattedPrice}. Boleh minta rincian brosur spesifikasi dan simulasi angsuran OTR Jakarta?`);
        document.getElementById('detailWaBtn').href = `https://wa.me/{{ config('services.whatsapp.number') }}?text=${waMsg}`;

        // Reset to first tab
        const firstTab = new bootstrap.Tab(document.getElementById('tab-specs-btn'));
        firstTab.show();

        currentDetailCarId = car.id;

        const modal = new bootstrap.Modal(document.getElementById('carDetailModal'));
        modal.show();
    }

    let currentDetailCarId = null;

    function openTestDriveFromDetail() {
        const detailModalEl = document.getElementById('carDetailModal');
        if (detailModalEl) {
            const instance = bootstrap.Modal.getInstance(detailModalEl);
            if (instance) instance.hide();
        }

        setTimeout(() => {
            openTestDriveModal(currentDetailCarId);
        }, 350);
    }

    function openBookingFromDetail() {
        const detailModalEl = document.getElementById('carDetailModal');
        if (detailModalEl) {
            const instance = bootstrap.Modal.getInstance(detailModalEl);
            if (instance) instance.hide();
        }

        setTimeout(() => {
            openBookingServiceModal(currentDetailCarId);
        }, 350);
    }

    // Expose globally
    window.openCarDetailModal = openCarDetailModal;

    // Handle deep link parameter ?detailCarId=...
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const qDetailId = urlParams.get('detailCarId');
        if (qDetailId) {
            const carsList = @json($kendaraans);
            const foundCar = carsList.find(c => String(c.id) === String(qDetailId));
            if (foundCar) {
                setTimeout(() => openCarDetailModal(foundCar), 400);
            }
        }
    });
</script>
@endsection
