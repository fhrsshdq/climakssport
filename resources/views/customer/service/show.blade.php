@extends('customer.layout')

@section('content')
@php
    $packageImg = match($service->id) {
        1 => asset('images/service/service-ringan.jpg'),
        2 => asset('images/service/service-menengah.jpg'),
        3 => asset('images/service/service-besar.jpg'),
        default => asset('images/service/service-hero-bg.jpg'),
    };
    $cleanName = match($service->id) {
        1 => 'Paket Servis Ringan.',
        2 => 'Paket Servis Menengah.',
        3 => 'Paket Servis Besar.',
        default => ucwords(strtolower(trim(preg_replace('/\s*\(.*?\)/', '', $service->name)))) . '.',
    };
    $intervalKm = match($service->id) {
        1 => '10.000 KM',
        2 => '20.000 KM',
        3 => '40.000 KM',
        default => 'Rekomendasi Pabrikan',
    };
    $parts = $service->parts_list;
    $insps = $service->inspection_list;
    $advs = $service->advantages_list;
    $tax = round(($service->estimated_cost ?: 0) * 0.11);
    $total = ($service->estimated_cost ?: 0) + $tax;
@endphp

<div class="service-detail-wrapper" style="background-color: #080808; color: #f5f5f7; min-height: 100vh; padding-top: 105px; padding-bottom: 90px;">
    <div class="container">
        
        <!-- Top Navigation / Breadcrumb -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('service.index') }}" class="btn-back-pill text-decoration-none">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    <span>Kembali ke Layanan Servis</span>
                </a>
                <span class="text-white-50 d-none d-md-inline" style="font-size: 0.85rem;">
                    / &nbsp; <a href="{{ route('service.index') }}" class="text-white-50 text-decoration-none">Master Clinic</a> &nbsp; / &nbsp; <span class="text-white fw-semibold">{{ $cleanName }}</span>
                </span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge px-3 py-2 text-uppercase font-monospace" style="background: rgba(255,255,255,0.06); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.12); font-size: 0.72rem; border-radius: 999px;">
                    <i class="fa-solid fa-shield-halved text-white me-1.5"></i> OFFICIAL CBU CARE
                </span>
            </div>
        </div>

        <!-- Hero Showcase Banner of the Service Package -->
        <div class="service-showcase-banner position-relative rounded-4 overflow-hidden mb-5">
            <img src="{{ $packageImg }}" alt="{{ $cleanName }}" class="service-showcase-img" loading="eager">
            <div class="service-showcase-overlay"></div>
            
            <div class="service-showcase-content position-absolute bottom-0 start-0 end-0 p-4 p-md-5 z-3">
                <div class="max-w-850">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge px-3 py-1.5 text-uppercase font-monospace" style="background: rgba(255,255,255,0.12); color: #ffffff; border: 1px solid rgba(255,255,255,0.22); font-size: 0.75rem; border-radius: 999px; backdrop-filter: blur(8px);">
                            <i class="fa-solid fa-gauge-high me-1.5"></i> INTERVAL {{ $intervalKm }}
                        </span>
                        <span class="badge px-3 py-1.5 text-uppercase font-monospace" style="background: rgba(255,255,255,0.08); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.14); font-size: 0.75rem; border-radius: 999px;">
                            {{ $service->category ?: 'Perawatan Supercar' }}
                        </span>
                    </div>

                    <h1 class="display-4 fw-bold text-white font-outfit mb-2" style="letter-spacing: -0.02em; text-shadow: 0 4px 20px rgba(0,0,0,0.85);">
                        {{ $cleanName }}
                    </h1>
                    <p class="lead text-white-50 mb-4 font-monospace" style="font-size: 1.05rem;">
                        {{ $service->name }}
                    </p>

                    <!-- Quick Highlight Pills -->
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="spec-pill">
                            <i class="fa-solid fa-coins text-white opacity-75"></i>
                            <div>
                                <small class="d-block text-white-50" style="font-size: 0.7rem;">Estimasi Biaya Paket</small>
                                <strong class="text-white font-monospace fs-6">
                                    @if($service->estimated_cost)
                                        Rp {{ number_format($service->estimated_cost, 0, ',', '.') }}
                                    @else
                                        Sesuai Inspeksi
                                    @endif
                                </strong>
                            </div>
                        </div>

                        <div class="spec-pill">
                            <i class="fa-solid fa-stopwatch text-white opacity-75"></i>
                            <div>
                                <small class="d-block text-white-50" style="font-size: 0.7rem;">Durasi Pengerjaan</small>
                                <strong class="text-white">{{ $service->estimated_duration ?: '1.5 - 2 Jam' }}</strong>
                            </div>
                        </div>

                        <div class="spec-pill">
                            <i class="fa-solid fa-shield-check text-white opacity-75"></i>
                            <div>
                                <small class="d-block text-white-50" style="font-size: 0.7rem;">Garansi Resmi Pabrikan</small>
                                <strong class="text-white">{{ $service->warranty ?: '3 Bulan / 3.000 KM' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Deep Dive Layout: Content + Sticky Sidebar (F1RST Motors Luxury Responsive Style) -->
        <div class="service-main-layout">
            
            <!-- Left Column: Unified Specifications & Scope Master Card -->
            <div class="service-content-col">
                
                <div class="service-master-card p-4 p-md-5 rounded-4 shadow-lg">

                    <!-- Dossier Header & Specification Code -->
                    <div class="dossier-header-bar d-flex flex-wrap align-items-center justify-content-between gap-3 pb-4 mb-4 border-bottom" style="border-color: rgba(255,255,255,0.08) !important;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dossier-emblem">
                                <i class="fa-solid fa-screwdriver-wrench"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="dossier-pill-badge">CLIMAX MASTER CLINIC</span>
                                    <span class="dossier-status-dot"></span>
                                    <span class="dossier-pill-sub">CBU APEX STANDARD</span>
                                </div>
                                <h4 class="text-white fw-bold mb-0 font-outfit" style="letter-spacing: -0.01em;">Technical Service Dossier &bull; {{ $cleanName }}</h4>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge px-3 py-2 font-monospace" style="background: rgba(255,255,255,0.04); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.1); font-size: 0.72rem; border-radius: 999px;">
                                <i class="fa-solid fa-fingerprint text-white me-1.5"></i> DOC #CLX-SRV-0{{ $service->id }}
                            </span>
                        </div>
                    </div>

                    <!-- Quick Technical Telemetry Strip (4 Metric Tiles) -->
                    <div class="row g-2 mb-4 pb-2">
                        <div class="col-6 col-md-3">
                            <div class="telemetry-stat-card">
                                <span class="telemetry-stat-label">INTERVAL RESMI</span>
                                <div class="telemetry-stat-val">{{ $intervalKm }}</div>
                                <span class="telemetry-stat-sub">Precision Cycle</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="telemetry-stat-card">
                                <span class="telemetry-stat-label">DURASI PITSTOP</span>
                                <div class="telemetry-stat-val">{{ $service->estimated_duration ?: '90-120 Menit' }}</div>
                                <span class="telemetry-stat-sub">Express Service</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="telemetry-stat-card">
                                <span class="telemetry-stat-label">SPAREPART OEM</span>
                                <div class="telemetry-stat-val">{{ count($parts) }} Item Baru</div>
                                <span class="telemetry-stat-sub">100% Sealed CBU</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="telemetry-stat-card">
                                <span class="telemetry-stat-label">TITIK INSPEKSI</span>
                                <div class="telemetry-stat-val">{{ count($insps) }} Telemetry</div>
                                <span class="telemetry-stat-sub">Star &bull; PIWIS III</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 1: Deskripsi & Filosofi Perawatan -->
                    <div class="service-editorial-box p-4 rounded-3 mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="service-white-dash"></span>
                            <h5 class="service-section-heading">DESKRIPSI &amp; FILOSOFI PERAWATAN</h5>
                        </div>
                        <p class="service-lead-description mb-3">
                            {{ $service->description ?: 'Layanan perawatan presisi komprehensif yang dirancang khusus untuk supercar eksotis performa tinggi (Porsche, Ferrari, Lamborghini, McLaren, BMW M, Mercedes-AMG). Dikerjakan oleh teknisi bersertifikasi pabrikan resmi dengan dukungan alat diagnostik OEM termutakhir dan suku cadang asli bergaransi internasional.' }}
                        </p>
                        <div class="d-flex flex-wrap align-items-center gap-3 pt-2.5 border-top" style="border-color: rgba(255,255,255,0.06) !important;">
                            <span class="editorial-feature-tag"><i class="fa-solid fa-check text-white me-1.5"></i> Low-Chassis Hydraulic Lift Bay</span>
                            <span class="editorial-feature-tag"><i class="fa-solid fa-check text-white me-1.5"></i> Certified Master Technician</span>
                            <span class="editorial-feature-tag"><i class="fa-solid fa-check text-white me-1.5"></i> Laporan Digital PDF Telemetri</span>
                        </div>
                    </div>

                    <!-- Section 2: Sparepart & Pelumas Resmi Diganti -->
                    <div class="service-content-block pt-4 mt-4 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div class="service-section-header mb-0">
                                <span class="service-white-dash"></span>
                                <h5 class="service-section-heading">SPAREPART &amp; PELUMAS RESMI DIGANTI</h5>
                            </div>
                            <span class="badge px-3 py-1.5 font-monospace" style="background: rgba(255,255,255,0.06); color: #ffffff; border: 1px solid rgba(255,255,255,0.12); font-size: 0.72rem; border-radius: 999px;">
                                {{ count($parts) }} Item Penggantian
                            </span>
                        </div>
                        <small class="text-white-50 d-block mb-3" style="font-size: 0.75rem;">100% Produk tersegel original berstandar pabrikan resmi CBU</small>

                        @if(count($parts) > 0)
                            <div class="service-parts-list">
                                @foreach($parts as $partName)
                                    @php
                                        $lowerName = strtolower($partName);
                                        $iconClass = 'fa-boxes-stacked';
                                        if (str_contains($lowerName, 'oli') || str_contains($lowerName, 'oil')) {
                                            $iconClass = 'fa-oil-can';
                                        } elseif (str_contains($lowerName, 'wiper') || str_contains($lowerName, 'washer') || str_contains($lowerName, 'glass')) {
                                            $iconClass = 'fa-droplet';
                                        } elseif (str_contains($lowerName, 'flush') || str_contains($lowerName, 'cleaner') || str_contains($lowerName, 'disinfectant') || str_contains($lowerName, 'coolant')) {
                                            $iconClass = 'fa-flask-vial';
                                        } elseif (str_contains($lowerName, 'rem') || str_contains($lowerName, 'brake')) {
                                            $iconClass = 'fa-circle-stop';
                                        }
                                    @endphp
                                    <div class="luxury-part-card">
                                        <div class="d-flex align-items-center gap-3 min-w-0">
                                            <div class="part-number-badge">0{{ $loop->iteration }}</div>
                                            <div class="part-icon-circle">
                                                <i class="fa-solid {{ $iconClass }}"></i>
                                            </div>
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="part-name-text">{{ $partName }}</div>
                                                <div class="part-sub-meta">Factory Specification &bull; Sealed CBU Component</div>
                                            </div>
                                        </div>
                                        <div class="part-right-badge">
                                            <span class="badge-oem-seal"><i class="fa-solid fa-shield-check me-1"></i> 100% GENUINE OEM</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Trust Guarantee Banner -->
                            <div class="parts-trust-guarantee d-flex align-items-center gap-3 p-3 rounded-3 mt-3">
                                <div class="trust-icon-box">
                                    <i class="fa-solid fa-shield-halved text-white"></i>
                                </div>
                                <div class="trust-text">
                                    <strong class="text-white d-block" style="font-size: 0.84rem;">Jaminan Keaslian Komponen 100% Bersegel</strong>
                                    <span class="text-white-50" style="font-size: 0.76rem;">Seluruh oli dan sparepart dibuka langsung dari segel resmi pabrikan internasional di depan pemilik supercar sebelum pengerjaan.</span>
                                </div>
                            </div>
                        @else
                            <div class="p-4 rounded-3 text-center" style="background: rgba(255,255,255,0.02); border: 1px dashed rgba(255,255,255,0.1);">
                                <p class="mb-0 text-white-50" style="font-size: 0.9rem;">
                                    Tidak ada penggantian part habis pakai terjadwal (fokus pada kalibrasi komprehensif, tune-up komputer, dan inspeksi presisi).
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Section 3: Ruang Lingkup Pengerjaan & Telemetri -->
                    <div class="service-content-block pt-4 mt-4 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div class="service-section-header mb-0">
                                <span class="service-white-dash"></span>
                                <h5 class="service-section-heading">RUANG LINGKUP PENGERJAAN &amp; TELEMETRI</h5>
                            </div>
                            <span class="badge px-3 py-1.5 font-monospace" style="background: rgba(255,255,255,0.06); color: #ffffff; border: 1px solid rgba(255,255,255,0.12); font-size: 0.72rem; border-radius: 999px;">
                                {{ count($insps) }} Poin Kerja
                            </span>
                        </div>
                        <small class="text-white-50 d-block mb-3" style="font-size: 0.75rem;">Protokol diagnostik komputer &amp; inspeksi keamanan standar sirkuit</small>

                        @if(count($insps) > 0)
                            <div class="row g-2.5">
                                @foreach($insps as $inspName)
                                    <div class="col-12 col-md-6">
                                        <div class="service-scope-tile h-100">
                                            <div class="d-flex align-items-center justify-content-between mb-2 pb-1.5 border-bottom" style="border-color: rgba(255,255,255,0.06) !important;">
                                                <span class="font-monospace text-white-50" style="font-size: 0.65rem; letter-spacing: 0.08em;">PROTOKOL #0{{ $loop->iteration }}</span>
                                                <span class="telemetry-online-tag"><span class="telemetry-pulse"></span> ACTIVE</span>
                                            </div>
                                            <div class="service-scope-text mb-2">{{ $inspName }}</div>
                                            <div class="d-flex align-items-center justify-content-between mt-auto pt-1">
                                                <span class="service-scope-badge"><i class="fa-solid fa-laptop-code me-1"></i> PIWIS &bull; Star Telemetry</span>
                                                <span class="text-white-50 font-monospace" style="font-size: 0.65rem;"><i class="fa-solid fa-circle-check text-white me-1"></i> PASS</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 rounded-3 text-center" style="background: rgba(255,255,255,0.02); border: 1px dashed rgba(255,255,255,0.1);">
                                <p class="mb-0 text-white-50" style="font-size: 0.9rem;">
                                    Inspeksi menyeluruh standar CBU Master Clinic.
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Section 4: Standar Fasilitas Climax Master Clinic -->
                    <div class="service-content-block pt-4 mt-4 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                        <div class="service-section-header mb-3">
                            <span class="service-white-dash"></span>
                            <h5 class="service-section-heading">STANDAR FASILITAS CLIMAX MASTER CLINIC</h5>
                        </div>

                        <div class="row g-2.5">
                            <div class="col-12 col-md-6">
                                <div class="service-facility-tile">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="facility-icon-badge">
                                                <i class="fa-solid fa-arrows-up-down-left-right text-white"></i>
                                            </div>
                                            <strong class="text-white font-outfit" style="font-size: 0.88rem;">Low-Chassis Hydraulic Lift</strong>
                                        </div>
                                        <span class="facility-tag">&lt; 90MM SAFE</span>
                                    </div>
                                    <p class="mb-0 text-white-50" style="font-size: 0.8rem; line-height: 1.55;">
                                        Aman untuk supercar ceper dengan ground clearance di bawah 90mm tanpa risiko gesekan bodi atau sasis.
                                    </p>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="service-facility-tile">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="facility-icon-badge">
                                                <i class="fa-solid fa-laptop-code text-white"></i>
                                            </div>
                                            <strong class="text-white font-outfit" style="font-size: 0.88rem;">OEM Diagnostic Telemetry</strong>
                                        </div>
                                        <span class="facility-tag">STAR &bull; PIWIS</span>
                                    </div>
                                    <p class="mb-0 text-white-50" style="font-size: 0.8rem; line-height: 1.55;">
                                        Didukung komputer Star (Mercedes), PIWIS (Porsche), dan Leonardo (Ferrari/Lamborghini) terkini.
                                    </p>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="service-facility-tile">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="facility-icon-badge">
                                                <i class="fa-solid fa-shield-halved text-white"></i>
                                            </div>
                                            <strong class="text-white font-outfit" style="font-size: 0.88rem;">Garansi Resmi &amp; Tersegel</strong>
                                        </div>
                                        <span class="facility-tag">WARRANTY</span>
                                    </div>
                                    <p class="mb-0 text-white-50" style="font-size: 0.8rem; line-height: 1.55;">
                                        Jaminan mutu pabrikan internasional dengan garansi resmi pengerjaan dan keaslian komponen 100%.
                                    </p>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="service-facility-tile">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="facility-icon-badge">
                                                <i class="fa-solid fa-sparkles text-white"></i>
                                            </div>
                                            <strong class="text-white font-outfit" style="font-size: 0.88rem;">Free Hydrophobic Wash</strong>
                                        </div>
                                        <span class="facility-tag">COMPLIMENTARY</span>
                                    </div>
                                    <p class="mb-0 text-white-50" style="font-size: 0.8rem; line-height: 1.55;">
                                        Setiap unit yang diservis mendapatkan cuci busa hydrophobic &amp; vakum interior sebelum serah terima.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Right Column: Sticky Pricing, Booking & Contact Card -->
            <div class="service-sidebar-col">
                <div class="sticky-booking-sidebar">
                    <div class="detail-card p-4 rounded-4 shadow-lg mb-4 vip-booking-card">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
                            <span class="text-white-50 text-uppercase font-monospace" style="font-size: 0.72rem; letter-spacing: 0.12em;">VIP SERVICE RESERVATION</span>
                            <span class="vip-live-pill"><span class="live-dot"></span> BAY AKTIF</span>
                        </div>

                        <h4 class="fw-bold text-white font-outfit mb-1">{{ $cleanName }}</h4>
                        <span class="text-white-50 d-block font-monospace mb-4" style="font-size: 0.82rem;">
                            Interval: {{ $intervalKm }} &bull; Durasi: {{ $service->estimated_duration ?: '1.5 - 2 Jam' }}
                        </span>

                        <!-- Cost Breakdown Table with Luxury Aesthetics -->
                        <div class="p-3.5 rounded-3 mb-4 vip-price-box">
                            <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 0.85rem;">
                                <span class="text-white-50">Biaya Paket Servis:</span>
                                <span class="text-white font-monospace">Rp {{ number_format($service->estimated_cost ?: 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom" style="border-color: rgba(255,255,255,0.08) !important; font-size: 0.85rem;">
                                <span class="text-white-50">PPN (11%):</span>
                                <span class="text-white-50 font-monospace">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-baseline pt-1">
                                <div>
                                    <span class="fw-bold text-white font-outfit fs-6 d-block">Total Estimasi:</span>
                                    <small class="text-white-50" style="font-size: 0.68rem;">Termasuk PPN &amp; Garansi</small>
                                </div>
                                <span class="fw-bolder font-monospace text-white fs-4" style="letter-spacing: -0.02em;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Direct Booking Action Button -->
                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Climax Sport Master Clinic, saya ingin reservasi servis untuk ' . $cleanName . ' (' . $service->name . ')') }}" target="_blank" class="btn-booking-main">
                            <i class="fa-brands fa-whatsapp text-success fs-5"></i>
                            <span>Reservasi via WhatsApp Official</span>
                        </a>

                        <!-- WhatsApp Consultation Button -->
                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Service Advisor Climax Sport, saya ingin konsultasi mengenai ' . $service->name) }}" target="_blank" class="btn-wa-consult">
                            <i class="fa-solid fa-headset text-warning fs-5"></i>
                            <span>Konsultasi Service Master</span>
                        </a>

                        <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">

                        <!-- Assurance List -->
                        <ul class="list-unstyled mb-0" style="font-size: 0.8rem; color: #94a3b8;">
                            <li class="mb-2 d-flex align-items-center gap-2.5">
                                <i class="fa-solid fa-shield-check text-white"></i>
                                <span>Garansi Pengerjaan {{ $service->warranty ?: '3 Bulan' }}</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center gap-2.5">
                                <i class="fa-solid fa-file-invoice text-white"></i>
                                <span>Invoice Resmi Digital Cetak PDF &amp; QRIS</span>
                            </li>
                            <li class="mb-2 d-flex align-items-center gap-2.5">
                                <i class="fa-solid fa-microchip text-white"></i>
                                <span>Pemeriksaan Komputer PIWIS / Star Diagnostic</span>
                            </li>
                            <li class="d-flex align-items-center gap-2.5">
                                <i class="fa-solid fa-truck-ramp-box text-white"></i>
                                <span>Layanan Towing Flatbed Tertutup Tersedia</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- CTA BOOKING BANNER (SS 2 STYLE CONCEPT DI ATAS FOOTER) -->
<section class="service-booking-cta-section text-center">
    <div class="container">
        <div class="cta-banner-inner mx-auto">
            <h2 class="cta-banner-title">Reservasi Servis Supercar</h2>
            <p class="cta-banner-desc">
                Dapatkan estimasi biaya resmi dan jadwal perawatan presisi untuk supercar Anda. Isi formulir reservasi online atau konsultasikan langsung jadwal servis dengan tim Service Advisor kami.
            </p>
            <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">
                @auth('customer')
                    <button type="button" class="cta-banner-btn" data-bs-toggle="modal" data-bs-target="#bookingConceptModal">
                        <i class="fa-solid fa-file-pen text-dark"></i>
                        <span>Isi Formulir Booking</span>
                    </button>
                @else
                    <button type="button" class="cta-banner-btn" onclick="requireCustomerAuth('mengisi formulir Booking Servis')">
                        <i class="fa-solid fa-lock text-dark"></i>
                        <span>Isi Formulir Booking</span>
                    </button>
                @endauth
                <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Climax Sport Master Clinic, saya ingin konsultasi booking jadwal servis untuk ' . $cleanName . ' (' . $service->name . ')') }}" target="_blank" class="cta-banner-btn">
                    <i class="fa-brands fa-whatsapp text-success fs-5 align-middle"></i>
                    <span>Konsultasi WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- MODAL: FORMULIR BOOKING SERVIS (Unified Quiet-Luxury Style) -->
<div class="modal fade cs-lux-modal" id="bookingConceptModal" tabindex="-1" aria-labelledby="bookingConceptModalLabel" aria-hidden="true" style="z-index: 99999; overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="z-index: 100000; position: relative;">
        <div class="modal-content position-relative">
            <div class="cs-lux-modal-accent"></div>
            <div class="modal-header">
                <div>
                    <span class="cs-lux-pill">CLIMAX MASTER CLINIC &bull; RESERVASI</span>
                    <h4 class="cs-lux-title" id="bookingConceptModalLabel">FORMULIR BOOKING SERVIS</h4>
                    <p class="cs-lux-subtitle">Lengkapi data untuk reservasi perawatan presisi Climax Sport.</p>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <div id="bookingConceptAlert" class="cs-lux-card is-gold-subtle d-none mb-4" style="color: #F5F5F7; font-size: 0.84rem;">
                    <strong style="color: #C8A96E;">Reservasi Berhasil.</strong> Data reservasi Anda telah tercatat. Tim Service Advisor kami siap melayani Anda.
                </div>

                <form id="formBookingConcept" onsubmit="handleConceptBookingSubmit(event)">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="cs-lux-label">PAKET SERVIS <span class="req">*</span></label>
                            <select class="form-select cs-lux-input" required>
                                <option value="" disabled>Pilih paket perawatan</option>
                                @php
                                    $availableServices = \App\Models\JenisService::orderBy('id')->get();
                                @endphp
                                @foreach($availableServices as $srv)
                                    <option value="{{ $srv->id }}" {{ $srv->id == $service->id ? 'selected' : '' }}>
                                        {{ $srv->name }} (Rp {{ number_format($srv->estimated_cost ?: 0, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label">LOKASI SERVICE BAY <span class="req">*</span></label>
                            <select class="form-select cs-lux-input" required>
                                <option value="bsd" selected>Climax Flagship Workshop BSD</option>
                                <option value="pik">Climax Studio Bay PIK</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label">MERK &amp; MODEL SUPERCAR <span class="req">*</span></label>
                            <input type="text" class="form-control cs-lux-input" placeholder="Contoh: Porsche 911 GT3 / Ferrari F8" required>
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label">NOMOR PLAT POLISI <span class="req">*</span></label>
                            <input type="text" class="form-control cs-lux-input font-monospace text-uppercase" placeholder="B 8888 CLX" required>
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label">TANGGAL KEDATANGAN <span class="req">*</span></label>
                            <input type="date" class="form-control cs-lux-input" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label">WAKTU SERVICE BAY <span class="req">*</span></label>
                            <select class="form-select cs-lux-input" required>
                                <option value="09:00">09:00 WIB</option>
                                <option value="11:00" selected>11:00 WIB</option>
                                <option value="14:00">14:00 WIB</option>
                                <option value="16:00">16:00 WIB</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label">NAMA LENGKAP PEMILIK <span class="req">*</span></label>
                            <input type="text" class="form-control cs-lux-input" value="{{ Auth::guard('customer')->user()->name ?? '' }}" placeholder="Nama Anda" required>
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label">NOMOR WHATSAPP <span class="req">*</span></label>
                            <input type="tel" class="form-control cs-lux-input font-monospace" value="{{ Auth::guard('customer')->user()->phone ?? '' }}" placeholder="{{ config('services.whatsapp.local_number') }}" required>
                        </div>

                        <div class="col-12">
                            <label class="cs-lux-label">CATATAN ATAU GEJALA KENDARAAN</label>
                            <textarea class="form-control cs-lux-input" rows="2" placeholder="Catatan khusus atau keluhan performa (opsional)"></textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-1">
                        <button type="submit" class="cs-lux-btn-primary" id="btnSubmitConcept">
                            KIRIM RESERVASI SERVIS
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Dedicated Service Detail Page Styling (Climax Luxury Automotive Theme) */
.btn-back-pill {
    display: inline-flex;
    align-items: center;
    background: #121217;
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 999px;
    padding: 8px 18px;
    color: #ffffff;
    font-size: 0.85rem;
    font-weight: 600;
    transition: all 0.25s ease;
    box-shadow: 0 4px 14px rgba(0,0,0,0.4);
}
.btn-back-pill:hover {
    background: #ffffff;
    color: #08080a;
    border-color: #ffffff;
    transform: translateX(-3px);
    box-shadow: 0 6px 20px rgba(255,255,255,0.2);
}

.service-showcase-banner {
    height: 420px;
    background-color: #121217;
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 16px 45px rgba(0, 0, 0, 0.8);
}
@media (min-width: 992px) {
    .service-showcase-banner {
        height: 480px;
    }
}
.service-showcase-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}
.service-showcase-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(8, 8, 12, 0.3) 0%, rgba(8, 8, 12, 0.55) 45%, rgba(8, 8, 12, 0.96) 100%);
    z-index: 2;
}

.spec-pill {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(18, 18, 24, 0.75);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    padding: 10px 18px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.5);
}

/* Service Main Layout (F1RST Motors Luxury Responsive Layout) */
.service-main-layout {
    display: flex;
    flex-direction: column;
    gap: 28px;
    width: 100%;
}

@media (min-width: 992px) {
    .service-main-layout {
        flex-direction: row;
        align-items: flex-start;
        gap: 32px;
    }

    .service-content-col {
        flex: 1 1 0%;
        min-width: 0;
        width: 0; /* Prevents overflow blowout */
    }

    .service-sidebar-col {
        flex: 0 0 380px;
        width: 380px;
        max-width: 380px;
        position: relative;
    }
}

@media (min-width: 1200px) {
    .service-main-layout {
        gap: 36px;
    }

    .service-sidebar-col {
        flex: 0 0 410px;
        width: 410px;
        max-width: 410px;
    }
}

/* Master Unified Card */
.detail-card, .service-master-card {
    background: #0d0e14;
    border: 1px solid rgba(255, 255, 255, 0.09);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.75);
    border-radius: 18px;
    position: relative;
    overflow: hidden;
}

/* Dossier Header */
.dossier-emblem {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0.03) 100%);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.05rem;
    box-shadow: 0 4px 16px rgba(0,0,0,0.4);
    flex-shrink: 0;
}

.dossier-pill-badge {
    font-family: 'Outfit', sans-serif;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    color: #ffffff;
    text-transform: uppercase;
}

.dossier-status-dot {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: rgba(255,255,255,0.4);
}

.dossier-pill-sub {
    font-family: 'Inter', monospace, sans-serif;
    font-size: 0.65rem;
    color: #94a3b8;
    letter-spacing: 0.08em;
}

/* Telemetry Micro Stat Tiles */
.telemetry-stat-card {
    background: rgba(255, 255, 255, 0.025);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 12px;
    padding: 12px 14px;
    transition: all 0.25s ease;
}

.telemetry-stat-card:hover {
    background: rgba(255, 255, 255, 0.045);
    border-color: rgba(255, 255, 255, 0.16);
    transform: translateY(-2px);
}

.telemetry-stat-label {
    display: block;
    font-family: 'Inter', sans-serif;
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #71717a;
    margin-bottom: 2px;
}

.telemetry-stat-val {
    font-family: 'Outfit', sans-serif;
    font-size: 1.05rem;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.2;
}

.telemetry-stat-sub {
    display: block;
    font-family: 'Inter', monospace, sans-serif;
    font-size: 0.6rem;
    color: #94a3b8;
    margin-top: 3px;
}

/* Editorial Description Box */
.service-editorial-box {
    background: linear-gradient(135deg, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0.008) 100%);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.editorial-feature-tag {
    font-family: 'Inter', sans-serif;
    font-size: 0.76rem;
    color: #cbd5e1;
}

.service-section-header {
    display: flex;
    align-items: center;
    gap: 8px;
}

.service-white-dash {
    display: inline-block;
    width: 16px;
    height: 2px;
    background-color: #ffffff;
    flex-shrink: 0;
}

.service-section-heading {
    font-family: 'Outfit', sans-serif;
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #ffffff;
    margin-bottom: 0;
    line-height: 1;
}

.service-lead-description {
    font-family: 'Inter', sans-serif;
    font-size: 0.95rem;
    line-height: 1.8;
    color: #cbd5e1;
}

/* Luxury Parts List */
.service-parts-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.luxury-part-card {
    padding: 14px 18px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    background: linear-gradient(135deg, rgba(255,255,255,0.025) 0%, rgba(255,255,255,0.008) 100%);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-left: 3px solid rgba(255, 255, 255, 0.35);
    transition: all 0.25s ease;
}

.luxury-part-card:hover {
    background: linear-gradient(135deg, rgba(255,255,255,0.045) 0%, rgba(255,255,255,0.015) 100%);
    border-color: rgba(255, 255, 255, 0.2);
    border-left-color: #ffffff;
    transform: translateX(4px);
}

.part-number-badge {
    font-family: 'Outfit', sans-serif;
    font-size: 0.78rem;
    font-weight: 800;
    color: #71717a;
    width: 22px;
    flex-shrink: 0;
}

.part-icon-circle {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    flex-shrink: 0;
}

.part-name-text {
    font-family: 'Outfit', sans-serif;
    font-size: 0.92rem;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.35;
    word-break: break-word;
}

.part-sub-meta {
    font-family: 'Inter', monospace, sans-serif;
    font-size: 0.65rem;
    color: #94a3b8;
    margin-top: 2px;
}

.badge-oem-seal {
    font-family: 'Inter', monospace, sans-serif;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.18);
    padding: 5px 12px;
    border-radius: 999px;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}

