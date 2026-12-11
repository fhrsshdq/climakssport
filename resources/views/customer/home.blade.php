@extends('customer.layout')



@section('content')



<style>



    /* Supercar Showroom Hero Styling */



    .porsche-hero {



        position: relative;



        height: 100vh;



        min-height: 100vh;



        display: flex;



        align-items: flex-end;



        padding-bottom: 75px;



        overflow: hidden;



        border-bottom: 1px solid var(--porsche-border);



        background-color: #0a0a0a;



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



        background: linear-gradient(180deg, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.15) 45%, rgba(10,10,10,0.96) 100%);



        z-index: 2;



    }



    .porsche-hero .container {



        position: relative;



        z-index: 3;



    }



    .hero-caption-wrap {



        max-width: 860px;



    }



    /* Clean Porsche-Like Headline (Matches Image 1 Exactly) */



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



    /* Minimalist Dark Button (Matches Image 1 Exactly) */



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



    /* Floating Sound Toggle Pill (Bottom Right) */



    .hero-sound-pill {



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



    .hero-sound-pill:hover {



        background: rgba(45, 45, 50, 0.95);



        border-color: rgba(255, 255, 255, 0.35);



        transform: translateY(-2px);



    }



    .hero-sound-pill.active {



        background: rgba(255, 255, 255, 0.95);



        color: #0a0a0a;



        border-color: #ffffff;



        box-shadow: 0 0 18px rgba(255, 255, 255, 0.35);



    }



    /* ============================================================ */



    /* DESTINATION SHOWCASE SECTION (DYNAMIC LUXURY STUDIO THEME)  */



    /* ============================================================ */



    .about-destination-section {



        position: relative;



        background-color: #ffffff;



        min-height: 560px;



        display: flex;



        align-items: center;



        overflow: hidden;



        padding: 85px 0 90px;



        border: none !important;



        transition: background-color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .about-destination-section.theme-dark {



        background-color: #0a0a0c !important;



        border: none !important;



    }



    .about-destination-content {



        position: relative;



        z-index: 10;



    }



    .dest-car-showcase-wrap {



        position: relative;



        display: inline-flex;



        align-items: center;



        justify-content: center;



        width: 100%;



        max-width: 660px;



        margin-left: auto;



    }



    @media (min-width: 992px) {



        .dest-car-showcase-wrap {



            transform: translateX(40px);



        }



    }



    @media (min-width: 1400px) {



        .dest-car-showcase-wrap {



            transform: translateX(70px);



        }



    }



    .dest-car-glow {



        position: absolute;



        width: 85%;



        height: 70%;



        top: 25%;



        left: 7%;



        background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.04) 0%, transparent 70%);



        filter: blur(25px);



        pointer-events: none;



        z-index: 1;



        transition: background 0.85s ease;



    }



    .about-destination-section.theme-dark .dest-car-glow {



        background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.06) 0%, transparent 70%);



    }



    .dest-car-img {



        position: relative;



        z-index: 2;



        width: 100%;



        max-width: 630px;



        height: auto;



        object-fit: contain;



        filter: drop-shadow(0 20px 25px rgba(0, 0, 0, 0.16)) drop-shadow(0 4px 10px rgba(0, 0, 0, 0.1));
        pointer-events: none;
        user-select: none;
    }

    .dest-car-showcase-wrap:hover .dest-car-img {
        transform: none !important;
    }



    .dest-badge-wrap {



        display: inline-flex;



        align-items: center;



        gap: 12px;



        margin-bottom: 16px;



    }



    .dest-red-bar {



        width: 34px;



        height: 2px;



        background-color: #0f172a;



        display: inline-block;



        transition: background-color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .about-destination-section.theme-dark .dest-red-bar {



        background-color: rgba(255, 255, 255, 0.5) !important;



    }



    .dest-badge-text {



        font-family: 'Outfit', sans-serif;



        font-size: 0.72rem;



        font-weight: 700;



        letter-spacing: 0.25em;



        text-transform: uppercase;



        color: #64748b;



        transition: color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .about-destination-section.theme-dark .dest-badge-text {



        color: #94a3b8 !important;



    }



        .dest-main-title {
        font-family: 'Outfit', -apple-system, sans-serif;
        font-size: clamp(2.1rem, 4vw, 3rem);
        font-weight: 900;
        letter-spacing: -0.02em;
        text-transform: uppercase;
        font-style: italic;
        color: #0f172a;
        line-height: 1.05;
        margin-bottom: 22px;
        transition: color 0.85s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .about-destination-section.theme-dark .dest-main-title {
        color: #ffffff !important;
    }

    .dest-main-logo {
        height: clamp(38px, 4.4vw, 54px);
        width: auto;
        max-width: 100%;
        object-fit: contain;
        display: block;
        margin-bottom: 22px;
        filter: brightness(0);
        transition: filter 0.85s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease;
    }

    .about-destination-section.theme-dark .dest-main-logo {
        filter: brightness(1);
    }

    @media (max-width: 768px) {
        .dest-main-logo {
            height: clamp(30px, 6vw, 42px);
            margin-bottom: 18px;
        }
    }

    .dest-text-wrap {



        max-width: 560px;



    }



    .dest-paragraph {



        font-family: 'Plus Jakarta Sans', sans-serif;



        font-size: 0.92rem;



        line-height: 1.75;



        color: #475569;



        font-weight: 400;



        margin-bottom: 16px;



        transition: color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .about-destination-section.theme-dark .dest-paragraph {



        color: #cbd5e1 !important;



    }



    .dest-brand-link {



        color: #0f172a;



        font-weight: 700;



        text-decoration: none;



        transition: all 0.25s ease;



        display: inline-block;



    }



    .about-destination-section.theme-dark .dest-brand-link {



        color: #ffffff !important;



    }



    .about-destination-section.theme-dark .dest-brand-link:hover {



        color: #cbd5e1 !important;



    }



    
    /* About Us Action Button */
    .dest-btn-wrap {
        display: flex;
        align-items: center;
        margin-top: 28px;
    }

    .dest-about-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: #0f172a;
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-size: 0.92rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 13px 28px;
        border-radius: 8px;
        border: 1px solid #0f172a;
        text-decoration: none;
        transition: all 0.28s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.16);
    }

    .dest-about-btn:hover {
        background: #020617;
        color: #ffffff;
        border-color: #020617;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.26);
    }

    .dest-about-btn i {
        font-size: 0.82rem;
        transition: transform 0.25s ease;
    }

    .dest-about-btn:hover i {
        transform: translateX(4px);
    }

    /* Dark theme state */
    .about-destination-section.theme-dark .dest-about-btn {
        background: #ffffff !important;
        color: #08080a !important;
        border-color: #ffffff !important;
        box-shadow: 0 4px 20px rgba(255, 255, 255, 0.15) !important;
    }

    .about-destination-section.theme-dark .dest-about-btn:hover {
        background: #f1f5f9 !important;
        color: #000000 !important;
        box-shadow: 0 8px 26px rgba(255, 255, 255, 0.25) !important;
    }

    /* Brand Partners Section - Dynamic Dark Theme Transition (Warna Hitam Sampai Atas / Sampe Situ) */



    .brand-partners-ticker-section {



        background-color: #ffffff;



        border: none !important;



        padding: 50px 0 55px;



        overflow: hidden;



        position: relative;



        transition: background-color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .brand-partners-ticker-section.theme-dark {



        background-color: #0a0a0c !important;



        border: none !important;



    }



    .brand-strip-header {



        display: inline-flex;



        align-items: center;



        justify-content: center;



        gap: 22px;



    }



    .brand-strip-line {



        display: inline-block;



        width: 48px;



        height: 1.5px;



        background-color: #0f172a;



        transition: background-color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .brand-strip-text {



        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;



        font-size: 0.8rem;



        font-weight: 700;



        letter-spacing: 0.28em;



        text-transform: uppercase;



        color: #475569;



        transition: color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .brand-partners-ticker-section.theme-dark .brand-strip-line {



        background-color: rgba(255, 255, 255, 0.45) !important;



    }



    .brand-partners-ticker-section.theme-dark .brand-strip-text {



        color: #cbd5e1 !important;



    }



    @media (max-width: 576px) {



        .brand-strip-header {



            gap: 12px;



        }



        .brand-strip-line {



            width: 24px;



        }



        .brand-strip-text {



            font-size: 0.7rem;



            letter-spacing: 0.18em;



        }



    }



    .brand-partners-ticker-section.theme-dark img.brand-img-wide {



        filter: invert(1) brightness(2);



        transition: filter 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    /* ============================================================ */



    /* TOP 3 SHOWROOM HIGHLIGHT CARDS (PORSCHE 3-GRID STYLE)        */



    /* ============================================================ */



    .top-showcase-trio-wrap {



        max-width: 1040px;



        margin-left: auto;



        margin-right: auto;



        margin-bottom: 125px;



    }



    .top-trio-card {



        position: relative;



        display: block;



        width: 100%;



        height: 215px;



        border-radius: 16px;



        overflow: hidden;



        background-color: #141416;



        text-decoration: none;



        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);



        transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease;



    }



    @media (min-width: 992px) {



        .top-trio-card {



            height: 220px;



        }



    }



    @media (min-width: 1400px) {



        .top-trio-card {



            height: 230px;



        }



    }



    .top-trio-card:hover {



        transform: translateY(-4px);



        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.14);



    }



    .models-section-wrap.theme-dark .top-trio-card {



        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);



    }



    .models-section-wrap.theme-dark .top-trio-card:hover {



        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.7);



    }



    .top-trio-img {



        position: absolute;



        inset: 0;



        width: 100%;



        height: 100%;



        object-fit: cover;



        object-position: center;



        transition: transform 0.7s cubic-bezier(0.165, 0.84, 0.44, 1);



    }



    .top-trio-card:hover .top-trio-img {



        transform: scale(1.06);



    }



    .top-trio-overlay {



        position: absolute;



        inset: 0;



        background: linear-gradient(to top, rgba(0, 0, 0, 0.82) 0%, rgba(0, 0, 0, 0.32) 42%, rgba(0, 0, 0, 0.02) 75%);



        pointer-events: none;



        z-index: 1;



    }



    .top-trio-content {



        position: absolute;



        bottom: 0;



        left: 0;



        right: 0;



        padding: 16px 18px;



        display: flex;



        align-items: center;



        justify-content: space-between;



        gap: 12px;



        z-index: 2;



    }



    .top-trio-title {



        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;



        font-size: 1.02rem;



        font-weight: 500;



        color: #ffffff;



        letter-spacing: -0.01em;



        line-height: 1.2;



        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);



    }



    .top-trio-btn {
        font-family: 'Outfit', sans-serif;
        font-size: 0.85rem;
        font-weight: 700;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.95);
        flex-shrink: 0;
        opacity: 0;
        transform: translateX(4px);
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .top-trio-card:hover .top-trio-btn {
        opacity: 1;
        transform: translateX(0);
    }

    .top-trio-btn i {
        font-size: 0.75rem;
        transition: transform 0.25s ease;
    }

    .top-trio-card:hover .top-trio-btn i {
        transform: translateX(4px);
    }

    @media (hover: none), (max-width: 768px) {
        .top-trio-btn {
            opacity: 1;
            transform: translateX(0);
        }
    }



    @media (max-width: 991px) {



        .top-showcase-trio-wrap {



            max-width: 100%;



            margin-bottom: 80px;



        }



        .top-trio-card {



            height: 200px;



        }



        .top-trio-content {



            padding: 14px 16px;



        }



    }



    @media (max-width: 768px) {



        .top-showcase-trio-wrap {



            margin-bottom: 50px;



        }



        .top-trio-card {



            height: 185px;



        }



    }



    /* Journey Headline Section Spacing - Clean Direct Color Shift */



    .models-section-wrap {



        background-color: #ffffff;



        color: #0f172a;



        padding-top: 85px;



        padding-bottom: 95px;



        border-top: none;



        border-bottom: none !important;



        transition: background-color 0.85s cubic-bezier(0.25, 1, 0.5, 1), color 0.85s cubic-bezier(0.25, 1, 0.5, 1), border-color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .models-section-wrap.theme-dark {



        background-color: #0a0a0c !important;



        color: #ffffff !important;



        border-bottom: none !important;



    }



    #collection,



    .journey-headline-wrap {



        margin-bottom: 115px;



        scroll-margin-top: 140px;



    }



    @media (max-width: 768px) {



        .models-section-wrap {



            padding-top: 50px;



            padding-bottom: 60px;



        }



        #collection,



        .journey-headline-wrap {



            margin-bottom: 60px;



            scroll-margin-top: 95px;



        }



    }



    .journey-headline {



        font-family: 'Outfit', -apple-system, sans-serif;



        font-size: clamp(2.3rem, 5vw, 4.2rem);



        font-weight: 500;



        color: #0f172a;



        letter-spacing: -0.025em;



        line-height: 1.08;



        transition: color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .models-section-wrap.theme-dark .journey-headline {



        color: #ffffff !important;



    }



    /* Experience Section - Dynamic Scroll Color Shift (Hitam Dulu Baru ke Putih) */



    .experience-section-wrap {



        background-color: #080808;



        border-top: none !important;



        border-bottom: none !important;



        margin-bottom: 0 !important;



        transition: background-color 0.85s cubic-bezier(0.25, 1, 0.5, 1), border-color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }



    .experience-section-wrap .exp-subtitle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        color: #94a3b8;
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        margin: 0;
        transition: color 0.85s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .experience-section-wrap .exp-subtitle::before,
    .experience-section-wrap .exp-subtitle::after {
        content: '';
        display: inline-block;
        width: 44px;
        height: 1.2px;
        background-color: currentColor;
        opacity: 0.8;
        transition: background-color 0.85s cubic-bezier(0.25, 1, 0.5, 1);
    }

    @media (max-width: 768px) {
        .experience-section-wrap .exp-subtitle {
            font-size: 0.68rem;
            letter-spacing: 0.16em;
            gap: 10px;
        }
        .experience-section-wrap .exp-subtitle::before,
        .experience-section-wrap .exp-subtitle::after {
            width: 24px;
        }
        .experience-section-wrap .exp-desc {
            font-size: 0.88rem !important;
            margin-top: 10px !important;
        }
    }

    .experience-section-wrap .exp-desc {
        color: #94a3b8;
        font-family: 'Inter', sans-serif;
        font-size: 0.94rem;
        line-height: 1.65;
        max-width: 620px;
        margin-top: 14px;
        transition: color 0.85s cubic-bezier(0.25, 1, 0.5, 1);
    }



    .experience-section-wrap .exp-title {



        color: #ffffff;



        transition: color 0.85s cubic-bezier(0.25, 1, 0.5, 1);



    }







    /* Saat aktif / scroll masuk: Berubah ke Putih */



    .experience-section-wrap.theme-white {



        background-color: #ffffff !important;



        border-top: none !important;



        border-bottom: none !important;



    }



    .experience-section-wrap.theme-white .exp-subtitle {
        color: #38495a !important;
    }



    .experience-section-wrap.theme-white .exp-title {



        color: #0f172a !important;



    }



    .experience-section-wrap.theme-white .exp-desc {



        color: #475569 !important;



    }



    /* Brand Selector Pills */



    .brand-selector-pill {



        display: inline-flex;



        align-items: center;



        gap: 8px;



        padding: 10px 22px;



        border-radius: 30px;



        font-family: 'Outfit', sans-serif;



        font-size: 0.85rem;



        font-weight: 700;



        letter-spacing: 0.5px;



        text-transform: uppercase;



        color: #8e8e93;



        background: rgba(255,255,255,0.04);



        border: 1px solid rgba(255,255,255,0.1);



        text-decoration: none;



        white-space: nowrap;



        transition: all 0.25s ease;



        cursor: pointer;



    }



    .brand-selector-pill:hover,



    .brand-selector-pill.active {



        color: #000000;



        background: #ffffff;



        border-color: #ffffff;



        box-shadow: 0 4px 20px rgba(255,255,255,0.2);



    }



    /* Clean Image-Only Showcase Card */



    .porsche-showcase-card {



        position: relative;



        height: 420px;



        border-radius: 18px;



        overflow: hidden;



        border: 1px solid rgba(0, 0, 0, 0.08);



        background-color: #f8fafc;



        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);



        transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1),



                    box-shadow 0.4s ease,



                    border-color 0.4s ease,



                    background-color 0.4s ease;



        cursor: pointer;



        display: block;



        text-decoration: none;



        color: inherit;



    }



    .models-section-wrap.theme-dark .porsche-showcase-card {



        border-color: rgba(255, 255, 255, 0.1);



        background-color: #141416;



        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);



    }



    .porsche-showcase-card:hover {



        transform: translateY(-4px);



    }



    .models-section-wrap:not(.theme-dark) .porsche-showcase-card:hover {



        border-color: rgba(0, 0, 0, 0.22);



        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12);



    }



    .models-section-wrap.theme-dark .porsche-showcase-card:hover {



        border-color: rgba(255, 255, 255, 0.35);



        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8);



    }



    .porsche-card-bg-img {



        position: absolute;



        inset: 0;



        width: 100%;



        height: 100%;



        object-fit: cover;



        object-position: center;



        transition: transform 0.75s cubic-bezier(0.165, 0.84, 0.44, 1);



        z-index: 1;



    }



    .porsche-showcase-card:hover .porsche-card-bg-img {



        transform: scale(1.06);



    }



    /* Bottom Content Overlay with Dynamic Hover Transition (Matches Brand Page) */



    .porsche-card-bottom-panel {



        position: absolute;



        bottom: 0;



        left: 0;



        right: 0;



        padding: 28px 24px 22px;



        background: linear-gradient(to top, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.5) 45%, rgba(0,0,0,0.02) 85%);



        z-index: 3;



        display: flex;



        align-items: center;



        justify-content: space-between;



        gap: 16px;



    }



    .porsche-card-title {



        font-family: 'Outfit', sans-serif;



        font-weight: 700;



        font-size: 1.15rem;



        color: #ffffff;



        text-transform: uppercase;



        letter-spacing: 0.02em;



        margin-bottom: 2px;



        line-height: 1.25;



        text-shadow: 0 2px 8px rgba(0,0,0,0.85);



    }



    .porsche-card-subtitle {



        font-size: 0.8rem;



        color: #d1d5db;



        margin-bottom: 0;



        white-space: nowrap;



        overflow: hidden;



        text-overflow: ellipsis;



        text-shadow: 0 1px 4px rgba(0,0,0,0.85);



    }



    .porsche-card-right-action {



        flex-shrink: 0;



        position: relative;



        display: flex;



        align-items: center;



        justify-content: flex-end;



        text-align: right;



    }



    .porsche-card-tag-default {



        font-family: var(--bs-font-monospace, monospace);



        font-size: 0.75rem;



        text-transform: uppercase;



        letter-spacing: 0.08em;



        color: #d1d5db;



        white-space: nowrap;



        text-shadow: 0 1px 4px rgba(0,0,0,0.85);



        transition: opacity 0.28s ease, transform 0.28s ease;



        opacity: 1;



        transform: translateX(0);



    }



    .porsche-showcase-card:hover .porsche-card-tag-default {



        opacity: 0 !important;



        pointer-events: none !important;



        transform: translateX(4px) !important;



    }



    .porsche-card-tag-hover {



        position: absolute;



        right: 0;



        font-family: 'Outfit', sans-serif;



        font-size: 0.85rem;



        font-weight: 700;



        color: #ffffff;



        display: inline-flex;



        align-items: center;



        gap: 6px;



        white-space: nowrap;



        text-shadow: 0 2px 8px rgba(0,0,0,0.95);



        transition: opacity 0.28s ease, transform 0.28s ease;



        opacity: 0;



        pointer-events: none;



        transform: translateX(4px);



    }



    .porsche-showcase-card:hover .porsche-card-tag-hover {



        opacity: 1 !important;



        pointer-events: auto !important;



        transform: translateX(0) !important;



    }



    .porsche-card-tag-hover i {



        transition: transform 0.25s ease;



    }



    .porsche-showcase-card:hover .porsche-card-tag-hover i {



        transform: translateX(4px);



    }



    /* ============================================================ */



    /* INFINITE BRAND LOGO MARQUEE (PRESTIGE LUXURY SUPERCAR STRIP) */



    /* ============================================================ */



    .brand-marquee-container {



        position: relative;



        width: 100%;



        overflow: hidden;



        padding: 16px 0 24px;



        mask-image: linear-gradient(to right, transparent, black 6%, black 94%, transparent);



        -webkit-mask-image: linear-gradient(to right, transparent, black 6%, black 94%, transparent);



        --marquee-gap: clamp(48px, 5vw, 80px);



    }



    .brand-marquee-track {



        display: flex;



        width: max-content;



        gap: var(--marquee-gap);



        user-select: none;



    }



    .brand-marquee-group {



        display: flex;



        align-items: center;



        gap: var(--marquee-gap);



        flex-shrink: 0;



        animation: marqueeScroll 50s linear infinite;



        will-change: transform;



    }



    .brand-marquee-container:hover .brand-marquee-group {



        animation-play-state: paused;



    }



    @keyframes marqueeScroll {



        from {



            transform: translateX(0);



        }



        to {



            transform: translateX(calc(-100% - var(--marquee-gap)));



        }



    }



    .brand-marquee-item {



        display: inline-flex;



        align-items: center;



        justify-content: center;



        background: transparent !important;



        border: none !important;



        padding: 4px 8px;



        text-decoration: none;



        transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1), opacity 0.3s ease;



        opacity: 0.92;



        flex-shrink: 0;



    }



    .brand-marquee-item:hover {



        background: transparent !important;



        border: none !important;



        box-shadow: none !important;



        transform: translateY(-3px) scale(1.08);



        opacity: 1;



    }



    .brand-marquee-img {



        width: auto;



        object-fit: contain;



        filter: drop-shadow(0 3px 10px rgba(0,0,0,0.08));



        transition: filter 0.35s ease, transform 0.35s ease;



        pointer-events: none;



    }



    .brand-img-badge {



        height: clamp(42px, 3.6vw, 52px);



        max-width: 85px;



    }



    .brand-img-wide {



        height: clamp(24px, 2vw, 30px);



        max-width: 140px;



    }



    .brand-marquee-item:hover .brand-marquee-img {



        filter: drop-shadow(0 8px 18px rgba(0,0,0,0.18)) brightness(1.06);



    }



    @media (max-width: 576px) {



        .brand-img-badge {



            height: 36px;



            max-width: 65px;



        }



        .brand-img-wide {



            height: 20px;



            max-width: 110px;



        }



        .brand-marquee-container {



            --marquee-gap: 36px;



        }



        .brand-marquee-group {



            animation-duration: 38s;



        }



    }



    /* Explore Brand CTA */



    .explore-brand-cta {



        display: inline-flex;



        align-items: center;



        gap: 10px;



        padding: 14px 36px;



        background: #ffffff;



        color: #000000;



        font-family: 'Outfit', sans-serif;



        font-size: 0.9rem;



        font-weight: 800;



        letter-spacing: 1px;



        text-transform: uppercase;



        border-radius: 4px;



        text-decoration: none;



        transition: all 0.25s ease;



        border: 2px solid #ffffff;



    }



    .explore-brand-cta:hover {



        background: transparent;



        color: #ffffff;



        box-shadow: 0 8px 25px rgba(255,255,255,0.15);



    }



    /* Experience Card Section (Matching Porsche / Car Grid Luxury Hover Swap) */
    .experience-card {
        position: relative;
        height: 420px;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background-color: #121217;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
        transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1),
                    border-color 0.35s ease,
                    box-shadow 0.35s ease;
        display: block;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }

    .experience-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 255, 255, 0.35);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.9);
        color: inherit;
    }

    .experience-card-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.75s cubic-bezier(0.165, 0.84, 0.44, 1);
        z-index: 1;
    }

    .experience-card:hover .experience-card-bg {
        transform: scale(1.06);
    }

    .experience-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.92) 0%, rgba(0, 0, 0, 0.45) 40%, rgba(0, 0, 0, 0.02) 75%);
        pointer-events: none;
        z-index: 2;
    }

    .experience-card-bottom-panel {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 24px 22px;
        z-index: 3;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .experience-card-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 1.15rem;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        margin-bottom: 3px;
        line-height: 1.25;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.85);
    }

    .experience-card-subtitle {
        font-size: 0.82rem;
        color: #cbd5e1;
        margin-bottom: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.85);
    }

    .experience-card-right-action {
        flex-shrink: 0;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        text-align: right;
    }

    .exp-card-tag-default {
        font-family: var(--bs-font-monospace, monospace);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #cbd5e1;
        white-space: nowrap;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.85);
        opacity: 1;
        transform: translateX(0);
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .experience-card:hover .exp-card-tag-default {
        opacity: 0 !important;
        pointer-events: none !important;
        transform: translateX(4px) !important;
    }

    .exp-card-tag-hover {
        position: absolute;
        right: 0;
        font-family: 'Outfit', sans-serif;
        font-size: 0.85rem;
        font-weight: 700;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.95);
        opacity: 0;
        pointer-events: none;
        transform: translateX(4px);
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .experience-card:hover .exp-card-tag-hover {
        opacity: 1 !important;
        pointer-events: auto !important;
        transform: translateX(0) !important;
    }

    .exp-card-tag-hover i {
        font-size: 0.75rem;
        transition: transform 0.25s ease;
    }

    .experience-card:hover .exp-card-tag-hover i {
        transform: translateX(4px);
    }



    /* Modal Styling */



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



