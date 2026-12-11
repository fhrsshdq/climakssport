@extends('customer.layout')

@section('content')
<!-- Hero Section with Luxury Workshop Background (Exact Home-Style Bottom-Left Hero) -->
<section class="porsche-hero service-hero-section">
    <!-- Workshop Background Photo with Cinematic Clarity (1920x1280) -->
    <div class="service-hero-bg"></div>
    <div class="hero-overlay"></div>

    <div class="container">
        <div class="hero-caption-wrap text-start">
            <h1 class="hero-porsche-headline">
                Precision care<br>
                for your supercar.
            </h1>

            <div>
                <a href="#sectionKeunggulan" class="btn-discover-more">
                    Explore services
                </a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: KEUNGGULAN KAMI (WHY CHOOSE US - LUXURY DIRECT ON DARK BG) -->
<section id="sectionKeunggulan" class="service-features-section">
    <div class="container">
        <!-- Section Header (Exact Matching SS 3 Style) -->
        <div class="text-center mb-5">
            <h2 class="climax-section-heading">WHY CHOOSE CLIMAX SPORT</h2>
            <p class="climax-section-lead">
                Precision supercar care by certified master technicians.
            </p>
        </div>

        <!-- Features Row (Direct layout on black background, balanced width) -->
        <div class="row g-3 justify-content-center text-center why-features-row">
            <!-- 1. Professional Technicians -->
            <div class="col-12 col-md-4">
                <div class="why-direct-item">
                    <div class="why-icon-circle">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3 class="why-feature-title">Professional Technicians</h3>
                    <p class="why-feature-desc">
                        Teknisi ahli bersertifikat, berpengalaman, dan tepercaya.
                    </p>
                </div>
            </div>

            <!-- 2. Modern Equipment -->
            <div class="col-12 col-md-4">
                <div class="why-direct-item">
                    <div class="why-icon-circle">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <h3 class="why-feature-title">Modern Equipment</h3>
                    <p class="why-feature-desc">
                        Peralatan workshop modern dan scanner diagnostik presisi.
                    </p>
                </div>
            </div>

            <!-- 3. Transparent Pricing -->
            <div class="col-12 col-md-4">
                <div class="why-direct-item">
                    <div class="why-icon-circle">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <h3 class="why-feature-title">Transparent Pricing</h3>
                    <p class="why-feature-desc">
                        Estimasi biaya jelas, transparan, tanpa biaya tersembunyi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: INFORMASI LAYANAN KAMI (SPECIALIZED SUPERCAR CARE & DETAILING - MATCHING IMAGES 1 & 2) -->
