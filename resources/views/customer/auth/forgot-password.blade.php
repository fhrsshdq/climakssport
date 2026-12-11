@extends('customer.layout')

@section('content')
<style>
    /* Full split screen auth page (F1RST MOTORS Luxury Theme) */
    .climax-auth-wrapper {
        min-height: 100vh;
        background-color: #08080a;
        display: flex;
        align-items: stretch;
        position: relative;
    }
    .climax-auth-visual {
        flex: 1 1 54%;
        position: relative;
        background-color: #050507;
        background-image: url('https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=1600&auto=format&fit=crop');
        background-size: cover;
        background-position: center 30%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 40px 38px;
        overflow: hidden;
    }
    .climax-auth-visual-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(8,8,10,0.15) 0%, rgba(8,8,10,0.45) 45%, rgba(8,8,10,0.92) 88%),
                    linear-gradient(90deg, transparent 72%, #08080a 100%);
        pointer-events: none;
        z-index: 1;
    }
    .climax-auth-visual-content {
        position: relative;
        z-index: 2;
        max-width: 440px;
    }
    .climax-auth-brand-tag {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 8px;
        display: inline-block;
    }
    .climax-auth-hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.15rem, 1.7vw, 1.45rem);
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        color: #ffffff;
        margin-bottom: 8px;
        text-shadow: 0 3px 12px rgba(0, 0, 0, 0.9);
    }
    .climax-auth-hero-sub {
        color: #94a3b8;
        font-size: 0.82rem;
        line-height: 1.6;
        margin-bottom: 0;
        max-width: 400px;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.85);
    }

    /* Right Form Section */
    .climax-auth-form-side {
        flex: 1 1 46%;
        background-color: #08080a;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 55px 35px;
        position: relative;
    }
    .climax-auth-form-container {
        width: 100%;
        max-width: 440px;
    }
    .climax-auth-badge {
        color: #25D366;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .climax-auth-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(2rem, 3.4vw, 2.6rem);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        color: #ffffff;
        line-height: 1.08;
        margin-bottom: 10px;
    }
    .climax-auth-subtitle {
        color: #94a3b8;
        font-size: 0.88rem;
        line-height: 1.6;
        margin-bottom: 24px;
    }

    /* Step Indicator */
    .otp-stepper {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 26px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.68rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }
    .otp-step-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #64748b;
        background: rgba(255, 255, 255, 0.03);
    }
    .otp-step-pill.active {
        border-color: rgba(37, 211, 102, 0.55);
        color: #25D366;
        background: rgba(37, 211, 102, 0.1);
        font-weight: 700;
    }
    .otp-step-line {
        flex: 1;
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
    }

    .climax-auth-label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        color: #94a3b8;
        text-transform: uppercase;
        margin-bottom: 8px;
        display: block;
    }
    .climax-auth-input {
        background: #0f1015 !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        padding: 12px 16px !important;
        font-size: 0.94rem !important;
        transition: all 0.2s ease !important;
    }
    .climax-auth-input:focus {
        border-color: #25D366 !important;
        box-shadow: 0 0 0 2px rgba(37, 211, 102, 0.16) !important;
        outline: none !important;
    }
    .climax-auth-input::placeholder {
        color: #475569 !important;
    }
    .climax-wa-input-prefix {
        background: #0f1015 !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-right: none !important;
        color: #25D366 !important;
        border-radius: 8px 0 0 8px !important;
        padding: 0 14px !important;
    }
    .climax-wa-input-field {
        border-radius: 0 8px 8px 0 !important;
        border-left: none !important;
    }
    .climax-auth-submit-btn {
        background: #ffffff;
        color: #080808;
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 0.9rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 14px 24px;
        border-radius: 8px;
        border: none;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .climax-auth-submit-btn:hover {
        background: #f1f5f9;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(255, 255, 255, 0.15);
    }
    .climax-auth-submit-btn i.fa-arrow-right-long {
        transition: transform 0.25s ease;
    }
    .climax-auth-submit-btn:hover i.fa-arrow-right-long {
        transform: translateX(4px);
    }

    .climax-otp-info-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 22px;
        color: #94a3b8;
        font-size: 0.8rem;
        line-height: 1.55;
    }

    /* Floating Corner Account Button (Back to Home) */
    .climax-auth-corner-btn {
        position: absolute;
        top: 24px;
        right: 28px;
        z-index: 9999;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: all 0.25s ease;
        text-decoration: none;
    }
    .climax-auth-corner-btn:hover {
        background: rgba(255, 255, 255, 0.22);
        border-color: #ffffff;
        color: #ffffff;
        transform: scale(1.08);
    }
    .climax-auth-corner-btn i {
        font-size: 1.35rem;
        line-height: 1;
    }

    @media (max-width: 991.98px) {
        .climax-auth-wrapper {
            flex-direction: column;
        }
        .climax-auth-visual {
            min-height: 260px;
            padding: 40px 25px;
        }
        .climax-auth-form-side {
            padding: 36px 20px;
        }
    }