<!-- Supercar Showroom Cinematic Hero Section -->



<section class="porsche-hero">



    <!-- Custom BGM Audio Element -->



    <audio id="customBgm" loop preload="auto">



        @php



            $audioFiles = glob(public_path('audio/*.{mp3,wav,ogg,m4a,MP3}'), GLOB_BRACE);



        @endphp



        @if(!empty($audioFiles))



            @foreach($audioFiles as $audioPath)



                <source src="{{ asset('audio/' . basename($audioPath)) }}" type="audio/mpeg">



            @endforeach



        @endif



        <source src="{{ asset('audio/bgm.mp3') }}" type="audio/mpeg">



    </audio>



    <!-- Background Video Player -->



    <video autoplay loop muted playsinline class="hero-video-bg" poster="https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=2070&auto=format&fit=crop">



        <source src="{{ asset('videos/Mercedes-Benz AMG ONE Taking the Formula 1 Experience to the Streets  1 of 275 - F1RST MOTORS (1080p, h264).mp4') }}" type="video/mp4">



        <source src="{{ asset('videos/hero-porsche.mp4') }}" type="video/mp4">



    </video>



    <div class="hero-overlay"></div>



    <div class="container">



        <div class="hero-caption-wrap">



            <h1 class="hero-porsche-headline">



                Driven by the love<br>



                for sports cars.



            </h1>



            <div>



                <a href="#collection" class="btn-discover-more">



                    Discover more



                </a>



            </div>



        </div>



    </div>



    <!-- Minimalist Floating Sound Pill in Bottom-Right -->



    <button type="button" id="heroSoundToggleBtn" class="hero-sound-pill" onclick="toggleHeroSound()" title="Aktifkan Suara Mesin / Audio BGM">



        <i id="heroSoundIcon" class="fa-solid fa-volume-xmark"></i>



        <span id="heroSoundText">Sound OFF</span>



    </button>