<section id="sectionLayananKami" class="climax-services-section">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="climax-section-heading">SPECIALIZED DETAILING SERVICES</h2>
            <p class="climax-section-lead">
                Comprehensive clinic treatments and premium surface protection solutions to restore your supercar's showroom brilliance.
            </p>
        </div>

        <!-- 6 Detailing Services Grid (3x2) Matching Images 1 & 2 -->
        <div class="row g-4 justify-content-center">
            
            <!-- 1. Glass Cleaning -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="detailing-service-card">
                    <div class="detailing-img-box">
                        <img src="{{ asset('images/service/detailing-glass.jpg') }}" alt="Glass Cleaning" class="detailing-card-img" loading="lazy">
                        <div class="detailing-img-overlay"></div>
                    </div>
                    <div class="detailing-info-card">
                        <h4 class="detailing-info-title">Glass Cleaning</h4>
                        <p class="detailing-info-desc mb-0">
                            Membersihkan noda jamur dan mencegah timbulnya jamur kembali pada kaca
                        </p>
                    </div>
                </div>
            </div>

            <!-- 2. Wheel Protection -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="detailing-service-card">
                    <div class="detailing-img-box">
                        <img src="{{ asset('images/service/detailing-wheel.jpg') }}" alt="Wheel Protection" class="detailing-card-img" loading="lazy">
                        <div class="detailing-img-overlay"></div>
                    </div>
                    <div class="detailing-info-card">
                        <h4 class="detailing-info-title">Wheel Protection</h4>
                        <p class="detailing-info-desc mb-0">
                            Membersihkan &amp; memberikan proteksi pada Ban Mobil anda dengan Waxing
                        </p>
                    </div>
                </div>
            </div>

            <!-- 3. Full Detailing -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="detailing-service-card">
                    <div class="detailing-img-box">
                        <img src="{{ asset('images/service/detailing-full.jpg') }}" alt="Full Detailing" class="detailing-card-img" loading="lazy">
                        <div class="detailing-img-overlay"></div>
                    </div>
                    <div class="detailing-info-card">
                        <h4 class="detailing-info-title">Full Detailing</h4>
                        <p class="detailing-info-desc mb-0">
                            Membersihkan body mobil dan melapisi dengan perlindungan Coating layer
                        </p>
                    </div>
                </div>
            </div>

            <!-- 4. Interior Detailing -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="detailing-service-card">
                    <div class="detailing-img-box">
                        <img src="{{ asset('images/service/detailing-interior.jpg') }}" alt="Interior Detailing" class="detailing-card-img" loading="lazy">
                        <div class="detailing-img-overlay"></div>
                    </div>
                    <div class="detailing-info-card">
                        <h4 class="detailing-info-title">Interior Detailing</h4>
                        <p class="detailing-info-desc mb-0">
                            Membersihkan bagian interior (dashboard, vacum karpet, panel, plafon) secara mendetail
                        </p>
                    </div>
                </div>
            </div>

            <!-- 5. Exterior Detailing -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="detailing-service-card">
                    <div class="detailing-img-box">
                        <img src="{{ asset('images/service/detailing-exterior.jpg') }}" alt="Exterior Detailing" class="detailing-card-img" loading="lazy">
                        <div class="detailing-img-overlay"></div>
                    </div>
                    <div class="detailing-info-card">
                        <h4 class="detailing-info-title">Exterior Detailing</h4>
                        <p class="detailing-info-desc mb-0">
                            Membersihkan ruang exterior seperti jamur pada body, baret halus agar tampak mengkilap
                        </p>
                    </div>
                </div>
            </div>

            <!-- 6. Engine Protection -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="detailing-service-card">
                    <div class="detailing-img-box">
                        <img src="{{ asset('images/service/detailing-engine.jpg') }}" alt="Engine Protection" class="detailing-card-img" loading="lazy">
                        <div class="detailing-img-overlay"></div>
                    </div>
                    <div class="detailing-info-card">
                        <h4 class="detailing-info-title">Engine Protection</h4>
                        <p class="detailing-info-desc mb-0">
                            Membersihkan ruang mesin mobil dari noda seperti bekas oli, agar tampak mengkilap
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SECTION: INFORMASI PAKET SERVIS SUPERCAR (PORSCHE 3-GRID STYLE) -->
<section id="sectionPaketServis" class="service-packages-section">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="climax-section-heading">SUPERCAR SERVICE PACKAGES</h2>
            <p class="climax-section-lead">
                High-precision periodic maintenance programs calibrated to international CBU factory workshop standards.
            </p>
        </div>

        <div class="row g-4 align-items-stretch" id="servicePackagesContainer">
            @foreach($services as $srv)
                @php
                    $packageImg = match($srv->id) {
                        1 => asset('images/service/service-ringan.jpg'),
                        2 => asset('images/service/service-menengah.jpg'),
                        3 => asset('images/service/service-besar.jpg'),
                        default => asset('images/service/service-hero-bg.jpg'),
                    };
                    $cleanName = match($srv->id) {
                        1 => 'Paket Servis Ringan',
                        2 => 'Paket Servis Menengah',
                        3 => 'Paket Servis Besar',
                        default => ucwords(strtolower(trim(preg_replace('/\s*\(.*?\)/', '', $srv->name)))),
                    };
                    $cleanSubtitle = match($srv->id) {
                        1 => '10.000 KM',
                        2 => '20.000 KM',
                        3 => '40.000 KM',
                        default => ($srv->category ?: 'Perawatan Supercar'),
                    };
                    $packageItems = match($srv->id) {
                        1 => [
                            'Ganti oli mesin full synthetic & filter oli',
                            'Pembersihan filter udara & ruang mesin',
                            'Pengecekan rem, ban, aki & fluida',
                            'Scan diagnostik ECU standar',
                        ],
                        2 => [
                            'Semua layanan Paket Servis Ringan',
                            'Ganti filter udara & filter AC kabin',
                            'Kuras minyak rem DOT 4 & radiator coolant',
                            'Spooring, balancing & cek kaki-kaki',
                        ],
                        3 => [
                            'Semua layanan Paket Servis Menengah',
                            'Ganti oli transmisi (PDK/DCT) & gardan',
                            'Ganti busi iridium & engine flush',
                            'Kalibrasi suspensi aktif & uji performa',
                        ],
                        default => array_slice(array_merge($srv->parts_list ?? [], $srv->inspection_list ?? []), 0, 4),
                    };
                @endphp
                <div class="col-12 col-lg-4">
                    <div class="service-package-long-card">
                        <!-- Top: Clean Photo (No Text on Image) -->
                        <div class="package-card-media">
                            <img src="{{ $packageImg }}" alt="{{ $cleanName }}" class="package-card-img" loading="lazy">
                        </div>

                        <!-- Bottom: Title, Price & Concise Package Checklist -->
                        <div class="package-card-body">
                            <div class="mb-3">
                                <h4 class="package-card-title mb-1">{{ $cleanName }}</h4>
                                <div class="font-monospace fw-bold text-white" style="font-size: 0.98rem;">
                                    @if($srv->estimated_cost)
                                        Rp {{ number_format($srv->estimated_cost, 0, ',', '.') }}
                                    @else
                                        Sesuai Inspeksi
                                    @endif
                                </div>
                            </div>

                            @if(count($packageItems) > 0)
                                <div class="package-list-group mb-2">
                                    <ul class="package-checklist">
                                        @foreach($packageItems as $item)
                                            <li>
                                                <i class="fa-solid fa-check"></i>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <p class="text-white-50 small mb-3" style="line-height: 1.55;">
                                    {{ \Illuminate\Support\Str::limit($srv->description ?: 'Perawatan presisi standar pabrikan CBU.', 100) }}
                                </p>
                            @endif

                            <!-- Direct Booking Button (Same Page Form) -->
                            <div class="mt-auto pt-3">
                                <button type="button" class="package-book-btn" onclick="selectPackageAndBook({{ $srv->id }})">
                                    <span>Booking Paket Ini</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- INLINE BOOKING RESERVATION SECTION (SS 2 HORIZONTAL CONCEPT) -->