.parts-trust-guarantee {
    background: rgba(255, 255, 255, 0.02);
    border: 1px dashed rgba(255, 255, 255, 0.14);
}

.trust-icon-box {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    flex-shrink: 0;
}

/* Diagnostic Telemetry Grid */
.service-scope-tile {
    padding: 14px 16px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.07);
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: all 0.25s ease;
}

.service-scope-tile:hover {
    background: rgba(255, 255, 255, 0.04);
    border-color: rgba(255, 255, 255, 0.18);
    transform: translateY(-2px);
}

.telemetry-online-tag {
    font-family: 'Inter', monospace, sans-serif;
    font-size: 0.6rem;
    font-weight: 700;
    color: #86efac;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.telemetry-pulse {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background-color: #22c55e;
    box-shadow: 0 0 6px #22c55e;
}

.service-scope-text {
    font-family: 'Inter', sans-serif;
    font-size: 0.88rem;
    font-weight: 500;
    color: #f1f5f9;
    line-height: 1.5;
    word-break: break-word;
}

.service-scope-badge {
    display: inline-block;
    font-family: 'Inter', monospace, sans-serif;
    font-size: 0.62rem;
    color: #94a3b8;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.08);
    padding: 3px 8px;
    border-radius: 4px;
}

/* Facilities */
.service-facility-tile {
    padding: 16px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.06);
    height: 100%;
    transition: all 0.25s ease;
}

