@extends('customer.layout')

@section('content')
<style>
    .about-page-wrap {
        background-color: #070709;
        color: #ffffff;
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* Hero Banner */
    .about-hero {
        position: relative;
        min-height: 72vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #050507;
        background-image: url('https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=1920&auto=format&fit=crop');
        background-size: cover;
        background-position: center 35%;
        padding: 130px 24px 80px;
        overflow: hidden;
    }

    .about-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(7, 7, 9, 0.45) 0%, rgba(7, 7, 9, 0.75) 60%, #070709 100%);
        pointer-events: none;
    }

    .about-hero-content {
        position: relative;
        z-index: 2;
        max-width: 860px;
        text-align: center;
        margin: 0 auto;
    }

    .about-badge {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.28em;
        text-transform: uppercase;
        color: #ffffff;
        opacity: 0.85;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        padding: 6px 18px;
        border-radius: 9999px;
    }

    .about-hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(2.4rem, 5.2vw, 4.4rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.08;
        text-transform: uppercase;
        margin-bottom: 22px;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.8);
    }

    .about-hero-sub {
        font-size: clamp(1rem, 1.4vw, 1.22rem);
        line-height: 1.7;
        color: #94a3b8;
        max-width: 680px;
        margin: 0 auto 34px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.9);
    }

    /* Narrative Section */
    .about-narrative-sec {
        padding: 90px 0 100px;
        position: relative;
        background: #070709;
    }

    .about-section-tag {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    .about-section-heading {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.9rem, 3.2vw, 2.7rem);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: -0.01em;
        line-height: 1.15;
        margin-bottom: 24px;
        color: #ffffff;
    }

    .about-lead-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #e2e8f0;
        margin-bottom: 20px;
    }

    .about-body-text {
        font-size: 0.96rem;
        line-height: 1.8;
        color: #94a3b8;
        margin-bottom: 28px;
    }

    /* Pillars Grid */
    .about-pillars-sec {
        padding: 90px 0;
        background: #0b0b0e;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    .about-pillar-card {
        background: #111116;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        padding: 38px 30px;
        height: 100%;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .about-pillar-card:hover {
        border-color: rgba(255, 255, 255, 0.22);
        transform: translateY(-5px);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.5);
    }

    .about-pillar-num {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.15em;
        color: #64748b;
        margin-bottom: 18px;
    }

    .about-pillar-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        color: #ffffff;
        margin-bottom: 22px;
        transition: all 0.3s ease;
    }

    .about-pillar-card:hover .about-pillar-icon {
        background: #ffffff;
        color: #070709;
        transform: scale(1.08);
    }

    .about-pillar-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        margin-bottom: 12px;
        color: #ffffff;
    }

    .about-pillar-desc {
        color: #94a3b8;
        font-size: 0.9rem;
        line-height: 1.65;
        margin-bottom: 0;
    }

    /* Stats Bar */
    .about-stats-sec {
        padding: 70px 0;
        background: #070709;
    }

    .about-stat-item {
        text-align: center;
        padding: 20px;
    }

    .about-stat-num {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(2.4rem, 4vw, 3.4rem);
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.02em;
        line-height: 1;
        margin-bottom: 8px;
    }

    .about-stat-label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.76rem;
        font-weight: 600;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #64748b;
    }

    /* CTA Section */
    .about-cta-sec {
        padding: 100px 0 110px;
        background: linear-gradient(180deg, #070709 0%, #0f1016 100%);
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        text-align: center;
    }

    .about-cta-card {
        max-width: 740px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .about-btn-primary {
        background: #ffffff;
        color: #070709;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 14px 34px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.25s ease;
    }

    .about-btn-primary:hover {
        background: #f1f5f9;
        color: #000000;
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(255, 255, 255, 0.2);
    }

    .about-btn-outline {
        background: transparent;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.22);
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 14px 34px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.25s ease;
    }

    .about-btn-outline:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: #ffffff;
        color: #ffffff;
        transform: translateY(-2px);
    }
</style>