<section id="sectionBookingReservation" class="service-booking-cta-section">
    <div class="container">
        <!-- Header with Icon & Breadcrumb Style (Exact Match to SS 2) -->
        <div class="resv-header">
            <div class="resv-header-icon">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <h2 class="resv-header-title">Booking Servis</h2>
        </div>
        <div class="resv-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo;
            <span>Servis</span> &rsaquo;
            <span class="current">Reservasi</span>
        </div>

        <!-- Inline Success Alert -->
        <div id="bookingConceptAlert" class="alert alert-success d-none py-3 px-4 rounded-3 mb-4" style="background: rgba(34, 197, 94, 0.12); border: 1px solid rgba(34, 197, 94, 0.35); color: #86efac; font-size: 0.9rem;">
            <i class="fa-solid fa-circle-check me-2"></i>
            <strong>Reservasi Terkirim!</strong> Jadwal servis supercar Anda telah tercatat. Tim Service Advisor kami akan segera menghubungi Anda.
        </div>

        <!-- Inline Horizontal 1-Row Form (SS 2 Layout) -->
        <form id="formBookingConcept" onsubmit="handleConceptSearchSlots(event)">
            @auth('customer')
                <input type="hidden" name="customer_name" value="{{ Auth::guard('customer')->user()->name }}">
                <input type="hidden" name="customer_phone" value="{{ Auth::guard('customer')->user()->phone }}">
            @endauth
            <input type="hidden" name="service_location" value="Climax Flagship BSD">

            <div class="resv-inline-grid">
                <div>
                    <label class="resv-field-label">Paket Servis</label>
                    <select class="form-select resv-control" id="conceptServiceSelect" required>
                        <option value="" disabled selected>-- Pilih Paket Servis --</option>
                        @foreach($services as $srv)
                            @php
                                $shortOptionName = trim(preg_replace('/\s*\(.*?\)/', '', $srv->name));
                            @endphp
                            <option value="{{ $srv->id }}">{{ $shortOptionName }}</option>
                        @endforeach
                        <option value="custom">Tanpa Paket / Inspeksi Umum</option>
                    </select>
                </div>

                <div>
                    <label class="resv-field-label">Merk &amp; Model Mobil</label>
                    <input type="text" class="form-control resv-control" id="resvCarModel" placeholder="Contoh: Porsche 911 GT3" required>
                </div>

                <div>
                    <label class="resv-field-label">Nomor Plat</label>
                    <input type="text" class="form-control resv-control font-monospace text-uppercase" id="resvPlate" placeholder="B 8888 CLX" required>
                </div>

                <div>
                    <label class="resv-field-label">Tanggal Kedatangan</label>
                    <input type="date" class="form-control resv-control" id="resvDate" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                </div>

                <div>
                    <label class="resv-field-label d-none d-lg-block">Action</label>
                    <button type="submit" class="resv-submit-btn" id="btnSubmitConcept">
                        Search
                    </button>
                </div>
            </div>

            <div class="mt-3">
                <label class="resv-field-label" for="resvComplaint">Keluhan / Catatan Unit <span class="text-white-50 fw-normal">(opsional)</span></label>
                <textarea class="form-control resv-control" id="resvComplaint" name="complaint" rows="2" maxlength="1000" placeholder="Contoh: Pemeriksaan rutin, bunyi kaki-kaki, atau kebutuhan khusus lainnya"></textarea>
            </div>
        </form>

        <!-- Available Time Slots Result (Appears After Search) -->
        <div id="resvSlotsBox" class="resv-slots-box">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="text-white fw-bold font-outfit mb-0" id="resvSlotsTitle">Jadwal &amp; Slot Tersedia</h5>
                    <small class="text-white-50" id="resvSlotsSubtitle">Pilih jam kedatangan yang tersedia untuk menyelesaikan booking</small>
                </div>
            </div>
            <div class="row g-3" id="resvSlotsGrid"></div>
        </div>
    </div>