.service-facility-tile:hover {
    background: rgba(255, 255, 255, 0.035);
    border-color: rgba(255, 255, 255, 0.15);
    transform: translateY(-2px);
}

.facility-icon-badge {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    flex-shrink: 0;
}

.facility-tag {
    font-family: 'Inter', monospace, sans-serif;
    font-size: 0.6rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    color: #cbd5e1;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 2px 6px;
    border-radius: 4px;
}

/* VIP Booking Sidebar */
.vip-booking-card {
    border-top: 2px solid #ffffff !important;
}

.vip-live-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-family: 'Inter', monospace, sans-serif;
    font-size: 0.65rem;
    font-weight: 700;
    color: #86efac;
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid rgba(34, 197, 94, 0.25);
    padding: 3px 8px;
    border-radius: 999px;
}

.live-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background-color: #22c55e;
    box-shadow: 0 0 6px #22c55e;
}

.vip-price-box {
    background: rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 16px 18px;
}

.sticky-booking-sidebar {
    position: sticky;
    top: 115px;
}

.btn-booking-main {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 20px;
    border-radius: 999px;
    background: #ffffff;
    color: #0a0a0c;
    font-family: 'Outfit', sans-serif;
    font-size: 0.84rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    text-decoration: none;
    border: none;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    margin-bottom: 12px;
}
.btn-booking-main:hover {
    background: #e2e8f0;
    color: #000000;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.6);
}