</section>



<!-- Climax Sport Premier Luxury Showcase Section (F1rst Motors Style) -->



<section class="about-destination-section" id="about-destination-section">



    <div class="container about-destination-content">



        <div class="row align-items-center gy-5">



            <!-- Left Column: Typography -->



            <div class="col-12 col-lg-6 col-xl-6">



                <!-- Subtitle with Accent Bar -->



                <div class="dest-badge-wrap">



                    <span class="dest-red-bar"></span>



                    <span class="dest-badge-text">INDONESIA'S PREMIER LUXURY CAR DESTINATION</span>



                </div>



                <!-- Main Bold Title -->



                <h2 class="dest-main-title" aria-label="CLIMAX SPORT">
                    <span class="visually-hidden">CLIMAX SPORT</span>
                    <img src="{{ asset('images/climax-logo-white.png') }}" alt="CLIMAX SPORT" class="dest-main-logo">
                </h2>



                <!-- Narrative Text with Linked Supercar Brands -->



                <div class="dest-text-wrap">



                    <p class="dest-paragraph">



                        Climax Sport in Jakarta is recognized as the premier luxury car destination in Indonesia, offering an unrivaled collection of modern supercars, hypercars, and luxury automobiles. Our showroom features exclusive brands including 



                        <a href="{{ route('brand.show', 'ferrari') }}" class="dest-brand-link">Ferrari</a>, 



                        <a href="{{ route('brand.show', 'lamborghini') }}" class="dest-brand-link">Lamborghini</a>, 



                        <a href="{{ route('brand.show', 'porsche') }}" class="dest-brand-link">Porsche</a>, 



                        <a href="{{ route('brand.show', 'mclaren') }}" class="dest-brand-link">McLaren</a>, 



                        <a href="{{ route('brand.show', 'mercedes-benz') }}" class="dest-brand-link">Mercedes-Benz</a>, and 



                        <a href="{{ route('brand.show', 'bmw') }}" class="dest-brand-link">BMW</a>.



                    </p>



                    <p class="dest-paragraph mb-0">



                        Renowned nationwide, Climax Sport boasts an unparalleled collection of luxury vehicles, establishing Jakarta as the ultimate hub for car enthusiasts and collectors in search of the world's most exquisite automobiles.



                    </p>



                    <!-- About Us Action Button -->

                    <div class="dest-btn-wrap">

                        <a href="{{ route('about') }}" class="dest-about-btn">

                            <span>About Us</span>

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>



                </div>



            </div>



            <!-- Right Column: McLaren Senna Transparent Cutout -->



            <div class="col-12 col-lg-6 col-xl-6 text-center text-lg-end">



                <div class="dest-car-showcase-wrap">



                    <div class="dest-car-glow" aria-hidden="true"></div>



                    <img src="{{ asset('images/mclaren-senna-cutout-tight.png') }}"



                         alt="McLaren Senna - Climax Sport"



                         class="dest-car-img"



                         loading="lazy">



                </div>



            </div>



        </div>



    </div>