</section>

<!-- Custom Styling for Service Page -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');

.service-hero-section {
    position: relative;
    height: 100vh;
    min-height: 100vh;
    display: flex;
    align-items: flex-end;
    padding-bottom: 75px;
    overflow: hidden;
    border-bottom: none;
    background-color: #080808;
}
.service-hero-bg {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100%;
    height: 100%;
    z-index: 1;
    transform: translate(-50%, -50%);
    background-image: url("{{ asset('images/service/service-hero-bg.jpg') }}");
    background-size: cover;
    background-position: center;
    opacity: 0.88;
    filter: brightness(0.85) contrast(1.12);
}
.service-hero-section .hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.15) 45%, rgba(8,8,8,1) 100%);
    z-index: 2;
}
.service-hero-section .container {
    position: relative;
    z-index: 3;
}
.hero-caption-wrap {
    max-width: 860px;
    text-align: left;
}
.hero-porsche-headline {
    font-family: 'Outfit', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: clamp(3.2rem, 7vw, 5.4rem);
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin-bottom: 28px;
    text-shadow: 0 4px 30px rgba(0, 0, 0, 0.9);
    text-transform: none;
}
.btn-discover-more {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #232326;
    color: #ffffff;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 0.96rem;
    font-weight: 500;
    letter-spacing: 0.2px;
    text-transform: none;
    padding: 13px 30px;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    text-decoration: none;
    transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
}
.btn-discover-more:hover {
    background: #ffffff;
    color: #000000;
    border-color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
}

