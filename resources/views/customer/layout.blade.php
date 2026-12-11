<!DOCTYPE html>



<html lang="id">



<head>



    <meta charset="UTF-8">



    <meta name="viewport" content="width=device-width, initial-scale=1.0">



    <title>Climax Sport - Official Luxury & Sports Car Dealership</title>



    



    <!-- Google Fonts: Outfit & Inter for Porsche Luxury Typography -->



    <link rel="preconnect" href="https://fonts.googleapis.com">



    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>



    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800;900&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">



    



    <!-- Bootstrap 5 CSS -->



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">



    <!-- FontAwesome Icons -->



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">



    



    <style>



        :root {



            --porsche-black: #0a0a0a;



            --porsche-dark-surface: #141414;



            --porsche-card-bg: #1a1a1a;



            --porsche-white: #ffffff;



            --porsche-silver: #e5e5ea;



            --porsche-grey: #2c2c2e;



            --porsche-text: #f5f5f7;



            --porsche-muted: #8e8e93;



            --porsche-border: rgba(255, 255, 255, 0.12);



        }



        html {



            scroll-behavior: smooth;



        }



        body {



            font-family: 'Inter', sans-serif;



            background-color: var(--porsche-black);



            color: var(--porsche-text);



            overflow-x: clip;



        }



        h1, h2, h3, h4, h5, h6, .brand-font {



            font-family: 'Outfit', sans-serif;



            letter-spacing: -0.02em;



        }



        /* ============================



           NEW HORIZONTAL NAVBAR



           (Inspired by reference photo)



           ============================ */



        .porsche-top-navbar {



            position: fixed;



            top: 0;



            left: 0;



            right: 0;



            width: 100%;



            height: 90px;



            z-index: 1040;



            background: transparent;



            backdrop-filter: none;



            -webkit-backdrop-filter: none;



            border-bottom: 1px solid transparent;



            box-shadow: none;



            transition: background 0.35s ease,



                        border-color 0.35s ease,



                        box-shadow 0.35s ease,



                        backdrop-filter 0.35s ease,



                        -webkit-backdrop-filter 0.35s ease;



        }



        .porsche-top-navbar.scrolled {



            background: rgba(10, 10, 12, 0.72) !important;



            background-color: rgba(10, 10, 12, 0.72) !important;



            backdrop-filter: blur(24px) saturate(180%) !important;



            -webkit-backdrop-filter: blur(24px) saturate(180%) !important;



            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;



            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35) !important;



        }



        



        /* User Profile Icon Button (Replaces Text "Menu") */



        .cs-nav-user-icon-btn {



            display: inline-flex !important;



            align-items: center !important;



            justify-content: center !important;



            width: 40px !important;



            height: 40px !important;



            padding: 0 !important;



            border-radius: 50% !important;



            color: rgba(255, 255, 255, 0.85) !important;



            background: transparent !important;



            border: none !important;



            cursor: pointer !important;



            transition: color 0.25s ease, background 0.25s ease, transform 0.2s ease !important;



        }



        .cs-nav-user-icon-btn i {



            font-size: 1.35rem !important;



            line-height: 1 !important;



            transition: color 0.25s ease !important;



        }



        .cs-nav-user-icon-btn:hover,



        .cs-nav-dropdown.open .cs-nav-user-icon-btn {



            color: #ffffff !important;



            background: rgba(255, 255, 255, 0.1) !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-user-icon-btn {



            color: rgba(15, 23, 42, 0.88) !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-user-icon-btn:hover,



        .porsche-top-navbar.theme-white-blur .cs-nav-dropdown.open .cs-nav-user-icon-btn {



            color: #000000 !important;



            background: rgba(0, 0, 0, 0.07) !important;



        }



        .cs-action-dd::before {



            right: 14px !important;



        }



        /* Dynamic White Frosted Glass Blur (Adaptive over Light Backgrounds) */



        .porsche-top-navbar.theme-white-blur {



            background: rgba(255, 255, 255, 0.58) !important;



            background-color: rgba(255, 255, 255, 0.58) !important;



            backdrop-filter: blur(32px) saturate(200%) !important;



            -webkit-backdrop-filter: blur(32px) saturate(200%) !important;



            border-bottom: 1px solid rgba(0, 0, 0, 0.07) !important;



            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.06), inset 0 -1px 0 rgba(255, 255, 255, 0.4) !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-brand .cs-nav-logo-img {



            filter: brightness(0);



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-links a {



            color: rgba(15, 23, 42, 0.82) !important;



            background: transparent !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-links a:hover {



            color: #000000 !important;



            background: rgba(0, 0, 0, 0.06) !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-links a.active {



            color: #000000 !important;



            background: rgba(0, 0, 0, 0.09) !important;



            font-weight: 600 !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-sep { display: none !important; }



        .porsche-top-navbar.theme-white-blur .cs-nav-dropdown-trigger {



            color: rgba(15, 23, 42, 0.85) !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-dropdown-trigger i {



            color: rgba(15, 23, 42, 0.8) !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-dropdown-trigger .cs-dd-caret {



            color: rgba(15, 23, 42, 0.6) !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-dropdown:hover .cs-nav-dropdown-trigger,



        .porsche-top-navbar.theme-white-blur .cs-nav-dropdown.open .cs-nav-dropdown-trigger {



            color: #000000 !important;



            background: rgba(0, 0, 0, 0.06) !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-nav-dropdown:hover .cs-dd-caret,



        .porsche-top-navbar.theme-white-blur .cs-nav-dropdown.open .cs-dd-caret {



            color: #000000 !important;



        }



        .porsche-top-navbar.theme-white-blur .cs-mobile-toggle {



            color: #0f172a !important;



        }



        .cs-mobile-menu.theme-white-blur {



            background: rgba(255, 255, 255, 0.94) !important;



            backdrop-filter: blur(24px) saturate(180%) !important;



            -webkit-backdrop-filter: blur(24px) saturate(180%) !important;



            border-bottom: 1px solid rgba(0, 0, 0, 0.08) !important;



        }



        .cs-mobile-menu.theme-white-blur a {



            color: rgba(15, 23, 42, 0.85) !important;



        }



        .cs-mobile-menu.theme-white-blur a:hover {



            background: rgba(0, 0, 0, 0.06) !important;



            color: #000000 !important;



        }



        .porsche-top-navbar-inner {



            max-width: 100%;



            height: 100%;



            padding: 0 48px;



            display: flex;



            align-items: center;



            justify-content: space-between;



            gap: 24px;



        }



        /* Right group: nav links + action buttons together */



        .cs-nav-right-group {



            display: flex;



            align-items: center;



            gap: 16px;



            flex-shrink: 0;



        }



        /* LEFT: Brand Logo */



        .cs-nav-brand {



            display: flex;



            align-items: center;



            text-decoration: none;



            flex-shrink: 0;



            line-height: 1;



        }



        .cs-nav-logo-img {



            height: 34px;



            width: auto;



            max-width: 250px;



            object-fit: contain;



            display: block;



            transition: filter 0.35s ease, opacity 0.2s ease, transform 0.2s ease;



        }



        .cs-nav-brand:hover .cs-nav-logo-img {



            opacity: 0.85;



            transform: scale(1.02);



        }



        @media (max-width: 768px) {



            .cs-nav-logo-img {



                height: 26px;



                max-width: 190px;



            }



        }



        /* =============================================



           SUPERCAR DROPDOWN MEGA-MENU



           ============================================= */



        /* The nav item wrapper that has dropdown */



        .cs-nav-dropdown {



            position: relative;



        }



        /* Trigger button in nav */



        .cs-nav-dropdown-trigger {



            display: inline-flex;



            align-items: center;



            gap: 5px;



            font-family: 'Inter', sans-serif;



            font-size: 0.9rem;



            font-weight: 400;



            color: rgba(255, 255, 255, 0.75);



            text-decoration: none;



            padding: 8px 14px;



            border-radius: 8px;



            letter-spacing: 0.1px;



            transition: color 0.2s ease, background 0.2s ease;



            cursor: pointer;



            background: none;



            border: none;



            white-space: nowrap;



        }



        .cs-nav-dropdown-trigger .cs-dd-caret {



            font-size: 0.6rem;



            opacity: 0.6;



            transition: transform 0.25s ease;



        }



        .cs-nav-dropdown:hover .cs-nav-dropdown-trigger,



        .cs-nav-dropdown.open .cs-nav-dropdown-trigger {



            color: #ffffff;



            background: rgba(255, 255, 255, 0.08);



        }



        .cs-nav-dropdown:hover .cs-dd-caret,



        .cs-nav-dropdown.open .cs-dd-caret {



            transform: rotate(180deg);



            opacity: 1;



        }



        /* Luxury Supercar Dropdown Panel */



        .cs-brand-dropdown {



            position: absolute;



            top: calc(100% + 14px);



            right: 0;



            width: 440px;



            background: rgba(10, 11, 16, 0.96);



            backdrop-filter: blur(28px);



            -webkit-backdrop-filter: blur(28px);



            border: 1px solid rgba(255, 255, 255, 0.12);



            border-radius: 18px;



            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.85), 0 0 35px rgba(227, 6, 19, 0.08);



            padding: 14px;



            opacity: 0;



            transform: translateY(-8px) scale(0.98);



            pointer-events: none;



            transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.165, 0.84, 0.44, 1);



            z-index: 2000;



        }



        /* Top Red Accent Neon Line */



        .cs-brand-dropdown::after {



            content: '';



            position: absolute;



            top: 0;



            left: 20px;



            right: 20px;



            height: 2px;



            background: linear-gradient(90deg, transparent 0%, #e30613 50%, transparent 100%);



            border-radius: 9999px;



        }



        /* Small pointer arrow at top */



        .cs-brand-dropdown::before {



            content: '';



            position: absolute;



            top: -7px;



            right: 36px;



            width: 14px;



            height: 14px;



            background: rgba(10, 11, 16, 0.96);



            border-top: 1px solid rgba(255, 255, 255, 0.12);



            border-left: 1px solid rgba(255, 255, 255, 0.12);



            transform: rotate(45deg);



            border-radius: 2px 0 0 0;



            z-index: 1;



        }



        .cs-nav-dropdown:hover .cs-brand-dropdown,



        .cs-nav-dropdown.open .cs-brand-dropdown {



            opacity: 1;



            transform: translateY(0) scale(1);



            pointer-events: auto;



        }



        /* Dropdown header */



        .cs-dd-header {



            display: flex;



            align-items: center;



            justify-content: space-between;



            padding: 4px 6px 12px;



            border-bottom: 1px solid rgba(255, 255, 255, 0.08);



            margin-bottom: 10px;



        }



        .cs-dd-header-left {



            display: flex;



            align-items: center;



            gap: 8px;



        }



        .cs-dd-dot {



            width: 7px;



            height: 7px;



            border-radius: 50%;



            background-color: #e30613;



            box-shadow: 0 0 8px #e30613;



            display: inline-block;



        }



        .cs-dd-header-label {



            font-family: 'Outfit', sans-serif;



            font-size: 0.72rem;



            font-weight: 700;



            color: rgba(255, 255, 255, 0.75);



            text-transform: uppercase;



            letter-spacing: 1.2px;



        }



        .cs-dd-header-count {



            font-family: 'Inter', monospace;



            font-size: 0.68rem;



            font-weight: 700;



            color: #ff9da3;



            background: rgba(227, 6, 19, 0.15);



            border: 1px solid rgba(227, 6, 19, 0.3);



            padding: 2px 8px;



            border-radius: 9999px;



            letter-spacing: 0.5px;



        }



        /* Brand grid inside dropdown */



        .cs-brand-grid {



            display: grid;



            grid-template-columns: repeat(2, 1fr);



            gap: 8px;



            margin-bottom: 10px;



        }



        /* Individual brand card */



        .cs-brand-card {



            display: flex;



            align-items: center;



            gap: 12px;



            padding: 10px 12px;



            border-radius: 12px;



            text-decoration: none;



            color: #ffffff;



            background: rgba(255, 255, 255, 0.035);



            border: 1px solid rgba(255, 255, 255, 0.08);



            transition: all 0.22s cubic-bezier(0.165, 0.84, 0.44, 1);



            position: relative;



            overflow: hidden;



        }



        .cs-brand-card:hover {



            background: rgba(255, 255, 255, 0.08);



            border-color: rgba(227, 6, 19, 0.5);



            color: #ffffff;



            transform: translateY(-2px);



            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4), 0 0 15px rgba(227, 6, 19, 0.15);



        }



        .cs-brand-card-logo-box {



            width: 38px;



            height: 38px;



            border-radius: 9px;



            background: rgba(255, 255, 255, 0.06);



            border: 1px solid rgba(255, 255, 255, 0.12);



            display: flex;



            align-items: center;



            justify-content: center;



            flex-shrink: 0;



            transition: all 0.22s ease;



            padding: 5px;



        }



        .cs-brand-card:hover .cs-brand-card-logo-box {



            background: rgba(255, 255, 255, 0.14);



            border-color: rgba(255, 255, 255, 0.25);



            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);



        }



        .cs-brand-card-img {



            max-width: 100%;



            max-height: 100%;



            object-fit: contain;



            filter: drop-shadow(0 1px 3px rgba(0, 0, 0, 0.35));



            transition: transform 0.22s ease;



        }



        .cs-brand-card:hover .cs-brand-card-img {



            transform: scale(1.1);



        }



        .cs-brand-card-name {



            font-family: 'Outfit', sans-serif;



            font-size: 0.88rem;



            font-weight: 700;



            line-height: 1.15;



            color: #ffffff;



            letter-spacing: -0.01em;



        }



        .cs-brand-card-sub {



            font-family: 'Inter', sans-serif;



            font-size: 0.68rem;



            color: #94a3b8;



            font-weight: 500;



            margin-top: 2px;



            letter-spacing: 0.01em;



        }



        /* "Semua Model" footer button inside dropdown */



        .cs-dd-footer-btn {



            display: flex;



            align-items: center;



            justify-content: space-between;



            padding: 11px 16px;



            border-radius: 12px;



            text-decoration: none;



            background: linear-gradient(135deg, rgba(227, 6, 19, 0.14) 0%, rgba(227, 6, 19, 0.04) 100%);



            border: 1px solid rgba(227, 6, 19, 0.32);



            color: #ffffff;



            font-family: 'Outfit', sans-serif;



            font-size: 0.85rem;



            font-weight: 700;



            letter-spacing: 0.02em;



            transition: all 0.22s ease;



        }



        .cs-dd-footer-btn:hover {



            background: #e30613;



            border-color: #e30613;



            color: #ffffff;



            box-shadow: 0 6px 20px rgba(227, 6, 19, 0.45);



            transform: translateY(-1px);



        }



        .cs-dd-footer-btn i {



            font-size: 0.8rem;



            transition: transform 0.2s ease;



        }



        .cs-dd-footer-btn:hover i.fa-arrow-right {



            transform: translateX(3px);



        }



        @media (max-width: 900px) {



            .cs-brand-dropdown {



                width: calc(100vw - 32px);



                right: -8px;



            }



        }



        /* RIGHT: Navigation Links */



        .cs-nav-links {



            display: flex;



            align-items: center;



            gap: 4px;



            list-style: none;



            margin: 0;



            padding: 0;



        }



        .cs-nav-links a {



            font-family: 'Inter', sans-serif;



            font-size: 0.9rem;



            font-weight: 400;



            color: rgba(255, 255, 255, 0.75) !important;



            text-decoration: none !important;



            padding: 8px 14px;



            border-radius: 8px;



            letter-spacing: 0.1px;



            transition: color 0.2s ease, background 0.2s ease;



            white-space: nowrap;



            background: transparent !important;



        }



        .cs-nav-links a:hover {



            color: #ffffff !important;



            background: rgba(255, 255, 255, 0.08) !important;



        }



        .cs-nav-links a.active {



            color: #ffffff !important;



            background: rgba(255, 255, 255, 0.1) !important;



            font-weight: 500;



        }



        .cs-nav-links .cs-nav-divider {



            width: 1px;



            height: 18px;



            background: rgba(255, 255, 255, 0.12);



            margin: 0 4px;



        }



        /* Thin vertical separator between nav links and buttons */



        .cs-nav-sep {
            display: none !important;
        }



        /* RIGHT: Action Area */



        .cs-nav-actions {



            display: flex;



            align-items: center;



            gap: 8px;



            flex-shrink: 0;



        }



        /* === TEST DRIVE BUTTON — Red CTA / Premium Sporty === */



        .cs-btn-testdrive {



            display: inline-flex;



            align-items: center;



            gap: 8px;



            background: linear-gradient(135deg, #e81c23 0%, #b5111a 100%);



            border: none;



            color: #ffffff;



            font-family: 'Inter', sans-serif;



            font-size: 0.95rem;



            font-weight: 600;



            letter-spacing: 0.2px;



            padding: 11px 24px;



            border-radius: 10px;



            text-decoration: none;



            transition: all 0.25s ease;



            white-space: nowrap;



            box-shadow: 0 0 0 0 rgba(232, 28, 35, 0);



            position: relative;



            overflow: hidden;



        }



        .cs-btn-testdrive::before {



            content: '';



            position: absolute;



            inset: 0;



            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 60%);



            opacity: 0;



            transition: opacity 0.25s ease;



        }



        .cs-btn-testdrive:hover {



            background: linear-gradient(135deg, #ff2a32 0%, #c41219 100%);



            color: #ffffff;



            transform: translateY(-1px);



            box-shadow: 0 6px 24px rgba(232, 28, 35, 0.5);



        }



        .cs-btn-testdrive:hover::before {



            opacity: 1;



        }



        .cs-btn-testdrive:active {



            transform: translateY(0);



            box-shadow: 0 2px 10px rgba(232, 28, 35, 0.3);



        }



        /* === HUBUNGI KAMI BUTTON — Ghost / Outlined — PURE WHITE, NO RED === */



        .cs-btn-contact,



        a.cs-btn-contact,



        button.cs-btn-contact {



            display: inline-flex !important;



            align-items: center !important;



            gap: 8px !important;



            background: transparent !important;



            background-color: transparent !important;



            border: 1px solid rgba(255, 255, 255, 0.32) !important;



            color: rgba(255, 255, 255, 0.9) !important;



            font-family: 'Inter', sans-serif !important;



            font-size: 0.9rem !important;



            font-weight: 500 !important;



            letter-spacing: 0.1px !important;



            padding: 10px 22px !important;



            border-radius: 10px !important;



            text-decoration: none !important;



            transition: all 0.25s ease !important;



            white-space: nowrap !important;



            box-shadow: none !important;



        }



        .cs-btn-contact i,



        .cs-btn-contact svg {



            color: rgba(255, 255, 255, 0.8) !important;



            fill: rgba(255, 255, 255, 0.8) !important;



        }



        .cs-btn-contact:hover,



        a.cs-btn-contact:hover,



        button.cs-btn-contact:hover {



            background: rgba(255, 255, 255, 0.08) !important;



            background-color: rgba(255, 255, 255, 0.08) !important;



            border-color: rgba(255, 255, 255, 0.6) !important;



            color: #ffffff !important;



            transform: translateY(-1px);



            box-shadow: none !important;



        }



        .cs-btn-contact:hover i,



        .cs-btn-contact:hover svg {



            color: #ffffff !important;



            fill: #ffffff !important;



        }



        .cs-btn-contact:active,



        a.cs-btn-contact:active {



            transform: translateY(0);



        }



        /* User pill */



        .cs-nav-user-pill {



            display: inline-flex;



            align-items: center;



            gap: 7px;



            background: rgba(232, 28, 35, 0.15);



            border: 1px solid rgba(232, 28, 35, 0.35);



            color: #ff6b6b;



            font-family: 'Inter', sans-serif;



            font-size: 0.82rem;



            font-weight: 500;



            padding: 6px 14px;



            border-radius: 20px;



            text-decoration: none;



            transition: all 0.2s ease;



            cursor: pointer;



        }



        .cs-nav-user-pill:hover {



            background: rgba(232, 28, 35, 0.25);



            color: #ff8080;



        }



        /* === USER NAV WRAP & HOVER PREVIEW (EXACT MATCH TO SCREENSHOT) === */
        .cs-user-nav-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .cs-user-hover-preview {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            min-width: 250px;
            background: rgba(13, 14, 18, 0.98);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px;
            padding: 14px 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.85);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px) scale(0.97);
            transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.165, 0.84, 0.44, 1), visibility 0.22s ease;
            pointer-events: none;
            z-index: 1050;
            white-space: nowrap;
        }

        /* Pointer Arrow Top-Right (Aligned to Profile Icon) */
        .cs-user-hover-preview::before {
            content: '';
            position: absolute;
            top: -7px;
            right: 14px;
            width: 12px;
            height: 12px;
            background: rgba(13, 14, 18, 0.98);
            border-left: 1px solid rgba(255, 255, 255, 0.14);
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            transform: rotate(45deg);
        }

        /* Hover Activation: Cursor on profile icon shows identity card preview */
        .cs-user-nav-wrap:hover .cs-user-hover-preview {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        /* Hide hover popup when offcanvas or modal is open */
        body.offcanvas-open .cs-user-hover-preview,
        body.modal-open .cs-user-hover-preview {
            display: none !important;
        }

        .cs-hover-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2b2c34 0%, #16171d 100%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
        }

        .cs-hover-name {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.98rem;
            color: #ffffff;
            line-height: 1.2;
        }

        .cs-hover-email {
            font-family: 'Inter', sans-serif;
            font-size: 0.76rem;
            color: #94a3b8;
            line-height: 1.3;
            margin-top: 2px;
        }

        .cs-hover-badge {
            display: inline-flex;
            align-items: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 3px 8px;
            border-radius: 4px;
        }

        /* === PROFILE SIDEBAR (SLIDE BAR DARI SAMPING) === */
        .sidebar-luxury-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 11px 14px;
            border-radius: 12px;
            color: #e2e8f0;
            text-decoration: none !important;
            background: transparent;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .sidebar-luxury-link:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            transform: translateX(3px);
        }

        .sidebar-icon-wrap {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .sidebar-luxury-link:hover .sidebar-icon-wrap {
            background: #ffffff;
            color: #000000;
            border-color: #ffffff;
        }

        .sidebar-link-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            color: #ffffff;
            line-height: 1.25;
        }

        .sidebar-link-sub {
            font-family: 'Inter', sans-serif;
            font-size: 0.72rem;
            color: #94a3b8;
            margin-top: 2px;
            line-height: 1.3;
        }

        /* Profile Offcanvas (Full-Height Sampai Bawah Layar, Model Kotak Tanpa Lengkungan) */
        .customer-profile-offcanvas {
            width: 400px !important;
            max-width: 90vw !important;
            height: 100vh !important;
            height: 100% !important;
            top: 0 !important;
            bottom: 0 !important;
            border-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-top-left-radius: 0 !important;
            border-top: none !important;
            border-right: none !important;
            border-bottom: none !important;
            border-left: 1px solid rgba(255, 255, 255, 0.12) !important;
            box-shadow: -20px 0 60px rgba(0, 0, 0, 0.9) !important;
            background: rgba(10, 11, 16, 0.85) !important;
            backdrop-filter: blur(28px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(28px) saturate(180%) !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .offcanvas-backdrop.show {
            opacity: 0.65 !important;
            backdrop-filter: blur(4px) !important;
            -webkit-backdrop-filter: blur(4px) !important;
        }

        .customer-profile-offcanvas .offcanvas-body {
            overflow-y: auto !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            flex-grow: 1 !important;
            padding-bottom: 24px !important;
        }

        /* Saat slide bar akun terbuka: sembunyikan nav links agar Home & About tertutup bersih */
        body.user-sidebar-open .cs-nav-links,
        body.offcanvas-open .cs-nav-links,
        .customer-profile-offcanvas.show ~ * .cs-nav-links {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }

        /* Pastikan navbar berada di bawah backdrop saat offcanvas terbuka */
        body.user-sidebar-open .porsche-top-navbar,
        body.offcanvas-open .porsche-top-navbar {
            z-index: 1030 !important;
        }

        /* Mobile hamburger */



        .cs-mobile-toggle {



            display: none;



            background: none;



            border: none;



            color: #fff;



            font-size: 1.3rem;



            padding: 6px;



            cursor: pointer;



        }



        /* Mobile menu */



        .cs-mobile-menu {



            display: none;



            position: fixed;



            top: 90px;



            left: 0;



            right: 0;



            background: rgba(10, 10, 14, 0.88);



            backdrop-filter: blur(24px) saturate(180%);



            -webkit-backdrop-filter: blur(24px) saturate(180%);



            border-bottom: 1px solid rgba(255,255,255,0.08);



            padding: 16px 24px 20px;



            z-index: 1039;



            flex-direction: column;



            gap: 4px;



        }



        .cs-mobile-menu.open {



            display: flex;



            animation: slideDownMenu 0.2s ease;



        }



        @keyframes slideDownMenu {



            from { opacity: 0; transform: translateY(-8px); }



            to   { opacity: 1; transform: translateY(0); }



        }



        .cs-mobile-menu a {



            font-family: 'Inter', sans-serif;



            font-size: 0.95rem;



            color: rgba(255,255,255,0.82);



            text-decoration: none;



            padding: 10px 12px;



            border-radius: 8px;



            transition: background 0.2s;



        }



        .cs-mobile-menu a:hover {



            background: rgba(255,255,255,0.08);



            color: #fff;



        }



        @media (max-width: 900px) {



            .cs-nav-links { display: none; }



            .cs-nav-right-group { display: none; }



            .cs-mobile-toggle { display: flex; }



            .porsche-top-navbar-inner { padding: 0 20px; }



        }



        /* Legacy compat */



        .porsche-nav-login-link,



        .porsche-nav-user-pill {



            color: rgba(255, 255, 255, 0.85);



            font-size: 0.95rem;



            padding: 8px 12px;



            border-radius: 6px;



            text-decoration: none;



            transition: all 0.2s ease;



            display: inline-flex;



            align-items: center;



        }



        /* Porsche Clean White Offcanvas Side Menu - Split 2-Column Flyout (Matches Screenshot 2 Exactly) */



        .porsche-offcanvas {



            background-color: #ffffff !important;



            color: #111111 !important;



            width: 840px !important;



            max-width: 96vw;



            border-right: 1px solid rgba(0, 0, 0, 0.08);



            box-shadow: 25px 0 70px rgba(0, 0, 0, 0.45);



            overflow: visible !important;



            padding: 0 !important;



        }



        /* Floating Round Close Button On Dark Backdrop (Matches Screenshot 2 Exactly) */



        .porsche-floating-close-btn {



            position: absolute;



            top: 24px;



            right: -62px;



            width: 44px;



            height: 44px;



            border-radius: 50%;



            background: rgba(35, 35, 38, 0.9);



            backdrop-filter: blur(12px);



            -webkit-backdrop-filter: blur(12px);



            border: 1px solid rgba(255, 255, 255, 0.15);



            color: #ffffff;



            display: flex;



            align-items: center;



            justify-content: center;



            font-size: 1.15rem;



            cursor: pointer;



            transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);



            z-index: 1070;



            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);



        }



        .porsche-floating-close-btn:hover {



            background: rgba(55, 55, 60, 1);



            transform: scale(1.08);



            color: #ffffff;



        }



        /* Split 2-Column Layout */



        .porsche-split-drawer-wrap {



            display: flex;



            width: 100%;



            height: 100vh;



            overflow: hidden;



        }



        /* Left Column: Menu Items (Width 320px) */



        .porsche-drawer-left {



            width: 320px;



            min-width: 320px;



            max-width: 320px;



            height: 100%;



            background: #ffffff;



            border-right: 1px solid #ebecee;



            display: flex;



            flex-direction: column;



            justify-content: space-between;



            overflow-y: auto;



            z-index: 2;



        }



        /* Right Column: Flyout Content Pane (Width ~520px) */



        .porsche-drawer-right {



            flex: 1;



            height: 100%;



            background: #ffffff;



            overflow-y: auto;



            position: relative;



            z-index: 1;



        }



        /* Tab Pane Content */



        .drawer-flyout-pane {



            display: none;



            min-height: 100%;



            flex-direction: column;



        }



        .drawer-flyout-pane.active {



            display: flex;



            animation: fadeInFlyout 0.22s cubic-bezier(0.165, 0.84, 0.44, 1);



        }



        @keyframes fadeInFlyout {



            from {



                opacity: 0;



                transform: translateX(12px);



            }



            to {



                opacity: 1;



                transform: translateX(0);



            }



        }



        /* Brand Selector Bar at Top of Flyout */



        .porsche-brand-filter-bar {



            background: #ffffff;



            border-bottom: 1px solid #ebecee;



            position: sticky;



            top: 0;



            z-index: 10;



            backdrop-filter: blur(10px);



        }



        .flyout-brand-pill {



            background: #f1f2f4;



            color: #222222;



            border: 1px solid transparent;



            font-size: 0.76rem;



            font-weight: 600;



            padding: 5px 12px;



            border-radius: 20px;



            transition: all 0.2s ease;



            cursor: pointer;



            white-space: nowrap;



        }



        .flyout-brand-pill:hover {



            background: #e2e3e8;



            color: #000000;



        }



        .flyout-brand-pill.active {



            background: #111111;



            color: #ffffff;



        }



        /* Porsche Model Cards (Matches Screenshot 2 Exactly) */



        .porsche-model-item {



            padding: 26px 28px;



            border-bottom: 1px solid #f0f0f4;



            cursor: pointer;



            transition: background 0.2s ease;



            text-decoration: none;



            color: inherit;



            display: block;



            position: relative;



        }



        .porsche-model-item:hover {



            background-color: #f9f9fb;



        }



        .porsche-model-name {



            font-family: 'Outfit', sans-serif;



            font-size: 1.45rem;



            font-weight: 700;



            color: #111111;



            letter-spacing: -0.02em;



            margin-bottom: 6px;



            text-transform: none;



            line-height: 1.2;



        }



        .porsche-model-img-box {



            width: 100%;



            height: 150px;



            display: flex;



            align-items: center;



            justify-content: center;



            margin: 12px 0 16px;



            overflow: hidden;



        }



        .porsche-model-car-img {



            max-width: 100%;



            max-height: 100%;



            object-fit: contain;



            transition: transform 0.45s cubic-bezier(0.165, 0.84, 0.44, 1);



            filter: drop-shadow(0 10px 18px rgba(0, 0, 0, 0.12));



        }



        .porsche-model-item:hover .porsche-model-car-img {



            transform: scale(1.05) translateY(-3px);



            filter: drop-shadow(0 15px 25px rgba(0, 0, 0, 0.18));



        }



        .porsche-model-badge-row {



            display: flex;



            align-items: center;



            justify-content: space-between;



        }



        .porsche-pill-badge {



            background: #f1f2f4;



            color: #333333;



            font-size: 0.72rem;



            font-weight: 600;



            padding: 5px 12px;



            border-radius: 20px;



            letter-spacing: 0.2px;



        }



        .porsche-pill-badge.badge-electro {



            background: #e6f4ea;



            color: #137333;



        }



        .porsche-pill-badge.badge-hybrid {



            background: #e8f0fe;



            color: #1a73e8;



        }



        .porsche-price-tag {



            font-family: 'Outfit', sans-serif;



            font-size: 0.88rem;



            font-weight: 800;



            color: #111111;



        }



        /* Responsive Breakpoints for Split Drawer */



        @media (max-width: 900px) {



            .porsche-offcanvas {



                width: 720px !important;



                max-width: 98vw;



            }



            .porsche-drawer-left {



                width: 280px;



                min-width: 280px;



            }



            .porsche-floating-close-btn {



                right: 14px;



                top: 14px;



            }



        }



        @media (max-width: 767px) {



            .porsche-offcanvas {



                width: 100vw !important;



                max-width: 100vw;



            }



            .porsche-split-drawer-wrap {



                position: relative;



            }



            .porsche-drawer-left {



                width: 100%;



                min-width: 100%;



                max-width: 100%;



            }



            .porsche-drawer-right {



                position: absolute;



                top: 0;



                left: 0;



                width: 100%;



                height: 100%;



                background: #ffffff;



                z-index: 10;



                display: none;



            }



            .porsche-drawer-right.mobile-active {



                display: flex;



            }



            .porsche-floating-close-btn {



                right: 14px;



                top: 14px;



            }



        }



        .porsche-brand-wordmark {



            font-family: 'Outfit', sans-serif;



            font-weight: 800;



            font-size: 1.15rem;



            letter-spacing: 3px;



            color: #111111;



        }



        .crest-black {



            width: 22px;



            height: 22px;



            background: linear-gradient(135deg, #111111, #444444);



            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);



            display: inline-block;



            border-radius: 2px;



            position: relative;



        }



        .crest-black::after {



            content: 'C';



            color: #ffffff;



            font-weight: 900;



            font-size: 0.65rem;



            position: absolute;



            top: 50%;



            left: 50%;



            transform: translate(-50%, -50%);



        }



        .porsche-close-btn {



            filter: none;



            opacity: 0.65;



            transition: opacity 0.2s ease, transform 0.2s ease;



        }



        .porsche-close-btn:hover {



            opacity: 1;



            transform: scale(1.1);



        }



        .porsche-side-nav {



            list-style: none;



            padding: 0;



            margin: 0;



            display: flex;



            flex-direction: column;



            gap: 4px;



        }



        .porsche-side-nav-item {



            width: 100%;



        }



        /* Clean rounded item hover state with chevron right arrow */



        .porsche-side-nav-link {



            display: flex;



            align-items: center;



            justify-content: space-between;



            padding: 13px 18px;



            border-radius: 8px;



            color: #111111;



            text-decoration: none;



            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;



            font-size: 1.05rem;



            font-weight: 400;



            letter-spacing: -0.01em;



            transition: background-color 0.15s ease, color 0.15s ease;



            cursor: pointer;



        }



        .porsche-side-nav-link:hover,



        .porsche-side-nav-link.active {



            background-color: #f1f2f4;



            color: #000000;



        }



        .porsche-side-nav-link .nav-arrow {



            font-size: 0.78rem;



            color: #4b4b50;



            font-weight: 600;



            transition: transform 0.2s ease, color 0.2s ease;



        }



        .porsche-side-nav-link:hover .nav-arrow,



        .porsche-side-nav-link.active .nav-arrow {



            transform: translateX(3px);



            color: #000000;



        }



        .btn-side-signin {



            background-color: #111111;



            color: #ffffff;



            font-family: 'Inter', sans-serif;



            font-size: 0.92rem;



            font-weight: 600;



            letter-spacing: 0.3px;



            transition: all 0.2s ease;



        }



        .btn-side-signin:hover {



            background-color: #2a2a2e;



            color: #ffffff;



        }



        /* Buttons in content */



        .btn-porsche-primary {



            background-color: #ffffff;



            color: #0a0a0a;



            font-family: 'Outfit', sans-serif;



            font-weight: 700;



            font-size: 0.85rem;



            letter-spacing: 1.5px;



            text-transform: uppercase;



            padding: 12px 28px;



            border-radius: 2px;



            border: 1px solid #ffffff;



            transition: all 0.3s ease;



            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.15);



            text-decoration: none;



            display: inline-block;



        }



        .btn-porsche-primary:hover {



            background-color: #e5e5ea;



            color: #000000;



            border-color: #e5e5ea;



            transform: translateY(-2px);



            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3);



        }



        .btn-porsche-outline {



            background: transparent;



            color: #ffffff;



            font-family: 'Outfit', sans-serif;



            font-weight: 600;



            font-size: 0.85rem;



            letter-spacing: 1.5px;



            text-transform: uppercase;



            padding: 11px 26px;



            border-radius: 2px;



            border: 1px solid rgba(255, 255, 255, 0.4);



            transition: all 0.3s ease;



            text-decoration: none;



            display: inline-block;



        }



        .btn-porsche-outline:hover {



            background: rgba(255, 255, 255, 0.1);



            color: #ffffff;



            border-color: #ffffff;



            transform: translateY(-2px);



        }



        /* F1RST MOTORS Style Luxury Wide Footer */



        .porsche-footer {



            background-color: #080808 !important;



            border-top: none !important;



            padding-top: 70px;



            padding-bottom: 35px;



            font-size: 0.88rem;



            color: #9ca3af;



            font-family: 'Inter', sans-serif;



        }



        .footer-container {



            width: 100%;



            max-width: 1620px;



            margin: 0 auto;



            padding: 0 48px;



        }



        .footer-grid {



            display: grid;



            grid-template-columns: 2.2fr 1.2fr 1.5fr 1.1fr;



            column-gap: clamp(32px, 5vw, 80px);



            row-gap: 45px;



        }



        @media (max-width: 1100px) {



            .footer-grid {



                grid-template-columns: 1.5fr 1fr 1fr;



                column-gap: 32px;



            }



        }



        @media (max-width: 820px) {



            .footer-grid {



                grid-template-columns: 1fr 1fr;



                column-gap: 28px;



                row-gap: 36px;



            }



        }



        @media (max-width: 540px) {



            .footer-grid {



                grid-template-columns: 1fr;



                row-gap: 30px;



            }



            .footer-container {



                padding: 0 24px;



            }



        }



        .footer-brand-wrap {



            display: inline-block;



            text-decoration: none;



            margin-bottom: 18px;



            line-height: 1;



        }



        .footer-logo-img {



            height: 38px;



            width: auto;



            max-width: 280px;



            object-fit: contain;



            display: block;



            transition: opacity 0.2s ease, transform 0.2s ease;



        }



        .footer-brand-wrap:hover .footer-logo-img {



            opacity: 0.85;



            transform: scale(1.02);



        }



        @media (max-width: 768px) {



            .footer-logo-img {



                height: 30px;



                max-width: 220px;



            }



        }



        .footer-desc {



            font-size: 0.88rem;



            line-height: 1.7;



            color: #94a3b8;



            max-width: 380px;



            margin-top: 12px;



            margin-bottom: 26px;



        }



        .footer-title {



            color: #ffffff !important;



            font-size: 0.82rem !important;



            font-weight: 700 !important;



            letter-spacing: 2.8px !important;



            text-transform: uppercase !important;



            margin-bottom: 20px !important;



            font-family: 'Outfit', sans-serif !important;



        }



        .footer-visit-info {



            margin-bottom: 22px;



        }



        .footer-visit-text {



            font-size: 0.88rem;



            color: #94a3b8;



            line-height: 1.6;



            margin-bottom: 6px;



            max-width: 340px;



        }



        .footer-visit-phone {



            font-size: 0.98rem;



            font-weight: 700;



            color: #ffffff;



            letter-spacing: 0.5px;



            display: inline-block;



            margin: 6px 0 8px 0;



            text-decoration: none;



            transition: color 0.2s ease;



            font-family: 'Outfit', sans-serif;



        }



        .footer-visit-phone:hover {



            color: #ffffff;



            opacity: 0.85;



        }



        .footer-visit-email a {



            color: #94a3b8;



            font-size: 0.88rem;



            text-decoration: none;



            transition: color 0.2s ease;



        }



        .footer-visit-email a:hover {



            color: #ffffff;



        }



        .footer-social-links {



            display: flex;



            align-items: center;



            gap: 16px;



            margin-top: 20px;



        }



        .footer-social-links a {



            color: rgba(255, 255, 255, 0.5);



            font-size: 0.95rem;



            transition: color 0.2s ease, transform 0.2s ease;



            text-decoration: none;



            display: inline-flex;



            align-items: center;



            justify-content: center;



        }



        .footer-social-links a:hover {



            color: #ffffff;



            transform: translateY(-2px);



        }



        .footer-links {



            list-style: none;



            padding: 0;



            margin: 0;



        }



        .footer-links li {



            margin-bottom: 12px;



        }



        .footer-links a {



            color: #9ca3af;



            font-size: 0.88rem;



            line-height: 1.5;



            text-decoration: none;



            transition: color 0.2s ease, transform 0.2s ease;



            display: inline-block;



        }



        .footer-links a:hover {



            color: #ffffff;



            transform: translateX(3px);



        }



        .footer-bottom {



            border-top: 1px solid rgba(255, 255, 255, 0.07);



            margin-top: 60px;



            padding-top: 28px;



            font-family: 'Outfit', sans-serif;



            font-size: 0.74rem;



            font-weight: 600;



            letter-spacing: 2px;



            text-transform: uppercase;



            color: rgba(255, 255, 255, 0.45);



        }



        .footer-bottom-links {



            display: flex;



            align-items: center;



            gap: 14px;



        }



        .footer-bottom-links a {



            color: rgba(255, 255, 255, 0.45);



            font-size: 0.74rem;



            letter-spacing: 2px;



            text-transform: uppercase;



            text-decoration: none;



            transition: color 0.2s ease;



        }



        .footer-bottom-links a:hover {



            color: #ffffff;



        }



        </style>



</head>



<body>



    <!-- NEW HORIZONTAL NAVBAR -->



    @if(!request()->routeIs('login') && !request()->routeIs('register'))
    @php
        $isProfilePlatform = request()->routeIs('customer.profile*') || request()->is('profile*');
    @endphp
    <header class="porsche-top-navbar {{ $isProfilePlatform ? 'navbar-profile-mode' : '' }}" id="porscheTopNavbar">



        <div class="porsche-top-navbar-inner ">



            <!-- LEFT: Brand Logo (Centered on profile) -->



            <a href="{{ route('home') }}" class="cs-nav-brand " aria-label="Climax Sport">



                <img src="{{ asset('images/climax-logo-white.png') }}" alt="CLIMAX SPORT" class="cs-nav-logo-img">



            </a>



            @if($isProfilePlatform)
            <!-- RIGHT GROUP: Profile Platform Actions (Live Notification Bell Dropdown + User Pill) -->
            @php
                $headerCustomer = Auth::guard('customer')->user();
                $headerUnreadCount = 0;
                $headerNotifItems = collect();
                if ($headerCustomer && \Illuminate\Support\Facades\Schema::hasTable('user_notifications')) {
                    try {
                        $headerUnreadCount = \App\Models\UserNotification::queryForCustomer($headerCustomer)
                            ->where('is_read', false)
                            ->count();
                        $headerNotifItems = \App\Models\UserNotification::queryForCustomer($headerCustomer)
                            ->latest()
                            ->take(8)
                            ->get();
                    } catch (\Throwable $e) {
                        $headerUnreadCount = 0;
                        $headerNotifItems = collect();
                    }
                }
            @endphp
            <div class="cs-profile-header-actions d-flex align-items-center gap-2 gap-sm-3">
                <!-- 1. Live Notification Bell Dropdown -->
                <div class="dropdown position-relative">
                    <button type="button"
                            class="cs-profile-bell-btn"
                            id="headerUserNotifBtn"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            onclick="markHeaderUserNotificationsRead()"
                            title="Notifikasi Akun"
                            aria-label="Notifikasi Akun">
                        <i class="fa-regular fa-bell"></i>
                        @if($headerUnreadCount > 0)
                            <span class="cs-profile-bell-badge" id="headerUserNotifBadge">{{ $headerUnreadCount > 99 ? '99+' : $headerUnreadCount }}</span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-0 overflow-hidden shadow-lg"
                         aria-labelledby="headerUserNotifBtn"
                         style="width: 340px; max-width: 92vw; background: #0D0D0F; border: 1px solid rgba(255,255,255,0.14); border-radius: 14px; margin-top: 10px;">
                        <div class="px-3 py-2.5 d-flex align-items-center justify-content-between" style="border-bottom: 1px solid rgba(255,255,255,0.08); background: #121216;">
                            <span class="fw-bold small text-white font-outfit">
                                <i class="fa-solid fa-bell me-1.5" style="color: #C8A96E;"></i>Notifikasi
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button"
                                        class="btn btn-link btn-sm p-0 text-decoration-none font-monospace"
                                        style="font-size: 0.66rem; color: #C8A96E;"
                                        onclick="event.stopPropagation(); markHeaderUserNotificationsRead();">
                                    Tandai Dibaca
                                </button>
                                <span style="color: rgba(255,255,255,0.2); font-size: 0.65rem;">|</span>
                                <button type="button"
                                        class="btn btn-link btn-sm p-0 text-decoration-none font-monospace"
                                        style="font-size: 0.66rem; color: #f87171;"
                                        onclick="event.stopPropagation(); clearHeaderUserNotifications();">
                                    Hapus Semua
                                </button>
                            </div>
                        </div>
                        <div id="headerUserNotifList" style="max-height: 360px; overflow-y: auto;">
                            @forelse($headerNotifItems as $unotif)
                                @php
                                    $uIcon = match ($unotif->category) {
                                        'transaction' => 'fa-file-invoice-dollar',
                                        'test_drive'  => 'fa-crown',
                                        'service'     => 'fa-screwdriver-wrench',
                                        default       => 'fa-bell',
                                    };
                                @endphp
                                <a href="{{ $unotif->url ?: route('customer.profile') }}"
                                   onclick="markHeaderUserNotificationsRead()"
                                   class="d-block px-3 py-2.5 text-decoration-none header-notif-item"
                                   style="border-bottom: 1px solid rgba(255,255,255,0.06); background: {{ !$unotif->is_read ? 'rgba(200,169,110,0.08)' : 'transparent' }};">
                                    <div class="d-flex align-items-start gap-2.5">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-0.5"
                                             style="width: 30px; height: 30px; background: rgba(200,169,110,0.14); color: #C8A96E; font-size: 0.72rem;">
                                            <i class="fa-solid {{ $uIcon }}"></i>
                                        </div>
                                        <div class="min-w-0 flex-grow-1">
                                            <div class="fw-semibold text-white small" style="line-height: 1.3;">{{ $unotif->title }}</div>
                                            <div class="text-white-50" style="font-size: 0.74rem; line-height: 1.35; margin-top: 2px;">{{ $unotif->message }}</div>
                                            <div class="font-monospace mt-1" style="font-size: 0.64rem; color: #8E8E93;">
                                                {{ \Carbon\Carbon::parse($unotif->created_at)->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="px-3 py-4 text-center text-white-50 small">
                                    <i class="fa-regular fa-bell-slash d-block fs-5 mb-2" style="color: #52525b;"></i>
                                    Belum ada notifikasi aktivitas terbaru.
                                </div>
                            @endforelse
                        </div>
                        <a href="{{ route('customer.profile', ['tab' => 'notifications']) }}"
                           onclick="if(typeof switchToProfileTab==='function'){event.preventDefault(); switchToProfileTab('tab-notifications'); markHeaderUserNotificationsRead(); const dd=document.getElementById('headerUserNotifBtn'); if(dd && typeof bootstrap!=='undefined'){bootstrap.Dropdown.getOrCreateInstance(dd).hide();}}"
                           class="d-block text-center py-2.5 text-decoration-none font-monospace fw-semibold"
                           style="font-size: 0.72rem; color: #C8A96E; background: #121216; border-top: 1px solid rgba(255,255,255,0.08);">
                            Lihat Semua Notifikasi &rarr;
                        </a>
                    </div>
                </div>
                <script>
                    window.markHeaderUserNotificationsRead = function () {
                        const badge = document.getElementById('headerUserNotifBadge');
                        if (badge) badge.remove();
                        document.querySelectorAll('.header-notif-item').forEach(el => {
                            el.style.background = 'transparent';
                        });
                        if (window._climaxNotifMarked) return;
                        window._climaxNotifMarked = true;
                        fetch("{{ route('customer.notifications.mark-read') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            }
                        }).catch(() => {});
                    };

                    window.clearHeaderUserNotifications = function () {
                        const badge = document.getElementById('headerUserNotifBadge');
                        if (badge) badge.remove();
                        const list = document.getElementById('headerUserNotifList');
                        if (list) {
                            list.innerHTML = '<div class="px-3 py-4 text-center text-white-50 small"><i class="fa-regular fa-bell-slash d-block fs-5 mb-2" style="color: #52525b;"></i>Belum ada notifikasi aktivitas terbaru.</div>';
                        }
                        fetch("{{ route('customer.notifications.clear') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            }
                        }).catch(() => {});
                    };
                </script>

                <!-- 2. User Profile Pill Dropdown (SS 2 & SS 3) -->
                @auth('customer')
                <div class="dropdown cs-profile-pill-dropdown">
                    <button class="cs-profile-user-pill dropdown-toggle" type="button" id="csProfileUserDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="cs-profile-pill-avatar">
                            {{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}
                        </span>
                        <span class="cs-profile-pill-name">{{ explode(' ', trim(Auth::guard('customer')->user()->name))[0] }}</span>
                        <i class="fa-solid fa-chevron-down cs-profile-pill-chevron"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end cs-profile-dropdown-card" aria-labelledby="csProfileUserDropdown">
                        <li class="cs-profile-dropdown-header">
                            @php $profileNavIsVip = Auth::guard('customer')->user()->isVip(); @endphp
                            <div class="cs-profile-dropdown-fullname">{{ Auth::guard('customer')->user()->name }}</div>
                            <div class="cs-profile-dropdown-email">{{ Auth::guard('customer')->user()->email }}</div>
                            <div class="mt-2">
                                @if($profileNavIsVip)
                                    <span class="badge font-monospace" style="background: rgba(200, 169, 110, 0.12); color: #C8A96E; border: 1px solid rgba(200, 169, 110, 0.4); font-size: 0.64rem; letter-spacing: 0.08em;">
                                        <i class="fa-solid fa-crown me-1"></i>VIP CLIENT
                                    </span>
                                @else
                                    <span class="badge font-monospace" style="background: rgba(255, 255, 255, 0.06); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.14); font-size: 0.64rem; letter-spacing: 0.08em;">
                                        <i class="fa-regular fa-user me-1"></i>REGULAR MEMBER
                                    </span>
                                @endif
                            </div>
                        </li>
                        <li><hr class="cs-profile-dropdown-divider"></li>
                        <li>
                            <button type="button" class="dropdown-item cs-profile-dropdown-item" onclick="if(typeof switchToProfileTab==='function'){switchToProfileTab('tab-settings');}">
                                <i class="fa-regular fa-user text-success me-2.5"></i>
                                <span>Kelola Akun</span>
                            </button>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                @csrf
                                <button type="submit" class="dropdown-item cs-profile-dropdown-item text-danger">
                                    <i class="fa-solid fa-arrow-right-from-bracket me-2.5"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
            @else
            <!-- RIGHT GROUP: Nav Links + Action Buttons (all pinned to right) -->



            <div class="cs-nav-right-group">



                <!-- Nav Links -->



                <ul class="cs-nav-links">



                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" id="nav-link-home">Home</a></li>



                    <li><a href="{{ route('home') }}#about-destination-section" id="nav-link-about">About</a></li>



                    {{-- Collection Link --}}



                    <li><a href="{{ route('home') }}#collection" class="{{ (request()->routeIs('brand.*') || request()->routeIs('car.*')) ? 'active' : '' }}" id="nav-link-collection">Collection</a></li>



                    <li><a href="{{ route('home') }}#experience-section" id="nav-link-experience">Experience</a></li>



                    <li><a href="{{ route('home') }}#dealer-section" id="nav-link-contact">Contact</a></li>



                </ul>



                                <!-- Action Dropdown -->



                <div class="cs-nav-actions">



                    @auth('customer')



                        {{-- Logged-in: User dropdown --}}



                        <div class="cs-user-nav-wrap">
                            {{-- Profile Button: Klik untuk membuka Platform Profil Dedicated --}}
                            <a href="{{ route('customer.profile') }}" 
                               class="cs-nav-user-icon-btn text-decoration-none" 
                               aria-label="Platform Profil Customer" 
                               title="Platform Profil VIP">
                                <i class="fa-regular fa-circle-user"></i>
                            </a>

                            {{-- Mini Preview Card on Hover --}}
                            <div class="cs-user-hover-preview" id="userHoverPreview">
                                <a href="{{ route('customer.profile') }}" class="text-decoration-none text-white d-block mb-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="cs-hover-avatar">
                                            {{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="cs-hover-name text-truncate">{{ Auth::guard('customer')->user()->name }}</div>
                                            <div class="cs-hover-email text-truncate">{{ Auth::guard('customer')->user()->email }}</div>
                                            @php $navCustomerIsVip = Auth::guard('customer')->user()->isVip(); @endphp
                                            <div class="mt-1">
                                                @if($navCustomerIsVip)
                                                    <span class="cs-hover-badge" style="color: #C8A96E; border-color: rgba(200, 169, 110, 0.4); background: rgba(200, 169, 110, 0.1);">
                                                        <i class="fa-solid fa-crown me-1" style="color: #C8A96E;"></i>VIP CLIENT
                                                    </span>
                                                @else
                                                    <span class="cs-hover-badge" style="color: #cbd5e1; border-color: rgba(255, 255, 255, 0.15); background: rgba(255, 255, 255, 0.06);">
                                                        <i class="fa-regular fa-user me-1"></i>REGULAR MEMBER
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <div class="pt-2 border-top border-white border-opacity-10 d-flex gap-2">
                                    <a href="{{ route('customer.profile') }}" class="btn btn-sm btn-outline-light w-100 font-monospace text-uppercase" style="font-size: 0.72rem; border-radius: 6px;">
                                        <i class="fa-solid fa-gauge-high me-1.5"></i>Buka Platform Profil
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="cs-nav-user-icon-btn text-decoration-none" aria-label="Sign In / Account" title="Sign In / Account">
                            <i class="fa-regular fa-circle-user"></i>
                        </a>
                    @endauth



                </div>



            </div>



            <!-- Mobile toggle (always visible on mobile) -->



            <button class="cs-mobile-toggle" onclick="toggleCsMobileMenu()" aria-label="Menu">



                <i class="fa-solid fa-bars" id="csMobileIcon"></i>



            </button>
            @endif



        </div>



    </header>



    {{-- Brand bar removed: brands now accessible via Supercar dropdown in navbar --}}



    <!-- Mobile Menu -->



    <div class="cs-mobile-menu" id="csMobileMenu">



        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="fa-solid fa-house me-2"></i>Home</a>



        <a href="{{ route('home') }}#about-destination-section"><i class="fa-solid fa-circle-info me-2"></i>About</a>



        <a href="{{ route('home') }}#collection" class="{{ (request()->routeIs('brand.*') || request()->routeIs('car.*')) ? 'active' : '' }}"><i class="fa-solid fa-car me-2"></i>Collection</a>



        <div style="padding: 4px 12px; font-size:0.68rem; font-weight:600; color:rgba(255,255,255,0.3); text-transform:uppercase; letter-spacing:1.2px;">Brands</div>



        @foreach(['mercedes-benz'=>'Mercedes-Benz','bmw'=>'BMW','lamborghini'=>'Lamborghini','porsche'=>'Porsche','ferrari'=>'Ferrari','mclaren'=>'McLaren'] as $slug => $label)



            <a href="{{ route('brand.show', $slug) }}" style="padding-left:24px; font-size:0.88rem;"><i class="fa-solid fa-circle-dot me-2" style="font-size:0.5rem; opacity:0.5;"></i>{{ $label }}</a>



        @endforeach



        <a href="{{ route('home') }}#experience-section"><i class="fa-solid fa-star me-2"></i>Experience</a>



        <a href="{{ route('home') }}#dealer-section"><i class="fa-solid fa-phone me-2"></i>Contact</a>



        <hr style="border-color: rgba(255,255,255,0.1); margin: 8px 0;">



        @foreach(['mercedes-benz'=>'Mercedes-Benz','bmw'=>'BMW','ferrari'=>'Ferrari','lamborghini'=>'Lamborghini','porsche'=>'Porsche','mclaren'=>'McLaren'] as $slug => $label)



            <a href="{{ route('brand.show', $slug) }}">{{ $label }}</a>



        @endforeach



        <hr style="border-color: rgba(255,255,255,0.1); margin: 8px 0;">



        @auth('customer')



            <a href="#testdrive-modal" data-bs-toggle="modal"><i class="fa-solid fa-flag-checkered me-2"></i>Test Drive</a>



            <form action="{{ route('logout') }}" method="POST">



                @csrf



                <button type="submit" style="background:none;border:none;color:rgba(255,100,100,0.85);font-size:0.95rem;padding:10px 12px;width:100%;text-align:left;border-radius:8px;">



                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout



                </button>



            </form>



        @else



            <a href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket me-2"></i>Login / Daftar</a>



            <a href="#testdrive-modal" data-bs-toggle="modal"><i class="fa-solid fa-flag-checkered me-2"></i>Test Drive</a>



        @endauth



    </div>
    @endif

    <!-- Porsche Offcanvas Split Drawer (Matches Screenshot 2 Exactly) -->



    <div class="offcanvas offcanvas-start porsche-offcanvas" tabindex="-1" id="porscheSideMenu" aria-labelledby="porscheSideMenuLabel">



        <!-- Floating Porsche Dark Round Close Button On Backdrop (Matches Screenshot 2 Exactly) -->



        <button type="button" class="porsche-floating-close-btn" data-bs-dismiss="offcanvas" aria-label="Close" title="Tutup Menu">



            <i class="fa-solid fa-xmark"></i>



        </button>



        <div class="porsche-split-drawer-wrap">



            <!-- ============================================== -->



            <!-- LEFT COLUMN: PRIMARY MENU (Width 320px)       -->



            <!-- ============================================== -->



            <div class="porsche-drawer-left">



                <div>



                    <!-- Header with Logo -->



                    <div class="p-4 pb-3 d-flex align-items-center justify-content-between">



                        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">



                            <span class="crest-black"></span>



                            <span class="porsche-brand-wordmark">CLIMAX SPORT</span>



                        </a>



                        <button type="button" class="btn-close d-md-none text-reset shadow-none" data-bs-dismiss="offcanvas"></button>



                    </div>



                    <!-- Navigation Links Matching Screenshot 2 Exactly -->



                    <ul class="porsche-side-nav px-3">



                        <li class="porsche-side-nav-item">



                            <a href="javascript:void(0)" 



                               class="porsche-side-nav-link active" 



                               id="flyoutNavModels"



                               onclick="activateFlyoutPane('models')">



                                <span class="nav-label">Models</span>



                                <i class="fa-solid fa-chevron-right nav-arrow"></i>



                            </a>



                        </li>



                        <li class="porsche-side-nav-item">



                            <a href="javascript:void(0)" 



                               class="porsche-side-nav-link" 



                               id="flyoutNavElectric"



                               onclick="activateFlyoutPane('electric')">



                                <span class="nav-label">Electric</span>



                                <i class="fa-solid fa-chevron-right nav-arrow"></i>



                            </a>



                        </li>



                        <li class="porsche-side-nav-item">



                            <a href="javascript:void(0)" 



                               class="porsche-side-nav-link" 



                               id="flyoutNavPurchase"



                               onclick="activateFlyoutPane('purchase')">



                                <span class="nav-label">Vehicle Purchase</span>



                                <i class="fa-solid fa-chevron-right nav-arrow"></i>



                            </a>



                        </li>



                        <li class="porsche-side-nav-item">



                            <a href="javascript:void(0)" 



                               class="porsche-side-nav-link" 



                               id="flyoutNavServices"



                               onclick="activateFlyoutPane('services')">



                                <span class="nav-label">Services</span>



                                <i class="fa-solid fa-chevron-right nav-arrow"></i>



                            </a>



                        </li>



                        <li class="porsche-side-nav-item">



                            <a href="javascript:void(0)" 



                               class="porsche-side-nav-link" 



                               id="flyoutNavExperience"



                               onclick="activateFlyoutPane('experience')">



                                <span class="nav-label">Experience</span>



                                <i class="fa-solid fa-chevron-right nav-arrow"></i>



                            </a>



                        </li>



                        <li class="porsche-side-nav-item">



                            <a href="javascript:void(0)" 



                               class="porsche-side-nav-link" 



                               id="flyoutNavDealer"



                               onclick="activateFlyoutPane('dealer')">



                                <span class="nav-label">Find a Dealer</span>



                                <i class="fa-solid fa-chevron-right nav-arrow"></i>



                            </a>



                        </li>



                    </ul>



                    <!-- Quick Brand Selector inside Left Column -->



                    <div class="px-3 pt-3 mt-3 border-top border-light-subtle">



                        <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 1.5px; display: block; margin-bottom: 8px;">



                            Quick Brand Selector



                        </span>



                        <div class="d-flex flex-wrap gap-1">



                            <a href="{{ route('brand.show', 'mercedes-benz') }}" class="btn btn-sm btn-light border-0 text-dark fw-medium py-1 px-2 rounded-2 text-decoration-none" style="font-size: 0.74rem;">Mercedes-Benz</a>



                            <a href="{{ route('brand.show', 'bmw') }}" class="btn btn-sm btn-light border-0 text-dark fw-medium py-1 px-2 rounded-2 text-decoration-none" style="font-size: 0.74rem;">BMW</a>



                            <a href="{{ route('brand.show', 'lamborghini') }}" class="btn btn-sm btn-light border-0 text-dark fw-medium py-1 px-2 rounded-2 text-decoration-none" style="font-size: 0.74rem;">Lamborghini</a>



                            <a href="{{ route('brand.show', 'porsche') }}" class="btn btn-sm btn-light border-0 text-dark fw-medium py-1 px-2 rounded-2 text-decoration-none" style="font-size: 0.74rem;">Porsche</a>



                            <a href="{{ route('brand.show', 'ferrari') }}" class="btn btn-sm btn-light border-0 text-dark fw-medium py-1 px-2 rounded-2 text-decoration-none" style="font-size: 0.74rem;">Ferrari</a>



                            <a href="{{ route('brand.show', 'mclaren') }}" class="btn btn-sm btn-outline-dark border-0 text-dark fw-medium py-1 px-2 rounded-2 text-decoration-none" style="font-size: 0.74rem;">McLaren</a>



                        </div>



                    </div>



                </div>



                <!-- Footer VIP Area -->



                <div class="p-3 border-top border-light-subtle">



                    @auth('customer')



                        <div class="p-2 rounded-2 mb-2 d-flex align-items-center justify-content-between bg-light">



                            <div class="d-flex align-items-center gap-2">



                                <div class="rounded-circle bg-black text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.8rem;">



                                    {{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}



                                </div>



                                <div>



                                    <div class="fw-bold text-dark fs-7 lh-1 mb-1">{{ Str::limit(Auth::guard('customer')->user()->name, 14) }}</div>



                                    <div class="text-muted" style="font-size: 0.68rem;">Customer VIP ID</div>



                                </div>



                            </div>



                            <form action="{{ route('logout') }}" method="POST" class="m-0">



                                @csrf



                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 fs-7" title="Logout">



                                    <i class="fa-solid fa-right-from-bracket"></i>



                                </button>



                            </form>



                        </div>



                    @else



                        <a href="{{ route('login') }}" class="btn-side-signin d-flex align-items-center justify-content-center gap-2 w-100 py-2 mb-2 rounded-2 text-decoration-none">



                            <i class="fa-solid fa-user-lock"></i>



                            <span>Sign In (Driver ID)</span>



                        </a>



                    @endauth



                    <div class="d-flex justify-content-between align-items-center text-muted small pt-1">



                        <span style="font-size: 0.72rem;"><i class="fa-solid fa-phone me-1"></i>+62 (021) 8899-7700</span>



                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}" target="_blank" class="text-dark text-decoration-none fw-semibold" style="font-size: 0.72rem;">



                            <i class="fa-brands fa-whatsapp text-success me-1"></i>WhatsApp VIP



                        </a>



                    </div>



                </div>



            </div>



            <!-- ============================================== -->



            <!-- RIGHT COLUMN: FLYOUT PANE (KELUAR KE SAMPING)  -->



            <!-- ============================================== -->



            <div class="porsche-drawer-right" id="porscheDrawerRight">



                <!-- Mobile Header (< 768px) -->



                <div class="d-md-none p-3 border-bottom d-flex align-items-center justify-content-between bg-white sticky-top z-3">



                    <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 py-1 fw-semibold d-flex align-items-center gap-1" onclick="closeFlyoutPaneMobile()">



                        <i class="fa-solid fa-chevron-left" style="font-size:0.75rem;"></i> Menu



                    </button>



                    <span class="fw-bold small text-uppercase" id="mobilePaneTitle">Models</span>



                    <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas"></button>



                </div>



                @php



                    $flyoutCars = isset($menuCars) && count($menuCars) > 0 ? $menuCars : (isset($kendaraans) ? $kendaraans : collect());



                @endphp



                <!-- 1. PANE: MODELS -->



                <div id="paneModels" class="drawer-flyout-pane active">



                    <!-- Models List (Styled Exactly Like Screenshot 2) -->



                    <div class="porsche-flyout-models-list">



                        @foreach($flyoutCars as $car)



                            @php



                                $fuelBadge = 'Gasoline';



                                $fuelClass = '';



                                if ($car->category_key === 'ev' || str_contains(strtolower($car->fuel_type ?? ''), 'listrik') || str_contains(strtolower($car->fuel_type ?? ''), 'electric')) {



                                    $fuelBadge = 'Electro';



                                    $fuelClass = 'badge-electro';



                                } elseif (str_contains(strtolower($car->fuel_type ?? ''), 'hybrid') || str_contains(strtolower($car->fuel_type ?? ''), 'phev')) {



                                    $fuelBadge = 'E-Hybrid';



                                    $fuelClass = 'badge-hybrid';



                                } elseif (str_contains(strtolower($car->engine ?? ''), 'v12') || str_contains(strtolower($car->engine ?? ''), 'v10')) {



                                    $fuelBadge = 'Gasoline N/A';



                                }



                            @endphp



                            <div class="porsche-model-item flyout-car-item" 



                                 data-brand="{{ $car->brand_key }}"



                                 onclick='handleFlyoutCarClick(@json($car))'>



                                <div class="porsche-model-name">{{ $car->name }}</div>



                                <div class="porsche-model-img-box">



                                    <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="porsche-model-car-img" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=400&auto=format&fit=crop';">



                                </div>



                                <div class="porsche-model-badge-row">



                                    <span class="porsche-pill-badge {{ $fuelClass }}">{{ $fuelBadge }}</span>



                                    <span class="porsche-price-tag">Rp {{ number_format($car->price, 0, ',', '.') }} OTR</span>



                                </div>



                            </div>



                        @endforeach



                    </div>



                </div>



                <!-- 2. PANE: ELECTRIC -->



                <div id="paneElectric" class="drawer-flyout-pane">



                    <div class="p-4 border-bottom bg-light">



                        <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 1.5px;">



                            Zero Emission High Performance



                        </span>



                        <h4 class="fw-bold text-dark mt-1 mb-0">Electric Supercars (EV)</h4>



                    </div>



                    <div class="porsche-flyout-models-list">



                        @foreach($flyoutCars->where('category_key', 'ev') as $car)



                            <div class="porsche-model-item" onclick='handleFlyoutCarClick(@json($car))'>



                                <div class="porsche-model-name">{{ $car->name }}</div>



                                <div class="porsche-model-img-box">



                                    <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="porsche-model-car-img" loading="lazy">



                                </div>



                                <div class="porsche-model-badge-row">



                                    <span class="porsche-pill-badge badge-electro">Electro</span>



                                    <span class="porsche-price-tag">Rp {{ number_format($car->price, 0, ',', '.') }} OTR</span>



                                </div>



                            </div>



                        @endforeach



                    </div>



                </div>



                <!-- 3. PANE: VEHICLE PURCHASE -->



                <div id="panePurchase" class="drawer-flyout-pane p-4">



                    <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 1.5px;">



                        Priority Concierge



                    </span>



                    <h4 class="fw-bold text-dark mt-1 mb-4">Vehicle Purchase &amp; Ordering</h4>



                    <div class="d-flex flex-column gap-3">



                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text=Halo%20Climax%20Sport,%20saya%20ingin%20konsultasi%20pembelian%20supercar" target="_blank" class="p-3 rounded-3 border text-decoration-none text-dark bg-light d-flex align-items-center justify-content-between hover-shadow">



                            <div>



                                <h6 class="fw-bold mb-1"><i class="fa-brands fa-whatsapp text-success me-2"></i>Konsultasi Harga &amp; Bea Masuk OTR</h6>



                                <p class="text-muted small mb-0">Hubungi langsung Sales Specialist Climax Sport Jakarta.</p>



                            </div>



                            <i class="fa-solid fa-chevron-right text-muted"></i>



                        </a>



                        <div class="p-3 rounded-3 border bg-light">



                            <h6 class="fw-bold mb-1"><i class="fa-solid fa-gem text-primary me-2"></i>Bespoke Custom Spec &amp; Allocation CBU</h6>



                            <p class="text-muted small mb-0">Opsi kustomisasi warna eksterior, paket interior serat karbon, dan kuota pemesanan CBU Eropa resmi.</p>



                        </div>



                        <div class="p-3 rounded-3 border bg-light">



                            <h6 class="fw-bold mb-1"><i class="fa-solid fa-shield-halved text-warning me-2"></i>Official Warranty &amp; Import Documentation</h6>



                            <p class="text-muted small mb-0">Semua unit dilengkapi dokumen Form A resmi, faktur, dan jaminan purna jual.</p>



                        </div>



                    </div>



                </div>



                <!-- 4. PANE: SERVICES -->



                <div id="paneServices" class="drawer-flyout-pane p-4">



                    <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 1.5px;">



                        Supercar Clinic &amp; Care



                    </span>



                    <h4 class="fw-bold text-dark mt-1 mb-4">Services &amp; Maintenance</h4>



                    <div class="d-flex flex-column gap-3">



                        <a href="{{ route('service.index') }}" class="p-3 rounded-3 border text-decoration-none text-dark bg-light d-flex align-items-center justify-content-between hover-shadow" style="border-left: 4px solid #e30613 !important;">



                            <div>



                                <span class="badge bg-danger text-uppercase mb-1" style="font-size: 0.65rem;">Layanan Khusus</span>



                                <h6 class="fw-bold mb-1"><i class="fa-solid fa-wrench text-danger me-2"></i>Halaman Servis &amp; Invoice Online</h6>



                                <p class="text-muted small mb-0">Pilih paket perawatan, tentukan mobil Anda, jadwalkan waktu servis &amp; dapatkan invoice resmi.</p>



                            </div>



                            <i class="fa-solid fa-chevron-right text-muted"></i>



                        </a>



                        <a href="{{ route('test-drive.index') }}" class="p-3 rounded-3 border text-decoration-none text-dark bg-light d-flex align-items-center justify-content-between hover-shadow">



                            <div>



                                <h6 class="fw-bold mb-1"><i class="fa-solid fa-calendar-check text-dark me-2"></i>Reservasi VIP Test Drive</h6>



                                <p class="text-muted small mb-0">Jadwalkan sesi test drive supercar pilihan Anda bersama instruktur profesional.</p>



                            </div>



                            <i class="fa-solid fa-chevron-right text-muted"></i>



                        </a>



                        <a href="javascript:void(0)" onclick="openBookingServiceModal()" class="p-3 rounded-3 border text-decoration-none text-dark bg-light d-flex align-items-center justify-content-between hover-shadow">



                            <div>



                                <h6 class="fw-bold mb-1"><i class="fa-solid fa-bolt text-danger me-2"></i>Quick Booking Modal</h6>



                                <p class="text-muted small mb-0">Formulir cepat booking service tanpa berpindah halaman.</p>



                            </div>



                            <i class="fa-solid fa-chevron-right text-muted"></i>



                        </a>



                        <a href="{{ route('sparepart.index') }}" class="p-3 rounded-3 border text-decoration-none text-dark bg-light d-flex align-items-center justify-content-between hover-shadow">
                            <div>
                                <h6 class="fw-bold mb-1"><i class="fa-solid fa-gears text-secondary me-2"></i>Tequipment Genuine Spareparts</h6>
                                <p class="text-muted small mb-0">Katalog suku cadang asli pabrikan Jerman, Italia, dan Inggris dengan garansi resmi CBU.</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-muted"></i>
                        </a>



                    </div>



                </div>



                <!-- 5. PANE: EXPERIENCE -->



                <div id="paneExperience" class="drawer-flyout-pane p-4">



                    <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 1.5px;">



                        Beyond Driving



                    </span>



                    <h4 class="fw-bold text-dark mt-1 mb-4">Climax Sport VIP Experience</h4>



                    <div class="d-flex flex-column gap-3">



                        <div class="p-3 rounded-3 border bg-light">



                            <h6 class="fw-bold mb-1"><i class="fa-solid fa-flag-checkered text-warning me-2"></i>Private Track Day Circuit</h6>



                            <p class="text-muted small mb-0">Eksplorasi batas performa supercar di sirkuit bersama pembalap instruktur profesional.</p>



                        </div>



                        <div class="p-3 rounded-3 border bg-light">



                            <h6 class="fw-bold mb-1"><i class="fa-solid fa-sparkles text-info me-2"></i>Supercar Detailing &amp; Ceramic Coating</h6>



                            <p class="text-muted small mb-0">Perawatan cat bodi, paint protection film (PPF) mandiri, dan restorasi kabin kulit bespoke.</p>



                        </div>



                        <div class="p-3 rounded-3 border bg-light">



                            <h6 class="fw-bold mb-1"><i class="fa-solid fa-champagne-glasses text-danger me-2"></i>VIP Members Drive &amp; Rally</h6>



                            <p class="text-muted small mb-0">Komunitas eksklusif pemilik supercar dengan agenda touring tahunan.</p>



                        </div>



                    </div>



                </div>



                <!-- 6. PANE: FIND A DEALER -->



                <div id="paneDealer" class="drawer-flyout-pane p-4">



                    <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 1.5px;">



                        Showroom Location



                    </span>



                    <h4 class="fw-bold text-dark mt-1 mb-4">Climax Showroom Center</h4>



                    <div class="p-4 rounded-3 border bg-light mb-3">



                        <h5 class="fw-bold mb-2">Climax Sport BSD Flagship Showroom</h5>



                        <p class="text-muted small mb-3">



                            <i class="fa-solid fa-location-dot me-2 text-danger"></i>Jl. Boulevard Automotive No. 88, BSD City, Tangerang Selatan, Banten



                        </p>



                        <p class="text-muted small mb-3">



                            <i class="fa-solid fa-clock me-2 text-dark"></i>Buka Setiap Hari: 08:30 - 20:00 WIB



                        </p>



                        <p class="text-muted small mb-3">



                            <i class="fa-solid fa-phone me-2 text-dark"></i>+62 (021) 8899-7700



                        </p>



                        <a href="https://maps.google.com" target="_blank" class="btn btn-sm btn-dark px-3 py-2 fw-semibold">



                            <i class="fa-solid fa-diamond-turn-right me-1"></i> Buka Google Maps



                        </a>



                    </div>



                </div>



            </div>



        </div>



    </div>



    <!-- Main Content -->



    <main>



        @yield('content')



    </main>



    <!-- Porsche Style Footer -->



    <footer class="porsche-footer" id="dealer-section">



        <div class="footer-container">



            <div class="footer-grid">



                <!-- Column 1: Brand & Visit Info (F1rst Motors Layout) -->



                <div class="footer-col-brand">



                    <a href="{{ route('home') }}" class="footer-brand-wrap" aria-label="Climax Sport">



                        <img src="{{ asset('images/climax-logo-white.png') }}" alt="CLIMAX SPORT" class="footer-logo-img">



                    </a>



                    <p class="footer-desc">



                        Pusat kendaraan sports luxury dan performa tinggi resmi di Indonesia. Menghadirkan presisi, inovasi, dan sensasi berkendara tanpa kompromi.



                    </p>



                    <h6 class="footer-title">VISIT</h6>



                    <div class="footer-visit-info">



                        <div class="footer-visit-text">Jl. Boulevard Automotive No. 88, BSD City &middot; Tangerang</div>



                        <a href="tel:+6202188997700" class="footer-visit-phone">



                            <i class="fa-solid fa-phone me-1" style="font-size:0.75rem; color:#ffffff;"></i> +62 (021) 8899-7700



                        </a>



                        <div class="footer-visit-email">



                            <a href="mailto:info@climaxsport.co.id">info@climaxsport.co.id</a>



                        </div>



                    </div>



                    <div class="footer-social-links">



                        <a href="#" title="Instagram"><i class="fa-brands fa-instagram"></i></a>



                        <a href="#" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>



                        <a href="#" title="YouTube"><i class="fa-brands fa-youtube"></i></a>



                        <a href="#" title="TikTok"><i class="fa-brands fa-tiktok"></i></a>



                        <a href="#" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>



                    </div>



                </div>



                <!-- Column 2: CARS -->



                <div class="footer-col">



                    <h6 class="footer-title">CARS</h6>



                    <ul class="footer-links">

                        <li><a href="{{ route('brand.show', 'mercedes-benz') }}">Mercedes-Benz / AMG</a></li>



                        <li><a href="{{ route('brand.show', 'bmw') }}">BMW M Series</a></li>



                        <li><a href="{{ route('brand.show', 'lamborghini') }}">Lamborghini</a></li>



                        <li><a href="{{ route('brand.show', 'porsche') }}">Porsche</a></li>



                        <li><a href="{{ route('brand.show', 'ferrari') }}">Ferrari</a></li>



                        <li><a href="{{ route('brand.show', 'mclaren') }}">McLaren</a></li>



                    </ul>



                </div>



                <!-- Column 3: DISCOVER -->



                <div class="footer-col">



                    <h6 class="footer-title">DISCOVER</h6>



                    <ul class="footer-links">



                        <li><a href="{{ route('test-drive.index') }}">VIP Test Drive</a></li>
                        <li><a href="{{ route('service.index') }}">Supercar Service Clinic</a></li>
                        <li><a href="{{ route('sparepart.index') }}">Katalog Spareparts</a></li>



                        <li><a href="{{ route('home') }}#experience-section">VIP Experience</a></li>



                        <li><a href="{{ route('home') }}#collection">Curated Collection</a></li>



                    </ul>



                </div>



                <!-- Column 4: COMPANY -->



                <div class="footer-col">



                    <h6 class="footer-title">COMPANY</h6>



                    <ul class="footer-links">



                        <li><a href="{{ route('home') }}#about-destination-section">About Us</a></li>



                        <li><a href="{{ route('home') }}#dealer-section">Showroom BSD City</a></li>



                        <li><a href="{{ route('home') }}#dealer-section">Contact Us</a></li>



                        <li><a href="#">Careers</a></li>



                    </ul>



                </div>



            </div>



            <!-- Bottom Row: Copyright + Terms/Privacy (F1rst Motors Layout) -->



            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">



                <div>&copy; {{ date('Y') }} CLIMAX SPORT INDONESIA &middot; ALL RIGHTS RESERVED</div>



                <div class="footer-bottom-links">



                    <a href="#">TERMS</a>



                    <span style="opacity: 0.3;">/</span>



                    <a href="#">PRIVACY</a>



                </div>



            </div>



        </div>



    </footer>



    <!-- Bootstrap 5 JS Bundle -->



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



    <script>



        // ==============================================



        // PORSCHE SPLIT FLYOUT DRAWER CONTROLLER



        // ==============================================



        // 1. Activate right flyout pane when clicking left menu item



        function activateFlyoutPane(paneKey) {



            const keyCapitalized = paneKey.charAt(0).toUpperCase() + paneKey.slice(1);



            const targetNavId = 'flyoutNav' + keyCapitalized;



            const targetPaneId = 'pane' + keyCapitalized;



            // Update active state on left navigation links



            document.querySelectorAll('.porsche-side-nav-link').forEach(link => {



                link.classList.remove('active');



            });



            const activeNav = document.getElementById(targetNavId);



            if (activeNav) {



                activeNav.classList.add('active');



            }



            // Update active state on right flyout panes



            document.querySelectorAll('.drawer-flyout-pane').forEach(pane => {



                pane.classList.remove('active');



            });



            const targetPane = document.getElementById(targetPaneId);



            if (targetPane) {



                targetPane.classList.add('active');



            }



            // Update mobile pane title and show drawer on small screens



            const mobileTitle = document.getElementById('mobilePaneTitle');



            if (mobileTitle && activeNav) {



                const label = activeNav.querySelector('.nav-label');



                if (label) mobileTitle.innerText = label.innerText;



            }



            const drawerRight = document.getElementById('porscheDrawerRight');



            if (drawerRight && window.innerWidth <= 767) {



                drawerRight.classList.add('mobile-active');



            }



        }



        // 2. Mobile navigation back button (returns to left column on small screens)



        function closeFlyoutPaneMobile() {



            const drawerRight = document.getElementById('porscheDrawerRight');



            if (drawerRight) {



                drawerRight.classList.remove('mobile-active');



            }



        }



        // 3. Filter models inside right pane by Brand



        function filterFlyoutBrand(brandKey, btnElement) {



            // Ensure Models pane is active



            const paneModels = document.getElementById('paneModels');



            if (paneModels && !paneModels.classList.contains('active')) {



                activateFlyoutPane('models');



            }



            // Update active pill button state



            const pills = document.querySelectorAll('#flyoutBrandPills .flyout-brand-pill');



            pills.forEach(pill => {



                if (pill.getAttribute('data-brand') === brandKey) {



                    pill.classList.add('active');



                } else {



                    pill.classList.remove('active');



                }



            });



            if (btnElement && btnElement.classList.contains('flyout-brand-pill')) {



                pills.forEach(p => p.classList.remove('active'));



                btnElement.classList.add('active');



            }



            // Filter car items in paneModels



            const carItems = document.querySelectorAll('#paneModels .flyout-car-item');



            let visibleCount = 0;



            carItems.forEach(item => {



                const itemBrand = (item.getAttribute('data-brand') || '').toLowerCase();



                if (brandKey === 'all' || itemBrand === brandKey.toLowerCase()) {



                    item.style.display = 'block';



                    visibleCount++;



                } else {



                    item.style.display = 'none';



                }



            });



            // Update count indicator



            const countBadge = document.getElementById('flyoutActiveCount');



            if (countBadge) {



                countBadge.innerText = `${visibleCount} Model`;



            }



            // Update open brand link



            const openBrandLink = document.getElementById('flyoutOpenBrandLink');



            if (openBrandLink) {



                if (brandKey === 'all') {



                    openBrandLink.href = "{{ route('home') }}#collection";



                    openBrandLink.innerHTML = 'Semua Brand (Home) <i class="fa-solid fa-arrow-right ms-1"></i>';



                } else {



                    openBrandLink.href = "/brand/" + brandKey;



                    const bName = btnElement ? btnElement.innerText : brandKey.toUpperCase();



                    openBrandLink.innerHTML = `Halaman ${bName} <i class="fa-solid fa-arrow-right ms-1"></i>`;



                }



            }



            // On mobile, show right pane



            if (window.innerWidth <= 767) {



                const drawerRight = document.getElementById('porscheDrawerRight');



                if (drawerRight) drawerRight.classList.add('mobile-active');



            }



        }



        // 4. Click model card in flyout -> open detail modal



        function handleFlyoutCarClick(carData) {



            closeOffcanvasDrawer();



            const isHome = window.location.pathname === '/' || window.location.pathname.endsWith('/index.php') || window.location.pathname === '';



            if (isHome) {



                setTimeout(() => {



                    if (typeof window.openCarDetailModal === 'function') {



                        window.openCarDetailModal(carData);



                    } else {



                        const el = document.getElementById('models-section');



                        if (el) el.scrollIntoView({ behavior: 'smooth' });



                    }



                }, 300);



            } else {



                window.location.href = "{{ route('home') }}?detailCarId=" + carData.id;



            }



        }



        // 5. Test drive & Booking Service triggers



        function openTestDriveModal(carId) {



            closeOffcanvasDrawer();



            const modalEl = document.getElementById('testdrive-modal');



            if (modalEl && typeof bootstrap !== 'undefined') {



                if (carId) {



                    const selectEl = document.getElementById('testDriveCarSelect');



                    if (selectEl) selectEl.value = carId;



                }



                bootstrap.Modal.getOrCreateInstance(modalEl).show();



            }



        }



        function openBookingServiceModal(carId) {



            closeOffcanvasDrawer();



            const modalEl = document.getElementById('booking-service-modal');



            if (modalEl && typeof bootstrap !== 'undefined') {



                if (carId) {



                    const selectEl = document.getElementById('bookingServiceCarSelect');



                    if (selectEl) selectEl.value = carId;



                }



                bootstrap.Modal.getOrCreateInstance(modalEl).show();



            }



        }



        function handleServiceTestDriveClick() {



            openTestDriveModal();



        }



        // 6. Quick brand jump -> Navigate directly to dedicated brand page



        function handleBrandQuickJump(brandKey) {



            closeOffcanvasDrawer();



            window.location.href = "/brand/" + encodeURIComponent(brandKey);



        }



        // 7. Close offcanvas drawer cleanly



        function closeOffcanvasDrawer() {



            const offcanvasEl = document.getElementById('porscheSideMenu');



            if (offcanvasEl && typeof bootstrap !== 'undefined') {



                const offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);



                if (offcanvas) {



                    offcanvas.hide();



                } else {



                    const bsOffcanvas = new bootstrap.Offcanvas(offcanvasEl);



                    bsOffcanvas.hide();



                }



            }



            const drawerRight = document.getElementById('porscheDrawerRight');



            if (drawerRight) {



                drawerRight.classList.remove('mobile-active');



            }



        }



        // Navbar scroll behavior:



        // - Transparent background (no bg) at the very top — text stays visible



        // - Solid dark background slides in when user scrolls down



        // Dynamic Navbar Theme Switcher (White Blur on Light Backgrounds, Dark Blur on Dark Backgrounds)



        window.updateNavbarTheme = function () {



            const navbar = document.getElementById('porscheTopNavbar');



            if (!navbar) return;



            if (window.scrollY <= 30) {



                navbar.classList.remove('scrolled', 'theme-white-blur');



                const mobileMenu = document.getElementById('csMobileMenu');



                if (mobileMenu) mobileMenu.classList.remove('theme-white-blur');



                return;



            }



            const navY = Math.round((navbar.offsetHeight || 90) / 2);



            let isWhite = false;



            // Homepage specific section checks



            const destSec = document.getElementById('about-destination-section');



            const partSec = document.getElementById('partners-section');



            const modelsSec = document.getElementById('models-section');



            const expSec = document.getElementById('experience-section');



            const sections = [



                { el: destSec, check: () => destSec && !destSec.classList.contains('theme-dark') },



                { el: partSec, check: () => partSec && !partSec.classList.contains('theme-dark') },



                { el: modelsSec, check: () => modelsSec && !modelsSec.classList.contains('theme-dark') },



                { el: expSec, check: () => expSec && expSec.classList.contains('theme-white') },



            ];



            for (let i = 0; i < sections.length; i++) {



                const item = sections[i];



                if (item.el) {



                    const rect = item.el.getBoundingClientRect();



                    if (rect.top <= (navY + 12) && rect.bottom >= (navY - 12)) {



                        isWhite = item.check();



                        break;



                    }



                }



            }



            // Generic check for any element explicitly marked as white background



            if (!isWhite) {



                const whiteElements = document.querySelectorAll('.theme-white, .bg-white, [data-theme="light"], [data-nav-theme="white"]');



                for (let i = 0; i < whiteElements.length; i++) {



                    const el = whiteElements[i];



                    if (navbar.contains(el)) continue;



                    const rect = el.getBoundingClientRect();



                    if (rect.top <= (navY + 12) && rect.bottom >= (navY - 12)) {



                        isWhite = true;



                        break;



                    }



                }



            }



            if (isWhite) {



                navbar.classList.add('scrolled', 'theme-white-blur');



            } else {



                navbar.classList.add('scrolled');



                navbar.classList.remove('theme-white-blur');



            }



            const mobileMenu = document.getElementById('csMobileMenu');



            if (mobileMenu) {



                if (isWhite) {



                    mobileMenu.classList.add('theme-white-blur');



                } else {



                    mobileMenu.classList.remove('theme-white-blur');



                }



            }



        };



        window.addEventListener('scroll', window.updateNavbarTheme, { passive: true });



        window.addEventListener('resize', window.updateNavbarTheme, { passive: true });



        document.addEventListener('DOMContentLoaded', function () {



            // ── Close Supercar dropdown when clicking outside ──



            document.addEventListener('click', function(e) {



                const dropdown = document.getElementById('supercarDropdown');



                if (dropdown && !dropdown.contains(e.target)) {



                    dropdown.classList.remove('open');



                }



            });



            window.updateNavbarTheme();



        });



        // Mobile menu toggle



        function toggleCsMobileMenu() {



            const menu = document.getElementById('csMobileMenu');



            const icon = document.getElementById('csMobileIcon');



            if (menu) {



                menu.classList.toggle('open');



                if (menu.classList.contains('open')) {



                    icon.className = 'fa-solid fa-xmark';



                } else {



                    icon.className = 'fa-solid fa-bars';



                }



            }



        }



        // (Supercar mega-menu concept removed: replaced by clean direct Collection link)



        // Guest action dropdown toggle



        function toggleGuestDropdown(e) {



            e.stopPropagation();



            const dd = document.getElementById('guestActionDropdown');



            if (dd) dd.classList.toggle('open');



            // Close others



        }



        // User (logged-in) action dropdown toggle



        function toggleUserDropdown(e) {



            e.stopPropagation();



            const dd = document.getElementById('userActionDropdown');



            if (dd) dd.classList.toggle('open');



            // Close others



        }



        // Close all dropdowns when clicking outside



        document.addEventListener('click', function(e) {



            ['guestActionDropdown','userActionDropdown'].forEach(function(id) {



                const el = document.getElementById(id);



                if (el && !el.contains(e.target)) el.classList.remove('open');



            });



        });



    
        // Auto toggle body class when userProfileSidebar opens/closes
        document.addEventListener("DOMContentLoaded", function() {
            const userSidebar = document.getElementById("userProfileSidebar");
            if (userSidebar) {
                userSidebar.addEventListener("show.bs.offcanvas", function () {
                    document.body.classList.add("user-sidebar-open");
                });
                userSidebar.addEventListener("hidden.bs.offcanvas", function () {
                    document.body.classList.remove("user-sidebar-open");
                });
            }
        });
    </script>



    {{-- Global Modals: Test Drive & Booking Service Clinic --}}



    @include('customer.partials.testdrive_modal')



    @include('customer.partials.booking_service_modal')

    @include('customer.partials.customer_settings_modal')
    @include('customer.partials.customer_profile_sidebar')



    {{-- Universal Modal Styles --}}



    <style>



    .custom-modal-input {



        background: rgba(255, 255, 255, 0.06) !important;



        border: 1px solid rgba(255, 255, 255, 0.22) !important;



        color: #ffffff !important;



        border-radius: 10px;



        padding: 12px 15px;



        font-size: 0.92rem;



        transition: all 0.2s ease;



    }



    .custom-modal-input:focus {



        background: rgba(255, 255, 255, 0.1) !important;



        border-color: #ffffff !important;



        box-shadow: 0 0 0 4px rgba(227, 6, 19, 0.25) !important;



        color: #ffffff !important;



    }



    .custom-modal-input::placeholder {



        color: rgba(255, 255, 255, 0.45) !important;



    }



    .custom-modal-input option, .custom-modal-input optgroup {



        background: #141419 !important;



        color: #ffffff !important;



    }



    .modal-submit-btn {



        background: linear-gradient(135deg, #e30613 0%, #b3040e 100%);



        color: #ffffff;



        letter-spacing: 1.5px;



        border-radius: 10px;



        border: none;



        box-shadow: 0 8px 24px rgba(227, 6, 19, 0.35);



        font-size: 0.9rem;



        transition: all 0.2s ease;



    }



    .modal-submit-btn:hover {



        background: linear-gradient(135deg, #ff1a27 0%, #c50510 100%);



        color: #ffffff;



        box-shadow: 0 10px 28px rgba(227, 6, 19, 0.55);



        transform: translateY(-2px);



    }

    /* Pastikan backdrop selalu berada di bawah modal utama (z-index: 99999) */
    .modal-backdrop {
        z-index: 99990 !important;
    }

    #reserveUnitModal,
    #testdrive-modal,
    #dashboardSettlementModal,
    #guestAuthGateModal,
    #buySparepartModal,
    #booking-service-modal,
    #bookingConceptModal {
        z-index: 99999 !important;
        overflow-y: auto !important;
    }

    #reserveUnitModal .modal-dialog,
    #testdrive-modal .modal-dialog,
    #dashboardSettlementModal .modal-dialog,
    #guestAuthGateModal .modal-dialog,
    #buySparepartModal .modal-dialog,
    #booking-service-modal .modal-dialog,
    #bookingConceptModal .modal-dialog {
        z-index: 100000 !important;
        position: relative;
    }

    /* ===================================================================== */
    /* UNIFIED QUIET-LUXURY MODAL DESIGN SYSTEM (MONOCHROME + CHAMPAGNE GOLD)*/
    /* ===================================================================== */
    .modal-backdrop.show {
        background-color: #050507 !important;
        opacity: 0.84 !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .cs-lux-modal .modal-content {
        background: #0D0D0F !important;
        color: #F5F5F7 !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 18px !important;
        box-shadow: 0 32px 80px rgba(0, 0, 0, 0.85), 0 0 0 1px rgba(255, 255, 255, 0.03) inset !important;
        overflow: hidden;
        pointer-events: auto;
    }

    .cs-lux-modal-accent {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent 5%, rgba(200, 169, 110, 0.55) 50%, transparent 95%);
        pointer-events: none;
    }

    .cs-lux-modal .modal-header {
        background: transparent !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
        padding: 26px 32px 20px !important;
        align-items: flex-start !important;
    }

    .cs-lux-modal .modal-body {
        padding: 24px 32px 28px !important;
        max-height: 76vh;
        overflow-y: auto;
    }

    .cs-lux-modal .modal-footer {
        background: transparent !important;
        border-top: 1px solid rgba(255, 255, 255, 0.06) !important;
        padding: 18px 32px 24px !important;
    }

    .cs-lux-modal .btn-close {
        opacity: 0.55;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .cs-lux-modal .btn-close:hover {
        opacity: 1;
        transform: rotate(90deg);
    }

    .cs-lux-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.64rem;
        font-weight: 600;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #8E8E93;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 10px;
    }

    .cs-lux-pill.is-gold {
        color: #C8A96E;
        background: rgba(200, 169, 110, 0.07);
        border-color: rgba(200, 169, 110, 0.35);
    }

    .cs-lux-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.32rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #F5F5F7;
        margin-bottom: 4px;
        line-height: 1.25;
    }

    .cs-lux-subtitle {
        font-size: 0.84rem;
        color: #8E8E93;
        margin-bottom: 0;
        line-height: 1.5;
    }

    .cs-lux-card {
        background: #141417;
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 12px;
        padding: 14px 16px;
    }

    .cs-lux-card.is-gold-subtle {
        background: rgba(200, 169, 110, 0.05);
        border-color: rgba(200, 169, 110, 0.32);
    }

    .cs-lux-label {
        display: block;
        font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
        font-size: 0.69rem;
        font-weight: 600;
        letter-spacing: 0.13em;
        text-transform: uppercase;
        color: #8E8E93;
        margin-bottom: 7px;
    }

    .cs-lux-label .req {
        color: #C8A96E;
        margin-left: 2px;
    }

    .cs-lux-input,
    .cs-lux-modal .form-control,
    .cs-lux-modal .form-select {
        background-color: #141417 !important;
        color: #F5F5F7 !important;
        border: 1px solid #27272A !important;
        border-radius: 10px !important;
        padding: 11px 14px !important;
        font-size: 0.88rem !important;
        line-height: 1.45;
        box-shadow: none !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .cs-lux-input::placeholder,
    .cs-lux-modal .form-control::placeholder {
        color: #63636A !important;
    }

    .cs-lux-input:focus,
    .cs-lux-modal .form-control:focus,
    .cs-lux-modal .form-select:focus {
        background-color: #16161A !important;
        border-color: #C8A96E !important;
        box-shadow: 0 0 0 3px rgba(200, 169, 110, 0.14) !important;
        color: #F5F5F7 !important;
    }

    .cs-lux-modal .form-select option,
    .cs-lux-modal .form-select optgroup {
        background-color: #141417;
        color: #F5F5F7;
    }

    .cs-lux-modal .form-select optgroup {
        color: #C8A96E;
        font-weight: 600;
    }

    /* Minimalist Selectable Option Cards (No native blue radio dots) */
    .cs-lux-radio-input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
        pointer-events: none;
    }

    .cs-lux-option-card {
        position: relative;
        display: block;
        width: 100%;
        height: 100%;
        padding: 15px 16px;
        background: #141417;
        border: 1px solid #27272A;
        border-radius: 12px;
        cursor: pointer;
        transition: border-color 0.22s ease, background-color 0.22s ease, transform 0.2s ease;
        user-select: none;
    }

    .cs-lux-option-card:hover {
        border-color: rgba(200, 169, 110, 0.45);
        background: #17171B;
    }

    .cs-lux-option-card.is-active,
    .cs-lux-option-card:has(.cs-lux-radio-input:checked) {
        border-color: #C8A96E !important;
        background: rgba(200, 169, 110, 0.07) !important;
        box-shadow: 0 0 0 1px rgba(200, 169, 110, 0.28) inset;
    }

    .cs-lux-option-card::after {
        content: '';
        position: absolute;
        top: 15px;
        right: 15px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 1.5px solid #3F3F46;
        background: transparent;
        transition: all 0.2s ease;
    }

    .cs-lux-option-card.is-active::after,
    .cs-lux-option-card:has(.cs-lux-radio-input:checked)::after {
        border-color: #C8A96E;
        background: radial-gradient(circle, #C8A96E 0%, #C8A96E 45%, transparent 52%);
    }

    .cs-lux-option-card.is-disabled {
        cursor: not-allowed;
        opacity: 0.48;
        border-style: dashed;
        border-color: rgba(255, 255, 255, 0.12);
    }

    .cs-lux-option-card.is-disabled::after {
        display: none;
    }

    .cs-lux-option-title {
        font-family: 'Outfit', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        color: #F5F5F7;
        padding-right: 22px;
        margin-bottom: 4px;
    }

    .cs-lux-option-meta {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.78rem;
        color: #8E8E93;
    }

    .cs-lux-option-card.is-active .cs-lux-option-meta,
    .cs-lux-option-card:has(.cs-lux-radio-input:checked) .cs-lux-option-meta {
        color: #C8A96E;
    }

    /* Unified Primary & Secondary Luxury Buttons */
    .cs-lux-btn-primary {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 24px;
        background: #FFFFFF;
        color: #0A0A0C !important;
        border: 1px solid #FFFFFF;
        border-radius: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        text-decoration: none;
        transition: background-color 0.22s ease, transform 0.2s ease, box-shadow 0.22s ease;
    }

    .cs-lux-btn-primary:hover {
        background: #E9E9EE;
        border-color: #E9E9EE;
        color: #0A0A0C !important;
        transform: translateY(-1px);
        box-shadow: 0 10px 26px rgba(255, 255, 255, 0.12);
    }

    .cs-lux-btn-secondary {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 24px;
        background: transparent;
        color: #F5F5F7 !important;
        border: 1px solid rgba(200, 169, 110, 0.45);
        border-radius: 10px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        text-decoration: none;
        transition: border-color 0.22s ease, background-color 0.22s ease, color 0.22s ease;
    }

    .cs-lux-btn-secondary:hover {
        border-color: #C8A96E;
        background: rgba(200, 169, 110, 0.08);
        color: #C8A96E !important;
    }

    .cs-lux-alert-error {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(200, 169, 110, 0.42);
        border-radius: 10px;
        padding: 12px 14px;
        color: #F5F5F7;
        font-size: 0.82rem;
        margin-bottom: 16px;
    }

    .cs-lux-muted-link {
        color: #8E8E93;
        font-size: 0.78rem;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .cs-lux-muted-link:hover {
        color: #C8A96E;
    }

    @media (max-width: 576px) {
        .cs-lux-modal .modal-header {
            padding: 20px 20px 16px !important;
        }
        .cs-lux-modal .modal-body {
            padding: 18px 20px 22px !important;
        }
        .cs-lux-modal .modal-footer {
            padding: 16px 20px 20px !important;
        }
    }



    </style>



    {{-- Global Floating Notifications (Success / Error) --}}



    @if(session('success'))



    <div class="position-fixed top-0 end-0 p-3" style="z-index: 99999;">



        <div class="toast show text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="background: rgba(16, 24, 20, 0.96); backdrop-filter: blur(16px); border-left: 4px solid #10b981 !important; border-radius: 14px; min-width: 320px; max-width: 440px; box-shadow: 0 20px 40px rgba(0,0,0,0.8) !important;">



            <div class="toast-header border-0 bg-transparent text-white pt-3 px-3">



                <i class="fa-solid fa-circle-check text-success fs-5 me-2"></i>



                <strong class="me-auto text-uppercase font-monospace" style="letter-spacing: 1px; font-size: 0.85rem;">Konfirmasi Berhasil</strong>



                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>



            </div>



            <div class="toast-body px-3 pb-3" style="color: #e2e8f0; font-size: 0.88rem; line-height: 1.5;">



                {{ session('success') }}



            </div>



        </div>



    </div>



    @endif



    @if(session('error'))



    <div class="position-fixed top-0 end-0 p-3" style="z-index: 99999;">



        <div class="toast show text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="background: rgba(28, 16, 18, 0.96); backdrop-filter: blur(16px); border-left: 4px solid #e30613 !important; border-radius: 14px; min-width: 320px; max-width: 440px; box-shadow: 0 20px 40px rgba(0,0,0,0.8) !important;">



            <div class="toast-header border-0 bg-transparent text-white pt-3 px-3">



                <i class="fa-solid fa-circle-exclamation text-danger fs-5 me-2"></i>



                <strong class="me-auto text-uppercase font-monospace" style="letter-spacing: 1px; font-size: 0.85rem;">Pemberitahuan</strong>



                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>



            </div>



            <div class="toast-body px-3 pb-3" style="color: #fecdd3; font-size: 0.88rem; line-height: 1.5;">



                {{ session('error') }}



            </div>



        </div>



    </div>



    @endif

    @guest('customer')
    <!-- UNIVERSAL AUTH GATE MODAL FOR GUEST VISITORS -->
    <div class="modal fade cs-lux-modal" id="guestAuthGateModal" tabindex="-1" aria-labelledby="guestAuthGateLabel" aria-hidden="true" style="z-index: 99999; overflow-y: auto;">
        <div class="modal-dialog modal-dialog-centered" style="z-index: 100000; position: relative; max-width: 440px;">
            <div class="modal-content position-relative">
                <div class="cs-lux-modal-accent"></div>

                <div class="modal-header border-0 pb-0" style="border-bottom: none !important; padding-bottom: 4px !important;">
                    <span class="cs-lux-pill is-gold mb-0">AKSES MEMBER CLIMAX SPORT</span>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-center pt-3">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: #141417; border: 1px solid rgba(200, 169, 110, 0.35);">
                        <i class="fa-regular fa-user" style="color: #C8A96E; font-size: 1.25rem;"></i>
                    </div>
                    <h4 class="cs-lux-title text-none mb-2" id="guestAuthGateLabel" style="text-transform: none; letter-spacing: 0.01em; font-size: 1.25rem;">
                        Login atau Buat Akun Terlebih Dahulu
                    </h4>
                    <p class="cs-lux-subtitle mb-4" id="guestAuthGateMessage">
                        Silakan login atau daftar akun resmi Climax Sport untuk melanjutkan. Setelah masuk, Anda akan otomatis kembali ke halaman ini.
                    </p>

                    <div class="d-grid gap-2.5">
                        <a id="guestAuthLoginBtn"
                           href="{{ route('login', ['redirect' => url()->full()]) }}"
                           class="cs-lux-btn-primary">
                            LOGIN SEKARANG
                        </a>
                        <a id="guestAuthRegisterBtn"
                           href="{{ route('register', ['redirect' => url()->full()]) }}"
                           class="cs-lux-btn-secondary">
                            DAFTAR AKUN BARU
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.requireCustomerAuth = function (actionLabel, customRedirectUrl) {
            const targetUrl = customRedirectUrl || window.location.href;
            const encoded = encodeURIComponent(targetUrl);
            const loginBase = @json(route('login'));
            const registerBase = @json(route('register'));

            const loginBtn = document.getElementById('guestAuthLoginBtn');
            const registerBtn = document.getElementById('guestAuthRegisterBtn');
            const msgEl = document.getElementById('guestAuthGateMessage');

            if (loginBtn) loginBtn.href = loginBase + '?redirect=' + encoded;
            if (registerBtn) registerBtn.href = registerBase + '?redirect=' + encoded;
            if (msgEl && actionLabel) {
                msgEl.innerHTML = 'Silakan login atau buat akun resmi Climax Sport untuk <strong style="color:#F5F5F7;">' + actionLabel + '</strong>. Setelah masuk, Anda akan otomatis kembali ke halaman ini.';
            }

            const modalEl = document.getElementById('guestAuthGateModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                window.location.href = loginBase + '?redirect=' + encoded;
            }
        };
    </script>
    @endguest

    @stack('modals')

</body>



</html>