<div class="about-page-wrap">

    <!-- Hero Banner -->
    <section class="about-hero">
        <div class="about-hero-overlay"></div>
        <div class="about-hero-content">
            <div class="about-badge">
                <i class="fa-solid fa-gem"></i> THE WORLD OF CLIMAX SPORT
            </div>
            <h1 class="about-hero-title">
                WHERE EXCELLENCE<br>MEETS PASSION
            </h1>
            <p class="about-hero-sub">
                Pusat kurasi kendaraan super luxury dan hypercar terlengkap di Indonesia. Menghadirkan standar otomotif tertinggi dengan integritas pabrikan internasional.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('home') }}#collection" class="about-btn-primary">
                    <span>Lihat Koleksi Supercar</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="{{ route('test-drive.index') }}" class="about-btn-outline">
                    <i class="fa-solid fa-flag-checkered"></i>
                    <span>VIP Test Drive</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Narrative Section -->
    <section class="about-narrative-sec">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-12 col-lg-6">
                    <div class="about-section-tag">HERITAGE &amp; VISION</div>
                    <h2 class="about-section-heading">
                        MENGINSPIRASI KEPEMILIKAN MOBIL PERFORMA TINGGI
                    </h2>
                    <p class="about-lead-text">
                        Didirikan di Jakarta, Climax Sport hadir untuk menjawab dahaga para antusias dan kolektor mobil akan kurasi kendaraan eksotis dengan keaslian 100% dan legalitas CBU resmi tanpa kompromi.
                    </p>
                    <p class="about-body-text">
                        Kami tidak sekadar menjual supercar; kami membangun ekosistem kepemilikan terpadu. Mulai dari alokasi unit edisi terbatas pabrikan ternama dunia, konsultasi leasing dan asuransi eksklusif, hingga fasilitas purnajual bersertifikasi internasional dan suku cadang asli langsung dari Jerman, Italia, dan Inggris.
                    </p>
                    <div class="d-flex align-items-center gap-4 pt-2">
                        <div>
                            <div class="font-outfit fw-bold text-white fs-5">JAKARTA HQ</div>
                            <div class="text-secondary small">PIK &amp; BSD City Showroom</div>
                        </div>
                        <div style="width: 1px; height: 36px; background: rgba(255,255,255,0.12);"></div>
                        <div>
                            <div class="font-outfit fw-bold text-white fs-5">INTERNATIONAL CBU</div>
                            <div class="text-secondary small">Direct Manufacturer Allocation</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="position-relative rounded-4 overflow-hidden shadow-2xl" style="border: 1px solid rgba(255,255,255,0.12);">
                        <img src="https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?q=80&w=1200&auto=format&fit=crop" alt="Climax Sport Showroom" class="img-fluid w-100" style="object-fit: cover; min-height: 420px;">
                        <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background: linear-gradient(180deg, transparent 0%, rgba(7,7,9,0.95) 100%);">
                            <div class="font-jetbrains text-white-50 text-uppercase small" style="letter-spacing: 0.15em;">FLAGSHIP SHOWROOM</div>
                            <div class="font-outfit fw-bold text-white fs-5">Climax Sport Private Client Suite</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4 Pillars Section -->
    <section class="about-pillars-sec">
        <div class="container">
            <div class="text-center max-w-xl mx-auto mb-5">
                <div class="about-section-tag">THE 4 PILLARS</div>
                <h2 class="about-section-heading">KEUNGGULAN UTAMA KAMI</h2>
                <p class="text-secondary" style="font-size: 0.95rem; max-width: 560px; margin: 0 auto;">
                    Dedikasi kami untuk memberikan pengalaman kepemilikan supercar terlengkap dan terpercaya di Indonesia.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="about-pillar-card">
                        <div class="about-pillar-num">01 / MARQUES</div>
                        <div class="about-pillar-icon">
                            <i class="fa-solid fa-car-side"></i>
                        </div>
                        <h3 class="about-pillar-title">Curated Collection</h3>
                        <p class="about-pillar-desc">
                            Kurasi unit supercar &amp; hypercar dari Ferrari, Lamborghini, Porsche, McLaren, Mercedes-AMG, dan BMW M dengan riwayat terverifikasi.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="about-pillar-card">
                        <div class="about-pillar-num">02 / WORKSHOP</div>
                        <div class="about-pillar-icon">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <h3 class="about-pillar-title">Master Clinic</h3>
                        <p class="about-pillar-desc">
                            Bengkel spesialis sasis rendah dengan lift hidraulis khusus, scanner diagnosis pabrikan OEM resmi, dan mekanik berlisensi.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="about-pillar-card">
                        <div class="about-pillar-num">03 / PARTS</div>
                        <div class="about-pillar-icon">
                            <i class="fa-solid fa-gears"></i>
                        </div>
                        <h3 class="about-pillar-title">Genuine OEM Parts</h3>
                        <p class="about-pillar-desc">
                            Jaminan keaslian 100% komponen suku cadang pabrikan langsung dengan garansi resmi dan pengiriman presisi internasional.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="about-pillar-card">
                        <div class="about-pillar-num">04 / CONCIERGE</div>
                        <div class="about-pillar-icon">
                            <i class="fa-solid fa-handshake-simple"></i>
                        </div>
                        <h3 class="about-pillar-title">VIP Concierge</h3>
                        <p class="about-pillar-desc">
                            Layanan privat 24/7 untuk pemesanan slot track day sirkuit, reservasi VIP test drive, dan konsultasi unit kolektor.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Showroom Numbers / Stats -->
    <section class="about-stats-sec">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-lg-3">
                    <div class="about-stat-item">
                        <div class="about-stat-num">150+</div>
                        <div class="about-stat-label">Supercars Curated</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="about-stat-item">
                        <div class="about-stat-num">6</div>
                        <div class="about-stat-label">Elite Marques</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="about-stat-item">
                        <div class="about-stat-num">100%</div>
                        <div class="about-stat-label">Factory Certified</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="about-stat-item">
                        <div class="about-stat-num">24/7</div>
                        <div class="about-stat-label">Client Concierge</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="about-cta-sec">
        <div class="container">
            <div class="about-cta-card">
                <div class="about-badge mb-3">VISIT OUR SHOWROOM</div>
                <h2 class="about-section-heading mb-3">RASAKAN PRESTISE OTOMOTIF TERBAIK</h2>
                <p class="text-secondary mb-4" style="font-size: 1.05rem; line-height: 1.7;">
                    Jadwalkan kunjungan privat Anda ke showroom Climax Sport atau konsultasikan unit impian Anda bersama tim spesialis kami hari ini.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('home') }}#collection" class="about-btn-primary">
                        <span>Jelajahi Koleksi</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('home') }}#dealer-section" class="about-btn-outline">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Lokasi Showroom</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