</section>



<!-- Official Supercar Brand Partners Ticker / Infinite Marquee (Dipindahkan ke atas setelah Video Hero) -->



<section class="brand-partners-ticker-section" id="partners-section">



    <div class="container text-center mb-3 pb-1">



        <div class="brand-strip-header">



            <span class="brand-strip-line"></span>



            <span class="brand-strip-text">THE WORLD'S FINEST BRANDS</span>



            <span class="brand-strip-line"></span>



        </div>



    </div>



    <!-- Infinite Scrolling Marquee Wrapper -->



    <div class="brand-marquee-container">



        <div class="brand-marquee-track">



            @php



                $partnerLogos = [



                    ['slug' => 'mercedes-benz', 'name' => 'Mercedes-Benz', 'file' => 'mercedes-benz.png'],



                    ['slug' => 'bmw', 'name' => 'BMW', 'file' => 'bmw.png'],



                    ['slug' => 'porsche', 'name' => 'Porsche', 'file' => 'porsche.png'],



                    ['slug' => 'lamborghini', 'name' => 'Lamborghini', 'file' => 'lamborghini.png'],



                    ['slug' => 'ferrari', 'name' => 'Ferrari', 'file' => 'ferrari.png'],



                    ['slug' => 'mclaren', 'name' => 'McLaren', 'file' => 'mclaren-dark.svg']



                ];



            @endphp



            <!-- Group 1: Continuous Seamless Brand Strip -->



            <div class="brand-marquee-group">



                @for ($loopIdx = 0; $loopIdx < 5; $loopIdx++)



                    @foreach($partnerLogos as $bLogo)



                        <a href="{{ route('brand.show', $bLogo['slug']) }}" class="brand-marquee-item" title="Lihat Koleksi {{ $bLogo['name'] }}">



                            <img src="{{ asset('images/brands/' . $bLogo['file']) }}" alt="{{ $bLogo['name'] }}" class="brand-marquee-img {{ $bLogo['slug'] === 'mclaren' ? 'brand-img-wide' : 'brand-img-badge' }}">



                        </a>



                    @endforeach



                @endfor



            </div>



            <!-- Group 2: Duplicate for 100% Seamless Infinite Loop (Never Ends / No Blank Space) -->



            <div class="brand-marquee-group" aria-hidden="true">



                @for ($loopIdx = 0; $loopIdx < 5; $loopIdx++)



                    @foreach($partnerLogos as $bLogo)



                        <a href="{{ route('brand.show', $bLogo['slug']) }}" class="brand-marquee-item" tabindex="-1" title="Lihat Koleksi {{ $bLogo['name'] }}">



                            <img src="{{ asset('images/brands/' . $bLogo['file']) }}" alt="{{ $bLogo['name'] }}" class="brand-marquee-img {{ $bLogo['slug'] === 'mclaren' ? 'brand-img-wide' : 'brand-img-badge' }}">



                        </a>



                    @endforeach



                @endfor



            </div>



        </div>



    </div>