.btn-wa-consult {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 20px;
    border-radius: 999px;
    background: #141419;
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    font-family: 'Outfit', sans-serif;
    font-size: 0.84rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    text-decoration: none;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.btn-wa-consult:hover {
    background: #24242e;
    border-color: rgba(255, 255, 255, 0.4);
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.6);
}

.other-service-card {
    height: 240px;
    background-color: #121217;
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
    transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), border-color 0.4s ease, box-shadow 0.4s ease;
}
.other-service-card:hover {
    transform: translateY(-5px);
    border-color: rgba(255, 255, 255, 0.4);
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.8);
}
.other-card-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.7s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.other-service-card:hover .other-card-img {
    transform: scale(1.06);
}
.other-card-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.88) 100%);
    z-index: 2;
}

@media (max-width: 768px) {
    .service-showcase-banner {
        height: 340px;
    }
    .service-showcase-content {
        padding: 20px !important;
    }
    .service-showcase-content h1 {
        font-size: 2rem !important;
    }
}

/* CTA Booking Banner (Screenshot 2 Concept) */
.service-booking-cta-section {
    background: #080808;
    border-top: none;
    border-bottom: none;
    padding: 60px 20px 115px 20px;
    position: relative;
}
.cta-banner-inner {
    max-width: 780px;
}
.cta-banner-title {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: clamp(2rem, 4vw, 2.75rem);
    font-weight: 700;
    color: #ffffff;
    letter-spacing: -0.02em;
    line-height: 1.15;
    margin-bottom: 16px;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
}
.cta-banner-desc {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 1.02rem;
    color: #cbd5e1;
    line-height: 1.6;
    margin-bottom: 34px;
    max-width: 660px;
    margin-left: auto;
    margin-right: auto;
}
.cta-banner-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #ffffff;
    color: #0a0a0c;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
    padding: 13px 30px;
    border-radius: 8px;
    border: 1px solid #ffffff;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
    transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.cta-banner-btn:hover {
    background: #f1f5f9;
    color: #000000;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(255, 255, 255, 0.22);
}

/* Concept Modal Styling */
.concept-modal-content {
    background: #0d0e14;
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 18px;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.9);
}
.concept-input {
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #ffffff;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}
.concept-input:focus {
    background: rgba(255, 255, 255, 0.08);
    border-color: #ffffff;
    color: #ffffff;
    box-shadow: 0 0 12px rgba(255, 255, 255, 0.15);
}
.concept-input option {
    background: #141419;
    color: #ffffff;
}

@media (max-width: 768px) {
    .service-booking-cta-section {
        padding: 40px 16px 80px 16px;
    }
}
</style>

<script>
    function handleConceptBookingSubmit(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitConcept');
        const alertBox = document.getElementById('bookingConceptAlert');
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Memproses...';
        
        setTimeout(function() {
            btn.disabled = false;
            btn.innerHTML = 'Kirim Booking (Konsep)';
            alertBox.classList.remove('d-none');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            setTimeout(function() {
                alertBox.classList.add('d-none');
                const modalEl = document.getElementById('bookingConceptModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }, 2500);
        }, 800);
    }
</script>
@endsection