/* ============================================================ */
/* Service Features Section (Why Choose Us - Direct Dark Luxury) */
/* ============================================================ */
.service-features-section {
    background-color: #080808;
    padding-top: 95px;
    padding-bottom: 95px;
    position: relative;
    border-top: none;
    scroll-margin-top: 80px;
}

.why-features-row {
    max-width: 960px;
    margin: 0 auto;
}

.why-direct-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 12px 10px;
    transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.why-direct-item:hover {
    transform: translateY(-4px);
}

.why-icon-circle {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #f1f5f9;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 16px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.45);
    transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease, border-color 0.3s ease;
}

.why-direct-item:hover .why-icon-circle {
    transform: scale(1.06);
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.4);
    color: #ffffff;
    box-shadow: 0 0 24px rgba(255, 255, 255, 0.16);
}

.why-feature-title {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 1.12rem;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 8px;
    letter-spacing: -0.01em;
}

.why-feature-desc {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 0.88rem;
    color: #94a3b8;
    line-height: 1.5;
    margin: 0 auto;
    max-width: 270px;
    text-align: center;
}

/* Climax Services Detailing Section (Matching User Reference Images 1 & 2) */
.climax-services-section {
    background-color: #080808;
    padding-top: 95px;
    padding-bottom: 95px;
    position: relative;
    border-top: none;
    scroll-margin-top: 80px;
}

/* Service Packages Section (Symmetrical Top & Bottom Spacing - Spacious) */
.service-packages-section {
    background: #080808;
    padding-top: 95px;
    padding-bottom: 95px;
    position: relative;
    border-top: none;
    scroll-margin-top: 80px;
}

.climax-sub-badge {
    display: inline-block;
    font-family: 'Outfit', sans-serif;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    padding: 6px 18px;
    border-radius: 999px;
}

.climax-section-heading {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: #cbd5e1;
    margin: 0;
    line-height: 1.4;
}

.climax-section-heading::before,
.climax-section-heading::after {
    content: '';
    display: inline-block;
    width: 44px;
    height: 1.2px;
    background-color: currentColor;
    opacity: 0.8;
}

.climax-section-lead {
    font-family: 'Inter', sans-serif;
    font-size: 0.94rem;
    color: #94a3b8;
    max-width: 680px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
    margin-top: 14px;
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .climax-section-heading {
        font-size: 0.68rem;
        letter-spacing: 0.16em;
        gap: 10px;
    }
    .climax-section-heading::before,
    .climax-section-heading::after {
        width: 24px;
    }
    .climax-section-lead {
        font-size: 0.88rem !important;
        margin-top: 10px !important;
    }
}

.detailing-service-card {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.detailing-service-card:hover {
    transform: translateY(-8px);
}

.detailing-img-box {
    position: relative;
    width: 100%;
    height: 250px;
    border-radius: 16px;
    overflow: hidden;
    background-color: #121216;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
}

.detailing-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.7s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.detailing-service-card:hover .detailing-card-img {
    transform: scale(1.08);
}

.detailing-img-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.55) 100%);
    z-index: 1;
}

.detailing-category-pill {
    position: absolute;
    top: 16px;
    right: 16px;
    z-index: 2;
    font-family: 'Outfit', sans-serif;
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #ffffff;
    background: rgba(12, 12, 16, 0.85);
    border: 1px solid rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 6px 14px;
    border-radius: 999px;
}

/* Overlapping Info Card with Frosted Glass Blur (Glassmorphism) */
.detailing-info-card {
    position: relative;
    z-index: 3;
    margin: -52px 16px 0 16px;
    background: rgba(17, 18, 24, 0.72);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 14px;
    padding: 24px;
    box-shadow: 0 16px 36px rgba(0, 0, 0, 0.75), inset 0 1px 0 rgba(255, 255, 255, 0.12);
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    transition: all 0.35s ease;
}

