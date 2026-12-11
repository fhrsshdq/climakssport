@extends('customer.layout')

@section('content')
<!-- Tailwind CSS for Porsche/Dark Luxury Styling -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                fontFamily: {
                    outfit: ['Outfit', 'sans-serif'],
                    inter: ['Inter', 'sans-serif'],
                },
                colors: {
                    porsche: {
                        black: '#050507',
                        card: '#0f0f13',
                        border: 'rgba(255, 255, 255, 0.12)',
                    }
                }
            }
        }
    }
</script>

<style>
    /* ========================================================== */
    /* BRAND HERO SECTION (Exact Match to Homepage .porsche-hero) */
    /* ========================================================== */
    .brand-hero-section {
        position: relative;
        height: 100vh;
        height: 100dvh;
        min-height: 100vh;
        min-height: 100dvh;
        display: flex;
        align-items: flex-end;
        padding-bottom: 75px;
        overflow: hidden;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        background-color: #0a0a0a;
    }

    @media (max-width: 768px) {
        .brand-hero-section {
            padding-bottom: 55px;
        }
    }

    .brand-hero-video-bg {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        height: 100%;
        z-index: 1;
        transform: translate(-50%, -50%);
        object-fit: cover;
        opacity: 1.0;
        filter: brightness(0.82) contrast(1.12);
    }

    .brand-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(180deg, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.15) 45%, rgba(10,10,10,0.96) 100%);
        z-index: 2;
    }

    /* Enforce exact Bootstrap 5 container behavior inside hero (neutralizing any Tailwind container overrides) */
    .brand-hero-section .container {
        position: relative;
        z-index: 3;
        width: 100% !important;
        padding-right: var(--bs-gutter-x, 0.75rem) !important;
        padding-left: var(--bs-gutter-x, 0.75rem) !important;
        margin-right: auto !important;
        margin-left: auto !important;
    }
    @media (min-width: 576px) {
        .brand-hero-section .container { max-width: 540px !important; }
    }
    @media (min-width: 768px) {
        .brand-hero-section .container { max-width: 720px !important; }
    }
    @media (min-width: 992px) {
        .brand-hero-section .container { max-width: 960px !important; }
    }
    @media (min-width: 1200px) {
        .brand-hero-section .container { max-width: 1140px !important; }
    }
    @media (min-width: 1400px) {
        .brand-hero-section .container { max-width: 1320px !important; }
    }

    .brand-hero-section .hero-caption-wrap {
        max-width: 860px;
    }

    /* Exact Porsche Headline from home.blade.php */
    .brand-hero-section .hero-porsche-headline {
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

    /* Exact Minimalist Dark Button from home.blade.php */
    .brand-hero-section .btn-discover-more {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #232326;
        color: #ffffff !important;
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
        text-decoration: none !important;
        transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
    }

    .btn-pill-hover:hover {
        background: rgba(45, 45, 50, 0.95) !important;
        border-color: rgba(255, 255, 255, 0.35) !important;
        color: #ffffff !important;
        transform: translateY(-2px);
    }

    .brand-hero-section .btn-discover-more:hover {
        background: #343438;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.35);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.7);
    }

    /* Floating Sound Toggle Pill (Bottom Right - Matches Home Page Exactly) */
    .brand-hero-section .hero-sound-pill {
        position: absolute;
        bottom: 35px;
        right: 35px;
        z-index: 10;
        background: rgba(20, 20, 22, 0.8);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #ffffff;
        padding: 9px 18px;
        border-radius: 30px;
        font-size: 0.78rem;
        font-weight: 500;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .brand-hero-section .hero-sound-pill:hover {
        background: rgba(45, 45, 50, 0.95);
        border-color: rgba(255, 255, 255, 0.35);
        transform: translateY(-2px);
    }

    .brand-hero-section .hero-sound-pill.active {
        background: rgba(255, 255, 255, 0.95);
        color: #0a0a0a;
        border-color: #ffffff;
        box-shadow: 0 0 18px rgba(255, 255, 255, 0.35);
    }

    /* Custom styling for Porsche 2-Column Cinematic Cards (Matching Screenshot) */
    .porsche-showcase-card {
        position: relative;
        height: 480px;
        border-radius: 26px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background-color: #0d0d11;
        transition: all 0.45s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .porsche-showcase-card:hover {
        border-color: rgba(255, 255, 255, 0.35);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.85);
        transform: translateY(-4px);
    }

    .porsche-card-bg-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
        z-index: 1;
    }

    .porsche-showcase-card:hover .porsche-card-bg-img {
        transform: scale(1.06);
    }

    /* Cinematic Gradient Vignette: Dark at top for title, dark at bottom for specs */
    .porsche-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, 
            rgba(0,0,0,0.82) 0%, 
            rgba(0,0,0,0.15) 28%, 
            rgba(0,0,0,0.15) 50%, 
            rgba(0,0,0,0.78) 78%, 
            rgba(5,5,8,0.96) 100%
        );
        z-index: 2;
    }

    /* Top Prominent Wordmark (Matching 911 & 718 Typography) */
    .porsche-model-wordmark {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(2.4rem, 4.2vw, 3.6rem);
        font-weight: 900;
        letter-spacing: -0.03em;
        line-height: 1;
        color: #ffffff;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.95), 0 1px 3px rgba(0,0,0,0.8);
        text-transform: uppercase;
    }

    /* Glass pill badge */
    .glass-badge {
        background: rgba(20, 20, 24, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #e5e5ea;
    }

    /* Action button */
    .btn-card-explore {
        background: rgba(30, 30, 35, 0.85);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        transition: all 0.25s ease;
    }

    .btn-card-explore:hover {
        background: #ffffff;
        color: #000000;
        border-color: #ffffff;
        transform: scale(1.03);
    }

    /* Reference Card & Dynamic Hover Text (Luxury Dark Theme) */
    .model-card-item {
        background-color: #121217;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
        transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1), 
                    border-color 0.35s ease, 
                    box-shadow 0.35s ease;
    }
    .model-card-item:hover {
        border-color: rgba(255, 255, 255, 0.35);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.9);
        transform: translateY(-4px);
    }

    .brand-filter-pill {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 0.82rem !important;
        font-weight: 400 !important;
        line-height: 1 !important;
        height: 38px !important;
        padding: 0 20px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 9999px !important;
        background: transparent !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        color: #9ca3af !important;
        text-transform: capitalize !important;
        letter-spacing: 0.2px !important;
        transition: all 0.2s ease !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        text-decoration: none !important;
    }
    .brand-filter-pill:hover {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.3) !important;
    }
    .brand-filter-pill.active {
        background: #ffffff !important;
        color: #111111 !important;
        border-color: #ffffff !important;
        font-weight: 500 !important;
        box-shadow: none !important;
    }

    .brand-search-wrap {
        height: 38px !important;
        background: #212125 !important;
        border: 1px solid rgba(255, 255, 255, 0.06) !important;
        border-radius: 9999px !important;
        display: flex !important;
        align-items: center !important;
        position: relative !important;
        transition: all 0.2s ease !important;
    }
    .brand-search-wrap:focus-within {
        background: #27272c !important;
        border-color: rgba(255, 255, 255, 0.18) !important;
    }
    .brand-search-input {
        background: transparent !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        color: #ffffff !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
        font-size: 0.82rem !important;
        font-weight: 400 !important;
        width: 100% !important;
        padding-left: 36px !important;
        padding-right: 32px !important;
    }
    .brand-search-input::placeholder {
        color: #8e8e93 !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }
    .model-card-item .card-hover-default {
        opacity: 1;
        transform: translateX(0);
        transition: opacity 0.28s ease, transform 0.28s ease;
    }
    .model-card-item:hover .card-hover-default {
        opacity: 0;
        pointer-events: none;
        transform: translateX(4px);
    }
    .model-card-item .card-hover-action {
        opacity: 0;
        pointer-events: none;
        transform: translateX(4px);
        transition: opacity 0.28s ease, transform 0.28s ease;
    }
    .model-card-item:hover .card-hover-action {
        opacity: 1;
        pointer-events: auto;
        transform: translateX(0);
    }
    .model-card-item .card-hover-action i {
        transition: transform 0.25s ease;
    }
    .model-card-item:hover .card-hover-action i {
        transform: translateX(4px);
    }

    /* Text shadow for hero readability on bright background */
    .brand-hero-section h1,
    .brand-hero-section h2,
    .brand-hero-section h3 {
        text-shadow: 0 2px 20px rgba(0,0,0,0.9), 0 4px 40px rgba(0,0,0,0.7);
    }

    .brand-hero-section p,
    .brand-hero-section blockquote,
    .brand-hero-section nav,
    .brand-hero-section span {
        text-shadow: 0 1px 10px rgba(0,0,0,0.85);
    }

    

</style>

<!-- Brand Header Banner (Matches Homepage .porsche-hero Exactly in Position, Font & Layout) -->
<section class="brand-hero-section">
    @php
        $heroPoster = $brand->hero_img
            ?: ($brand->cover_image
            ?: 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1600&auto=format&fit=crop');
        $heroVideoSrc = !empty($brand->video_source)
            ? $brand->video_source
            : (!empty($brand->video_url) ? $brand->video_url : null);
    @endphp
    @if($heroVideoSrc)
        <!-- Background Video Dinamis per Brand -->
        <video autoplay loop muted playsinline id="brandHeroVideo"
               class="brand-hero-video-bg"
               poster="{{ $heroPoster }}">
            <source src="{{ $heroVideoSrc }}" type="video/mp4">
        </video>
    @else
        <!-- Background Gambar Hero Banner Penuh Layar -->
        <img src="{{ $heroPoster }}"
             alt="{{ $brand->name }} Showroom Banner"
             class="brand-hero-video-bg"
             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1600&auto=format&fit=crop';">
    @endif
    <div class="brand-hero-overlay"></div>

    

    <!-- BOTTOM HERO: Matches home.blade.php .porsche-hero Exactly -->
    <div class="container">
        <div class="hero-caption-wrap">
            <h1 class="hero-porsche-headline">
                {!! $brand->headline ?? ("Driven by the love<br>for " . e($brand->name) . ".") !!}
            </h1>
            <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3">
                <a href="#brand-catalog" class="btn-discover-more">
                    Discover more
                </a>
                <span class="badge rounded-pill font-monospace d-inline-flex align-items-center"
                      style="background: rgba(20,20,24,0.75); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(255,255,255,0.18); color: #e2e8f0; font-weight: 500; font-size: 0.8rem; padding: 12px 18px; border-radius: 30px; letter-spacing: 0.5px;">
                    <i class="fa-solid fa-car me-2 text-secondary"></i> {{ count($kendaraans) }} Model
                </span>
                <a href="{{ route('home') }}#collection"
                   class="btn-pill-hover text-decoration-none text-light font-monospace text-uppercase d-inline-flex align-items-center"
                   style="background: rgba(20,20,24,0.75); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(255,255,255,0.18); padding: 12px 20px; border-radius: 30px; font-size: 0.8rem; letter-spacing: 0.5px; transition: all 0.25s ease;">
                    <i class="fa-solid fa-arrow-left me-2" style="font-size: 11px;"></i> Semua Brand
                </a>
            </div>
        </div>
    </div>

    <!-- Minimalist Floating Sound Pill in Bottom-Right (Matches Home Page Exactly) -->
    <button type="button" id="brandSoundToggleBtn" class="hero-sound-pill" onclick="toggleBrandHeroSound()" title="Aktifkan Suara Mesin / Audio Video">
        <i id="brandSoundIcon" class="fa-solid fa-volume-xmark"></i>
        <span id="brandSoundText">Sound OFF</span>
    </button>
</section>




<!-- CATALOG SECTION (Luxury Dark Theme) -->
<section class="py-12 bg-[#0a0a0c] min-h-[70vh] border-t border-white/10" id="brand-catalog" style="scroll-margin-top: 85px; background-color: #0a0a0c;">
    <div class="container mx-auto px-4 lg:px-8">

        <!-- Filter & Search Bar (Exact Match to User Reference Screenshot) -->
        <div class="mb-8">
            <div class="d-flex align-items-center gap-2 w-100 flex-nowrap" style="gap: 8px;">
                <!-- 1. Active "Semua Model" Button -->
                <button type="button"
                        class="brand-filter-pill active"
                        data-cat="all" onclick="filterCategoryGrid('all', this)">
                    Semua Model
                </button>

                <!-- 2. Inactive Category Buttons -->
                @foreach($categories as $c)
                    <button type="button"
                            class="brand-filter-pill"
                            data-cat="{{ Str::slug($c->name) }}" onclick="filterCategoryGrid('{{ Str::slug($c->name) }}', this)">
                        {{ Str::title(strtolower($c->name)) }}
                    </button>
                @endforeach

                <!-- 3. Search Bar (Takes all remaining width to right edge, matching reference) -->
                <div class="brand-search-wrap flex-grow-1" style="flex: 1 1 auto; min-width: 180px;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; color: #9ca3af; font-size: 12px; pointer-events: none;"></i>
                    <input type="text"
                           id="brandSearchInput"
                           class="brand-search-input"
                           oninput="searchModelGrid()"
                           placeholder="Cari model {{ $brand->name }}...">
                    <button type="button"
                            id="clearSearchBtn"
                            onclick="clearBrandSearch()"
                            class="text-neutral-400 hover-white"
                            style="position: absolute; right: 12px; background: none; border: none; font-size: 11px; cursor: pointer; display: none; padding: 0;">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </button>
                </div>
            </div>
            <span id="gridVisibleCount" class="d-none"></span>
        </div>

        <!-- ============================================================ -->
        <!-- 3-COLUMN CARDS GRID (Reference Style)                         -->
        <!-- ============================================================ -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" id="modelsGridContainer">
            @forelse($kendaraans as $car)
                @php
                    $catSlug = Str::slug($car->kategori->name ?? 'supercar');
                    $imgUrl = $car->image_url;
                @endphp

                <!-- Card Item - Full Image Style with Dynamic Hover Swap -->
                <a id="car-card-{{ $car->id }}"
                   href="{{ route('car.show', $car->id) }}"
                   class="model-card-item group cursor-pointer rounded-2xl overflow-hidden relative transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl block text-decoration-none"
                   style="aspect-ratio: 4/3; background: #121217; border: 1px solid rgba(255,255,255,0.12); box-shadow: 0 4px 20px rgba(0,0,0,0.6);"
                   data-cat="{{ $catSlug }}"
                   data-name="{{ strtolower($car->name) }}"
                   data-model="{{ strtolower($car->model) }}"
                   data-engine="{{ strtolower($car->engine ?? '') }}"
                   title="Lihat Detail {{ $car->name }}">

                    <!-- Full Background Image -->
                    <img src="{{ $imgUrl }}" alt="{{ $car->name }}"
                         class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=800&auto=format&fit=crop';">

                    <!-- Gradient Overlay: Bottom for text readability -->
                    <div class="absolute inset-0 pointer-events-none" style="background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.65) 28%, rgba(0,0,0,0.20) 55%, transparent 75%);"></div>

                    <!-- BOTTOM: Content Overlay matching SS 2 Reference -->
                    <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5 z-10">
                        <!-- Row 1: Car Name (Full Card Width, Bold White, Truncated if needed) -->
                        <h3 class="font-outfit font-bold text-white text-base sm:text-lg leading-tight truncate drop-shadow-lg group-hover:text-neutral-100 transition-colors mb-0">
                            {{ $car->name }}
                        </h3>

                        <!-- Row 2: Engine/Model Specs (Left) & Category Tag (Right) -->
                        <div class="flex items-center justify-between gap-3 mt-1 sm:mt-1.5">
                            <!-- Left: Engine / Model Spec (Truncates cleanly with ellipsis) -->
                            <p class="min-w-0 flex-1 text-xs text-neutral-300 truncate drop-shadow mb-0">
                                {{ $car->model ?? ($car->engine ? $car->engine : 'Supercar Collection') }}
                            </p>

                            <!-- Right: Category Tag (Uppercase Monospace Tracking) -->
                            <div class="flex-shrink-0 text-right min-w-[85px] relative flex items-center justify-end pl-2">
                                <!-- Normal state: Category Badge -->
                                <span class="card-hover-default text-[10px] sm:text-[11px] font-mono uppercase tracking-wider text-neutral-300 drop-shadow whitespace-nowrap">
                                    {{ $car->kategori->name ?? 'SUPERCAR' }}
                                </span>

                                <!-- Hover state: Lihat Detail -->
                                <span class="card-hover-action absolute right-0 text-[11px] sm:text-xs font-outfit font-bold text-white inline-flex items-center gap-1.5 whitespace-nowrap drop-shadow-lg">
                                    Lihat Detail <i class="fa-solid fa-arrow-right-long text-[10px] ms-0.5"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                </a>

            @empty
                <!-- Empty State -->
                <div class="col-span-1 sm:col-span-2 lg:col-span-3 text-center py-16">
                    <div class="max-w-md mx-auto bg-[#121216] border border-white/10 rounded-2xl p-8 shadow-2xl">
                        <i class="fa-solid fa-car-tunnel text-4xl text-neutral-500 mb-4 block"></i>
                        <h4 class="text-white font-outfit font-bold uppercase text-lg mb-2">Belum Ada Unit {{ $brand->name }}</h4>
                        <p class="text-neutral-400 text-xs mb-6">Unit untuk brand ini sedang dalam proses alokasi pengiriman CBU resmi Eropa. Hubungi Sales Executive untuk reservasi alokasi khusus.</p>
                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Climax Sport, saya ingin alokasi indent supercar ' . $brand->name) }}" target="_blank" class="inline-flex items-center gap-2 bg-white text-black font-outfit font-bold text-xs uppercase px-5 py-2.5 rounded-full hover:bg-neutral-200 transition-colors">
                            <i class="fa-brands fa-whatsapp text-emerald-600"></i> Tanya Kuota Indent CBU
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</section>

<!-- MODAL DETAIL LENGKAP & SPESIFIKASI MOBIL (UNTUK CS & CUSTOMER) -->
<div class="modal fade" id="carDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content bg-[#111115] text-white border-neutral-800 shadow-2xl">
            <div class="modal-header border-neutral-800 py-3 px-4 bg-[#0c0c0f]">
                <div>
                    <span id="detailCarBrand" class="text-neutral-400 font-mono text-xs uppercase tracking-wider">MERCEDES-BENZ</span>
                    <h3 id="detailCarTitle" class="modal-title font-outfit uppercase text-white font-bold text-lg sm:text-xl mb-0">MODEL TITLE</h3>
                </div>
                <div class="flex items-center gap-2">
                    <span id="detailCarStatusBadge" class="badge bg-emerald-600 text-white font-mono px-3 py-1.5 text-xs uppercase">READY SHOWROOM</span>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-4 sm:p-6 bg-[#0a0a0c]">
                <div class="row g-4">
                    <!-- Left: Car Image & Key Stats -->
                    <div class="col-lg-5">
                        <div class="relative rounded-xl overflow-hidden mb-4 border border-neutral-800 h-64 sm:h-72 bg-black">
                            <img id="detailCarImage" src="" alt="Car Image" class="w-full h-full object-cover">
                            <span id="detailCarPrice" class="absolute bottom-3 right-3 bg-white text-black font-outfit font-extrabold text-xs px-3 py-1.5 rounded shadow-lg">Rp 0 OTR</span>
                        </div>

                        <!-- 4 Spec Pillars -->
                        <div class="grid grid-cols-2 gap-2 mb-4">
                            <div class="bg-white/5 border border-white/10 rounded-lg p-2.5 text-center">
                                <span class="block text-[10px] text-neutral-400 font-mono uppercase">Tenaga Mesin</span>
                                <span class="block text-sm font-outfit font-bold text-white" id="detailModalPower">-</span>
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-lg p-2.5 text-center">
                                <span class="block text-[10px] text-neutral-400 font-mono uppercase">0-100 km/h</span>
                                <span class="block text-sm font-outfit font-bold text-white" id="detailModalAccel">-</span>
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-lg p-2.5 text-center">
                                <span class="block text-[10px] text-neutral-400 font-mono uppercase">Top Speed</span>
                                <span class="block text-sm font-outfit font-bold text-white" id="detailModalTopSpeed">-</span>
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-lg p-2.5 text-center">
                                <span class="block text-[10px] text-neutral-400 font-mono uppercase">Tahun Unit</span>
                                <span class="block text-sm font-outfit font-bold text-white" id="detailModalYear">2024</span>
                            </div>
                        </div>

                        <!-- VIP Perks -->
                        <div class="p-3.5 rounded-xl bg-white/[0.03] border border-white/[0.08] text-xs text-neutral-300 space-y-1.5">
                            <div class="font-mono text-white font-bold uppercase mb-2 flex items-center gap-1.5">
                                <i class="fa-solid fa-certificate text-yellow-500"></i> Layanan Resmi Climax Sport:
                            </div>
                            <div><i class="fa-solid fa-check text-emerald-400 mr-2"></i>Garansi Resmi Pabrikan &amp; Spareparts CBU</div>
                            <div><i class="fa-solid fa-check text-emerald-400 mr-2"></i>Towing VIP 24 Jam Emergency Jabodetabek</div>
                            <div><i class="fa-solid fa-check text-emerald-400 mr-2"></i>Dokumen Form A Resmi &amp; Faktur Lengkap</div>
                        </div>
                    </div>

                    <!-- Right: Technical Specs Table & Actions -->
                    <div class="col-lg-7 flex flex-col justify-between">
                        <div>
                            <ul class="nav nav-pills mb-3 border-b border-neutral-800 pb-2" id="carModalTabs" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link active py-2 px-3 text-xs font-semibold" id="tab-specs-btn" data-bs-toggle="pill" data-bs-target="#tab-specs" type="button"><i class="fa-solid fa-sliders mr-1.5"></i>Spesifikasi Lengkap</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link py-2 px-3 text-xs font-semibold" id="tab-desc-btn" data-bs-toggle="pill" data-bs-target="#tab-desc" type="button"><i class="fa-solid fa-file-lines mr-1.5"></i>Deskripsi &amp; Narasi</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link py-2 px-3 text-xs font-semibold" id="tab-features-btn" data-bs-toggle="pill" data-bs-target="#tab-features" type="button"><i class="fa-solid fa-wand-magic-sparkles mr-1.5"></i>Fitur Unggulan</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="carModalTabsContent">
                                <div class="tab-pane fade show active" id="tab-specs">
                                    <div class="table-responsive">
                                        <table class="table table-dark table-striped table-bordered border-neutral-800 text-xs mb-0 align-middle">
                                            <tbody>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase w-2/5">Mesin / Engine</th>
                                                    <td id="detailSpecEngine" class="font-bold text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Tenaga (Power)</th>
                                                    <td id="detailSpecPower" class="text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Torsi (Torque)</th>
                                                    <td id="detailSpecTorque" class="text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Akselerasi 0-100</th>
                                                    <td id="detailSpecAccel" class="text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Top Speed</th>
                                                    <td id="detailSpecTopSpeed" class="text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Transmisi</th>
                                                    <td id="detailSpecTransmission" class="text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Sistem Penggerak</th>
                                                    <td id="detailSpecDrive" class="text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Bahan Bakar</th>
                                                    <td id="detailSpecFuel" class="text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Kategori</th>
                                                    <td id="detailSpecCategory" class="text-white">-</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-neutral-400 font-mono uppercase">Simulasi DP 20%</th>
                                                    <td id="detailSpecDp" class="text-yellow-400 font-bold font-mono">-</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="tab-desc">
                                    <div class="p-4 rounded-xl bg-black border border-neutral-800 text-xs text-neutral-300 leading-relaxed" id="detailCarDesc">
                                        Deskripsi kendaraan akan tampil di sini.
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="tab-features">
                                    <div class="p-4 rounded-xl bg-black border border-neutral-800">
                                        <ul id="detailFeaturesList" class="space-y-2 text-xs text-neutral-300"></ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Action Buttons -->
                        <div class="mt-6 pt-4 border-t border-neutral-800 flex flex-col sm:flex-row gap-2">
                            <a id="detailWaBtn" href="#" target="_blank" class="flex-1 inline-flex items-center justify-center gap-2 bg-white text-black font-outfit font-bold text-xs uppercase py-2.5 rounded-lg hover:bg-neutral-200 transition-all">
                                <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i> Tanya Sales via WhatsApp
                            </a>
                            <button type="button" class="flex-1 inline-flex items-center justify-center gap-2 bg-neutral-900 border border-neutral-700 text-white font-outfit font-semibold text-xs uppercase py-2.5 rounded-lg hover:bg-neutral-800 transition-all" onclick="openTestDriveFromDetail()">
                                <i class="fa-solid fa-calendar-check text-xs"></i> Reservasi Test Drive
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Booking Test Drive -->
<div class="modal fade" id="testdrive-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-[#111115] text-white border-neutral-800">
            <div class="modal-header border-neutral-800 bg-[#0c0c0f]">
                <h5 class="modal-title font-outfit uppercase text-white font-bold text-sm sm:text-base flex items-center gap-2">
                    <i class="fa-solid fa-car text-white"></i> Reservasi VIP Test Drive
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-6 bg-[#0a0a0c]">
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih! Tim Sales Executive Climax Sport akan segera menghubungi Anda melalui WhatsApp untuk mengonfirmasi jadwal test drive.'); bootstrap.Modal.getInstance(document.getElementById('testdrive-modal')).hide();">
                    <div class="mb-3">
                        <label class="block text-xs font-mono uppercase text-neutral-400 mb-1">Nama Lengkap</label>
                        <input type="text" class="w-full bg-black border border-neutral-800 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-neutral-600" required placeholder="Contoh: Budi Santoso">
                    </div>
                    <div class="mb-3">
                        <label class="block text-xs font-mono uppercase text-neutral-400 mb-1">Nomor WhatsApp / HP</label>
                        <input type="tel" class="w-full bg-black border border-neutral-800 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-neutral-600" required placeholder="{{ config('services.whatsapp.local_number') }}">
                    </div>
                    <div class="mb-3">
                        <label class="block text-xs font-mono uppercase text-neutral-400 mb-1">Model Supercar Pilihan</label>
                        <select class="w-full bg-black border border-neutral-800 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-neutral-600" id="testDriveCarSelect" required>
                            <option value="">-- Pilih Model Supercar --</option>
                            @foreach($kendaraans as $cItem)
                                <option value="{{ $cItem->name }}">{{ $cItem->brand }} {{ $cItem->name }} — Rp {{ number_format($cItem->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-5">
                        <label class="block text-xs font-mono uppercase text-neutral-400 mb-1">Tanggal Kunjungan</label>
                        <input type="date" class="w-full bg-black border border-neutral-800 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-neutral-600" required min="{{ date('Y-m-d') }}">
                    </div>
                    <button type="submit" class="w-full bg-white hover:bg-neutral-200 text-black font-outfit font-bold text-xs uppercase tracking-wider py-3 rounded-lg transition-all shadow-md">
                        KIRIM PERMOHONAN TEST DRIVE
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let currentCatFilter = 'all';
    let currentDetailCarName = '';

    // ============================================
    // Brand Hero Video Sound Toggle (Matches Home)
    // ============================================
    let brandSoundOn = false;

    function toggleBrandHeroSound() {
        const video = document.getElementById('brandHeroVideo');
        const btn   = document.getElementById('brandSoundToggleBtn');
        const icon  = document.getElementById('brandSoundIcon');
        const text  = document.getElementById('brandSoundText');

        if (!video) return;

        brandSoundOn = !brandSoundOn;

        if (brandSoundOn) {
            video.muted = false;
            video.volume = 0.6;
            icon.className = 'fa-solid fa-volume-high';
            text.textContent = 'Sound ON';
            btn.classList.add('active');
        } else {
            video.muted = true;
            icon.className = 'fa-solid fa-volume-xmark';
            text.textContent = 'Sound OFF';
            btn.classList.remove('active');
        }
    }

    // Ensure video plays on page load
    document.addEventListener('DOMContentLoaded', function () {
        const video = document.getElementById('brandHeroVideo');
        if (video) {
            video.play().catch(() => { /* autoplay blocked, silent fail */ });
        }
    });

    // Filter by category in grid (White Theme)
    function filterCategoryGrid(catSlug, btn) {
        currentCatFilter = catSlug;
        document.querySelectorAll('.brand-filter-pill').forEach(p => {
            p.classList.remove('active');
            p.style.background = 'transparent';
            p.style.color = '#9ca3af';
            p.style.borderColor = 'rgba(255, 255, 255, 0.15)';
            p.style.fontWeight = '400';
        });
        if (btn) {
            btn.classList.add('active');
            btn.style.background = '#ffffff';
            btn.style.color = '#111111';
            btn.style.borderColor = '#ffffff';
            btn.style.fontWeight = '500';
        }
        applyGridFilters();
    }

    // Instant search in grid
    function searchModelGrid() {
        const input = document.getElementById('brandSearchInput');
        const clearBtn = document.getElementById('clearSearchBtn');
        if (clearBtn && input) {
            clearBtn.style.display = input.value.trim() ? 'block' : 'none';
        }
        applyGridFilters();
    }

    function clearBrandSearch() {
        const input = document.getElementById('brandSearchInput');
        if (input) {
            input.value = '';
            searchModelGrid();
            input.focus();
        }
    }

    function applyGridFilters() {
        const query = (document.getElementById('brandSearchInput')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.model-card-item');
        let visibleCount = 0;

        cards.forEach(card => {
            const cat = card.getAttribute('data-cat') || '';
            const name = card.getAttribute('data-name') || '';
            const model = card.getAttribute('data-model') || '';
            const engine = card.getAttribute('data-engine') || '';

            const matchCat = (currentCatFilter === 'all' || cat === currentCatFilter);
            const matchQuery = (query === '' || name.includes(query) || model.includes(query) || engine.includes(query));

            if (matchCat && matchQuery) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const countEl = document.getElementById('gridVisibleCount');
        if (countEl) {
            countEl.innerText = `${visibleCount} Model`;
        }
    }

    // Modal Details Popup
    function openCarDetailModal(car) {
        currentDetailCarName = car.name;
        
        document.getElementById('detailCarBrand').innerText = car.brand || 'SUPERCAR';
        document.getElementById('detailCarTitle').innerText = (car.brand + ' ' + car.name) || 'MODEL TITLE';
        document.getElementById('detailCarStatusBadge').innerText = car.status || 'READY SHOWROOM';
        
        const formattedPrice = 'Rp ' + Number(car.price || 0).toLocaleString('id-ID') + ' OTR';
        document.getElementById('detailCarPrice').innerText = formattedPrice;
        
        const imgEl = document.getElementById('detailCarImage');
        let imgUrl = car.image_url || car.image;
        if (imgUrl && !imgUrl.startsWith('http') && !imgUrl.startsWith('/')) {
            imgUrl = '{{ asset("") }}' + imgUrl;
        }
        imgEl.src = imgUrl || 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop';

        document.getElementById('detailModalPower').innerText = car.power || '-';
        document.getElementById('detailModalAccel').innerText = car.acceleration || '-';
        document.getElementById('detailModalTopSpeed').innerText = car.top_speed || '-';
        document.getElementById('detailModalYear').innerText = car.year || '2024';

        document.getElementById('detailSpecEngine').innerText = car.engine || car.model || '-';
        document.getElementById('detailSpecPower').innerText = car.power || '-';
        document.getElementById('detailSpecTorque').innerText = car.torque || '-';
        document.getElementById('detailSpecAccel').innerText = car.acceleration || '-';
        document.getElementById('detailSpecTopSpeed').innerText = car.top_speed || '-';
        document.getElementById('detailSpecTransmission').innerText = car.transmission || '-';
        document.getElementById('detailSpecDrive').innerText = car.drive_type || '-';
        document.getElementById('detailSpecFuel').innerText = car.fuel_type || '-';
        document.getElementById('detailSpecCategory').innerText = (car.kategori ? car.kategori.name : 'Supercar');

        const dpVal = Number(car.price || 0) * 0.2;
        document.getElementById('detailSpecDp').innerText = 'Rp ' + dpVal.toLocaleString('id-ID') + ' (DP 20%)';
        document.getElementById('detailCarDesc').innerText = car.description || 'Tidak ada deskripsi.';

        const featListEl = document.getElementById('detailFeaturesList');
        featListEl.innerHTML = '';
        let feats = car.features;
        if (typeof feats === 'string') {
            try { feats = JSON.parse(feats); } catch(e) { feats = [feats]; }
        }
        if (Array.isArray(feats) && feats.length > 0) {
            feats.forEach(f => {
                const li = document.createElement('li');
                li.innerHTML = `<i class="fa-solid fa-circle-check text-emerald-400 mr-2"></i><strong>${f}</strong>`;
                featListEl.appendChild(li);
            });
        } else {
            featListEl.innerHTML = '<li><i class="fa-solid fa-circle-check text-emerald-400 mr-2"></i>Spesifikasi standar pabrikan resmi Climax Sport.</li>';
        }

        const waMsg = encodeURIComponent(`Halo Climax Sport, saya berminat dan ingin konsultasi mengenai unit ${car.brand} ${car.name} (${car.model}) seharga ${formattedPrice}. Boleh minta rincian brosur dan simulasi angsuran OTR?`);
        document.getElementById('detailWaBtn').href = `https://wa.me/{{ config('services.whatsapp.number') }}?text=${waMsg}`;

        const firstTab = new bootstrap.Tab(document.getElementById('tab-specs-btn'));
        firstTab.show();

        new bootstrap.Modal(document.getElementById('carDetailModal')).show();
    }

    function openTestDriveForCar(carName) {
        const select = document.getElementById('testDriveCarSelect');
        if (select) {
            for (let i = 0; i < select.options.length; i++) {
                if (select.options[i].value.toLowerCase().includes(carName.toLowerCase()) || carName.toLowerCase().includes(select.options[i].value.toLowerCase())) {
                    select.selectedIndex = i;
                    break;
                }
            }
        }
        new bootstrap.Modal(document.getElementById('testdrive-modal')).show();
    }

    function openTestDriveFromDetail() {
        const detailModalEl = document.getElementById('carDetailModal');
        const instance = bootstrap.Modal.getInstance(detailModalEl);
        if (instance) instance.hide();

        setTimeout(() => {
            openTestDriveForCar(currentDetailCarName);
        }, 300);
    }

    window.openCarDetailModal = openCarDetailModal;

    // Auto-scroll and highlight focused car from homepage click
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const focusId = urlParams.get('focus');
        if (focusId) {
            const targetEl = document.getElementById('car-card-' + focusId);
            if (targetEl) {
                setTimeout(() => {
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    targetEl.style.transition = 'all 0.5s ease';
                    targetEl.style.boxShadow = '0 0 35px rgba(255, 255, 255, 0.6)';
                    targetEl.style.borderColor = 'rgba(255, 255, 255, 0.8)';
                    setTimeout(() => {
                        targetEl.style.boxShadow = '';
                        targetEl.style.borderColor = '';
                    }, 2500);
                }, 400);
            }
        }
    });
</script>
@endsection