</section>



<!-- Supercar Models Showcase Section -->



<section id="models-section" class="models-section-wrap">



    <div class="container">



        @php



            /*



             |--------------------------------------------------------------------------



             | 3 MOBIL TERBAIK SHOWROOM (PORSCHE STYLE 3-GRID)



             |--------------------------------------------------------------------------



             | Anda bisa bebas mengganti nama, gambar, dan link mobil terbaik showroom di sini:



             */



            $car911 = \App\Models\Kendaraan::where('name', 'LIKE', '%911 GT3 RS%')->first();
            $carSenna = \App\Models\Kendaraan::where('name', 'LIKE', '%Senna%')->first();
            $carSF90 = \App\Models\Kendaraan::where('name', 'LIKE', '%SF90 XX%')->first();

            $showroomTop3Cars = [
                [
                    'name' => '911 GT3 RS.',
                    'image' => ($car911 && $car911->image_url) ? $car911->image_url : asset('images/cars/porsche-porsche-911-gt3-rs-992.jpg'),
                    'link' => route('car.show', $car911 ? $car911->id : 18),
                ],
                [
                    'name' => 'McLaren Senna.',
                    'image' => ($carSenna && $carSenna->image_url) ? $carSenna->image_url : asset('images/cars/mclaren-mclaren-senna.jpg'),
                    'link' => route('car.show', $carSenna ? $carSenna->id : 32),
                ],
                [
                    'name' => 'Ferrari SF90 XX.',
                    'image' => ($carSF90 && $carSF90->image_url) ? $carSF90->image_url : asset('images/cars/ferrari-ferrari-sf90-xx-stradale.jpg'),
                    'link' => route('car.show', $carSF90 ? $carSF90->id : 23),
                ],
            ];



        @endphp



        <!-- 3 Highlight Mobil Terbaik Showroom (Porsche 3-Grid Style) -->



        <div class="top-showcase-trio-wrap">



            <div class="row g-3">



                @foreach($showroomTop3Cars as $topCar)



                    <div class="col-12 col-md-4">



                        <a href="{{ $topCar['link'] }}" class="top-trio-card" title="{{ $topCar['name'] }}">



                            <img src="{{ $topCar['image'] }}" 



                                 alt="{{ $topCar['name'] }}" 



                                 class="top-trio-img" 



                                 loading="lazy">



                            <div class="top-trio-overlay"></div>



                            <div class="top-trio-content">



                                <span class="top-trio-title">{{ $topCar['name'] }}</span>



                                <span class="top-trio-btn">
                                    Lihat Detail <i class="fa-solid fa-arrow-right-long text-xs ms-1"></i>
                                </span>



                            </div>



                        </a>



                    </div>



                @endforeach



            </div>



        </div>



        @php



            $dbBrands = \App\Models\Brand::where('is_active', true)->orderBy('order')->get();



            if ($dbBrands->count() > 0) {



                $brandShowcase = [];



                foreach ($dbBrands as $dbB) {



                    $brandShowcase[$dbB->slug] = [



                        'slug' => $dbB->slug,



                        'name' => $dbB->name,



                        'collection' => $dbB->collection_title ?: ($dbB->name . ' Collection'),



                        'keywords' => $dbB->keywords ?: [$dbB->slug],



                        'fallback_img' => match($dbB->slug) {
                            'mercedes-benz' => asset('images/brands/mercedes-benz.jpg'),
                            'mclaren' => asset('images/brands/mclaren.jpg'),
                            'bmw' => asset('images/brands/bmw.jpg'),
                            'porsche' => asset('images/brands/porsche.jpg'),
                            'lamborghini' => asset('images/brands/lamborghini.jpg'),
                            default => $dbB->cover_image_url,
                        },



                        'video_source' => $dbB->video_source,



                    ];



                }



            } else {



                $brandShowcase = [



                    'mercedes-benz' => [



                        'slug' => 'mercedes-benz',



                        'name' => 'Mercedes-Benz',



                        'collection' => 'Mercedes-Benz & AMG Collection',



                        'keywords' => ['mercedes', 'amg', 'maybach', 'mercy'],



                        'fallback_img' => asset('images/brands/mercedes-benz.jpg'),



                    ],



                    'bmw' => [



                        'slug' => 'bmw',



                        'name' => 'BMW',



                        'collection' => 'BMW M Motorsport Collection',



                        'keywords' => ['bmw'],



                        'fallback_img' => asset('images/brands/bmw.jpg'),



                    ],



                    'porsche' => [



                        'slug' => 'porsche',



                        'name' => 'Porsche',



                        'collection' => 'Porsche 911 & GT Motorsport Collection',



                        'keywords' => ['porsche'],



                        'fallback_img' => asset('images/brands/porsche.jpg'),



                    ],



                    'lamborghini' => [



                        'slug' => 'lamborghini',



                        'name' => 'Lamborghini',



                        'collection' => 'Lamborghini Bull Collection',



                        'keywords' => ['lamborghini', 'lambo'],



                        'fallback_img' => asset('images/brands/lamborghini.jpg'),



                    ],



                    'ferrari' => [



                        'slug' => 'ferrari',



                        'name' => 'Ferrari',



                        'collection' => 'Scuderia Ferrari Collection',



                        'keywords' => ['ferrari', 'scuderia'],



                        'fallback_img' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=1200&auto=format&fit=crop',



                    ],



                    'mclaren' => [



                        'slug' => 'mclaren',



                        'name' => 'McLaren',



                        'collection' => 'McLaren Ultimate Supercar Collection',



                        'keywords' => ['mclaren'],



                        'fallback_img' => asset('images/brands/mclaren.jpg'),



                    ],



                ];



            }



        @endphp



        <!-- Journey Headline (Target anchor for navbar 'Collection' link) -->



        <div class="journey-headline-wrap" id="collection">



            <h2 class="journey-headline mb-0">Your Climax Sport journey starts now.</h2>



        </div>



        <!-- Brand Showcase Cards Grid (Each card is a different car brand) -->



        <div class="row g-4" id="models-grid">



            @foreach($brandShowcase as $bKey => $bData)



                @php



                    $carsInBrand = $kendaraans->filter(function($c) use ($bData) {



                        $brandLower = strtolower($c->brand);



                        foreach ($bData['keywords'] as $kw) {



                            if (str_contains($brandLower, $kw)) return true;



                        }



                        return false;



                    });



                    $modelCount = $carsInBrand->count();



                    $leadCar = $carsInBrand->first();



                    $bgImg = !empty($bData['fallback_img']) ? $bData['fallback_img'] : (($leadCar && $leadCar->image_url) ? $leadCar->image_url : 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop');



                @endphp



                <div class="col-12 col-md-6">



                    <a href="{{ route('brand.show', $bData['slug']) }}"



                       class="porsche-showcase-card"



                       title="Lihat Semua Model {{ $bData['name'] }}">



                        <img src="{{ $bgImg }}"



                             alt="{{ $bData['name'] }}"



                             class="porsche-card-bg-img"



                             loading="lazy"



                             onerror="this.onerror=null;this.src='{{ $bData['fallback_img'] }}';">



                        



                        <!-- Bottom Content Overlay with Dynamic Hover Transition -->



                        <div class="porsche-card-bottom-panel">



                            <div class="min-w-0 flex-grow-1 overflow-hidden pe-2">



                                <h3 class="porsche-card-title text-truncate">{{ strtoupper($bData['name']) }}</h3>



                                <p class="porsche-card-subtitle text-truncate">



                                    {{ $bData['collection'] }}



                                </p>



                            </div>



                            <div class="porsche-card-right-action ps-2">



                                <!-- Normal state: Model count -->



                                <span class="porsche-card-tag-default">



                                    {{ $modelCount > 0 ? $modelCount . ' MODEL' : 'SUPERCAR LINEUP' }}



                                </span>



                                <!-- Hover state: Ganti teks ajakan masuk ke katalog brand -->



                                <span class="porsche-card-tag-hover">



                                    Lihat Semua Model <i class="fa-solid fa-arrow-right-long text-xs ms-1"></i>



                                </span>



                            </div>



                        </div>



                    </a>



                </div>



            @endforeach



        </div>



    </div>



</section>



<!-- Supercar Experience Section (Hitam Dulu Baru ke Putih) -->



<section id="experience-section" class="experience-section-wrap py-5">



    <div class="container py-5">



        <div class="text-center mb-5">
            <h2 class="exp-subtitle exp-title text-uppercase fw-bold mb-0">
                THE ULTIMATE EXPERIENCE
            </h2>
            <p class="exp-desc mx-auto mb-0 font-jakarta">
                Layanan pengalaman supercar eksklusif untuk Anda — mulai dari uji performa di lintasan privat, perawatan teknis berstandar resmi pabrikan, hingga konsultasi showroom VIP.
            </p>
        </div>



        <div class="row g-4 justify-content-center mx-auto" style="max-width: 1020px;">



            <!-- 01 / SERVICE -->
            <div class="col-md-6">
                <a href="{{ route('service.index') }}" class="experience-card" title="Lihat Detail Supercar Service Care">
                    <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=1000&auto=format&fit=crop" class="experience-card-bg" alt="Supercar Service" loading="lazy">
                    <div class="experience-card-overlay"></div>
                    <div class="experience-card-bottom-panel">
                        <div class="min-w-0 flex-grow-1 overflow-hidden pe-2">
                            <h3 class="experience-card-title text-truncate">SUPERCAR SERVICE</h3>
                            <p class="experience-card-subtitle text-truncate">
                                Fasilitas Servis &amp; Invoice Digital
                            </p>
                        </div>
                        <div class="experience-card-right-action ps-2">
                            <span class="exp-card-tag-default">01 / SERVICE</span>
                            <span class="exp-card-tag-hover">
                                Lihat Detail <i class="fa-solid fa-arrow-right-long text-xs ms-1"></i>
                            </span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 02 / SPAREPART -->
            <div class="col-md-6">
                <a href="{{ route('sparepart.index') }}" class="experience-card" title="Lihat Detail Original Spareparts">
                    <img src="https://images.unsplash.com/photo-1486006920555-c77dce18193b?q=80&w=1000&auto=format&fit=crop" class="experience-card-bg" alt="Genuine Spareparts" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1000&auto=format&fit=crop';" loading="lazy">
                    <div class="experience-card-overlay"></div>
                    <div class="experience-card-bottom-panel">
                        <div class="min-w-0 flex-grow-1 overflow-hidden pe-2">
                            <h3 class="experience-card-title text-truncate">ORIGINAL SPAREPARTS</h3>
                            <p class="experience-card-subtitle text-truncate">
                                Suku Cadang &amp; Aksesori CBU Resmi
                            </p>
                        </div>
                        <div class="experience-card-right-action ps-2">
                            <span class="exp-card-tag-default">02 / SPAREPART</span>
                            <span class="exp-card-tag-hover">
                                Lihat Detail <i class="fa-solid fa-arrow-right-long text-xs ms-1"></i>
                            </span>
                        </div>
                    </div>
                </a>
            </div>



        </div>



    </div>



</section>



<!-- MODAL DETAIL LENGKAP & SPESIFIKASI MOBIL (UNTUK CS & CUSTOMER) -->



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



                <div class="row g-4 justify-content-center mx-auto" style="max-width: 1020px;">



                    <!-- Left Column: Photo & Price & Key Highlights -->



                    <div class="col-lg-5">



                        <div class="position-relative rounded overflow-hidden mb-3 border border-secondary" style="height: 320px; background: #000;">



                            <img id="detailCarImage" src="" alt="Car Image" class="w-100 h-100 object-fit-cover">



                            <span id="detailCarPrice" class="price-tag position-absolute bottom-0 end-0 m-3 fs-6">Rp 0 OTR</span>



                        </div>



                        <!-- 4 Spec Pillars in Left Column -->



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



                        <!-- VIP Climax Privileges -->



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



                    <!-- Right Column: Full Technical Specifications & Narrative -->



                    <div class="col-lg-7 d-flex flex-column">



                        



                        <!-- Nav Tabs for Details -->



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



                            <!-- Tab 1: Full Technical Specifications Table -->



                            <div class="tab-pane fade show active" id="tab-specs" role="tabpanel">



                                <h6 class="text-white-50 font-monospace fs-7 text-uppercase mb-3">Tabel Spesifikasi Teknis Kendaraan</h6>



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



                            <!-- Tab 2: Narrative Description (for CS reading) -->



                            <div class="tab-pane fade" id="tab-desc" role="tabpanel">



                                <h6 class="text-white-50 font-monospace fs-7 text-uppercase mb-2">Panduan Informasi &amp; Narasi Mobil untuk Customer Service</h6>



                                <div class="p-3 rounded bg-black border border-secondary mb-3">



                                    <p id="detailCarDesc" class="text-light small mb-0" style="line-height: 1.8; font-size: 0.9rem;">



                                        Deskripsi kendaraan akan tampil di sini.



                                    </p>



                                </div>



                                <div class="small text-muted fst-italic">



                                    <i class="fa-solid fa-lightbulb me-1 text-warning"></i>Tips CS: Sampaikan bahwa unit ini tersedia dengan opsi inspeksi privat di showroom BSD City atau pengantaran langsung ke kediaman customer.



                                </div>



                            </div>



                            <!-- Tab 3: Key Features List -->



                            <div class="tab-pane fade" id="tab-features" role="tabpanel">



                                <h6 class="text-white-50 font-monospace fs-7 text-uppercase mb-3">Daftar Fitur Rekayasa &amp; Kemewahan Eksklusif</h6>



                                <div class="p-3 rounded bg-black border border-secondary" id="detailFeaturesContainer">



                                    <ul id="detailFeaturesList" class="list-unstyled text-light small mb-0 d-flex flex-column gap-2">



                                        <!-- Features will be populated here -->



                                    </ul>



                                </div>



                            </div>



                        </div>



                        <!-- Action Buttons in Modal -->



                        <div class="mt-4 pt-3 border-top border-secondary d-flex flex-column flex-sm-row gap-2">



                            <a id="detailWaBtn" href="#" target="_blank" class="btn-porsche-primary flex-grow-1 text-center py-2 fs-7">



                                <i class="fa-brands fa-whatsapp me-2 fs-6 text-success"></i>TANYA SALES VIA WHATSAPP



                            </a>



                            <button type="button" class="btn-porsche-outline flex-grow-1 text-center py-2 fs-7" onclick="openTestDriveFromDetail()">



                                <i class="fa-solid fa-flag-checkered me-2 text-danger"></i>RESERVASI TEST DRIVE



                            </button>



                            <button type="button" class="btn-porsche-outline flex-grow-1 text-center py-2 fs-7" onclick="openBookingFromDetail()">



                                <i class="fa-solid fa-wrench me-2 text-danger"></i>BOOKING SERVICE



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        </div>



    </div>



</div>



@php



    $brandRouteMap = [];



    foreach (['mercedes-benz','bmw','lamborghini','porsche','ferrari','mclaren'] as $b) {



        try { $brandRouteMap[$b] = route('brand.show', $b); } catch(\Exception $e) {}



    }



@endphp



<script>



    let currentDetailCarName = '';



    // Brand route map (built server-side)



    const brandRoutes = @json($brandRouteMap);



    function selectBrand(brandKey, btnEl) {



        // Update active pill



        document.querySelectorAll('.brand-selector-pill').forEach(b => b.classList.remove('active'));



        if (btnEl) btnEl.classList.add('active');



        // Show/hide cards



        document.querySelectorAll('.model-item').forEach(item => {



            item.style.display = (item.getAttribute('data-brand') === brandKey) ? '' : 'none';



        });



        // Update explore CTA



        const exploreLink = document.getElementById('explore-brand-link');



        if (exploreLink && brandRoutes[brandKey]) {



            exploreLink.href = brandRoutes[brandKey];



            const brandName = btnEl ? btnEl.innerText.trim() : brandKey.toUpperCase();



            exploreLink.innerHTML = `Explore ${brandName} &nbsp;<i class="fa-solid fa-arrow-right"></i>`;



        }



    }



    function toggleHeroSound() {



        const bgm = document.getElementById('customBgm');



        const video = document.querySelector('.hero-video-bg');



        const btn = document.getElementById('heroSoundToggleBtn');



        const icon = document.getElementById('heroSoundIcon');



        const text = document.getElementById('heroSoundText');



        if (bgm) {



            if (bgm.paused) {



                bgm.play().then(() => {



                    if (video) video.muted = true;



                    btn.classList.add('active');



                    icon.className = 'fa-solid fa-music me-2 text-warning fa-bounce';



                    text.innerText = 'Audio BGM ON';



                }).catch(err => {



                    if (video) {



                        video.muted = !video.muted;



                        if (!video.muted) {



                            video.volume = 0.85;



                            btn.classList.add('active');



                            icon.className = 'fa-solid fa-volume-high me-2 text-white';



                            text.innerText = 'Suara Mesin ON';



                        } else {



                            btn.classList.remove('active');



                            icon.className = 'fa-solid fa-volume-xmark me-2';



                            text.innerText = 'Suara Mesin OFF';



                        }



                    }



                });



            } else {



                bgm.pause();



                btn.classList.remove('active');



                icon.className = 'fa-solid fa-volume-xmark me-2';



                text.innerText = 'Audio OFF';



            }



        }



    }



    let currentDetailCarId = null;



    function openCarDetailModal(car) {



        currentDetailCarId = car.id;



        currentDetailCarName = car.name;



        document.getElementById('detailCarBrand').innerText = car.brand || 'SUPERCAR';



        document.getElementById('detailCarTitle').innerText = (car.brand + ' ' + car.name) || 'MODEL TITLE';



        document.getElementById('detailCarStatusBadge').innerText = car.status || 'READY SHOWROOM';



        const formattedPrice = 'Rp ' + Number(car.price || 0).toLocaleString('id-ID') + ' OTR';



        document.getElementById('detailCarPrice').innerText = formattedPrice;



        const imgEl = document.getElementById('detailCarImage');



        let imgUrl = car.image;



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



        let feats = car.key_features && Array.isArray(car.key_features) && car.key_features.length > 0 ? car.key_features : car.features;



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



        const waMsg = encodeURIComponent(`Halo Climax Sport, saya berminat dan ingin konsultasi mengenai unit ${car.brand} ${car.name} (${car.model}) seharga ${formattedPrice}. Boleh minta rincian brosur spesifikasi dan simulasi angsuran OTR Jakarta?`);



        document.getElementById('detailWaBtn').href = `https://wa.me/{{ config('services.whatsapp.number') }}?text=${waMsg}`;



        const firstTab = new bootstrap.Tab(document.getElementById('tab-specs-btn'));



        firstTab.show();



        const modal = new bootstrap.Modal(document.getElementById('carDetailModal'));



        modal.show();



    }



    function openTestDriveForCar(carIdOrName) {



        openTestDriveModal(carIdOrName);



    }



    function openTestDriveFromDetail() {



        const detailModalEl = document.getElementById('carDetailModal');



        if (detailModalEl) {



            const instance = bootstrap.Modal.getInstance(detailModalEl);



            if (instance) instance.hide();



        }



        setTimeout(() => { openTestDriveModal(currentDetailCarId); }, 350);



    }



    function openBookingFromDetail() {



        const detailModalEl = document.getElementById('carDetailModal');



        if (detailModalEl) {



            const instance = bootstrap.Modal.getInstance(detailModalEl);



            if (instance) instance.hide();



        }



        setTimeout(() => { openBookingServiceModal(currentDetailCarId); }, 350);



    }



    window.openCarDetailModal = openCarDetailModal;



    // Handle deep-link ?detailCarId on page load



    document.addEventListener('DOMContentLoaded', function () {



        const urlParams = new URLSearchParams(window.location.search);



        const qDetailId = urlParams.get('detailCarId');



        if (qDetailId && typeof openCarDetailModal === 'function') {



            @if(isset($kendaraans))



            const carsList = @json($kendaraans);



            const foundCar = carsList.find(c => String(c.id) === String(qDetailId));



            if (foundCar) {



                setTimeout(() => openCarDetailModal(foundCar), 400);



            }



            @endif



        }



        // Two-way Dynamic Scroll Boundary (Unified Adaptive Themes)



        const partnersSection = document.getElementById('partners-section');



        const journeySection = document.getElementById('models-section');



        const journeyTitle = document.querySelector('.journey-headline');



        const expSection = document.getElementById('experience-section');



        const expTitle = expSection ? expSection.querySelector('.exp-title') : null;



        const topNavbar = document.getElementById('porscheTopNavbar');



        if (journeySection && expSection) {



            let modelsTheme = null; // 'dark' or 'light'



            let expTheme = null;    // 'dark' or 'white'



            function applyThemes() {



                const isExpWhite = (expTheme === 'white');



                // 1. Experience Section Theme



                if (isExpWhite) {



                    expSection.classList.add('theme-white');



                } else {



                    expSection.classList.remove('theme-white');



                }



                // 2. Models Section Theme (Perpindahan hitam aktif saat scroll mencapai screenshot batas user)



                const isModelsDark = (!isExpWhite && modelsTheme === 'dark');



                if (isModelsDark) {



                    journeySection.classList.add('theme-dark');



                } else {



                    journeySection.classList.remove('theme-dark');



                }



                // 3. Partners Section Theme (selaras tanpa belang)



                if (partnersSection) {



                    if (isModelsDark) {



                        partnersSection.classList.add('theme-dark');



                    } else {



                        partnersSection.classList.remove('theme-dark');



                    }



                }



                // 4. Destination Section Theme (selaras tanpa belang)



                const destSection = document.getElementById('about-destination-section');



                if (destSection) {



                    if (isModelsDark) {



                        destSection.classList.add('theme-dark');



                    } else {



                        destSection.classList.remove('theme-dark');



                    }



                }



            }



            function handleAllScrollThemes() {



                const navHeight = topNavbar ? topNavbar.offsetHeight : 90;



                const isMobile = window.innerWidth <= 768;



                // Evaluasi status Experience Section



                const expRect = expTitle ? expTitle.getBoundingClientRect() : expSection.getBoundingClientRect();



                const expDownThreshold = Math.round(window.innerHeight * (isMobile ? 0.38 : 0.45));



                const expUpThreshold = Math.round(window.innerHeight * (isMobile ? 0.60 : 0.68));



                if (expTheme === null) {



                    expTheme = (expRect.top <= expDownThreshold) ? 'white' : 'dark';



                } else if (expTheme === 'dark') {



                    if (expRect.top <= expDownThreshold) expTheme = 'white';



                } else {



                    if (expRect.top >= expUpThreshold) expTheme = 'dark';



                }



                // Evaluasi batas perpindahan:



                const titleRect = journeyTitle ? journeyTitle.getBoundingClientRect() : null;



                const modelsRect = journeySection.getBoundingClientRect();



                const titleTop = titleRect ? titleRect.top : (modelsRect.top + 300);



                // Saat scroll ke bawah: Hitam aktif ketika headline "Your Climax Sport journey starts now." mencapai posisi SS batas user (~32-35% viewport)



                const modelsDownThreshold = Math.round(window.innerHeight * (isMobile ? 0.28 : 0.35));



                // Saat scroll ke atas: Putih aktif HANYA ketika scroll sudah dinaikkan lebih ke atas ("atasan lagi"),



                // yaitu saat area 3-card & headline sudah terlewati dan scroll mendekati Brand Partners marquee / Destination section (SS 2)



                const modelsUpThreshold = Math.round(window.innerHeight * (isMobile ? 0.70 : 0.78));



                if (modelsTheme === null) {



                    modelsTheme = (titleTop <= modelsDownThreshold) ? 'dark' : 'light';



                } else if (modelsTheme === 'light') {



                    if (titleTop <= modelsDownThreshold) modelsTheme = 'dark';



                } else {



                    if (modelsRect.top >= modelsUpThreshold) modelsTheme = 'light';



                }



                // Terapkan perubahan warna secara sinkron



                applyThemes();



                // Sinkronkan active state pada tombol navbar (ScrollSpy)



                updateActiveNavSpy();



                // Sinkronkan tema navbar (White Blur vs Dark Blur)



                if (typeof window.updateNavbarTheme === 'function') {



                    window.updateNavbarTheme();



                }



            }



            // ============================================================



            // DYNAMIC NAVBAR SCROLLSPY (Aktifkan tombol Beranda / Collection / Experience / Kontak)



            // ============================================================



            const navHome = document.getElementById('nav-link-home');



            const navAbout = document.getElementById('nav-link-about');



            const navCollection = document.getElementById('nav-link-collection');



            const navExp = document.getElementById('nav-link-experience');



            const navContact = document.getElementById('nav-link-contact');



            function setActiveNav(activeEl) {



                [navHome, navAbout, navCollection, navExp, navContact].forEach(function(el) {



                    if (el) {



                        if (el === activeEl) {



                            el.classList.add('active');



                        } else {



                            el.classList.remove('active');



                        }



                    }



                });



            }



            function updateActiveNavSpy() {



                if (!navHome || !navCollection) return;



                const contactEl = document.getElementById('dealer-section');



                const expEl = document.getElementById('experience-section');



                const colEl = document.getElementById('collection');



                const aboutEl = document.getElementById('about-destination-section');



                const contactTop = contactEl ? contactEl.getBoundingClientRect().top : Infinity;



                const expTop = expEl ? expEl.getBoundingClientRect().top : Infinity;



                const colTop = colEl ? colEl.getBoundingClientRect().top : Infinity;



                const aboutTop = aboutEl ? aboutEl.getBoundingClientRect().top : Infinity;



                // Threshold aktivasi ketika section memasuki area atas layar (~42% viewport)



                const threshold = Math.round(window.innerHeight * 0.42);



                const isAtBottom = (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 60);



                if (isAtBottom || contactTop <= threshold) {



                    setActiveNav(navContact);



                } else if (expTop <= threshold) {



                    setActiveNav(navExp);



                } else if (colTop <= threshold) {



                    setActiveNav(navCollection);



                } else if (aboutTop <= threshold) {



                    setActiveNav(navAbout);



                } else {



                    setActiveNav(navHome);



                }



            }



            window.addEventListener('scroll', handleAllScrollThemes, { passive: true });



            window.addEventListener('resize', handleAllScrollThemes, { passive: true });



            handleAllScrollThemes();



            // Smooth scroll & langsung pindahkan tombol active ke About



            document.querySelectorAll('a[href*="#about-destination-section"]').forEach(function(link) {



                link.addEventListener('click', function(e) {



                    const aboutTarget = document.getElementById('about-destination-section');



                    if (aboutTarget && (window.location.pathname === '/' || window.location.pathname === '' || window.location.pathname.endsWith('/home'))) {



                        e.preventDefault();



                        setActiveNav(navAbout);



                        aboutTarget.scrollIntoView({ behavior: 'smooth', block: 'start' });



                        history.pushState(null, null, '#about-destination-section');



                        setTimeout(handleAllScrollThemes, 60);



                    }



                });



            });



            // Smooth scroll & langsung pindahkan tombol active ke Collection



            document.querySelectorAll('a[href*="#collection"]').forEach(function(link) {



                link.addEventListener('click', function(e) {



                    const colTarget = document.getElementById('collection');



                    if (colTarget && (window.location.pathname === '/' || window.location.pathname === '' || window.location.pathname.endsWith('/home'))) {



                        e.preventDefault();



                        setActiveNav(navCollection);



                        colTarget.scrollIntoView({ behavior: 'smooth', block: 'start' });



                        history.pushState(null, null, '#collection');



                        setTimeout(handleAllScrollThemes, 60);



                    }



                });



            });



            // Smooth scroll & langsung pindahkan tombol active ke Experience



            document.querySelectorAll('a[href*="#experience-section"]').forEach(function(link) {



                link.addEventListener('click', function(e) {



                    const expTarget = document.getElementById('experience-section');



                    if (expTarget && (window.location.pathname === '/' || window.location.pathname === '' || window.location.pathname.endsWith('/home'))) {



                        e.preventDefault();



                        setActiveNav(navExp);



                        expTarget.scrollIntoView({ behavior: 'smooth', block: 'start' });



                        history.pushState(null, null, '#experience-section');



                        setTimeout(handleAllScrollThemes, 60);



                    }



                });



            });



            // Smooth scroll & langsung pindahkan tombol active ke Kontak



            document.querySelectorAll('a[href*="#dealer-section"], a[href*="#service-section"]').forEach(function(link) {



                link.addEventListener('click', function(e) {



                    const contactTarget = document.getElementById('dealer-section');



                    if (contactTarget && (window.location.pathname === '/' || window.location.pathname === '' || window.location.pathname.endsWith('/home'))) {



                        e.preventDefault();



                        setActiveNav(navContact);



                        contactTarget.scrollIntoView({ behavior: 'smooth', block: 'start' });



                        history.pushState(null, null, '#dealer-section');



                        setTimeout(handleAllScrollThemes, 60);



                    }



                });



            });



            // Smooth scroll ke atas & aktifkan Beranda saat link Beranda diklik



            if (navHome) {



                navHome.addEventListener('click', function(e) {



                    if (window.location.pathname === '/' || window.location.pathname === '' || window.location.pathname.endsWith('/home')) {



                        e.preventDefault();



                        setActiveNav(navHome);



                        window.scrollTo({ top: 0, behavior: 'smooth' });



                        history.pushState(null, null, window.location.pathname);



                        setTimeout(handleAllScrollThemes, 60);



                    }



                });



            }



            // Jika halaman dimuat atau di-refresh dengan URL #collection atau #models-section



            if (window.location.hash === '#collection' || window.location.hash === '#models-section') {



                setActiveNav(navCollection);



                setTimeout(function() {



                    const colTarget = document.getElementById('collection');



                    if (colTarget) {



                        colTarget.scrollIntoView({ behavior: 'smooth', block: 'start' });



                        setTimeout(handleAllScrollThemes, 100);



                    }



                }, 120);



            }



        }



    });



</script>



@endsection