.detailing-service-card:hover .detailing-info-card {
    background: rgba(22, 24, 32, 0.85);
    border-color: rgba(255, 255, 255, 0.28);
    box-shadow: 0 22px 48px rgba(0, 0, 0, 0.9), inset 0 1px 0 rgba(255, 255, 255, 0.22);
}

.detailing-info-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: -0.01em;
    margin-bottom: 8px;
}

.detailing-info-desc {
    font-family: 'Inter', sans-serif;
    font-size: 0.88rem;
    color: #94a3b8;
    line-height: 1.6;
    margin-bottom: 0;
    flex-grow: 1;
}

.detailing-info-footer {
    padding-top: 14px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.detailing-consult-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Outfit', sans-serif;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #ffffff;
    text-decoration: none;
    transition: color 0.2s ease, gap 0.2s ease;
}

.detailing-consult-btn:hover {
    color: #38bdf8;
    gap: 12px;
}

/* Service Package Cards (Image Top + Compact Checklist Bottom) */
.service-package-long-card {
    background-color: #121216;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.55);
    transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1),
                border-color 0.35s ease,
                box-shadow 0.35s ease;
}

.service-package-long-card:hover {
    transform: translateY(-5px);
    border-color: rgba(255, 255, 255, 0.28);
    box-shadow: 0 22px 48px rgba(0, 0, 0, 0.8);
}

.package-card-media {
    position: relative;
    width: 100%;
    height: 230px;
    overflow: hidden;
    flex-shrink: 0;
}

.package-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.7s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.service-package-long-card:hover .package-card-img {
    transform: scale(1.06);
}

.package-card-title {
    font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 1.24rem;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: -0.01em;
    line-height: 1.25;
    margin-bottom: 4px;
}