</style>

<div class="climax-auth-wrapper">

    <!-- Floating Corner Account Icon (Back to Home) -->
    <a href="{{ route('home') }}" class="climax-auth-corner-btn" aria-label="Home" title="Kembali ke Beranda">
        <i class="fa-regular fa-circle-user"></i>
    </a>

    <!-- LEFT COLUMN: Supercar Visual Showcase -->
    <div class="climax-auth-visual">
        <div class="climax-auth-visual-overlay"></div>
        <div class="climax-auth-visual-content">
            <span class="climax-auth-brand-tag">
                CLIMAX SPORT &bull; ACCOUNT SECURITY
            </span>
            <h1 class="climax-auth-hero-title">
                INSTANT WHATSAPP<br>OTP RECOVERY
            </h1>
            <p class="climax-auth-hero-sub">
                Pulihkan akses akun VIP Climax Sport Anda secara cepat dan aman menggunakan verifikasi 6 digit kode OTP WhatsApp.
            </p>
        </div>
    </div>

    <!-- RIGHT COLUMN: Step 1 Forgot Password Form -->
    <div class="climax-auth-form-side">
        <div class="climax-auth-form-container">

            <div class="climax-auth-badge">
                <i class="fa-brands fa-whatsapp fs-6"></i>
                <span>WHATSAPP OTP RECOVERY</span>
            </div>

            <h2 class="climax-auth-title">
                LUPA<br>PASSWORD?
            </h2>
            <p class="climax-auth-subtitle">
                Masukkan nomor WhatsApp yang terdaftar pada akun Anda. Kami akan mengirimkan 6 digit kode OTP untuk mengatur ulang kata sandi.
            </p>

            <!-- 2-Step Progress -->
            <div class="otp-stepper">
                <span class="otp-step-pill active">01. Nomor WA</span>
                <span class="otp-step-line"></span>
                <span class="otp-step-pill">02. Verifikasi &amp; Reset</span>
            </div>

            <!-- Flash Error Message -->
            @if ($errors->any())
                <div class="alert alert-danger border-0 py-2.5 px-3 rounded-3 mb-3 small d-flex align-items-center gap-2" style="background: rgba(227, 6, 19, 0.15); border: 1px solid rgba(227, 6, 19, 0.4) !important; color: #ffffff;">
                    <i class="fa-solid fa-circle-exclamation text-danger fs-6"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form action="{{ route('password.otp.send') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="climax-auth-label" for="phoneInput">NOMOR WHATSAPP TERDAFTAR</label>
                    <div class="input-group">
                        <span class="input-group-text climax-wa-input-prefix">
                            <i class="fa-brands fa-whatsapp fs-5"></i>
                        </span>
                        <input
                            type="tel"
                            id="phoneInput"
                            name="phone"
                            class="form-control climax-auth-input climax-wa-input-field font-monospace"
                            placeholder="Contoh: {{ config('services.whatsapp.local_number') }}"
                            value="{{ old('phone') }}"
                            required
                            autofocus
                        >
                    </div>
                    <small style="color: #64748b; font-size: 0.74rem; margin-top: 6px; display: block;">
                        Mendukung format <code class="text-white-50">08xxxxxxxxxx</code> maupun <code class="text-white-50">628xxxxxxxxxx</code>.
                    </small>
                </div>

                <div class="climax-otp-info-box d-flex align-items-start gap-2.5">
                    <i class="fa-solid fa-shield-halved text-success mt-1"></i>
                    <div>
                        Kode OTP 6 digit bersifat rahasia dan berlaku selama <strong class="text-white">5 menit</strong> melalui simulasi pesan WhatsApp Climax Sport.
                    </div>
                </div>

                <button type="submit" class="climax-auth-submit-btn">
                    <i class="fa-brands fa-whatsapp text-success fs-5"></i>
                    <span>KIRIM KODE OTP</span>
                    <i class="fa-solid fa-arrow-right-long ms-1"></i>
                </button>
            </form>

            <!-- Back to Login -->
            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-decoration-none small d-inline-flex align-items-center gap-2" style="color: #94a3b8; font-size: 0.88rem;">
                    <i class="fa-solid fa-arrow-left-long"></i>
                    <span>Kembali ke halaman <strong class="text-white">Sign In</strong></span>
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
