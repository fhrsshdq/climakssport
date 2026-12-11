@extends('customer.layout')

@section('content')
<style>
    /* Dedicated Supercar Detail Page (Inspired by F1RST MOTORS - Gambar 3) */
    .f1-detail-page {
        background-color: #080808;
        color: #f5f5f7;
        min-height: 100vh;
        padding-top: 110px;
        padding-bottom: 90px;
    }

    /* Section Indicator (IMAGES tab with red line like Gambar 3) */
    .f1-section-indicator {
        display: inline-block;
        font-family: 'Outfit', sans-serif;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #ffffff;
        position: relative;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }

    .f1-section-indicator::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2.5px;
        background-color: #ffffff;
        border-radius: 2px;
    }

    /* Segmented Breadcrumb / Back Pill (Matching Screenshot) */
    .f1-back-pill {
        display: inline-flex;
        align-items: center;
        background: #0f1015;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 9999px;
        padding: 3px 6px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
    }

    .f1-back-pill-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 14px;
        color: rgba(255, 255, 255, 0.72);
        text-decoration: none;
        font-family: 'Outfit', sans-serif;
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 9999px;
        transition: all 0.2s ease;
    }

    .f1-back-pill-item i {
        font-size: 0.82rem;
        opacity: 0.85;
    }

    .f1-back-pill-item:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.08);
    }

    .f1-back-pill-divider {
        width: 1px;
        height: 16px;
        background: rgba(255, 255, 255, 0.14);
        margin: 0 2px;
    }

    /* Vehicle Headline (Matching Screenshot: Normal Case, Extra Bold, Modern Sans) */
    .f1-vehicle-headline {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(2rem, 3.2vw, 2.75rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        text-transform: none;
        color: #ffffff;
        line-height: 1.15;
    }

    /* Ultra-Wide Luxury Container (Matching F1RST MOTORS Screenshot) */
    .f1-detail-container {
        width: 100%;
        max-width: 1780px;
        margin-left: auto;
        margin-right: auto;
        padding-left: clamp(20px, 3.2vw, 56px);
        padding-right: clamp(20px, 3.2vw, 56px);
    }

    /* 2-Column Wide Layout (Matching F1RST MOTORS Proportion) */
    .f1-main-layout {
        display: flex;
        flex-direction: column;
        gap: 32px;
        margin-bottom: 48px;
    }

    @media (min-width: 1200px) {
        .f1-main-layout {
            display: flex;
            flex-direction: row;
            gap: 36px;
            align-items: stretch;
        }

        .f1-main-gallery-col {
            flex: 1 1 0%;
            min-width: 0;
            position: relative;
        }

        .f1-sidebar-col {
            flex: 0 0 410px;
            width: 410px;
            max-width: 410px;
            align-self: stretch;
            position: relative;
        }
    }

    /* Gallery Card */
    .f1-gallery-card {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9.8;
        min-height: 520px;
        max-height: 760px;
        border-radius: 16px;
        overflow: hidden;
        background-color: #101014;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8);
    }

    .f1-gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .f1-gallery-card:hover .f1-gallery-img {
        transform: scale(1.025);
    }

    .f1-gallery-pill {
        position: absolute;
        top: 20px;
        right: 20px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        background: rgba(15, 15, 18, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 999px;
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        z-index: 5;
    }

    .f1-gallery-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(10, 10, 12, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.25s ease;
        z-index: 5;
    }

    .f1-gallery-arrow:hover {
        background: #ffffff;
        color: #000000;
        border-color: #ffffff;
        transform: translateY(-50%) scale(1.08);
    }

    .f1-gallery-arrow.prev { left: 18px; }
    .f1-gallery-arrow.next { right: 18px; }

    /* Thumbnails Carousel Strip (Matching F1RST MOTORS Screenshot) */
    .f1-thumbnails-wrapper {
        position: relative;
        width: 100%;
        margin-top: 14px;
        margin-bottom: 30px;
    }

    .f1-thumbnails-scroll {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scroll-behavior: smooth;
        padding: 4px 2px;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .f1-thumbnails-scroll::-webkit-scrollbar {
        display: none;
    }

    .f1-thumbnail-item {
        flex: 0 0 88px;
        height: 58px;
        border-radius: 6px;
        overflow: hidden;
        cursor: pointer;
        background-color: #101014;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.25s ease;
        position: relative;
    }

    .f1-thumbnail-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.65;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }

    .f1-thumbnail-item:hover img {
        opacity: 1;
        transform: scale(1.06);
    }

    /* Active thumbnail with clean white border */
    .f1-thumbnail-item.active {
        border: 2px solid #ffffff !important;
        box-shadow: 0 0 12px rgba(255, 255, 255, 0.35);
    }

    .f1-thumbnail-item.active img {
        opacity: 1;
    }

    /* Track Indicator with Left / Right Carets (Matching Screenshot) */
    .f1-thumbnails-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        padding: 0 2px;
    }

    .f1-thumb-arrow {
        background: transparent;
        border: none;
        color: #71717a;
        font-size: 0.8rem;
        cursor: pointer;
        padding: 2px 4px;
        transition: color 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .f1-thumb-arrow:hover {
        color: #ffffff;
    }

    .f1-thumb-track {
        flex: 1;
        height: 4px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 999px;
        position: relative;
        overflow: hidden;
    }

    .f1-thumb-bar {
        position: absolute;
        top: 0;
        left: 0;
        width: 25%;
        height: 100%;
        background: #a1a1aa;
        border-radius: 999px;
        transition: left 0.12s ease, width 0.12s ease;
    }

    /* Description Section Indicator (Matching F1RST MOTORS Screenshot) */
    .f1-desc-section-indicator {
        display: inline-block;
        font-family: 'Outfit', sans-serif;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #ffffff;
        position: relative;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }

    .f1-desc-section-indicator::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2.5px;
        background-color: #ffffff;
        border-radius: 2px;
    }

    .f1-section-subhead {
        font-family: 'Outfit', sans-serif;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #e4e4e7;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Entire Left Column Sync Wrapper (Gallery + Thumbnails + Description move together smoothly) */
    .f1-left-sync-wrapper {
        width: 100%;
        will-change: transform;
        transition: transform 0.1s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    /* Description Card (Matching Screenshot - Natural Luxury Style) */
    .f1-desc-card {
        background-color: #121216;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        padding: 40px 36px;
    }

    .f1-desc-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.4rem, 2vw, 1.85rem);
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.01em;
        margin-bottom: 24px;
        line-height: 1.25;
    }

    .f1-desc-paragraphs p {
        font-size: 0.92rem;
        line-height: 1.8;
        color: #cbd5e1;
        margin-bottom: 20px;
    }

    .f1-desc-paragraphs p:last-child {
        margin-bottom: 0;
    }

    .f1-desc-paragraphs .lead-text {
        font-size: 0.98rem;
        color: #f8fafc;
        font-weight: 500;
    }

    /* ===================================================================== */
    /* LUSSO-INSPIRED TECHNICAL INFORMATION & HIGHLIGHTS (MAIN COLUMN)       */
    /* ===================================================================== */
    .lusso-tech-section {
        margin-top: 36px;
    }

    .lusso-tech-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .lusso-tech-heading {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.25rem, 1.8vw, 1.55rem);
        font-weight: 700;
        color: #F5F5F7;
        letter-spacing: -0.01em;
        margin: 8px 0 0 0;
    }

    .lusso-tech-group {
        background-color: #0D0D0F;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        padding: 26px 26px 28px;
        margin-bottom: 20px;
    }

    .lusso-tech-group:last-child {
        margin-bottom: 0;
    }

    .lusso-group-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #C8A96E;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    .lusso-group-title::before {
        content: '';
        display: inline-block;
        width: 14px;
        height: 1.5px;
        background-color: #C8A96E;
        flex-shrink: 0;
    }

    .lusso-spec-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .lusso-spec-card {
        background-color: #131317;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 6px;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .lusso-spec-card:hover {
        border-color: rgba(200, 169, 110, 0.35);
        background-color: #16161B;
    }

    .lusso-spec-card.span-2 {
        grid-column: span 2;
    }

    .lusso-spec-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.65rem;
        font-weight: 600;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #8E8E93;
    }

    .lusso-spec-value {
        font-family: 'Outfit', sans-serif;
        font-size: 0.96rem;
        font-weight: 600;
        color: #F5F5F7;
        line-height: 1.4;
        word-break: break-word;
    }

    .lusso-sidebar-unit-header {
        padding-bottom: 16px;
        margin-bottom: 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .lusso-sidebar-brand {
        font-family: 'Inter', sans-serif;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #C8A96E;
        margin-bottom: 4px;
    }

    .lusso-sidebar-model {
        font-family: 'Outfit', sans-serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: #F5F5F7;
        line-height: 1.25;
        margin: 0;
    }

    @media (max-width: 991.98px) {
        .lusso-spec-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .lusso-spec-card.span-2 {
            grid-column: span 2;
        }
    }

    @media (max-width: 575.98px) {
        .lusso-tech-group {
            padding: 20px 16px;
        }
        .lusso-spec-grid {
            grid-template-columns: 1fr;
        }
        .lusso-spec-card.span-2 {
            grid-column: span 1;
        }
    }

    /* Sticky Sidebar Card (Right Column - Follows Scroll in Perfect Sync) */
    .f1-sidebar-card {
        background-color: #121216;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 20px;
        padding: 30px 26px;
        position: -webkit-sticky;
        position: sticky;
        top: 105px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.75);
        transition: top 0.25s ease;
    }

    /* Price Section (Side-by-side matching F1RST MOTORS Screenshot) */
    .f1-price-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .f1-price-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.68rem;
        font-weight: 600;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: #71717a;
    }

    .f1-price-val {
        font-family: 'Outfit', sans-serif;
        font-size: 0.95rem;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.01em;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .f1-price-chevron {
        font-size: 0.62rem;
        color: #a1a1aa;
    }

    /* Availability Status Badge tepat di bawah harga */
    .f1-availability-wrap {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        margin-top: -6px;
        margin-bottom: 16px;
    }

    .f1-availability-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 999px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.64rem;
        font-weight: 700;
        letter-spacing: 0.13em;
        text-transform: uppercase;
        line-height: 1;
        border: 1px solid rgba(16, 185, 129, 0.3);
        background: rgba(16, 185, 129, 0.09);
        color: #6ee7b7;
    }

    .f1-availability-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 8px rgba(16, 185, 129, 0.85);
        flex-shrink: 0;
        animation: f1PulseDot 2.2s ease-in-out infinite;
    }

    .f1-availability-badge.tone-incoming {
        border-color: rgba(56, 189, 248, 0.32);
        background: rgba(56, 189, 248, 0.09);
        color: #7dd3fc;
    }
    .f1-availability-badge.tone-incoming .f1-availability-dot {
        background: #38bdf8;
        box-shadow: 0 0 8px rgba(56, 189, 248, 0.85);
    }

    .f1-availability-badge.tone-reserved {
        border-color: rgba(245, 158, 11, 0.34);
        background: rgba(245, 158, 11, 0.1);
        color: #fcd34d;
    }
    .f1-availability-badge.tone-reserved .f1-availability-dot {
        background: #f59e0b;
        box-shadow: 0 0 8px rgba(245, 158, 11, 0.8);
    }

    .f1-availability-badge.tone-sold {
        border-color: rgba(148, 163, 184, 0.25);
        background: rgba(148, 163, 184, 0.08);
        color: #cbd5e1;
    }
    .f1-availability-badge.tone-sold .f1-availability-dot {
        background: #94a3b8;
        box-shadow: none;
        animation: none;
    }

    @keyframes f1PulseDot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.85); }
    }

    /* Quick Specs 4-Box Grid (Perfect Horizontal Alignment) */
    .f1-specs-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 6px;
        padding: 14px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 18px;
        align-items: stretch;
    }

    .f1-spec-col {
        text-align: center;
        padding: 2px 2px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 100%;
    }

    .f1-spec-val {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(0.75rem, 0.95vw, 0.88rem);
        font-weight: 700;
        color: #ffffff;
        line-height: 1.25;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1 1 auto;
        white-space: nowrap;
    }

    .f1-spec-lbl {
        font-family: 'Inter', sans-serif;
        font-size: 0.58rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #71717a;
        margin-top: 6px;
    }

    .f1-perf-row > div {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    /* Performance Section with Clean White Dash (Monochrome Luxury Style) */
    .f1-perf-title {
        font-family: 'Outfit', sans-serif;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        opacity: 0.95;
    }

    .f1-perf-title::before {
        content: '';
        display: inline-block;
        width: 16px;
        height: 2px;
        background-color: #ffffff;
    }

    .f1-perf-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 6px;
        text-align: center;
        margin-bottom: 16px;
    }

    .f1-perf-num {
        font-family: 'Outfit', sans-serif;
        font-size: 0.98rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.1;
    }

    .f1-perf-unit {
        font-family: 'Inter', sans-serif;
        font-size: 0.58rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #71717a;
        margin-top: 3px;
    }

    /* Details Section with Clean White Dash (Monochrome Luxury Style) */
    .f1-details-title {
        font-family: 'Outfit', sans-serif;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        margin-bottom: 18px;
        opacity: 0.95;
    }

    .f1-details-title::before {
        content: '';
        display: inline-block;
        width: 16px;
        height: 2px;
        background-color: #ffffff;
    }

    /* Dedicated 2-Column Grid with Generous Spacing & Perfect Horizontal Alignment */
    .f1-details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        column-gap: 24px;
        row-gap: 20px;
        margin-top: 10px;
        align-items: stretch;
    }

    .f1-detail-field {
        margin-bottom: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 100%;
    }

    .f1-detail-field.full-width {
        grid-column: 1 / -1;
        margin-bottom: 2px;
    }

    .f1-detail-val {
        font-family: 'Outfit', sans-serif;
        font-size: 0.84rem;
        font-weight: 600;
        color: #ffffff;
        line-height: 1.35;
        letter-spacing: -0.01em;
        word-break: break-word;
    }

    .f1-detail-lbl {
        font-family: 'Inter', sans-serif;
        font-size: 0.58rem;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #71717a;
        margin-top: auto;
        padding-top: 6px;
    }

    /* Show More / Show Less Box Button (Matching Screenshot) */
    .f1-btn-showmore-box {
        width: 100%;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 10px;
        color: #f4f4f5;
        font-family: 'Outfit', sans-serif;
        font-size: 0.70rem;
        font-weight: 700;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.25s ease;
        margin-top: 22px;
        margin-bottom: 18px;
    }

    .f1-btn-showmore-box:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.32);
        color: #ffffff;
    }

    /* Action Buttons Row */
    .f1-actions-bar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        padding: 18px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        margin-top: 8px;
        margin-bottom: 18px;
    }

    .f1-action-icon-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 6px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        color: #ffffff;
        text-decoration: none;
        font-family: 'Outfit', sans-serif;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        transition: all 0.25s ease;
    }

    .f1-action-icon-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.25);
        color: #ffffff;
        transform: translateY(-2px);
    }

    .f1-action-icon-btn i {
        font-size: 1.1rem;
    }

    /* Dual Stacked Luxury CTA Buttons */
    .f1-cta-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
        margin-top: 4px;
    }

    .f1-cta-primary-testdrive {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 14px 18px;
        border-radius: 999px;
        background: #ffffff;
        color: #08080a;
        font-family: 'Outfit', sans-serif;
        font-size: 0.82rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.28s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 8px 24px rgba(255, 255, 255, 0.12);
        white-space: nowrap;
    }

    .f1-cta-primary-testdrive:hover {
        background: #f1f5f9;
        color: #08080a;
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(255, 255, 255, 0.18);
    }

    /* Exclusive Gold-White Button untuk VIP Client */
    .f1-cta-primary-vip {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 14px 18px;
        border-radius: 999px;
        background: linear-gradient(135deg, #f3d27a 0%, #fff8e1 52%, #e0b341 100%);
        color: #09090b;
        font-family: 'Outfit', sans-serif;
        font-size: 0.82rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        border: 1px solid rgba(250, 204, 21, 0.7);
        cursor: pointer;
        transition: all 0.28s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 10px 28px rgba(234, 179, 8, 0.24);
        white-space: nowrap;
    }

    .f1-cta-primary-vip:hover {
        background: linear-gradient(135deg, #f8df96 0%, #ffffff 52%, #eab949 100%);
        color: #09090b;
        transform: translateY(-2px);
        box-shadow: 0 14px 34px rgba(234, 179, 8, 0.34);
    }

    .f1-vip-upgrade-hint {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 12px;
        background: rgba(234, 179, 8, 0.06);
        border: 1px solid rgba(234, 179, 8, 0.22);
        color: #cbd5e1;
        font-size: 0.72rem;
        line-height: 1.45;
    }

    .f1-vip-perk-caption {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.63rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #facc15;
    }

    .f1-cta-secondary-row {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
    }

    .f1-cta-reserve-outline {
        flex: 1 1 0%;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 16px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        text-decoration: none;
        transition: all 0.28s cubic-bezier(0.165, 0.84, 0.44, 1);
        white-space: nowrap;
    }

    .f1-cta-reserve-outline:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.48);
        color: #ffffff;
        transform: translateY(-2px);
    }

    .f1-wishlist-icon-btn {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #e2e8f0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .f1-wishlist-icon-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.45);
        color: #ffffff;
        transform: translateY(-2px);
    }

    .f1-wishlist-icon-btn.is-liked {
        border-color: rgba(239, 68, 68, 0.55);
        background: rgba(239, 68, 68, 0.12);
    }
        border-color: rgba(255, 255, 255, 0.45);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.7);
    }

    /* Content Tabs & Detailed Breakdown (Left Column Bottom) */
    .f1-detail-tabs {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: 36px;
        margin-bottom: 24px;
        gap: 8px;
    }

    .f1-tab-btn {
        background: transparent;
        border: none;
        color: #71717a;
        font-family: 'Outfit', sans-serif;
        font-size: 0.82rem;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        padding: 12px 18px;
        position: relative;
        cursor: pointer;
        transition: color 0.25s ease;
    }

    .f1-tab-btn:hover {
        color: #ffffff;
    }

    .f1-tab-btn.active {
        color: #ffffff;
    }

    .f1-tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 2.5px;
        background-color: #ffffff;
        border-radius: 2px;
    }

    /* Technical Spec Table */
    .f1-spec-table {
        width: 100%;
        border-collapse: collapse;
    }

    .f1-spec-table tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .f1-spec-table td {
        padding: 14px 12px;
        font-size: 0.88rem;
    }

    .f1-spec-table .spec-name {
        color: #a1a1aa;
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        width: 38%;
        text-transform: uppercase;
        font-size: 0.78rem;
        letter-spacing: 0.08em;
    }

    .f1-spec-table .spec-value {
        color: #ffffff;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        text-align: right;
    }

    /* Guarantee Pill Cards */
    .f1-guarantee-card {
        background: #101014;
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        transition: border-color 0.25s ease;
    }

    .f1-guarantee-card:hover {
        border-color: rgba(255, 255, 255, 0.16);
    }

    .f1-guarantee-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* ==========================================================================
       Related Cars 3-Column Static Grid (Matching Brand Collection Luxury Style)
       ========================================================================== */
    .f1-related-section {
        margin-top: 65px;
        padding-top: 50px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        position: relative;
    }

    .f1-related-badge {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.65);
        display: inline-block;
        margin-bottom: 8px;
    }

    .f1-related-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.8rem, 3.2vw, 2.6rem);
        font-weight: 800;
        letter-spacing: -0.01em;
        text-transform: uppercase;
        color: #ffffff;
        margin-bottom: 8px;
    }

    .f1-related-subtitle {
        color: rgba(255, 255, 255, 0.55);
        font-size: 0.95rem;
        max-width: 620px;
        margin: 0 auto;
        line-height: 1.5;
    }

    .f1-related-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-top: 36px;
        width: 100%;
    }

    @media (max-width: 991.98px) {
        .f1-related-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
    }

    @media (max-width: 575.98px) {
        .f1-related-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    .f1-related-card {
        display: block;
        text-decoration: none;
        position: relative;
        aspect-ratio: 4 / 3;
        border-radius: 18px;
        overflow: hidden;
        background-color: #121217;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
        transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1),
                    border-color 0.35s ease,
                    box-shadow 0.35s ease;
    }

    .f1-related-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255, 255, 255, 0.35);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.9);
    }

    .f1-related-card-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .f1-related-card:hover .f1-related-card-img {
        transform: scale(1.05);
    }

    .f1-related-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.92) 0%, rgba(0, 0, 0, 0.45) 38%, rgba(0, 0, 0, 0.02) 75%);
        pointer-events: none;
    }

    .f1-related-card-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px 22px;
        z-index: 2;
    }
    .f1-related-card-bottom-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 4px;
    }

    .f1-related-card-info {
        flex: 1;
        min-width: 0;
    }

    .f1-related-card-name {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        color: #ffffff;
        font-size: 1.1rem;
        line-height: 1.3;
        margin: 0 0 4px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.8);
    }

    .f1-related-card-sub {
        font-size: 0.85rem;
        color: #b0b0b8;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.8);
    }

    .f1-related-card-action {
        flex-shrink: 0;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .f1-related-card .card-hover-default {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #b0b0b8;
        white-space: nowrap;
        opacity: 1;
        transform: translateX(0);
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .f1-related-card:hover .card-hover-default {
        opacity: 0;
        pointer-events: none;
        transform: translateX(4px);
    }

    .f1-related-card .card-hover-action {
        font-family: 'Outfit', sans-serif;
        font-size: 0.85rem;
        font-weight: 700;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        position: absolute;
        right: 0;
        opacity: 0;
        pointer-events: none;
        transform: translateX(4px);
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .f1-related-card:hover .card-hover-action {
        opacity: 1;
        pointer-events: auto;
        transform: translateX(0);
    }

    .f1-related-card .card-hover-action i {
        font-size: 0.75rem;
        transition: transform 0.25s ease;
    }

    .f1-related-card:hover .card-hover-action i {
        transform: translateX(4px);
    }
</style>

<div class="f1-detail-page">
    <div class="f1-detail-container py-4">

        @php
            $headlineTitle = $kendaraan->name;
            $brandFirstWord = explode(' ', str_replace('-', ' ', $kendaraan->brand))[0];
            if (!\Illuminate\Support\Str::contains(strtolower($headlineTitle), strtolower($brandFirstWord))) {
                $headlineTitle = $kendaraan->brand . ' ' . $headlineTitle;
            }
        @endphp

        <!-- Vehicle Headline & Back Pill in Compact Single Row -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <h1 class="f1-vehicle-headline m-0">
                {{ $headlineTitle }} {{ $kendaraan->year }}
            </h1>
            <div class="f1-back-pill">
                <a href="{{ route('home') }}" class="f1-back-pill-item" title="Kembali ke Home">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span>
                </a>
                <span class="f1-back-pill-divider"></span>
                <a href="{{ route('brand.show', $kendaraan->brand_key) }}" class="f1-back-pill-item" title="Koleksi {{ $kendaraan->brand }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>{{ $kendaraan->brand }}</span>
                </a>
            </div>
        </div>

        <!-- Main 2-Column Layout (Gambar 3 style) -->
        <div class="f1-main-layout">
            <!-- LEFT COLUMN: Main Gallery, Spec Breakdown, Narrative (approx 65-70%) -->
            <div class="f1-main-gallery-col">
                <div class="f1-left-sync-wrapper" id="leftSyncWrapper">
                    <!-- Main Gallery Showcase Card (Flush top with Sidebar Card) -->
                <div class="f1-gallery-card">
                    <img id="mainVehicleImage" src="{{ $kendaraan->image_url }}" alt="{{ $kendaraan->name }}" class="f1-gallery-img">

                    <!-- Floating Gallery Badge (Gambar 3) -->
                    <div class="f1-gallery-pill">
                        <span>GALLERY</span>
                        <i class="fa-solid fa-layer-group text-danger"></i>
                    </div>

                    <!-- Navigation Arrows -->
                    <button type="button" class="f1-gallery-arrow prev" onclick="prevVehiclePhoto()" title="Foto Sebelumnya">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button type="button" class="f1-gallery-arrow next" onclick="nextVehiclePhoto()" title="Foto Selanjutnya">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>

                <!-- Thumbnails Strip Container (Matching F1RST MOTORS Screenshot) -->
                <div class="f1-thumbnails-wrapper">
                    <!-- Horizontal Thumbnails Scroll Track -->
                    <div class="f1-thumbnails-scroll" id="f1ThumbnailsScroll">
                        @foreach(($galleryPhotos ?? [$kendaraan->image_url]) as $idx => $photoUrl)
                            <div class="f1-thumbnail-item {{ $idx === 0 ? 'active' : '' }}"
                                 onclick="selectGalleryPhoto({{ $idx }}, this)"
                                 data-index="{{ $idx }}"
                                 data-src="{{ $photoUrl }}"
                                 title="Lihat Foto {{ $idx + 1 }}">
                                <img src="{{ $photoUrl }}" alt="{{ $kendaraan->name }} - Foto {{ $idx + 1 }}" loading="lazy" onerror="this.src='{{ $kendaraan->image_url }}';">
                            </div>
                        @endforeach
                    </div>

                    <!-- Scrollbar Navigation Track with Carets (Matching Screenshot) -->
                    <div class="f1-thumbnails-nav">
                        <button type="button" class="f1-thumb-arrow" onclick="scrollThumbnails('left')" title="Geser Foto ke Kiri">
                            <i class="fa-solid fa-caret-left"></i>
                        </button>
                        <div class="f1-thumb-track" id="thumbTrack">
                            <div class="f1-thumb-bar" id="thumbBar"></div>
                        </div>
                        <button type="button" class="f1-thumb-arrow" onclick="scrollThumbnails('right')" title="Geser Foto ke Kanan">
                            <i class="fa-solid fa-caret-right"></i>
                        </button>
                    </div>
                </div>

                    <!-- Section Indicator (Matching F1RST MOTORS: Just DESCRIPTION with red line) -->
                    <div class="mb-3">
                        <span class="f1-desc-section-indicator">DESCRIPTION</span>
                    </div>

                    <!-- 1. Vehicle Narrative Description Card (Matching Screenshot) -->
                    <div class="f1-desc-card" id="descCard">
                        <h2 class="f1-desc-title">{{ $kendaraan->brand }} {{ $kendaraan->name }}</h2>
                        <div class="f1-desc-paragraphs">
                            <p class="lead-text">
                                Discover the unparalleled rarity and exhilarating performance of the {{ $limitedTo ?? 'exclusive allocation' }} {{ $kendaraan->brand }} {{ $kendaraan->name }}.
                            </p>
                            <p>
                                {{ $kendaraan->description ?? ('The ' . $kendaraan->name . ' is the brainchild of visionary automotive engineers, creating a pure road-legal race machine that commands attention on every boulevard and circuit.') }}
                            </p>
                            <p class="mb-0 text-white-50">
                                {{ $brandConfig['desc'] ?? ('Setiap unit ' . $kendaraan->name . ' dihadirkan melalui jalur impor CBU resmi Climax Sport Indonesia dengan sertifikasi homologasi Eropa, inspeksi 150 titik standar pabrikan, serta garansi menyeluruh untuk kepemilikan supercar tanpa kompromi.') }}
                            </p>
                        </div>
                    </div>

                    <!-- 2. Technical Information & Highlights (LUSSO-Inspired Grouped 3-Col Sub-Card Grid) -->
                    <section class="lusso-tech-section" id="technicalInformationSection">
                        <div class="lusso-tech-header">
                            <div>
                                <span class="f1-desc-section-indicator">SPECIFICATIONS</span>
                                <h3 class="lusso-tech-heading">Technical Information &amp; Highlights</h3>
                            </div>
                        </div>

                        <!-- Group 1: Unit & Identity -->
                        <div class="lusso-tech-group">
                            <div class="lusso-group-title">Unit &amp; Identity</div>
                            <div class="lusso-spec-grid">
                                <div class="lusso-spec-card">
                                    <div class="lusso-spec-label">Exterior</div>
                                    <div class="lusso-spec-value">{{ $exteriorDisplay ?? $exteriorColor }}</div>
                                </div>
                                <div class="lusso-spec-card">
                                    <div class="lusso-spec-label">Interior</div>
                                    <div class="lusso-spec-value">{{ $interiorDisplay ?? $interiorColor }}</div>
                                </div>
                                <div class="lusso-spec-card">
                                    <div class="lusso-spec-label">Body</div>
                                    <div class="lusso-spec-value">{{ $bodyDisplay ?? ($kendaraan->kategori->name ?: 'Supercar') }}</div>
                                </div>
                                <div class="lusso-spec-card">
                                    <div class="lusso-spec-label">Limited To</div>
                                    <div class="lusso-spec-value">{{ $limitedTo }}</div>
                                </div>
                                <div class="lusso-spec-card">
                                    <div class="lusso-spec-label">Car ID</div>
                                    <div class="lusso-spec-value font-monospace">{{ $carIdCode }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Group 2: Powertrain & Drivetrain -->
                        <div class="lusso-tech-group">
                            <div class="lusso-group-title">Powertrain &amp; Drivetrain</div>
                            <div class="lusso-spec-grid">
                                <div class="lusso-spec-card span-2">
                                    <div class="lusso-spec-label">Engine</div>
                                    <div class="lusso-spec-value">{{ $engineDisplay ?? ($kendaraan->engine ?: ($kendaraan->model ?? 'High Performance Engine')) }}</div>
                                </div>
                                <div class="lusso-spec-card">
                                    <div class="lusso-spec-label">Transmission</div>
                                    <div class="lusso-spec-value">{{ $transmissionDisplay ?? ($kendaraan->transmission ?: 'Automatic Transmission') }}</div>
                                </div>
                                <div class="lusso-spec-card">
                                    <div class="lusso-spec-label">Drive</div>
                                    <div class="lusso-spec-value">{{ $driveDisplay ?? ($kendaraan->drive_type ?: 'All-Wheel Drive') }}</div>
                                </div>
                                <div class="lusso-spec-card span-2">
                                    <div class="lusso-spec-label">Fuel / Power</div>
                                    <div class="lusso-spec-value">{{ $fuelTypeDisplay ?? ($kendaraan->fuel_type ?: 'Bensin High Performance') }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Group 3: Key Highlights & Equipment -->
                        @if(!empty($keyFeatures) && count($keyFeatures) > 0)
                            <div class="lusso-tech-group">
                                <div class="lusso-group-title">Key Highlights &amp; Equipment</div>
                                <div class="lusso-spec-grid">
                                    @foreach($keyFeatures as $idx => $feat)
                                        @php
                                            $featVal = trim($feat);
                                            $featLbl = 'KEY FEATURE';

                                            if (str_contains($featVal, ':')) {
                                                $parts = explode(':', $featVal, 2);
                                                $featLbl = strtoupper(trim($parts[0]));
                                                $featVal = trim($parts[1]);
                                            } else {
                                                $lower = strtolower($featVal);
                                                if (str_contains($lower, 'rem') || str_contains($lower, 'brake') || str_contains($lower, 'keramik')) {
                                                    $featLbl = 'BRAKES';
                                                } elseif (str_contains($lower, 'drs') || str_contains($lower, 'aerodinamika') || str_contains($lower, 'downforce') || str_contains($lower, 'spoiler') || str_contains($lower, 'wing')) {
                                                    $featLbl = 'AERODYNAMICS';
                                                } elseif (str_contains($lower, 'sasis') || str_contains($lower, 'monocoque') || str_contains($lower, 'chassis') || str_contains($lower, 'carbon')) {
                                                    $featLbl = 'CHASSIS & BODY';
                                                } elseif (str_contains($lower, 'velg') || str_contains($lower, 'wheel') || str_contains($lower, 'rim') || str_contains($lower, 'magnesium') || str_contains($lower, 'center-lock') || str_contains($lower, 'ban') || str_contains($lower, 'tire')) {
                                                    $featLbl = 'WHEELS';
                                                } elseif (str_contains($lower, 'kokpit') || str_contains($lower, 'interior') || str_contains($lower, 'setir') || str_contains($lower, 'jok') || str_contains($lower, 'alcantara') || str_contains($lower, 'seat') || str_contains($lower, 'display')) {
                                                    $featLbl = 'COCKPIT';
                                                } elseif (str_contains($lower, 'knalpot') || str_contains($lower, 'exhaust') || str_contains($lower, 'titanium') || str_contains($lower, 'akrapovic')) {
                                                    $featLbl = 'EXHAUST';
                                                } elseif (str_contains($lower, 'suspensi') || str_contains($lower, 'suspension') || str_contains($lower, 'lift')) {
                                                    $featLbl = 'SUSPENSION';
                                                } elseif (str_contains($lower, 'lampu') || str_contains($lower, 'laser') || str_contains($lower, 'led') || str_contains($lower, 'matrix')) {
                                                    $featLbl = 'LIGHTING';
                                                } elseif (str_contains($lower, 'sound') || str_contains($lower, 'audio') || str_contains($lower, 'burmester')) {
                                                    $featLbl = 'AUDIO';
                                                }
                                            }
                                        @endphp
                                        <div class="lusso-spec-card">
                                            <div class="lusso-spec-label">{{ $featLbl }}</div>
                                            <div class="lusso-spec-value">{{ $featVal }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>
                </div> <!-- /#leftSyncWrapper -->
            </div>

            <!-- RIGHT COLUMN: Streamlined Sticky Summary Card -->
            <div class="f1-sidebar-col">
                <div class="f1-sidebar-card">

                    <!-- Brand & Model Identity -->
                    <div class="lusso-sidebar-unit-header">
                        <div class="lusso-sidebar-brand">{{ $kendaraan->brand }}</div>
                        <h2 class="lusso-sidebar-model">{{ $kendaraan->name }}</h2>
                    </div>

                    <!-- Price Row -->
                    <div class="f1-price-row">
                        <div class="f1-price-label">PRICE</div>
                        <div class="f1-price-val">
                            <span>Rp {{ number_format($kendaraan->price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Availability Status Badge tepat di bawah harga -->
                    @php
                        $badgeLabel = $availabilityBadge['label'] ?? 'READY STOCK • SHOWROOM PIK';
                        $badgeTone = $availabilityBadge['tone'] ?? 'available';
                    @endphp
                    <div class="f1-availability-wrap">
                        <span class="f1-availability-badge tone-{{ $badgeTone }}">
                            <span class="f1-availability-dot"></span>
                            <span>{{ $badgeLabel }}</span>
                        </span>
                    </div>

                    <!-- Quick 4-Box Specs Grid (Matching Screenshot) -->
                    @php
                        $displayWarranty = trim(str_ireplace('Garansi', '', $warranty ?? '—')) ?: ($warranty ?? '—');
                        if ($displayWarranty === '' || $displayWarranty === '-') $displayWarranty = '—';
                        $displaySpecs = trim(str_ireplace('SPECS', '', $specsOrigin ?? 'EUROPE')) ?: 'EUROPE';
                    @endphp
                    <div class="f1-specs-grid">
                        <div class="f1-spec-col">
                            <div class="f1-spec-val">{{ $kendaraan->year }}</div>
                            <div class="f1-spec-lbl">YEAR</div>
                        </div>
                        <div class="f1-spec-col">
                            <div class="f1-spec-val">{{ $kilometer ?? '0 KM' }}</div>
                            <div class="f1-spec-lbl">KILOMETER</div>
                        </div>
                        <div class="f1-spec-col">
                            <div class="f1-spec-val">{{ $displayWarranty }}</div>
                            <div class="f1-spec-lbl">WARRANTY</div>
                        </div>
                        <div class="f1-spec-col">
                            <div class="f1-spec-val">{{ $displaySpecs }}</div>
                            <div class="f1-spec-lbl">SPECS</div>
                        </div>
                    </div>

                    <!-- Performance Section (Matching Screenshot: Red Dash + PERFORMANCE + 4 Columns) -->
                    <div>
                        <div class="f1-perf-title">PERFORMANCE</div>
                        <div class="f1-perf-row">
                            <div>
                                <div class="f1-perf-num">{{ $hp }}</div>
                                <div class="f1-perf-unit">HP</div>
                            </div>
                            <div>
                                <div class="f1-perf-num">{{ $nm }}</div>
                                <div class="f1-perf-unit">Nm</div>
                            </div>
                            <div>
                                <div class="f1-perf-num">{{ $topSpeed }}</div>
                                <div class="f1-perf-unit">Km/h</div>
                            </div>
                            <div>
                                <div class="f1-perf-num">{{ $accel }}</div>
                                <div class="f1-perf-unit">0-100</div>
                            </div>
                        </div>
                    </div>

                    <!-- Row of 3 Icon Action Buttons (SHARE | WHATSAPP | TELEGRAM) -->
                    <div class="f1-actions-bar">
                        <button type="button" class="f1-action-icon-btn" onclick="shareCurrentVehicle()" title="Salin Tautan">
                            <i class="fa-solid fa-share-nodes"></i>
                            <span>SHARE</span>
                        </button>
                        <a href="https://wa.me/{{ $salesWhatsappNumber ?? config('services.whatsapp.number') }}?text={{ urlencode('Halo ' . ($salesExecutiveName ?? 'Sales Executive Climax Sport') . ', saya tertarik dan ingin menanyakan unit ' . $kendaraan->brand . ' ' . $kendaraan->name . ' (Rp ' . number_format($kendaraan->price, 0, ',', '.') . ').') }}" target="_blank" class="f1-action-icon-btn" title="Chat WhatsApp dengan {{ $salesExecutiveName ?? 'Sales Executive' }}">
                            <i class="fa-brands fa-whatsapp text-success"></i>
                            <span>WHATSAPP</span>
                        </a>
                        <a href="https://t.me/climaxsport" target="_blank" class="f1-action-icon-btn" title="Chat Telegram">
                            <i class="fa-brands fa-telegram text-info"></i>
                            <span>TELEGRAM</span>
                        </a>
                    </div>

                    <!-- Dual Stacked Luxury CTA Buttons: VIP-Exclusive BOOK VIP TEST DRIVE vs Regular REQUEST SHOWROOM VIEWING -->
                    @php
                        $carThumb = $kendaraan->image_url;
                        $carPrice = $kendaraan->price ? 'Rp ' . number_format($kendaraan->price, 0, ',', '.') : 'Price Upon Request';
                        $activeCustomer = Auth::guard('customer')->user();
                        $activeWebUser = auth()->user();
                        $isVipClient = ($activeCustomer && strtolower((string) ($activeCustomer->membership_tier ?? 'regular')) === 'vip')
                            || (!$activeCustomer && $activeWebUser && strtolower((string) ($activeWebUser->membership_tier ?? 'regular')) === 'vip');
                        $bookingFeeAmount = round(($kendaraan->price ?? 0) * 0.10);
                        $fullOtrAmount = (float) ($kendaraan->price ?? 0);
                        $bookingFeeText = 'Rp ' . number_format($bookingFeeAmount, 0, ',', '.');
                        $fullOtrText = 'Rp ' . number_format($fullOtrAmount, 0, ',', '.');

                        $paymentState = $carPaymentState ?? [];
                        $isFullyPaidUnit = (bool) ($paymentState['is_fully_paid'] ?? false);
                        $hasPaidBookingFee = (bool) ($paymentState['has_paid_booking_fee'] ?? false) && !$isFullyPaidUnit;
                        $bookingFeePaidAmount = (float) ($paymentState['booking_fee_paid_amount'] ?? 0);
                        $remaining90Amount = (float) ($paymentState['remaining_amount'] ?? max(0, round($fullOtrAmount - $bookingFeeAmount)));
                        $paidBookingFeeTx = $paymentState['paid_booking_fee_tx'] ?? null;
                        $finalPaidInvoice = $paymentState['final_paid_invoice'] ?? null;
                        $pendingSettlementTx = $paymentState['pending_settlement_tx'] ?? null;
                        $bookingFeePaidText = 'Rp ' . number_format($bookingFeePaidAmount, 0, ',', '.');
                        $remaining90Text = 'Rp ' . number_format($remaining90Amount, 0, ',', '.');
                    @endphp
                    <div class="f1-cta-stack">
                        @if($isFullyPaidUnit)
                            <!-- Status Unit Sudah Lunas 100% Dimiliki -->
                            <div class="p-3 rounded-3 mb-1" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.16), rgba(5, 150, 105, 0.08)); border: 1px solid rgba(52, 211, 153, 0.45);">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge font-monospace text-uppercase px-2.5 py-1" style="background: rgba(16, 185, 129, 0.28); color: #6ee7b7; border: 1px solid rgba(52, 211, 153, 0.5); font-size: 0.68rem; letter-spacing: 0.08em;">
                                        <i class="fa-solid fa-circle-check me-1"></i>UNIT SUDAH LUNAS DIMILIKI
                                    </span>
                                </div>
                                <div class="small text-white-50" style="font-size: 0.76rem; line-height: 1.45;">
                                    Kepemilikan unit ini telah tercatat resmi 100% Lunas atas nama akun Anda
                                    @if($finalPaidInvoice)
                                        (<span class="font-monospace text-white">#{{ $finalPaidInvoice->invoice_number }}</span>).
                                    @endif
                                </div>
                            </div>
                        @elseif($hasPaidBookingFee)
                            <!-- Banner Keterangan Sudah Bayar Booking Fee 10% -->
                            <div class="p-3 rounded-3 mb-1" style="background: linear-gradient(135deg, rgba(250, 204, 21, 0.14), rgba(234, 179, 8, 0.06)); border: 1px solid rgba(250, 204, 21, 0.45);">
                                <div class="d-flex align-items-start gap-2 mb-1.5">
                                    <i class="fa-solid fa-circle-check text-warning mt-0.5 flex-shrink-0"></i>
                                    <div class="small text-white fw-semibold" style="font-size: 0.78rem; line-height: 1.45;">
                                        Anda telah melakukan Booking Fee 10% (<span class="font-monospace text-warning">{{ $bookingFeePaidText }}</span>) untuk unit ini.
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 pt-1.5 border-top border-white border-opacity-10" style="font-size: 0.72rem;">
                                    <span class="text-white-50">Sisa Pelunasan 90%: <strong class="font-monospace text-white">{{ $remaining90Text }}</strong></span>
                                    @if($paidBookingFeeTx)
                                        <a href="{{ route('car.invoice', $paidBookingFeeTx->invoice_number) }}" class="text-warning text-decoration-none font-monospace">
                                            Invoice DP &rarr;
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @auth('customer')
                            @if($isVipClient)
                                <!-- (a) VIP Client Exclusive Gold/White CTA -->
                                <button type="button"
                                        class="f1-cta-primary-vip"
                                        onclick="openCarVipTestDrive({{ $kendaraan->id }})">
                                    <i class="fa-solid fa-crown" style="font-size: 0.92rem;"></i>
                                    <span>BOOK VIP TEST DRIVE</span>
                                </button>
                                <div class="f1-vip-perk-caption">
                                    <i class="fa-solid fa-sparkles"></i>
                                    <span>VIP Priority &bull; Showroom PIK / Private Delivery</span>
                                </div>
                            @else
                                <!-- (a) Regular Logged-In Member CTA: REQUEST SHOWROOM VIEWING -->
                                <button type="button"
                                        class="f1-cta-primary-testdrive"
                                        onclick="openCarVipTestDrive({{ $kendaraan->id }})">
                                    <i class="fa-regular fa-calendar-check" style="font-size: 0.95rem;"></i>
                                    <span>REQUEST SHOWROOM VIEWING</span>
                                </button>
                            @endif

                            <!-- (b) Secondary Dark-Outline CTA: Status-Aware (Lunas / Lunasi Sisa 90% / Reserve & Buy) + Wishlist -->
                            <div class="f1-cta-secondary-row">
                                @if($isFullyPaidUnit && $finalPaidInvoice)
                                    <a href="{{ route('car.invoice', $finalPaidInvoice->invoice_number) }}"
                                       class="f1-cta-reserve-outline text-decoration-none"
                                       style="border-color: rgba(52, 211, 153, 0.55); color: #6ee7b7; background: rgba(16, 185, 129, 0.1);">
                                        <i class="fa-solid fa-file-invoice" style="font-size: 0.85rem;"></i>
                                        <span>LIHAT INVOICE PELUNASAN</span>
                                    </a>
                                @elseif($hasPaidBookingFee)
                                    @if($pendingSettlementTx)
                                        <a href="{{ route('car.invoice', $pendingSettlementTx->invoice_number) }}"
                                           class="f1-cta-reserve-outline text-decoration-none"
                                           style="border-color: rgba(250, 204, 21, 0.65); color: #fde047; background: rgba(250, 204, 21, 0.12);">
                                            <i class="fa-solid fa-bolt" style="font-size: 0.85rem;"></i>
                                            <span>BAYAR INVOICE SISA 90%</span>
                                        </a>
                                    @else
                                        <button type="button"
                                                class="f1-cta-reserve-outline"
                                                style="border-color: rgba(250, 204, 21, 0.65); color: #fde047; background: rgba(250, 204, 21, 0.12);"
                                                data-bs-toggle="modal"
                                                data-bs-target="#reserveUnitModal">
                                            <i class="fa-solid fa-circle-check" style="font-size: 0.85rem;"></i>
                                            <span>LUNASI SISA 90%</span>
                                        </button>
                                    @endif
                                @else
                                    <button type="button"
                                            class="f1-cta-reserve-outline"
                                            data-bs-toggle="modal"
                                            data-bs-target="#reserveUnitModal">
                                        <i class="fa-solid fa-bag-shopping" style="font-size: 0.85rem;"></i>
                                        <span>RESERVE UNIT / BUY</span>
                                    </button>
                                @endif

                                <button type="button"
                                        id="btnLikeCar"
                                        class="f1-wishlist-icon-btn"
                                        title="Simpan ke Wishlist"
                                        onclick='toggleCarLike({{ $kendaraan->id }}, @json($kendaraan->brand . " " . $kendaraan->name), @json($carPrice), @json($carThumb), @json(route("car.show", $kendaraan->id)))'>
                                    <i class="fa-regular fa-heart fs-5" id="iconLikeCar"></i>
                                </button>
                            </div>
                        @else
                            <!-- Pengunjung belum login: kunci seluruh aksi transaksional & wishlist -> arahkan ke Login / Register dengan intended redirect -->
                            <button type="button"
                                    class="f1-cta-primary-testdrive"
                                    onclick="requireCustomerAuth('mengajukan Showroom Viewing')">
                                <i class="fa-regular fa-calendar-check" style="font-size: 0.95rem;"></i>
                                <span>REQUEST SHOWROOM VIEWING</span>
                            </button>

                            <div class="f1-cta-secondary-row">
                                <button type="button"
                                        class="f1-cta-reserve-outline"
                                        onclick="requireCustomerAuth('melakukan Reserve Unit / Buy Supercar')">
                                    <i class="fa-solid fa-bag-shopping" style="font-size: 0.85rem;"></i>
                                    <span>RESERVE UNIT / BUY</span>
                                </button>

                                <button type="button"
                                        class="f1-wishlist-icon-btn"
                                        title="Login untuk menyimpan ke Wishlist"
                                        onclick="requireCustomerAuth('menyimpan unit ke Wishlist')">
                                    <i class="fa-regular fa-heart fs-5"></i>
                                </button>
                            </div>
                        @endauth

                        @if(!$isVipClient)
                            <div class="f1-vip-upgrade-hint">
                                <i class="fa-solid fa-crown text-warning mt-0.5 flex-shrink-0"></i>
                                <span>Upgrade ke <strong class="text-white">VIP Client</strong> melalui transaksi pertama atau persetujuan Admin untuk akses <strong class="text-warning">VIP Private Test Drive</strong> ke lokasi Anda.</span>
                            </div>
                        @endif
                    </div>

                    <script>
                        function updateReserveTotalDisplay(type) {
                            const preview = document.getElementById('reserveTotalPreview');
                            if (preview) {
                                const bookingFee = @json($bookingFeeText);
                                const fullOtr = @json($fullOtrText);
                                preview.textContent = (type === 'full_payment') ? fullOtr : bookingFee;
                            }
                            const cardBooking = document.getElementById('schemeCardBooking');
                            const cardFull = document.getElementById('schemeCardFull');
                            if (cardBooking && cardFull) {
                                cardBooking.classList.toggle('is-active', type === 'booking_fee');
                                cardFull.classList.toggle('is-active', type === 'full_payment');
                            }
                        }

                        function openCarVipTestDrive(carId) {
                            if (typeof window.openTestDriveModal === 'function') {
                                window.openTestDriveModal(carId);
                                return;
                            }
                            const modalEl = document.getElementById('testdrive-modal');
                            if (modalEl && typeof bootstrap !== 'undefined') {
                                const selectEl = document.getElementById('testDriveCarSelect');
                                if (selectEl) {
                                    selectEl.value = String(carId);
                                }
                                bootstrap.Modal.getOrCreateInstance(modalEl).show();
                            }
                        }

                        (function() {
                            const carId = {{ $kendaraan->id }};
                            function syncLikeBtn() {
                                const liked = JSON.parse(localStorage.getItem('climax_liked_cars') || '[]');
                                const isLiked = liked.some(c => Number(c.id) === Number(carId));
                                const icon = document.getElementById('iconLikeCar');
                                const btn = document.getElementById('btnLikeCar');
                                if (icon && btn) {
                                    if (isLiked) {
                                        icon.className = 'fa-solid fa-heart fs-5 text-danger';
                                        btn.classList.add('is-liked');
                                    } else {
                                        icon.className = 'fa-regular fa-heart fs-5';
                                        btn.classList.remove('is-liked');
                                    }
                                }
                            }
                            window.toggleCarLike = function(id, name, price, image, url) {
                                let liked = JSON.parse(localStorage.getItem('climax_liked_cars') || '[]');
                                const idx = liked.findIndex(c => Number(c.id) === Number(id));
                                if (idx > -1) {
                                    liked.splice(idx, 1);
                                } else {
                                    liked.unshift({ id, name, price, image, url });
                                }
                                localStorage.setItem('climax_liked_cars', JSON.stringify(liked));
                                syncLikeBtn();
                            };
                            document.addEventListener('DOMContentLoaded', function() {
                                syncLikeBtn();
                                @if ($errors->any() && (old('form_source') === 'reserve_unit' || $errors->hasAny(['purchase_type', 'payment_method'])))
                                    const reserveModalErrEl = document.getElementById('reserveUnitModal');
                                    if (reserveModalErrEl && typeof bootstrap !== 'undefined') {
                                        bootstrap.Modal.getOrCreateInstance(reserveModalErrEl).show();
                                    }
                                @elseif ($errors->any() && (old('form_source') === 'test_drive' || $errors->hasAny(['kendaraan_id', 'schedule_date', 'schedule_time'])))
                                    openCarVipTestDrive({{ old('kendaraan_id', $kendaraan->id) }});
                                @endif
                                const urlParams = new URLSearchParams(window.location.search);
                                if (urlParams.get('open_reserve') === '1') {
                                    const reserveModalEl = document.getElementById('reserveUnitModal');
                                    if (reserveModalEl && typeof bootstrap !== 'undefined') {
                                        bootstrap.Modal.getOrCreateInstance(reserveModalEl).show();
                                    }
                                }
                            });
                        })();
                    </script>

                </div>
            </div>

        </div>

        <!-- Related Cars 3-Column Static Grid (Matching Brand Collection Luxury Style) -->
        @if($relatedCars->isNotEmpty())
            <section class="f1-related-section">
                <!-- Centered Section Header -->
                <div class="text-center mb-4 pb-2">
                    <span class="f1-related-badge">EXCLUSIVE SHOWROOM COLLECTION</span>
                    <h2 class="f1-related-title">Koleksi Pilihan Lainnya</h2>
                    <p class="f1-related-subtitle">
                        Eksplorasi kurasi supercar dan luxury collection {{ $kendaraan->brand }} lainnya di Climax Sport Indonesia
                    </p>
                </div>

                <!-- 3-Column Static Cards Grid (Matching Brand Collection Luxury Style) -->
                <div class="f1-related-grid">
                    @foreach($relatedCars->take(3) as $rCar)
                        @php
                            $catName = $rCar->kategori->name ?? 'SUPERCAR';
                            $imgUrl = $rCar->image_url;
                            $subtitle = $rCar->model ?? ($rCar->engine ? $rCar->engine : 'Supercar Collection');
                        @endphp
                        <a href="{{ route('car.show', $rCar->id) }}"
                           class="f1-related-card"
                           title="Lihat Detail {{ $rCar->name }}">
                            <img src="{{ $imgUrl }}"
                                 alt="{{ $rCar->name }}"
                                 class="f1-related-card-img"
                                 loading="lazy"
                                 onerror="this.src='{{ $kendaraan->image_url }}';">
                            <div class="f1-related-card-overlay"></div>
                            <div class="f1-related-card-content">
                                <h4 class="f1-related-card-name">{{ $rCar->name }}</h4>
                                <div class="f1-related-card-bottom-row">
                                    <p class="f1-related-card-sub">{{ $subtitle }}</p>
                                    <div class="f1-related-card-action">
                                        <span class="card-hover-default">{{ $catName }}</span>
                                        <span class="card-hover-action">
                                            Lihat Detail <i class="fa-solid fa-arrow-right-long"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</div>

<script>
    // Toggle show more text & icon matching F1RST MOTORS
    const collapseEl = document.getElementById('collapseMoreSpecs');
    const showMoreText = document.getElementById('showMoreText');
    const showMoreIcon = document.getElementById('showMoreIcon');

    if (collapseEl && showMoreText && showMoreIcon) {
        collapseEl.addEventListener('show.bs.collapse', function () {
            showMoreText.textContent = 'SHOW LESS';
            showMoreIcon.classList.remove('fa-chevron-down');
            showMoreIcon.classList.add('fa-chevron-up');
        });

        collapseEl.addEventListener('hide.bs.collapse', function () {
            showMoreText.textContent = 'SHOW MORE';
            showMoreIcon.classList.remove('fa-chevron-up');
            showMoreIcon.classList.add('fa-chevron-down');
        });
    }

    // Share link to clipboard
    function shareCurrentVehicle() {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Tautan mobil telah disalin ke clipboard:\n' + window.location.href);
            }).catch(() => {
                prompt('Salin tautan mobil:', window.location.href);
            });
        } else {
            prompt('Salin tautan mobil:', window.location.href);
        }
    }

    // Gallery next / prev & thumbnail selection
    const galleryPhotos = @json($galleryPhotos ?? [$kendaraan->image_url]);
    let activePhotoIdx = 0;

    function selectGalleryPhoto(idx, element) {
        if (idx < 0 || idx >= galleryPhotos.length) return;
        activePhotoIdx = idx;

        const mainImg = document.getElementById('mainVehicleImage');
        if (mainImg) {
            mainImg.style.opacity = '0.3';
            setTimeout(() => {
                mainImg.src = galleryPhotos[idx];
                mainImg.style.opacity = '1';
            }, 140);
        }

        // Update active class on thumbnails
        document.querySelectorAll('.f1-thumbnail-item').forEach((item, i) => {
            if (i === idx) {
                item.classList.add('active');
                item.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } else {
                item.classList.remove('active');
            }
        });

        updateScrollTrack();
    }

    function nextVehiclePhoto() {
        const nextIdx = (activePhotoIdx + 1) % galleryPhotos.length;
        const item = document.querySelector(`.f1-thumbnail-item[data-index="${nextIdx}"]`);
        selectGalleryPhoto(nextIdx, item);
    }

    function prevVehiclePhoto() {
        const prevIdx = (activePhotoIdx - 1 + galleryPhotos.length) % galleryPhotos.length;
        const item = document.querySelector(`.f1-thumbnail-item[data-index="${prevIdx}"]`);
        selectGalleryPhoto(prevIdx, item);
    }

    // Scroll thumbnail container left/right
    function scrollThumbnails(direction) {
        const scrollEl = document.getElementById('f1ThumbnailsScroll');
        if (!scrollEl) return;
        const scrollAmount = 180;
        if (direction === 'left') {
            scrollEl.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        } else {
            scrollEl.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        }
    }

    // Update track bar on scroll
    function updateScrollTrack() {
        const scrollEl = document.getElementById('f1ThumbnailsScroll');
        const thumbBar = document.getElementById('thumbBar');
        if (!scrollEl || !thumbBar) return;

        const maxScroll = scrollEl.scrollWidth - scrollEl.clientWidth;
        if (maxScroll <= 0) {
            thumbBar.style.width = '100%';
            thumbBar.style.left = '0%';
            return;
        }

        const visibleRatio = scrollEl.clientWidth / scrollEl.scrollWidth;
        const barWidth = Math.max(15, visibleRatio * 100);
        const scrollPercent = scrollEl.scrollLeft / maxScroll;
        const maxLeft = 100 - barWidth;
        const barLeft = Math.min(maxLeft, Math.max(0, scrollPercent * maxLeft));

        thumbBar.style.width = barWidth + '%';
        thumbBar.style.left = barLeft + '%';
    }

    const scrollEl = document.getElementById('f1ThumbnailsScroll');
    if (scrollEl) {
        scrollEl.addEventListener('scroll', updateScrollTrack);
        window.addEventListener('resize', updateScrollTrack);
        setTimeout(updateScrollTrack, 250);
    }

    // =========================================================================
    // Sticky Scroll Alignment Engine (Synchronizes Left & Right Columns)
    // Ensures Left (Gallery + Thumbnails + Desc) & Right Sidebar align flush
    // =========================================================================
    (function () {
        const mainLayout = document.querySelector('.f1-main-layout');
        const galleryCol = document.querySelector('.f1-main-gallery-col');
        const sidebarCard = document.querySelector('.f1-sidebar-card');
        const leftSyncWrapper = document.getElementById('leftSyncWrapper');
        const collapseEl = document.getElementById('collapseMoreSpecs');

        if (!mainLayout || !galleryCol || !sidebarCard || !leftSyncWrapper) return;

        let ticking = false;

        function updateAlignment() {
            ticking = false;

            // Only run synchronization on desktop (>= 1200px) where columns sit side-by-side
            if (window.innerWidth < 1200) {
                leftSyncWrapper.style.transform = '';
                sidebarCard.style.top = '';
                return;
            }

            const viewportHeight = window.innerHeight;
            const sidebarCardHeight = sidebarCard.offsetHeight;
            const leftHeight = leftSyncWrapper.offsetHeight;

            // 1. Manage Right Sidebar Sticky Positioning
            // If sidebar is taller than viewport (e.g. Details expanded), stick to bottom: 24px
            // If shorter than viewport, stick to top: 105px
            if (sidebarCardHeight + 120 > viewportHeight) {
                sidebarCard.style.top = `calc(100vh - ${sidebarCardHeight}px - 24px)`;
            } else {
                sidebarCard.style.top = '105px';
            }

            // 2. Manage Left Column (Gallery + Thumbnails + Description) Travel
            const diff = sidebarCardHeight - leftHeight;

            if (diff <= 6) {
                // Left is taller or equal to right; no left column shift needed
                leftSyncWrapper.style.transform = 'translate3d(0, 0, 0)';
                return;
            }

            // Right is taller than Left by `diff` px
            // As user scrolls down past the headline into the layout,
            // the entire left column (gambar + deskripsi) moves down smoothly
            // so when reaching the bottom of the section, both cards are 100% SEJAJAR.
            const layoutRect = mainLayout.getBoundingClientRect();
            
            // Total distance the user scrolls through the main layout
            const totalScroll = Math.max(100, mainLayout.offsetHeight - viewportHeight + 100);
            const scrolled = Math.max(0, -layoutRect.top + 80);
            const progress = Math.min(1, Math.max(0, scrolled / totalScroll));

            const shift = progress * diff;

            leftSyncWrapper.style.transform = `translate3d(0, ${Math.round(shift)}px, 0)`;
        }

        function requestUpdate() {
            if (!ticking) {
                requestAnimationFrame(updateAlignment);
                ticking = true;
            }
        }

        window.addEventListener('scroll', requestUpdate, { passive: true });
        window.addEventListener('resize', requestUpdate);

        // When Details collapses or expands, recalculate continuously during transition
        if (collapseEl) {
            collapseEl.addEventListener('show.bs.collapse', () => {
                let count = 0;
                const interval = setInterval(() => {
                    requestUpdate();
                    if (++count > 20) clearInterval(interval);
                }, 20);
            });
            collapseEl.addEventListener('shown.bs.collapse', requestUpdate);
            collapseEl.addEventListener('hide.bs.collapse', () => {
                let count = 0;
                const interval = setInterval(() => {
                    requestUpdate();
                    if (++count > 20) clearInterval(interval);
                }, 20);
            });
            collapseEl.addEventListener('hidden.bs.collapse', requestUpdate);
        }

        // Initial setup
        setTimeout(requestUpdate, 150);
        setTimeout(requestUpdate, 500);
    })();

</script>
@endsection

@auth('customer')
@push('modals')
<!-- MODAL RESERVE UNIT / BUY SUPERCAR (Khusus User Login — Unified Quiet-Luxury Style) -->
<div class="modal fade cs-lux-modal" id="reserveUnitModal" tabindex="-1" aria-labelledby="reserveUnitModalLabel" aria-hidden="true" style="z-index: 99999; overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="z-index: 100000; position: relative;">
        <div class="modal-content position-relative">
            <div class="cs-lux-modal-accent"></div>

            <div class="modal-header">
                <div>
                    <span class="cs-lux-pill {{ $hasPaidBookingFee ? 'is-gold' : '' }}">
                        {{ $hasPaidBookingFee ? 'CLIMAX SPORT · FINAL SETTLEMENT (90%)' : 'CLIMAX SPORT · PRIVATE ACQUISITION' }}
                    </span>
                    <h4 class="cs-lux-title" id="reserveUnitModalLabel">
                        {{ $hasPaidBookingFee ? 'PELUNASAN SISA UNIT (90%)' : 'RESERVE UNIT / BUY SUPERCAR' }}
                    </h4>
                    <p class="cs-lux-subtitle">
                        {{ $hasPaidBookingFee ? 'Selesaikan sisa pembayaran 90% dengan potongan otomatis Booking Fee 10%.' : 'Kunci alokasi unit eksklusif Anda secara resmi dengan invoice digital instan.' }}
                    </p>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                @if ($errors->any() && (old('form_source') === 'reserve_unit' || $errors->hasAny(['purchase_type', 'payment_method', 'payment_proof'])))
                    <div class="cs-lux-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Vehicle & Member Summary -->
                <div class="cs-lux-card mb-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <img src="{{ $carThumb }}" alt="{{ $kendaraan->name }}" class="rounded-2 flex-shrink-0" style="width: 82px; height: 54px; object-fit: cover; border: 1px solid rgba(255,255,255,0.08);">
                        <div class="min-w-0">
                            <div class="font-monospace text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.14em; color: #8E8E93;">{{ $kendaraan->brand }} &bull; {{ $kendaraan->year }}</div>
                            <div class="fw-semibold text-truncate" style="color: #F5F5F7; font-size: 0.96rem;">{{ $kendaraan->name }}</div>
                            <div class="font-monospace" style="font-size: 0.78rem; color: #C8A96E;">OTR {{ $carPrice }}</div>
                        </div>
                    </div>
                    <div class="text-md-end">
                        <span class="cs-lux-pill {{ $isVipClient ? 'is-gold' : '' }} mb-1">
                            {{ $isVipClient ? 'VIP CLIENT' : 'REGULAR MEMBER' }}
                        </span>
                        <div style="color: #F5F5F7; font-size: 0.8rem; font-weight: 600;">{{ Auth::guard('customer')->user()->name }}</div>
                        <div class="font-monospace" style="color: #8E8E93; font-size: 0.72rem;">{{ Auth::guard('customer')->user()->email }}</div>
                    </div>
                </div>

                <form action="{{ route('car.reserve', $kendaraan->id) }}" method="POST" enctype="multipart/form-data" id="reserveUnitForm">
                    @csrf
                    <input type="hidden" name="form_source" value="reserve_unit">

                    <!-- STEP INDICATOR -->
                    <div class="d-flex align-items-center gap-2 mb-3 font-monospace" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                        <span id="reserveStepPill1" class="px-2.5 py-1 rounded-pill" style="background: rgba(200,169,110,0.18); color: #C8A96E; border: 1px solid rgba(200,169,110,0.45);">1. SKEMA &amp; METODE</span>
                        <span style="color: #52525b;">&rarr;</span>
                        <span id="reserveStepPill2" class="px-2.5 py-1 rounded-pill" style="background: rgba(255,255,255,0.04); color: #8E8E93; border: 1px solid rgba(255,255,255,0.1);">2. TRANSFER &amp; BUKTI BAYAR</span>
                    </div>

                    <!-- ==================== STEP 1: SKEMA & METODE ==================== -->
                    <div id="reserveStep1">

                    <!-- Skema Akuisisi -->
                    @if($hasPaidBookingFee)
                        <div class="cs-lux-card is-gold-subtle mb-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div class="fw-semibold" style="color: #F5F5F7; font-size: 0.86rem;">
                                    Anda telah melakukan Booking Fee 10% (<span class="font-monospace" style="color: #C8A96E;">{{ $bookingFeePaidText }}</span>) untuk unit ini
                                </div>
                                <span class="cs-lux-pill is-gold mb-0">AUTO -10%</span>
                            </div>
                            <input type="hidden" name="purchase_type" value="settlement_90">
                            <div class="d-flex flex-column gap-1 font-monospace" style="font-size: 0.78rem;">
                                <div class="d-flex justify-content-between" style="color: #8E8E93;">
                                    <span>Harga OTR Unit</span>
                                    <span style="color: #F5F5F7;">{{ $fullOtrText }}</span>
                                </div>
                                <div class="d-flex justify-content-between" style="color: #8E8E93;">
                                    <span>Booking Fee 10% ({{ $paidBookingFeeTx ? '#' . $paidBookingFeeTx->invoice_number : 'Lunas' }})</span>
                                    <span style="color: #C8A96E;">- {{ $bookingFeePaidText }}</span>
                                </div>
                                <div class="d-flex justify-content-between fw-semibold pt-2 mt-1" style="border-top: 1px solid rgba(255,255,255,0.08); color: #F5F5F7;">
                                    <span>Pelunasan Sisa Unit (90%)</span>
                                    <span style="color: #C8A96E;">{{ $remaining90Text }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="mb-3">
                            <label class="cs-lux-label">SKEMA AKUISISI <span class="req">*</span></label>
                            <div class="row g-2.5">
                                <div class="col-md-6">
                                    <label for="schemeBookingFee" id="schemeCardBooking" class="cs-lux-option-card is-active">
                                        <input class="cs-lux-radio-input" type="radio" name="purchase_type" id="schemeBookingFee" value="booking_fee" checked onchange="updateReserveTotalDisplay('booking_fee')">
                                        <div class="cs-lux-option-title">Reserve Unit (Booking Fee 10%)</div>
                                        <div class="cs-lux-option-meta">{{ $bookingFeeText }}</div>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label for="schemeFullPay" id="schemeCardFull" class="cs-lux-option-card">
                                        <input class="cs-lux-radio-input" type="radio" name="purchase_type" id="schemeFullPay" value="full_payment" onchange="updateReserveTotalDisplay('full_payment')">
                                        <div class="cs-lux-option-title">Buy Full Payment (OTR 100%)</div>
                                        <div class="cs-lux-option-meta">{{ $fullOtrText }}</div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="cs-lux-label" for="reservePaymentMethod">METODE PEMBAYARAN <span class="req">*</span></label>
                            <select name="payment_method" id="reservePaymentMethod" class="form-select cs-lux-input" required>
                                <option value="Transfer Bank BCA Priority">Transfer Bank BCA Priority</option>
                                <option value="Mandiri Private Banking VA">Mandiri Private Banking VA</option>
                                <option value="Escrow Climax Sport Showroom">Escrow Climax Sport Showroom</option>
                                <option value="Leasing / Pembiayaan VIP">Leasing / Pembiayaan VIP</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="cs-lux-label">
                                {{ $hasPaidBookingFee ? 'TOTAL SISA TAGIHAN (90%)' : 'TOTAL TAGIHAN INVOICE' }}
                            </label>
                            <div class="form-control cs-lux-input font-monospace fw-semibold d-flex align-items-center" id="reserveTotalPreview" style="color: #C8A96E !important;">
                                {{ $hasPaidBookingFee ? $remaining90Text : $bookingFeeText }}
                            </div>
                        </div>

                        <!-- Pilihan Sales Executive Pendamping -->
                        <div class="col-12">
                            @php
                                $reserveActiveSales = isset($activeSalesList)
                                    ? $activeSalesList
                                    : \App\Models\Sales::active()->orderBy('id')->get();
                            @endphp
                            <label class="cs-lux-label" for="reserveSalesSelect">SALES EXECUTIVE PENDAMPING</label>
                            @if($reserveActiveSales->isNotEmpty())
                                <select name="sales_id" id="reserveSalesSelect" class="form-select cs-lux-input">
                                    <option value="">Penugasan Otomatis oleh Sistem</option>
                                    @foreach($reserveActiveSales as $salesItem)
                                        <option value="{{ $salesItem->id }}" {{ (string) old('sales_id') === (string) $salesItem->id ? 'selected' : '' }}>
                                            {{ $salesItem->name }}{{ ($salesItem->whatsapp || $salesItem->phone) ? ' — ' . ($salesItem->whatsapp ?: $salesItem->phone) : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <div class="cs-lux-card" style="color: #8E8E93; font-size: 0.82rem;">
                                    Sales Executive pendamping akan ditugaskan otomatis oleh Concierge Climax Sport.
                                </div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="cs-lux-label" for="reserveNotes">CATATAN PEMBELIAN</label>
                            <textarea name="notes" id="reserveNotes" rows="2" class="form-control cs-lux-input" placeholder="Pengiriman towing tertutup atau permintaan faktur khusus (opsional)">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <button type="button" class="cs-lux-btn-primary" id="btnGoToPaymentStep" onclick="goToReserveStep2()">
                        LANJUT KE PEMBAYARAN
                    </button>

                    <div class="text-center mt-3">
                        <a href="https://wa.me/{{ $salesWhatsappNumber ?? config('services.whatsapp.number') }}?text={{ urlencode('Halo ' . ($salesExecutiveName ?? 'Sales Executive Climax Sport') . ', saya ingin konsultasi pembelian unit ' . $kendaraan->brand . ' ' . $kendaraan->name . ' (' . $carPrice . ').') }}"
                           target="_blank"
                           class="cs-lux-muted-link">
                            Konsultasi langsung dengan {{ !empty($primarySales) ? $primarySales->name . ' (Sales Executive)' : 'Sales Executive' }} via WhatsApp
                        </a>
                    </div>
                    </div> <!-- /#reserveStep1 -->

                    <!-- ==================== STEP 2: INSTRUKSI TRANSFER & UPLOAD BUKTI ==================== -->
                    <div id="reserveStep2" class="d-none">
                        <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 mb-3 font-monospace" style="color: #C8A96E; font-size: 0.76rem;" onclick="goToReserveStep1()">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Langkah 1
                        </button>

                        <!-- Ringkasan Pembayaran -->
                        <div class="cs-lux-card mb-3">
                            <div class="font-monospace text-uppercase mb-2" style="font-size: 0.66rem; letter-spacing: 0.14em; color: #8E8E93;">RINGKASAN TAGIHAN</div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span style="color: #8E8E93;">Unit Kendaraan</span>
                                <span class="fw-semibold text-end" style="color: #F5F5F7;">{{ \App\Models\Transaksi::formatVehicleName($kendaraan) }} ({{ $kendaraan->year }})</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span style="color: #8E8E93;">Skema Pembayaran</span>
                                <span class="fw-semibold text-end" id="step2SchemeLabel" style="color: #F5F5F7;">{{ $hasPaidBookingFee ? 'Pelunasan Sisa Unit (90%)' : 'Reserve Unit (Booking Fee 10%)' }}</span>
                            </div>
                            <div class="d-flex justify-content-between pt-2 mt-2" style="border-top: 1px solid rgba(255,255,255,0.08);">
                                <span class="fw-semibold small" style="color: #F5F5F7;">Nominal Transfer</span>
                                <span class="font-monospace fw-bold fs-6" id="step2NominalLabel" style="color: #C8A96E;">{{ $hasPaidBookingFee ? $remaining90Text : $bookingFeeText }}</span>
                            </div>
                        </div>

                        <!-- Rekening Escrow / Virtual Account Dinamis -->
                        <div class="cs-lux-card is-gold-subtle mb-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div>
                                    <div class="font-monospace text-uppercase" style="font-size: 0.64rem; letter-spacing: 0.14em; color: #C8A96E;">REKENING ESCROW / VIRTUAL ACCOUNT</div>
                                    <div class="fw-semibold" id="step2BankTitle" style="color: #F5F5F7; font-size: 0.92rem;">Transfer Bank BCA Priority</div>
                                </div>
                                <button type="button" class="btn btn-sm font-monospace" id="btnCopyEscrowAcc" onclick="copyEscrowAccountNumber()" style="background: rgba(200,169,110,0.16); color: #C8A96E; border: 1px solid rgba(200,169,110,0.4); font-size: 0.7rem;">
                                    <i class="fa-regular fa-copy me-1"></i>Salin No. Rek
                                </button>
                            </div>
                            <div class="font-monospace fw-bold fs-5 mb-1" id="step2AccountNumber" style="color: #FFFFFF; letter-spacing: 0.08em;">8800-1234-5678</div>
                            <div class="small" id="step2AccountHolder" style="color: #a1a1aa;">a.n. PT Climax Sport Indonesia &bull; Escrow Resmi Showroom</div>
                        </div>

                        <!-- Upload Bukti Transfer Wajib + Preview -->
                        <div class="mb-4">
                            <label class="cs-lux-label" for="reservePaymentProofInput">UPLOAD BUKTI PEMBAYARAN (JPG / PNG / WebP / PDF) <span class="req">*</span></label>
                            <input type="file" name="payment_proof" id="reservePaymentProofInput" class="form-control cs-lux-input" accept="image/*,.pdf" required onchange="previewPaymentProof(this)">
                            <div class="small mt-1" style="color: #8E8E93; font-size: 0.72rem;">
                                Unggah struk transfer / mutasi m-Banking (maks. 10 MB). Invoice digital langsung terbit dengan status <strong>Menunggu Verifikasi Admin</strong>.
                            </div>

                            <!-- Live Preview Container -->
                            <div id="paymentProofPreviewWrap" class="d-none mt-3 p-2.5 rounded-3" style="background: #0a0a0c; border: 1px solid rgba(200,169,110,0.35);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-monospace small" style="color: #C8A96E; font-size: 0.72rem;"><i class="fa-solid fa-eye me-1"></i>Pratinjau Bukti Pembayaran</span>
                                    <span class="font-monospace small text-truncate" id="paymentProofFileName" style="color: #a1a1aa; font-size: 0.7rem; max-width: 220px;"></span>
                                </div>
                                <img id="paymentProofImgPreview" src="" alt="Preview Bukti Transfer" class="img-fluid rounded-2 d-none mx-auto" style="max-height: 220px; object-fit: contain; display: block;">
                                <div id="paymentProofPdfPreview" class="d-none text-center py-3">
                                    <i class="fa-solid fa-file-pdf text-danger fs-2 mb-1 d-block"></i>
                                    <span class="small" style="color: #F5F5F7;">File PDF siap dikirim ke Admin</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="cs-lux-btn-primary" id="btnSubmitProofAndInvoice">
                            <i class="fa-solid fa-paper-plane me-2"></i>KIRIM BUKTI &amp; TERBITKAN INVOICE
                        </button>
                    </div> <!-- /#reserveStep2 -->
                </form>

                <script>
                    const CLIMAX_ESCROW_ACCOUNTS = {
                        'Transfer Bank BCA Priority': {
                            title: 'BCA Priority Escrow Account',
                            number: '8800-1234-5678',
                            holder: 'a.n. PT Climax Sport Indonesia • KCU Sudirman Jakarta'
                        },
                        'Mandiri Private Banking VA': {
                            title: 'Mandiri Private Banking Virtual Account',
                            number: '8890-8100-9900-1234',
                            holder: 'a.n. PT Climax Sport Indonesia • Mandiri Private VA'
                        },
                        'Escrow Climax Sport Showroom': {
                            title: 'Escrow Climax Sport Official (Danamon Private)',
                            number: '0221-8899-7766',
                            holder: 'a.n. Climax Sport Escrow Indonesia • PIK Showroom'
                        },
                        'Leasing / Pembiayaan VIP': {
                            title: 'BCA Corporate Escrow (DP Pembiayaan VIP)',
                            number: '8800-9988-7766',
                            holder: 'a.n. PT Climax Sport Indonesia • Divisi Pembiayaan VIP'
                        }
                    };

                    function goToReserveStep2() {
                        const methodSelect = document.getElementById('reservePaymentMethod');
                        const selectedMethod = methodSelect ? methodSelect.value : 'Transfer Bank BCA Priority';
                        const account = CLIMAX_ESCROW_ACCOUNTS[selectedMethod] || CLIMAX_ESCROW_ACCOUNTS['Transfer Bank BCA Priority'];

                        const totalEl = document.getElementById('reserveTotalPreview');
                        const nominalText = totalEl ? totalEl.textContent.trim() : '';

                        let schemeText = 'Pelunasan Sisa Unit (90%)';
                        const bookingRadio = document.getElementById('schemeBookingFee');
                        const fullRadio = document.getElementById('schemeFullPay');
                        if (bookingRadio && bookingRadio.checked) {
                            schemeText = 'Reserve Unit (Booking Fee 10%)';
                        } else if (fullRadio && fullRadio.checked) {
                            schemeText = 'Buy Full Payment (OTR 100%)';
                        }

                        document.getElementById('step2SchemeLabel').textContent = schemeText;
                        document.getElementById('step2NominalLabel').textContent = nominalText;
                        document.getElementById('step2BankTitle').textContent = account.title;
                        document.getElementById('step2AccountNumber').textContent = account.number;
                        document.getElementById('step2AccountHolder').textContent = account.holder;

                        document.getElementById('reserveStep1').classList.add('d-none');
                        document.getElementById('reserveStep2').classList.remove('d-none');

                        const p1 = document.getElementById('reserveStepPill1');
                        const p2 = document.getElementById('reserveStepPill2');
                        if (p1 && p2) {
                            p1.style.background = 'rgba(255,255,255,0.04)';
                            p1.style.color = '#8E8E93';
                            p1.style.borderColor = 'rgba(255,255,255,0.1)';
                            p2.style.background = 'rgba(200,169,110,0.18)';
                            p2.style.color = '#C8A96E';
                            p2.style.borderColor = 'rgba(200,169,110,0.45)';
                        }
                    }

                    function goToReserveStep1() {
                        document.getElementById('reserveStep2').classList.add('d-none');
                        document.getElementById('reserveStep1').classList.remove('d-none');

                        const p1 = document.getElementById('reserveStepPill1');
                        const p2 = document.getElementById('reserveStepPill2');
                        if (p1 && p2) {
                            p1.style.background = 'rgba(200,169,110,0.18)';
                            p1.style.color = '#C8A96E';
                            p1.style.borderColor = 'rgba(200,169,110,0.45)';
                            p2.style.background = 'rgba(255,255,255,0.04)';
                            p2.style.color = '#8E8E93';
                            p2.style.borderColor = 'rgba(255,255,255,0.1)';
                        }
                    }

                    function copyEscrowAccountNumber() {
                        const num = document.getElementById('step2AccountNumber')?.textContent?.trim() || '';
                        const btn = document.getElementById('btnCopyEscrowAcc');
                        if (!num) return;
                        navigator.clipboard?.writeText(num.replace(/-/g, '')).then(() => {
                            if (btn) {
                                const orig = btn.innerHTML;
                                btn.innerHTML = '<i class="fa-solid fa-check me-1"></i>Tersalin';
                                setTimeout(() => { btn.innerHTML = orig; }, 1800);
                            }
                        });
                    }

                    function previewPaymentProof(input) {
                        const wrap = document.getElementById('paymentProofPreviewWrap');
                        const imgEl = document.getElementById('paymentProofImgPreview');
                        const pdfEl = document.getElementById('paymentProofPdfPreview');
                        const nameEl = document.getElementById('paymentProofFileName');

                        if (!input.files || !input.files[0]) {
                            wrap.classList.add('d-none');
                            return;
                        }

                        const file = input.files[0];
                        nameEl.textContent = file.name;
                        wrap.classList.remove('d-none');

                        if (file.type && file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function (e) {
                                imgEl.src = e.target.result;
                                imgEl.classList.remove('d-none');
                                pdfEl.classList.add('d-none');
                            };
                            reader.readAsDataURL(file);
                        } else {
                            imgEl.classList.add('d-none');
                            imgEl.src = '';
                            pdfEl.classList.remove('d-none');
                        }
                    }
                </script>
            </div>
        </div>
    </div>
</div>
@endpush
@endauth