.package-card-subtitle {
    font-size: 0.86rem;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.package-card-body {
    padding: 20px 22px 22px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.package-meta-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 18px;
    padding-bottom: 12px;
    margin-bottom: 14px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    font-size: 0.78rem;
    color: #94a3b8;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.package-meta-strip span {
    display: inline-flex;
    align-items: center;
}

.package-list-heading {
    font-family: 'Outfit', sans-serif;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #94a3b8;
    margin-bottom: 10px;
}

.package-checklist {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.package-checklist li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.84rem;
    color: #e2e8f0;
    line-height: 1.4;
}

.package-checklist li i {
    color: #cbd5e1;
    font-size: 0.7rem;
    margin-top: 3px;
    flex-shrink: 0;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.package-book-btn {
    width: 100%;
    padding: 11px 18px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #ffffff;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.86rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.25s ease;
}

.package-book-btn:hover {
    background: #ffffff;
    color: #08080a;
    border-color: #ffffff;
    transform: translateY(-1px);
}

/* Inline Booking Reservation Section (SS 2 Horizontal Concept) */
.service-booking-cta-section {
    background: #080808;
    border-top: none;
    border-bottom: none;
    padding: 40px 0 95px 0;
    position: relative;
    scroll-margin-top: 80px;
}
.resv-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 10px;
}
.resv-header-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}
.resv-header-title {
    font-family: 'Outfit', sans-serif;
    font-size: clamp(1.5rem, 2.4vw, 1.95rem);
    font-weight: 700;
    color: #ffffff;
    margin: 0;
    line-height: 1.15;
}
.resv-breadcrumb {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.82rem;
    color: #64748b;
    padding-bottom: 18px;
    margin-bottom: 26px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: center;
    gap: 8px;
}
.resv-breadcrumb a {
    color: #94a3b8;
    text-decoration: none;
}
.resv-breadcrumb a:hover {
    color: #ffffff;
}
.resv-breadcrumb span.current {
    color: #e2e8f0;
    font-weight: 600;
}
.resv-field-label {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.82rem;
    font-weight: 600;
    color: #cbd5e1;
    margin-bottom: 8px;
    display: block;
}
.resv-inline-grid {
    display: grid;
    grid-template-columns: 1.4fr 1.3fr 0.9fr 1fr 0.75fr;
    gap: 14px;
    align-items: end;
}
.resv-control[type="date"] {
    color-scheme: dark;
}
.resv-slots-box {
    margin-top: 28px;
    padding-top: 24px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    display: none;
}
.resv-slots-box.show {
    display: block;
    animation: fadeInSlot 0.25s ease;
}
@keyframes fadeInSlot {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}
.resv-slot-card {
    background: #0b0b0f;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 14px;
    padding: 18px;
    height: 100%;
    display: flex;
    flex-direction: column;
    gap: 10px;
    transition: border-color 0.25s ease, transform 0.25s ease;
}
.resv-slot-card:hover {
    border-color: rgba(255, 255, 255, 0.28);
    transform: translateY(-2px);
}
.resv-slot-card.is-full {
    opacity: 0.45;
}
@media (max-width: 991px) {
    .resv-inline-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 575px) {
    .resv-inline-grid {
        grid-template-columns: 1fr;
    }
}
.resv-control::placeholder {
    color: #64748b !important;
    opacity: 1;
}
.resv-control {
    background-color: #0b0b0f !important;
    border: 1px solid rgba(255, 255, 255, 0.14) !important;
    color: #f8fafc !important;
    border-radius: 10px !important;
    padding: 11px 14px !important;
    font-size: 0.88rem !important;
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.resv-control:focus {
    border-color: rgba(255, 255, 255, 0.45) !important;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.08) !important;
    outline: none;
}
.resv-control option {
    background: #121216;
    color: #ffffff;
}
.resv-submit-btn {
    width: 100%;
    padding: 11px 20px;
    border-radius: 10px;
    background: #ffffff;
    color: #08080a;
    border: 1px solid #ffffff;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.25s ease;
}
.resv-submit-btn:hover {
    background: #e2e8f0;
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(255, 255, 255, 0.16);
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
    .service-features-section {
        padding-top: 65px;
        padding-bottom: 65px;
    }
    .why-direct-item {
        padding: 10px 8px;
    }
    .why-icon-circle {
        width: 48px;
        height: 48px;
        font-size: 1.1rem;
        margin-bottom: 10px;
    }
    .why-feature-title {
        font-size: 0.96rem;
    }
    .why-feature-desc {
        font-size: 0.78rem;
    }
    .climax-services-section {
        padding-top: 65px;
        padding-bottom: 65px;
    }
    .service-packages-section {
        padding-top: 65px;
        padding-bottom: 65px;
    }
    .detailing-img-box {
        height: 200px;
    }
    .detailing-info-card {
        margin: -36px 12px 0 12px;
        padding: 18px 20px;
    }
    .service-trio-card {
        height: 240px;
    }
    .service-trio-card .top-trio-content {
        padding: 16px 16px;
    }
    .service-trio-card .top-trio-title {
        font-size: 1.15rem;
    }
    .service-booking-cta-section {
        padding: 40px 16px 80px 16px;
    }
}
</style>

