@extends('customer.layout')

@section('content')
<style>
    /* Fullscreen Porsche-Style Video Hero (Exact Match to Home) */
    .porsche-hero {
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
    .hero-video-bg {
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
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(180deg, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.15) 45%, rgba(8,8,8,1) 100%);
        z-index: 2;
    }
    .porsche-hero .container {
        position: relative;
        z-index: 3;
    }
    .hero-caption-wrap {
        max-width: 860px;
    }
    .hero-porsche-headline {
        font-family: 'Outfit', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: clamp(3rem, 6.5vw, 5.1rem);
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
        background: #343438;
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.35);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.7);
    }

    /* ============================================================ */
    /* 5-Icon Category Strip (SS 1 Concept on Dark Luxury Bg)       */
    /* ============================================================ */
    .sp-category-strip-section {
        background-color: #080808;
        padding: 64px 0 28px;
        scroll-margin-top: 80px;
    }
    .sp-category-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
        width: 100%;
        margin: 0 auto;
        align-items: start;
    }
    .sp-cat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        background: transparent;
        border: 1px solid transparent;
        color: #94a3b8;
        padding: 18px 10px;
        border-radius: 16px;
        transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
        cursor: pointer;
    }
    .sp-cat-item:hover {
        transform: translateY(-4px);
        color: #ffffff;
        background: rgba(255, 255, 255, 0.03);
    }
    .sp-cat-item.active {
        background: #121216;
        border-color: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
    }
    .sp-cat-icon {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        color: currentColor;
        transition: transform 0.25s ease, filter 0.25s ease;
    }
    .sp-cat-icon svg {
        width: 56px;
        height: 56px;
        display: block;
    }
    .sp-cat-item:hover .sp-cat-icon,
    .sp-cat-item.active .sp-cat-icon {
        transform: scale(1.06);
        color: #ffffff;
        filter: drop-shadow(0 0 12px rgba(255, 255, 255, 0.22));
    }
    .sp-cat-label {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 0.94rem;
        font-weight: 700;
        letter-spacing: -0.01em;
        line-height: 1.35;
    }

    /* ============================================================ */
    /* Category Finder Panel (Borderless Direct on #080808)         */
    /* ============================================================ */
    .sp-finder-section {
        background-color: #080808;
        padding: 18px 0 95px;
    }
    .sp-finder-card {
        background: transparent;
        border: none;
        border-radius: 0;
        padding: 12px 0 24px;
        box-shadow: none;
        width: 100%;
        margin: 0 auto;
    }
    .sp-finder-pane {
        display: none;
        animation: spFadeIn 0.25s ease;
    }
    .sp-finder-pane.active {
        display: block;
    }
    @keyframes spFadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Category Header & Breadcrumb */
    .sp-pane-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 12px;
    }
    .sp-pane-header-icon {
        width: 52px;
        height: 52px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .sp-pane-header-icon svg {
        width: 100%;
        height: 100%;
    }
    .sp-pane-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.65rem, 2.5vw, 2.1rem);
        font-weight: 700;
        color: #ffffff;
        margin: 0;
        line-height: 1.15;
    }
    .sp-breadcrumb {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.82rem;
        color: #64748b;
        padding-bottom: 18px;
        margin-bottom: 28px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sp-breadcrumb a {
        color: #94a3b8;
        text-decoration: none;
    }
    .sp-breadcrumb a:hover {
        color: #ffffff;
    }
    .sp-breadcrumb span.current {
        color: #e2e8f0;
        font-weight: 600;
    }

    .sp-sub-heading {
        font-family: 'Outfit', sans-serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
    }
    .sp-sub-heading i {
        color: #cbd5e1;
        font-size: 1.05rem;
    }

    /* Dark Luxury Form Controls */
    .sp-input-group-row {
        display: flex;
        align-items: stretch;
        margin-bottom: 12px;
    }
    .sp-abc-badge {
        width: 44px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-right: none;
        border-radius: 10px 0 0 10px;
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .sp-abc-select {
        border-radius: 0 10px 10px 0 !important;
    }
    .sp-control {
        background-color: #0b0b0f !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        color: #f8fafc !important;
        border-radius: 10px;
        padding: 11px 14px;
        font-size: 0.9rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .sp-control:focus {
        border-color: rgba(255, 255, 255, 0.45) !important;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.08) !important;
        outline: none;
    }
    .sp-control option {
        background: #121216;
        color: #ffffff;
    }
    .sp-field-label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        color: #cbd5e1;
        margin-bottom: 8px;
        display: block;
    }
    .sp-search-submit-btn {
        width: 100%;
        padding: 12px 24px;
        border-radius: 10px;
        background: #ffffff;
        color: #08080a;
        border: 1px solid #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.92rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .sp-search-submit-btn:hover {
        background: #e2e8f0;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(255, 255, 255, 0.16);
    }

    .sp-col-divider {
        border-left: 1px solid rgba(255, 255, 255, 0.08);
        padding-left: 32px;
    }

    /* Info Explanation Box (Oli & Aki) */
    .sp-info-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 0.84rem;
        color: #94a3b8;
        line-height: 1.55;
        margin-bottom: 18px;
    }
    .sp-info-note i {
        color: #e2e8f0;
        font-size: 1rem;
        margin-top: 2px;
        flex-shrink: 0;
    }

    /* Oil Brand Grid (Right Side of Oli Panel) */
    .sp-oil-showcase {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    .sp-oil-brand-tile {
        background: #0b0b0f;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        padding: 18px 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        transition: border-color 0.25s ease;
    }

    /* Alternating Zigzag Editorial Layout (Porsche-Inspired Borderless) */
    .sp-editorial-wrap {
        max-width: 1020px;
        margin: 12px auto 0;
        padding-top: 20px;
        display: flex;
        flex-direction: column;
        gap: 76px;
    }
    .sp-editorial-media {
        width: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 16px;
        overflow: hidden;
        background: #111114;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .sp-editorial-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }
    .sp-editorial-row:hover .sp-editorial-media img {
        transform: scale(1.03);
    }
    .sp-editorial-body {
        max-width: 430px;
    }
    .sp-editorial-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.35rem, 2.1vw, 1.65rem);
        font-weight: 600;
        letter-spacing: -0.02em;
        color: #ffffff;
        margin-bottom: 14px;
        line-height: 1.25;
    }
    .sp-editorial-lead {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.9rem;
        color: #a1a1aa;
        line-height: 1.7;
        margin-bottom: 0;
    }
    .sp-editorial-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 18px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.84rem;
        font-weight: 600;
        color: #e4e4e7;
        text-decoration: none;
        transition: color 0.2s ease, transform 0.2s ease;
    }
    .sp-editorial-link:hover {
        color: #ffffff;
        transform: translateX(3px);
    }
    @media (max-width: 991.98px) {
        .sp-editorial-wrap {
            gap: 52px;
            margin-top: 56px;
            padding-top: 48px;
        }
        .sp-editorial-body {
            max-width: 100%;
        }
    }
    .sp-oil-brand-tile:hover {
        border-color: rgba(255, 255, 255, 0.22);
    }
    .sp-oil-grade {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        color: #cbd5e1;
        background: rgba(255, 255, 255, 0.08);
        padding: 3px 9px;
        border-radius: 999px;
        align-self: flex-start;
    }

    /* Default Info Overview Styling */
    .sp-info-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 14px;
    }
    .sp-info-eyebrow::before,
    .sp-info-eyebrow::after {
        content: '';
        width: 34px;
        height: 1px;
        background: rgba(255, 255, 255, 0.25);
    }
    .sp-info-main-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.5rem, 2.5vw, 2.05rem);
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.015em;
        margin-bottom: 12px;
    }
    .sp-info-main-lead {
        font-family: 'Inter', sans-serif;
        font-size: 0.94rem;
        color: #94a3b8;
        line-height: 1.6;
        max-width: 660px;
        margin: 0 auto;
    }
    .sp-info-pillars {
        max-width: 1020px;
        margin: 0 auto;
    }
    .sp-pillar-item {
        padding: 16px 14px;
    }
    .sp-pillar-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #f1f5f9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        margin-bottom: 16px;
    }
    .sp-pillar-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.06rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 8px;
    }
    .sp-pillar-desc {
        font-family: 'Inter', sans-serif;
        font-size: 0.86rem;
        color: #94a3b8;
        line-height: 1.55;
        margin: 0 auto;
        max-width: 280px;
    }

    /* Tire Brand Logos Strip (Logos Only, Dark Luxury Pills) */
    .sp-brand-logos-wrap {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
    .sp-brand-pills-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 32px 52px;
        max-width: 920px;
        margin: 0 auto;
    }
    .sp-brand-pill {
        flex: 0 0 calc(33.333% - 36px);
        background: transparent;
        border: none;
        border-radius: 0;
        height: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px 10px;
        transition: transform 0.25s ease, filter 0.25s ease;
    }
    .sp-brand-pill:hover {
        transform: translateY(-3px);
        filter: drop-shadow(0 0 14px rgba(255, 255, 255, 0.22));
    }
    .sp-brand-logo-img {
        max-height: 52px;
        max-width: 230px;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }
    @media (max-width: 991px) {
        .sp-brand-pills-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Search Result Cards */
    .sp-results-box {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        display: none;
    }
    .sp-results-box.show {
        display: block;
        animation: spFadeIn 0.25s ease;
    }
    .sp-result-item {
        background: #0b0b0f;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 14px;
        padding: 18px;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 10px;
        transition: border-color 0.25s ease, transform 0.25s ease;
    }
    .sp-result-item:hover {
        border-color: rgba(255, 255, 255, 0.26);
        transform: translateY(-3px);
    }

    @media (max-width: 991px) {
        .sp-category-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }
        .sp-finder-card {
            padding: 10px 0 20px;
        }
        .sp-col-divider {
            border-left: none;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-left: 0;
            padding-top: 28px;
            margin-top: 12px;
        }
    }
    @media (max-width: 575px) {
        .sp-category-strip-section {
            padding: 48px 0 20px;
        }
        .sp-category-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .sp-cat-icon {
            width: 52px;
            height: 52px;
        }
        .sp-cat-icon svg {
            width: 46px;
            height: 46px;
        }
        .sp-cat-label {
            font-size: 0.85rem;
        }
        .sp-oil-showcase {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Hero Section with Video Background (Same Concept as Home) -->
<section class="porsche-hero">
    <video autoplay loop muted playsinline class="hero-video-bg" poster="https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=2070&auto=format&fit=crop">
        <source src="{{ asset('videos/Mercedes-Benz AMG ONE Taking the Formula 1 Experience to the Streets  1 of 275 - F1RST MOTORS (1080p, h264).mp4') }}" type="video/mp4">
        <source src="{{ asset('videos/hero-porsche.mp4') }}" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>

    <div class="container">
        <div class="hero-caption-wrap text-start">
            <h1 class="hero-porsche-headline">
                Genuine parts<br>
                for pure performance.
            </h1>

            <div>
                <a href="#sparepartCategories" class="btn-discover-more">
                    Explore spareparts
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 5-Icon Category Selector Strip -->
<section id="sparepartCategories" class="sp-category-strip-section">
    <div class="container-fluid px-4 px-lg-5" style="max-width: 1440px;">
        <div class="sp-category-grid">

            <!-- 1. Ban -->
            <button type="button" class="sp-cat-item" data-cat="ban" onclick="switchSparepartCategory('ban', this)">
                <div class="sp-cat-icon">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="32" cy="32" r="24" stroke="currentColor" stroke-width="8"/>
                        <circle cx="32" cy="32" r="15" stroke="currentColor" stroke-width="2.5"/>
                        <circle cx="32" cy="32" r="4.5" fill="currentColor"/>
                        <path d="M32 17V27.5M32 36.5V47M17 32H27.5M36.5 32H47M21.4 21.4L28.8 28.8M35.2 35.2L42.6 42.6M42.6 21.4L35.2 28.8M28.8 35.2L21.4 42.6" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="sp-cat-label">Ban</span>
            </button>

            <!-- 2. Oli -->
            <button type="button" class="sp-cat-item" data-cat="oli" onclick="switchSparepartCategory('oli', this)">
                <div class="sp-cat-icon">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M36 9H44V14L50 22V51C50 53.7614 47.7614 56 45 56H20C17.2386 56 15 53.7614 15 51V31.5C15 29.6 15.8 27.8 17.2 26.5L32 13.5V9H36Z" fill="currentColor"/>
                        <path d="M23 30L33 21V27H23V30Z" fill="#080808"/>
                        <path d="M32.5 31C32.5 31 26.5 38.2 26.5 42.5C26.5 45.8137 29.1863 48.5 32.5 48.5C35.8137 48.5 38.5 45.8137 38.5 42.5C38.5 38.2 32.5 31 32.5 31Z" fill="#080808"/>
                    </svg>
                </div>
                <span class="sp-cat-label">Oli</span>
            </button>

            <!-- 3. Shock (Peredam kejut) -->
            <button type="button" class="sp-cat-item" data-cat="shock" onclick="switchSparepartCategory('shock', this)">
                <div class="sp-cat-icon">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g transform="rotate(45 32 32)">
                            <circle cx="32" cy="9" r="4" stroke="currentColor" stroke-width="3"/>
                            <rect x="25" y="14" width="14" height="19" rx="2" fill="currentColor"/>
                            <path d="M26 36H38M26 40H38M26 44H38M26 48H38" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
                            <line x1="32" y1="33" x2="32" y2="52" stroke="currentColor" stroke-width="4"/>
                            <circle cx="32" cy="55" r="3.5" stroke="currentColor" stroke-width="2.5"/>
                        </g>
                    </svg>
                </div>
                <span class="sp-cat-label">Shock (Peredam kejut)</span>
            </button>

            <!-- 4. Rem -->
            <button type="button" class="sp-cat-item" data-cat="rem" onclick="switchSparepartCategory('rem', this)">
                <div class="sp-cat-icon">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="29" cy="32" r="21" fill="currentColor"/>
                        <circle cx="29" cy="32" r="8" fill="#080808"/>
                        <circle cx="29" cy="32" r="3" fill="currentColor"/>
                        <circle cx="29" cy="21" r="1.5" fill="#080808"/>
                        <circle cx="29" cy="43" r="1.5" fill="#080808"/>
                        <circle cx="18" cy="32" r="1.5" fill="#080808"/>
                        <circle cx="40" cy="32" r="1.5" fill="#080808"/>
                        <path d="M40 13C49.5 16.5 55 24 55 32C55 40 49.5 47.5 40 51L35 42C41 39.5 44 36 44 32C44 28 41 24.5 35 22L40 13Z" fill="currentColor" stroke="#080808" stroke-width="2.5"/>
                    </svg>
                </div>
                <span class="sp-cat-label">Rem</span>
            </button>

            <!-- 5. Aki -->
            <button type="button" class="sp-cat-item" data-cat="aki" onclick="switchSparepartCategory('aki', this)">
                <div class="sp-cat-icon">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="14" y="13" width="8" height="5" rx="1" fill="currentColor"/>
                        <rect x="42" y="13" width="8" height="5" rx="1" fill="currentColor"/>
                        <rect x="9" y="18" width="46" height="6" rx="2" fill="currentColor"/>
                        <rect x="11" y="25" width="42" height="27" rx="3" fill="currentColor"/>
                        <path d="M19 37H27M23 33V41" stroke="#080808" stroke-width="3" stroke-linecap="round"/>
                        <path d="M37 37H45" stroke="#080808" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </div>
                <span class="sp-cat-label">Aki</span>
            </button>

        </div>
    </div>
</section>

<!-- Interactive Category Finder Panel -->
<section class="sp-finder-section">
    <div class="container-fluid px-4 px-lg-5" style="max-width: 1440px;">
        <div class="sp-finder-card">

            <!-- ==================================================== -->
            <!-- 0. DEFAULT INFORMATION SECTION (SHOWN BEFORE CLICK)  -->
            <!-- ==================================================== -->
            <div id="pane-default-info" class="sp-finder-pane active">
                <!-- Alternating Zigzag Visual & Information (Porsche-Inspired) -->
                <div class="sp-editorial-wrap">
                    <!-- Row 1: Gambar Kiri, Teks Kanan -->
                    <div class="row g-4 g-lg-5 align-items-center sp-editorial-row">
                        <div class="col-12 col-lg-6">
                            <div class="sp-editorial-media">
                                <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?auto=format&fit=crop&w=1000&q=85" alt="Performa Traksi dan Ban Spesifikasi OEM">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 ps-lg-5">
                            <div class="sp-editorial-body">
                                <h3 class="sp-editorial-title">Performa Traksi &amp; Ban Spesifikasi OEM.</h3>
                                <p class="sp-editorial-lead">
                                    Kompon ban homologasi pabrikan seperti Michelin Pilot Sport dan Pirelli P Zero dirancang khusus untuk menyalurkan torsi besar, menjaga kestabilan pada kecepatan tinggi, serta memastikan jarak pengereman optimal di kondisi basah maupun kering.
                                </p>
                                <a href="{{ route('sparepart.search', ['category' => 'ban']) }}" class="sp-editorial-link">
                                    <span>Jelajahi Kategori Ban</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Teks Kiri, Gambar Kanan -->
                    <div class="row g-4 g-lg-5 align-items-center flex-lg-row-reverse sp-editorial-row">
                        <div class="col-12 col-lg-6">
                            <div class="sp-editorial-media">
                                <img src="https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=1000&q=85" alt="Sistem Pengereman dan Suspensi Presisi">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 pe-lg-5">
                            <div class="sp-editorial-body">
                                <h3 class="sp-editorial-title">Sistem Pengereman &amp; Suspensi Presisi.</h3>
                                <p class="sp-editorial-lead">
                                    Perawatan berkala pada rotor rem karbon-keramik, kampas rem performa tinggi, dan peredam kejut aktif menjaga keseimbangan bobot serta presisi handling di setiap tikungan sesuai toleransi torsi asli pabrikan.
                                </p>
                                <div class="d-flex flex-wrap gap-4">
                                    <a href="{{ route('sparepart.search', ['category' => 'rem']) }}" class="sp-editorial-link">
                                        <span>Kategori Rem</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </a>
                                    <a href="{{ route('sparepart.search', ['category' => 'shock']) }}" class="sp-editorial-link">
                                        <span>Kategori Shock</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Gambar Kiri, Teks Kanan -->
                    <div class="row g-4 g-lg-5 align-items-center sp-editorial-row">
                        <div class="col-12 col-lg-6">
                            <div class="sp-editorial-media">
                                <img src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1000&q=85" alt="Pelumas Sintetik dan Kelistrikan Performa Tinggi">
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 ps-lg-5">
                            <div class="sp-editorial-body">
                                <h3 class="sp-editorial-title">Pelumas Sintetik &amp; Kelistrikan Performa Tinggi.</h3>
                                <p class="sp-editorial-lead">
                                    Mesin berkompresi tinggi membutuhkan pelumas full synthetic dengan viskositas presisi untuk melindungi komponen internal pada temperatur ekstrem, dipadukan dengan aki AGM berkapasitas tinggi untuk kestabilan penuh sistem ECU modern.
                                </p>
                                <div class="d-flex flex-wrap gap-4">
                                    <a href="{{ route('sparepart.search', ['category' => 'oli']) }}" class="sp-editorial-link">
                                        <span>Kategori Oli</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </a>
                                    <a href="{{ route('sparepart.search', ['category' => 'aki']) }}" class="sp-editorial-link">
                                        <span>Kategori Aki</span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================================================== -->
            <!-- 1. BAN PANEL (SS 1)                                  -->
            <!-- ==================================================== -->
            <div id="pane-ban" class="sp-finder-pane">
                <div class="sp-pane-header">
                    <div class="sp-pane-header-icon">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="32" r="24" stroke="currentColor" stroke-width="8"/>
                            <circle cx="32" cy="32" r="15" stroke="currentColor" stroke-width="2.5"/>
                            <circle cx="32" cy="32" r="4.5" fill="currentColor"/>
                            <path d="M32 17V27.5M32 36.5V47M17 32H27.5M36.5 32H47M21.4 21.4L28.8 28.8M35.2 35.2L42.6 42.6M42.6 21.4L35.2 28.8M28.8 35.2L21.4 42.6" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 class="sp-pane-title">Ban</h2>
                </div>
                <div class="sp-breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a> &rsaquo;
                    <a href="javascript:void(0)" onclick="switchSparepartCategory(null, null)">Produk</a> &rsaquo;
                    <span class="current">Ban</span>
                </div>

                <div class="row g-4 align-items-start">
                    <!-- Left: Search by Tire Size -->
                    <div class="col-lg-6">
                        <h3 class="sp-sub-heading">
                            <i class="fa-solid fa-magnifying-glass"></i> Cari ban berdasarkan ukuran
                        </h3>
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-5 text-center">
                                <!-- Tire Size A/B/C SVG Diagram -->
                                <svg viewBox="0 0 210 155" class="w-100" style="max-width: 210px;" xmlns="http://www.w3.org/2000/svg">
                                    <!-- Callout A, B, C circles -->
                                    <circle cx="48" cy="24" r="14" fill="#ffffff"/>
                                    <text x="48" y="29" text-anchor="middle" fill="#080808" font-size="13" font-weight="800" font-family="Outfit, sans-serif">A</text>
                                    <line x1="54" y1="37" x2="68" y2="74" stroke="#94a3b8" stroke-width="1.5"/>

                                    <circle cx="105" cy="18" r="14" fill="#ffffff"/>
                                    <text x="105" y="23" text-anchor="middle" fill="#080808" font-size="13" font-weight="800" font-family="Outfit, sans-serif">B</text>
                                    <line x1="105" y1="32" x2="105" y2="66" stroke="#94a3b8" stroke-width="1.5"/>

                                    <circle cx="162" cy="26" r="14" fill="#ffffff"/>
                                    <text x="162" y="31" text-anchor="middle" fill="#080808" font-size="13" font-weight="800" font-family="Outfit, sans-serif">C</text>
                                    <line x1="154" y1="38" x2="137" y2="76" stroke="#94a3b8" stroke-width="1.5"/>

                                    <!-- Semi-circle Tire -->
                                    <path d="M22 145 A83 83 0 0 1 188 145 L154 145 A49 49 0 0 0 56 145 Z" fill="#1e2029" stroke="rgba(255,255,255,0.22)" stroke-width="2"/>
                                    <path d="M62 145 A43 43 0 0 1 148 145" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="3"/>
                                    <circle cx="105" cy="140" r="12" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="3"/>
                                    <line x1="105" y1="102" x2="105" y2="128" stroke="rgba(255,255,255,0.35)" stroke-width="5"/>
                                    <line x1="68" y1="126" x2="94" y2="136" stroke="rgba(255,255,255,0.35)" stroke-width="5"/>
                                    <line x1="142" y1="126" x2="116" y2="136" stroke="rgba(255,255,255,0.35)" stroke-width="5"/>

                                    <!-- Tire Spec Text -->
                                    <text x="105" y="88" text-anchor="middle" fill="#ffffff" font-size="13.5" font-weight="800" font-family="JetBrains Mono, monospace">P295/30R20</text>
                                </svg>
                            </div>
                            <div class="col-sm-7">
                                <form onsubmit="runFinderSearch(event, 'ban-size')">
                                    <div class="sp-input-group-row">
                                        <span class="sp-abc-badge">A</span>
                                        <select class="form-select sp-control sp-abc-select" id="banLebar">
                                            <option value="">Lebar</option>
                                            <option value="245">245</option>
                                            <option value="255">255</option>
                                            <option value="265">265</option>
                                            <option value="275">275</option>
                                            <option value="285">285</option>
                                            <option value="295">295</option>
                                            <option value="305">305</option>
                                            <option value="315">315</option>
                                            <option value="325">325</option>
                                        </select>
                                    </div>
                                    <div class="sp-input-group-row">
                                        <span class="sp-abc-badge">B</span>
                                        <select class="form-select sp-control sp-abc-select" id="banRasio">
                                            <option value="">Rasio</option>
                                            <option value="25">25</option>
                                            <option value="30">30</option>
                                            <option value="35">35</option>
                                            <option value="40">40</option>
                                            <option value="45">45</option>
                                        </select>
                                    </div>
                                    <div class="sp-input-group-row">
                                        <span class="sp-abc-badge">C</span>
                                        <select class="form-select sp-control sp-abc-select" id="banRim">
                                            <option value="">Rim</option>
                                            <option value="19">R19</option>
                                            <option value="20">R20</option>
                                            <option value="21">R21</option>
                                            <option value="22">R22</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="sp-search-submit-btn">Cari</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Search by Vehicle -->
                    <div class="col-lg-6 sp-col-divider">
                        <h3 class="sp-sub-heading">
                            <i class="fa-solid fa-magnifying-glass"></i> Cari ban berdasarkan kendaraan
                        </h3>
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-5 text-center">
                                <!-- Supercar Silhouette SVG -->
                                <svg viewBox="0 0 220 110" class="w-100" style="max-width: 210px; color: #e2e8f0;" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 72 C20 58, 36 52, 58 49 L88 28 C104 22, 134 22, 152 34 L182 48 C198 51, 206 60, 205 72 L188 74 A20 20 0 0 0 148 74 L74 74 A20 20 0 0 0 34 74 Z" fill="currentColor"/>
                                    <circle cx="54" cy="74" r="15" fill="#0b0b0f" stroke="currentColor" stroke-width="5"/>
                                    <circle cx="168" cy="74" r="15" fill="#0b0b0f" stroke="currentColor" stroke-width="5"/>
                                </svg>
                            </div>
                            <div class="col-sm-7">
                                <form onsubmit="runFinderSearch(event, 'ban-car')">
                                    <div class="mb-2">
                                        <select class="form-select sp-control" id="banMerek">
                                            <option value="">Merek</option>
                                            <option value="Porsche">Porsche</option>
                                            <option value="Ferrari">Ferrari</option>
                                            <option value="Lamborghini">Lamborghini</option>
                                            <option value="McLaren">McLaren</option>
                                            <option value="BMW M">BMW M</option>
                                            <option value="Mercedes-AMG">Mercedes-AMG</option>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <select class="form-select sp-control" id="banTahun">
                                            <option value="">Tahun</option>
                                            @for($y = 2026; $y >= 2016; $y--)
                                                <option value="{{ $y }}">{{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <select class="form-select sp-control" id="banModel">
                                            <option value="">Model</option>
                                            <option value="911 GT3 / Turbo S">911 GT3 / Turbo S</option>
                                            <option value="Huracan / Revuelto">Huracan / Revuelto</option>
                                            <option value="F8 Tributo / 296 GTB">F8 Tributo / 296 GTB</option>
                                            <option value="720S / 750S">720S / 750S</option>
                                            <option value="AMG GT / M4 CSL">AMG GT / M4 CSL</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="sp-search-submit-btn">Cari</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Merek Ban Tersedia (Logos Only, No Reviews) -->
                <div class="sp-brand-logos-wrap" style="margin-top: 72px; padding-top: 48px;">
                    <div class="sp-brand-pills-grid">
                        <div class="sp-brand-pill">
                            <img src="{{ asset('images/tires/bridgestone.png') }}" alt="Bridgestone" class="sp-brand-logo-img">
                        </div>
                        <div class="sp-brand-pill">
                            <img src="{{ asset('images/tires/dunlop.png') }}" alt="Dunlop" class="sp-brand-logo-img">
                        </div>
                        <div class="sp-brand-pill">
                            <img src="{{ asset('images/tires/hankook.png') }}" alt="Hankook" class="sp-brand-logo-img">
                        </div>
                        <div class="sp-brand-pill">
                            <img src="{{ asset('images/tires/michelin.png') }}" alt="Michelin" class="sp-brand-logo-img" style="max-height: 70px;">
                        </div>
                        <div class="sp-brand-pill">
                            <img src="{{ asset('images/tires/pirelli.png') }}" alt="Pirelli" class="sp-brand-logo-img" style="max-height: 48px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==================================================== -->
            <!-- 2. OLI PANEL (SS 2)                                  -->
            <!-- ==================================================== -->
            <div id="pane-oli" class="sp-finder-pane">
                <div class="sp-pane-header">
                    <div class="sp-pane-header-icon">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M36 9H44V14L50 22V51C50 53.7614 47.7614 56 45 56H20C17.2386 56 15 53.7614 15 51V31.5C15 29.6 15.8 27.8 17.2 26.5L32 13.5V9H36Z" fill="currentColor"/>
                            <path d="M23 30L33 21V27H23V30Z" fill="#121216"/>
                            <path d="M32.5 31C32.5 31 26.5 38.2 26.5 42.5C26.5 45.8137 29.1863 48.5 32.5 48.5C35.8137 48.5 38.5 45.8137 38.5 42.5C38.5 38.2 32.5 31 32.5 31Z" fill="#121216"/>
                        </svg>
                    </div>
                    <h2 class="sp-pane-title">Oli</h2>
                </div>
                <div class="sp-breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a> &rsaquo;
                    <a href="javascript:void(0)" onclick="switchSparepartCategory(null, null)">Produk</a> &rsaquo;
                    <span class="current">Oli</span>
                </div>

                <h3 class="sp-sub-heading mb-4">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari oli berdasarkan angka viskositas.
                </h3>

                <div class="row g-4 align-items-center">
                    <div class="col-md-2 text-center">
                        <!-- Oil Can with 0W-40 Tag -->
                        <svg viewBox="0 0 120 140" class="w-100" style="max-width: 110px; color: #ffffff;" xmlns="http://www.w3.org/2000/svg">
                            <path d="M68 12H84V22L96 38V118C96 123.5 91.5 128 86 128H28C22.5 128 18 123.5 18 118V66C18 61.5 20 57.5 23.5 54.5L56 24V12H68Z" fill="currentColor"/>
                            <path d="M36 62L56 44V58H36V62Z" fill="#121216"/>
                            <path d="M56 66C56 66 44 82 44 92C44 99.5 49.5 105 56 105C62.5 105 68 99.5 68 92C68 82 56 66 56 66Z" fill="#121216"/>
                            <rect x="48" y="84" width="66" height="26" rx="6" fill="#0b0b0f" stroke="#ffffff" stroke-width="2"/>
                            <text x="81" y="102" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="700" font-family="JetBrains Mono, monospace">0W-40</text>
                        </svg>
                    </div>
                    <div class="col-md-10">
                        <form onsubmit="runFinderSearch(event, 'oli')">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-3">
                                    <label class="sp-field-label">Jenis Mesin</label>
                                    <select class="form-select sp-control" id="oliEngine">
                                        <option value="">Pilih Jenis Mesin</option>
                                        <option value="Bensin">Bensin</option>
                                        <option value="Diesel">Diesel</option>
                                        <option value="Hybrid Supercar">Hybrid Supercar</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="sp-field-label">Viskositas suhu rendah</label>
                                    <select class="form-select sp-control" id="oliLow">
                                        <option value="">Pilih Viskositas suhu rendah</option>
                                        <option value="0W">0W</option>
                                        <option value="5W">5W</option>
                                        <option value="10W">10W</option>
                                        <option value="15W">15W</option>
                                        <option value="20W">20W</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="sp-field-label">Viskositas suhu tinggi</label>
                                    <select class="form-select sp-control" id="oliHigh">
                                        <option value="">Pilih Viskositas suhu tinggi</option>
                                        <option value="20">20</option>
                                        <option value="30">30</option>
                                        <option value="40">40</option>
                                        <option value="50">50</option>
                                        <option value="60">60</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="sp-field-label d-none d-md-block">Action</label>
                                    <button type="submit" class="sp-search-submit-btn">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Logo Merek Oli (sama seperti bagian Ban) -->
                <div class="sp-brand-logos-wrap" style="margin-top: 72px; padding-top: 48px;">
                    <div class="sp-brand-pills-grid">
                        <img src="{{ asset('images/oils/shell.png') }}" alt="Shell" class="sp-brand-logo-img" style="max-height: 52px;">
                        <img src="{{ asset('images/oils/motul.png') }}" alt="Motul" class="sp-brand-logo-img">
                        <img src="{{ asset('images/oils/kixx.png') }}" alt="Kixx" class="sp-brand-logo-img">
                    </div>
                </div>
            </div>

            <!-- ==================================================== -->
            <!-- 3. SHOCK (PEREDAM KEJUT) PANEL (SS 3)                -->
            <!-- ==================================================== -->
            <div id="pane-shock" class="sp-finder-pane">
                <div class="sp-pane-header">
                    <div class="sp-pane-header-icon">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g transform="rotate(45 32 32)">
                                <circle cx="32" cy="9" r="4" stroke="currentColor" stroke-width="3"/>
                                <rect x="25" y="14" width="14" height="19" rx="2" fill="currentColor"/>
                                <path d="M26 36H38M26 40H38M26 44H38M26 48H38" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
                                <line x1="32" y1="33" x2="32" y2="52" stroke="currentColor" stroke-width="4"/>
                                <circle cx="32" cy="55" r="3.5" stroke="currentColor" stroke-width="2.5"/>
                            </g>
                        </svg>
                    </div>
                    <h2 class="sp-pane-title">Shock (Peredam kejut)</h2>
                </div>
                <div class="sp-breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a> &rsaquo;
                    <a href="javascript:void(0)" onclick="switchSparepartCategory(null, null)">Produk</a> &rsaquo;
                    <span class="current">Shock</span>
                </div>

                <form onsubmit="runFinderSearch(event, 'shock')">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="sp-field-label">Merek Mobil</label>
                            <select class="form-select sp-control" id="shockBrand">
                                <option value="">-- Select Brand --</option>
                                <option value="Porsche">Porsche</option>
                                <option value="Ferrari">Ferrari</option>
                                <option value="Lamborghini">Lamborghini</option>
                                <option value="McLaren">McLaren</option>
                                <option value="BMW M">BMW M</option>
                                <option value="Mercedes-AMG">Mercedes-AMG</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="sp-field-label">Model Mobil</label>
                            <select class="form-select sp-control" id="shockModel">
                                <option value="">-- Select Model --</option>
                                <option value="911 GT3 / PASM">911 GT3 / PASM Coilover</option>
                                <option value="Huracan MagneRide">Huracan MagneRide Damper</option>
                                <option value="F8 / 296 SCM-E">F8 / 296 Magneride SCM-E</option>
                                <option value="720S Proactive Chassis">720S Proactive Chassis</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="sp-field-label">Year Mobil</label>
                            <select class="form-select sp-control" id="shockYear">
                                <option value="">-- Select Year --</option>
                                @for($y = 2026; $y >= 2016; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="sp-field-label">Action</label>
                            <button type="submit" class="sp-search-submit-btn">Search</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ==================================================== -->
            <!-- 4. REM PANEL (SS 4)                                  -->
            <!-- ==================================================== -->
            <div id="pane-rem" class="sp-finder-pane">
                <div class="sp-pane-header">
                    <div class="sp-pane-header-icon">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="29" cy="32" r="21" fill="currentColor"/>
                            <circle cx="29" cy="32" r="8" fill="#121216"/>
                            <circle cx="29" cy="32" r="3" fill="currentColor"/>
                            <circle cx="29" cy="21" r="1.5" fill="#121216"/>
                            <circle cx="29" cy="43" r="1.5" fill="#121216"/>
                            <circle cx="18" cy="32" r="1.5" fill="#121216"/>
                            <circle cx="40" cy="32" r="1.5" fill="#121216"/>
                            <path d="M40 13C49.5 16.5 55 24 55 32C55 40 49.5 47.5 40 51L35 42C41 39.5 44 36 44 32C44 28 41 24.5 35 22L40 13Z" fill="currentColor" stroke="#121216" stroke-width="2.5"/>
                        </svg>
                    </div>
                    <h2 class="sp-pane-title">Rem</h2>
                </div>
                <div class="sp-breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a> &rsaquo;
                    <a href="javascript:void(0)" onclick="switchSparepartCategory(null, null)">Produk</a> &rsaquo;
                    <span class="current">Rem</span>
                </div>

                <form onsubmit="runFinderSearch(event, 'rem')">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="sp-field-label">Merek Mobil</label>
                            <select class="form-select sp-control" id="remMerek">
                                <option value="">-- Select Merek --</option>
                                <option value="Porsche">Porsche (PCCB / Iron)</option>
                                <option value="Ferrari">Ferrari (Carbon Ceramic)</option>
                                <option value="Lamborghini">Lamborghini (CCB)</option>
                                <option value="McLaren">McLaren</option>
                                <option value="BMW M">BMW M</option>
                                <option value="Mercedes-AMG">Mercedes-AMG</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="sp-field-label">Tahun Mobil</label>
                            <select class="form-select sp-control" id="remTahun">
                                <option value="">-- Pilih Tahun --</option>
                                @for($y = 2026; $y >= 2016; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="sp-field-label">Type Mobil</label>
                            <select class="form-select sp-control" id="remType">
                                <option value="">-- Pilih Type --</option>
                                <option value="Carbon Ceramic Brake (CCB)">Carbon Ceramic Brake (CCB)</option>
                                <option value="Brembo High-Carbon Rotor">Brembo High-Carbon Rotor</option>
                                <option value="Pagid / Endless Track Pads">Pagid / Endless Track Pads</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="sp-field-label">Action</label>
                            <button type="submit" class="sp-search-submit-btn">Search</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ==================================================== -->
            <!-- 5. AKI PANEL (SS 5)                                  -->
            <!-- ==================================================== -->
            <div id="pane-aki" class="sp-finder-pane">
                <div class="sp-pane-header">
                    <div class="sp-pane-header-icon">
                        <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="14" y="13" width="8" height="5" rx="1" fill="currentColor"/>
                            <rect x="42" y="13" width="8" height="5" rx="1" fill="currentColor"/>
                            <rect x="9" y="18" width="46" height="6" rx="2" fill="currentColor"/>
                            <rect x="11" y="25" width="42" height="27" rx="3" fill="currentColor"/>
                            <path d="M19 37H27M23 33V41" stroke="#121216" stroke-width="3" stroke-linecap="round"/>
                            <path d="M37 37H45" stroke="#121216" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 class="sp-pane-title">Aki</h2>
                </div>
                <div class="sp-breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a> &rsaquo;
                    <a href="javascript:void(0)" onclick="switchSparepartCategory(null, null)">Produk</a> &rsaquo;
                    <span class="current">Aki</span>
                </div>

                <h3 class="sp-sub-heading">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari Aki berdasarkan kapasitas Ampere.
                </h3>

                <div class="row g-4 align-items-center">
                    <div class="col-md-2 text-center">
                        <!-- Battery SVG with 75 Amp Tag -->
                        <svg viewBox="0 0 180 140" class="w-100" style="max-width: 125px; color: #ffffff;" xmlns="http://www.w3.org/2000/svg">
                            <rect x="34" y="16" width="22" height="10" rx="2" fill="currentColor"/>
                            <rect x="112" y="16" width="22" height="10" rx="2" fill="currentColor"/>
                            <rect x="18" y="26" width="132" height="14" rx="4" fill="currentColor"/>
                            <rect x="24" y="42" width="120" height="76" rx="6" fill="currentColor"/>
                            <path d="M42 68H58M50 60V76" stroke="#121216" stroke-width="5" stroke-linecap="round"/>
                            <path d="M110 68H126" stroke="#121216" stroke-width="5" stroke-linecap="round"/>
                            <rect x="86" y="84" width="84" height="32" rx="8" fill="#0b0b0f" stroke="#ffffff" stroke-width="2.5"/>
                            <text x="128" y="105" text-anchor="middle" fill="#ffffff" font-size="15" font-weight="700" font-family="JetBrains Mono, monospace">75 Amp</text>
                        </svg>
                    </div>
                    <div class="col-md-10">
                        <div class="sp-info-note">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>
                                Cari Aki berdasarkan kapasitas Ampere.<br>
                                Jika Anda tidak mengetahui jenis ampere kendaraan Anda, pilih kapasitas standar pabrikan (AGM / Lithium-Ion) atau konsultasikan dengan tim bengkel Climax Sport agar sistem kelistrikan supercar tetap optimal.
                            </span>
                        </div>
                        <form onsubmit="runFinderSearch(event, 'aki')">
                            <div class="d-flex align-items-center gap-3">
                                <select class="form-select sp-control" id="akiAmpere">
                                    <option value="">-- Select Ampere --</option>
                                    <option value="60 Amp">60 Amp (Lightweight Lithium)</option>
                                    <option value="75 Amp">75 Amp (AGM Sport Standard)</option>
                                    <option value="80 Amp">80 Amp (AGM High Cranking)</option>
                                    <option value="95 Amp">95 Amp (AGM V8 / V12)</option>
                                    <option value="105 Amp">105 Amp (Heavy Duty CBU)</option>
                                </select>
                                <span class="text-white-50 fw-semibold flex-shrink-0">Amp</span>
                                <button type="submit" class="sp-search-submit-btn flex-shrink-0" style="width: auto; min-width: 140px;">Cari</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Interactive Search Results Area -->
            <div id="spFinderResults" class="sp-results-box">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h5 class="text-white fw-bold font-outfit mb-0" id="spResultsTitle">Hasil Pencarian</h5>
                        <small class="text-white-50" id="spResultsSubtitle">Rekomendasi komponen CBU resmi Climax Sport</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="closeFinderResults()">Tutup Hasil</button>
                </div>
                <div class="row g-3" id="spResultsGrid"></div>
            </div>

        </div>
    </div>
</section>

<script>
    const catalogSampleData = {
        'ban-size': [
            { name: 'Michelin Pilot Sport 4S N0', spec: 'Porsche / Supercar OEM Spec', price: 'Rp 7.800.000 / ban', badge: 'READY STOCK' },
            { name: 'Pirelli P Zero PZ4 Corsa', spec: 'Ferrari / Lamborghini Homologated', price: 'Rp 8.450.000 / ban', badge: 'READY STOCK' },
            { name: 'Michelin Pilot Sport Cup 2 R', spec: 'Track-Focused Semi-Slick', price: 'Rp 10.200.000 / ban', badge: 'LIMITED' }
        ],
        'ban-car': [
            { name: 'Pirelli P Zero Trofeo R', spec: 'Ultra-High Performance Fitment', price: 'Rp 9.600.000 / ban', badge: 'READY STOCK' },
            { name: 'Michelin Pilot Sport 5S', spec: 'OEM Supercar Wet & Dry Grip', price: 'Rp 7.950.000 / ban', badge: 'READY STOCK' },
            { name: 'Continental SportContact 7', spec: 'Precision High-Speed Rating (Y)', price: 'Rp 6.800.000 / ban', badge: 'READY STOCK' }
        ],
        'oli': [
            { name: 'Mobil 1 FS X2 0W-40 (4L)', spec: 'Porsche A40 / MB-Approval 229.5', price: 'Rp 1.480.000', badge: 'READY STOCK' },
            { name: 'Motul 300V Competition 5W-40 (2L)', spec: '100% Synthetic Ester Core Motorsport', price: 'Rp 980.000', badge: 'READY STOCK' },
            { name: 'Castrol Edge Supercar 10W-60 (4L)', spec: 'Titanium FST High-RPM Protection', price: 'Rp 1.650.000', badge: 'READY STOCK' }
        ],
        'shock': [
            { name: 'Öhlins Road & Track Coilover Kit', spec: 'Dual Flow Valve (DFV) Adjustable', price: 'Rp 58.500.000', badge: 'INDENT 7 HARI' },
            { name: 'Bilstein B16 Damptronic OEM', spec: 'Plug & Play Active Suspension', price: 'Rp 46.000.000', badge: 'READY STOCK' },
            { name: 'KW Variant 4 Clubsport', spec: '3-Way Rebound & Compression', price: 'Rp 74.000.000', badge: 'INDENT 10 HARI' }
        ],
        'rem': [
            { name: 'Brembo CCM-R Carbon Ceramic Rotor', spec: 'OEM Ferrari / Lamborghini Spec', price: 'Rp 85.000.000 / pair', badge: 'INDENT 7 HARI' },
            { name: 'Pagid RSL 29 Track Brake Pads', spec: 'Endurance Motorsport Compound', price: 'Rp 11.400.000 / set', badge: 'READY STOCK' },
            { name: 'Brembo HTC 64T Racing Brake Fluid', spec: 'Dry Boiling Point 335°C', price: 'Rp 680.000', badge: 'READY STOCK' }
        ],
        'aki': [
            { name: 'Varta Silver Dynamic AGM', spec: 'German OEM Absorbent Glass Mat', price: 'Rp 4.650.000', badge: 'READY STOCK' },
            { name: 'Porsche / LiteBlox Lithium-Ion', spec: 'Ultra-Lightweight Motorsport Battery', price: 'Rp 18.900.000', badge: 'READY STOCK' },
            { name: 'Bosch S5 A08 AGM Start-Stop', spec: 'High Cold Cranking Amps (CCA)', price: 'Rp 4.200.000', badge: 'READY STOCK' }
        ]
    };

    function jumpToCategoryFinder(cat) {
        const btn = document.querySelector(`.sp-cat-item[onclick*="'${cat}'"]`);
        if (btn && !btn.classList.contains('active')) {
            switchSparepartCategory(cat, btn);
        }
        const strip = document.querySelector('.sp-category-strip-section');
        if (strip) strip.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function switchSparepartCategory(cat, btnEl) {
        const isAlreadyActive = btnEl && btnEl.classList.contains('active');

        document.querySelectorAll('.sp-cat-item').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.sp-finder-pane').forEach(pane => pane.classList.remove('active'));

        if (isAlreadyActive || !cat) {
            const defaultPane = document.getElementById('pane-default-info');
            if (defaultPane) defaultPane.classList.add('active');
        } else {
            if (btnEl) btnEl.classList.add('active');
            const activePane = document.getElementById('pane-' + cat);
            if (activePane) activePane.classList.add('active');
        }

        closeFinderResults();
    }

    function closeFinderResults() {
        const box = document.getElementById('spFinderResults');
        if (box) box.classList.remove('show');
    }

    function runFinderSearch(e, type) {
        e.preventDefault();
        let category = 'ban';
        let q = '';
        let summary = '';

        if (type === 'ban-size') {
            category = 'ban';
            const w = document.getElementById('banLebar').value;
            const r = document.getElementById('banRasio').value;
            const rimRaw = document.getElementById('banRim').value;
            const rim = rimRaw.replace(/^R/i, '');
            q = [w, r, rim].filter(Boolean).join('/');
            summary = `Ban ${w || '295'}/${r || '30'}R${rim || '20'}`;
        } else if (type === 'ban-car') {
            category = 'ban';
            const m = document.getElementById('banMerek').value;
            const y = document.getElementById('banTahun').value;
            const mod = document.getElementById('banModel').value;
            q = m || mod || '';
            summary = `Ban ${m || 'Supercar'} ${mod || ''} ${y ? '(' + y + ')' : ''}`.trim();
        } else if (type === 'oli') {
            category = 'oli';
            const lo = document.getElementById('oliLow').value;
            const hi = document.getElementById('oliHigh').value;
            const eng = document.getElementById('oliEngine').value;
            q = (lo && hi) ? `${lo}-${hi}` : (lo || hi || '');
            summary = `Oli ${q || '0W-40'} ${eng ? '• ' + eng : ''}`.trim();
        } else if (type === 'shock') {
            category = 'shock';
            const b = document.getElementById('shockBrand').value;
            const m = document.getElementById('shockModel').value;
            const y = document.getElementById('shockYear').value;
            q = b || m || '';
            summary = `Shock ${b || 'Supercar'} ${m || ''} ${y ? '(' + y + ')' : ''}`.trim();
        } else if (type === 'rem') {
            category = 'rem';
            const b = document.getElementById('remMerek').value;
            const y = document.getElementById('remTahun').value;
            const t = document.getElementById('remType').value;
            q = t || b || '';
            summary = `Rem ${b || 'Supercar'} ${t ? '• ' + t : ''} ${y ? '(' + y + ')' : ''}`.trim();
        } else if (type === 'aki') {
            category = 'aki';
            const amp = document.getElementById('akiAmpere').value;
            q = amp || '';
            summary = `Aki ${amp || '75 Amp'}`;
        }

        const params = new URLSearchParams({ category, summary });
        if (q) params.set('q', q);
        window.location.href = `{{ route('sparepart.search') }}?${params.toString()}`;
        return;
        let filterLabel = '';

        if (type === 'ban-size') {
            const w = document.getElementById('banLebar').value || '295';
            const r = document.getElementById('banRasio').value || '30';
            const rim = document.getElementById('banRim').value || '20';
            filterLabel = `Ukuran Ban ${w}/${r} R${rim}`;
        } else if (type === 'ban-car') {
            const m = document.getElementById('banMerek').value || 'Supercar';
            const y = document.getElementById('banTahun').value || 'Terbaru';
            const mod = document.getElementById('banModel').value || 'Semua Model';
            filterLabel = `${m} (${y}) • ${mod}`;
        } else if (type === 'oli') {
            const lo = document.getElementById('oliLow').value || '0W';
            const hi = document.getElementById('oliHigh').value || '40';
            const eng = document.getElementById('oliEngine').value || 'Supercar Engine';
            filterLabel = `Viskositas ${lo}-${hi} • ${eng}`;
        } else if (type === 'shock') {
            const b = document.getElementById('shockBrand').value || 'Supercar';
            const m = document.getElementById('shockModel').value || 'Active Damper';
            const y = document.getElementById('shockYear').value || 'All Years';
            filterLabel = `${b} ${m} (${y})`;
        } else if (type === 'rem') {
            const b = document.getElementById('remMerek').value || 'Supercar';
            const y = document.getElementById('remTahun').value || 'All Years';
            const t = document.getElementById('remType').value || 'Carbon Ceramic / Rotor';
            filterLabel = `${b} (${y}) • ${t}`;
        } else if (type === 'aki') {
            const amp = document.getElementById('akiAmpere').value || '75 Amp';
            filterLabel = `Kapasitas ${amp}`;
        }

        const items = catalogSampleData[type] || [];
        document.getElementById('spResultsTitle').innerText = 'Rekomendasi Produk: ' + filterLabel;
        document.getElementById('spResultsSubtitle').innerText = 'Menampilkan komponen OEM CBU yang kompatibel untuk spesifikasi pilihan Anda';

        const grid = document.getElementById('spResultsGrid');
        grid.innerHTML = items.map(item => {
            const waText = encodeURIComponent(`Halo Climax Sport, saya ingin pesan / tanya ketersediaan: ${item.name} (${filterLabel})`);
            return `
                <div class="col-md-4">
                    <div class="sp-result-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge font-monospace" style="background: rgba(255,255,255,0.08); color: #e2e8f0; font-size: 0.68rem;">${item.badge}</span>
                        </div>
                        <h6 class="text-white fw-bold font-outfit mb-0">${item.name}</h6>
                        <small class="text-white-50">${item.spec}</small>
                        <div class="text-white fw-bold font-monospace mt-auto pt-2">${item.price}</div>
                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text=${waText}" target="_blank" class="btn btn-sm btn-outline-light rounded-3 mt-1">
                            <i class="fa-brands fa-whatsapp text-success me-1"></i> Pesan / Konsultasi
                        </a>
                    </div>
                </div>
            `;
        }).join('');

        const resultsBox = document.getElementById('spFinderResults');
        resultsBox.classList.add('show');
        resultsBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function setupCascade(ids) {
        const selects = ids.map(id => document.getElementById(id)).filter(Boolean);
        if (selects.length < 2) return;

        selects.forEach((sel, idx) => {
            if (idx > 0) {
                sel.dataset.savedOptions = sel.innerHTML;
                const firstOpt = sel.options[0] ? sel.options[0].outerHTML : '<option value="">-- Pilih --</option>';
                sel.innerHTML = firstOpt;
                sel.disabled = true;
            }
            sel.addEventListener('change', function () {
                const hasVal = this.value !== '';
                for (let j = idx + 1; j < selects.length; j++) {
                    const nextSel = selects[j];
                    const firstOpt = nextSel.options[0] ? nextSel.options[0].outerHTML : '<option value="">-- Pilih --</option>';
                    if (j === idx + 1 && hasVal) {
                        nextSel.innerHTML = nextSel.dataset.savedOptions || firstOpt;
                        nextSel.disabled = false;
                        nextSel.value = '';
                    } else {
                        nextSel.innerHTML = firstOpt;
                        nextSel.disabled = true;
                        nextSel.value = '';
                    }
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        setupCascade(['banLebar', 'banRasio', 'banRim']);
        setupCascade(['banMerek', 'banTahun', 'banModel']);
        setupCascade(['oliEngine', 'oliLow', 'oliHigh']);
        setupCascade(['shockBrand', 'shockModel', 'shockYear']);
        setupCascade(['remMerek', 'remTahun', 'remType']);
    });
</script>
@endsection