<script>
    function selectPackageAndBook(serviceId) {
        const selectEl = document.getElementById('conceptServiceSelect');
        if (selectEl) {
            selectEl.value = String(serviceId);
        }
        const sectionEl = document.getElementById('sectionBookingReservation');
        if (sectionEl) {
            sectionEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        const carInput = document.getElementById('resvCarModel');
        if (carInput) {
            setTimeout(() => carInput.focus(), 450);
        }
    }

    async function handleConceptSearchSlots(e) {
        e.preventDefault();
        const dateVal = document.getElementById('resvDate').value;
        const carVal = document.getElementById('resvCarModel').value || 'Supercar';
        const plateVal = (document.getElementById('resvPlate').value || '-').toUpperCase();
        const btn = document.getElementById('btnSubmitConcept');

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const res = await fetch(`{{ route('service.slots') }}?date=${encodeURIComponent(dateVal)}`);
            const data = await res.json();

            const formattedDate = new Date(dateVal + 'T00:00:00').toLocaleDateString('id-ID', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });

            document.getElementById('resvSlotsTitle').innerText = 'Jadwal Tersedia — ' + formattedDate;
            document.getElementById('resvSlotsSubtitle').innerText = `Unit: ${carVal} (${plateVal}) • Pilih jam kedatangan di bawah ini`;

            const grid = document.getElementById('resvSlotsGrid');
            grid.innerHTML = (data.slots || []).map(slot => {
                const isFull = slot.left <= 0;
                const badgeStyle = isFull
                    ? 'background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.35);'
                    : (slot.left === 1
                        ? 'background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35);'
                        : 'background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.35);');

                const badgeText = isFull ? 'Penuh' : `Sisa ${slot.left} Slot`;

                return `
                    <div class="col-6 col-md-3">
                        <div class="resv-slot-card ${isFull ? 'is-full' : ''}">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="font-outfit fw-bold text-white fs-5">${slot.label}</span>
                                <span class="badge font-monospace" style="${badgeStyle} font-size: 0.7rem;">${badgeText}</span>
                            </div>
                            <small class="text-white-50">${slot.bay}</small>
                            <button type="button" class="resv-submit-btn mt-auto py-2" style="font-size: 0.84rem;"
                                ${isFull ? 'disabled' : ''}
                                onclick="confirmSlotBooking('${slot.time}', '${slot.label}', '${formattedDate}', this)">
                                ${isFull ? 'Slot Penuh' : 'Booking Jam Ini'}
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            const box = document.getElementById('resvSlotsBox');
            box.classList.add('show');
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } catch (err) {
            alert('Gagal mengecek ketersediaan jadwal. Silakan coba lagi.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Search';
        }
    }

    const isCustomerLoggedIn = @json(Auth::guard('customer')->check());

    async function confirmSlotBooking(timeValue, timeLabel, dateLabel, btnEl) {
        if (!isCustomerLoggedIn) {
            if (typeof window.requireCustomerAuth === 'function') {
                window.requireCustomerAuth('melakukan Booking Servis');
            } else {
                window.location.href = @json(route('login')) + '?redirect=' + encodeURIComponent(window.location.href);
            }
            return;
        }

        const serviceId = document.getElementById('conceptServiceSelect').value;
        const carModel = document.getElementById('resvCarModel').value;
        const plate = document.getElementById('resvPlate').value;
        const dateVal = document.getElementById('resvDate').value;

        if (!serviceId) {
            alert('Silakan pilih Paket Servis terlebih dahulu.');
            return;
        }

        const origText = btnEl.innerHTML;
        btnEl.disabled = true;
        btnEl.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

        try {
            const res = await fetch(`{{ route('service.booking.inline') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    service_id: serviceId,
                    car_model: carModel,
                    police_number: plate,
                    schedule_date: dateVal,
                    schedule_time: timeValue,
                    service_location: 'Climax Flagship BSD',
                    complaint: (document.getElementById('resvComplaint')?.value || '').trim()
                })
            });

            if (res.status === 401) {
                btnEl.disabled = false;
                btnEl.innerHTML = origText;
                if (typeof window.requireCustomerAuth === 'function') {
                    window.requireCustomerAuth('melakukan Booking Servis');
                } else {
                    window.location.href = @json(route('login')) + '?redirect=' + encodeURIComponent(window.location.href);
                }
                return;
            }

            const data = await res.json();

            if (!res.ok) {
                alert(data.message || 'Gagal melakukan booking.');
                btnEl.disabled = false;
                btnEl.innerHTML = origText;
                return;
            }

            const alertBox = document.getElementById('bookingConceptAlert');
            alertBox.innerHTML = `<i class="fa-solid fa-circle-check me-2"></i><strong>Reservasi Berhasil!</strong> Jadwal servis Anda pada <strong>${dateLabel}</strong> pukul <strong>${timeLabel}</strong> sudah masuk ke sistem Admin.`;
            alertBox.classList.remove('d-none');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            // Refresh real slot availability immediately
            handleConceptSearchSlots(new Event('submit'));
        } catch (err) {
            alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
            btnEl.disabled = false;
            btnEl.innerHTML = origText;
        }
    }
</script>
@endsection
