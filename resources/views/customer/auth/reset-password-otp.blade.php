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
        background: linear-gradient(180deg, rgba(8,8,10,0.18) 0%, rgba(8,8,10,0.48) 45%, rgba(8,8,10,0.92) 88%),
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

    /* WhatsApp Simulation Floating Top Notification Banner (Green Chat Bubble Design) */
    .wa-sim-top-banner {
        position: fixed;
        top: 18px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10050;
        width: calc(100% - 28px);
        max-width: 520px;
        animation: waSlideDown 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @keyframes waSlideDown {
        from {
            opacity: 0;
            transform: translate(-50%, -26px);
        }
        to {
            opacity: 1;
            transform: translate(-50%, 0);
        }
    }
    .wa-sim-card {
        background: #0b141a;
        border: 1px solid rgba(37, 211, 102, 0.45);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 18px 50px rgba(0, 0, 0, 0.72), 0 0 0 1px rgba(37, 211, 102, 0.15);
    }
    .wa-sim-header {
        background: linear-gradient(135deg, #075E54 0%, #128C7E 100%);
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .wa-sim-sender {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .wa-sim-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #25D366;
        color: #06281c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }
    .wa-sim-body {
        padding: 14px 16px 15px;
        background-color: #0b141a;
        background-image: radial-gradient(rgba(37, 211, 102, 0.06) 1px, transparent 1px);
        background-size: 16px 16px;
    }
    .wa-chat-bubble {
        position: relative;
        background: linear-gradient(135deg, #005c4b 0%, #034d3f 100%);
        border: 1px solid rgba(37, 211, 102, 0.35);
        border-radius: 4px 14px 14px 14px;
        padding: 13px 15px;
        color: #e9edef;
        font-size: 0.84rem;
        line-height: 1.55;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
    }
    .wa-chat-bubble::before {
        content: '';
        position: absolute;
        top: -1px;
        left: -8px;
        width: 0;
        height: 0;
        border-top: 10px solid #005c4b;
        border-left: 9px solid transparent;
    }
    .wa-otp-pill-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: rgba(0, 0, 0, 0.28);
        border: 1px dashed rgba(37, 211, 102, 0.55);
        border-radius: 10px;
        padding: 8px 12px;
        margin: 10px 0 8px;
    }
    .wa-otp-code-display {
        font-family: 'JetBrains Mono', monospace;
        font-size: 1.45rem;
        font-weight: 800;
        letter-spacing: 0.28em;
        color: #4ade80;
        text-shadow: 0 0 12px rgba(74, 222, 128, 0.35);
    }
    .wa-otp-autofill-btn {
        background: #25D366;
        color: #052e16;
        border: none;
        border-radius: 7px;
        padding: 6px 11px;
        font-size: 0.72rem;
        font-weight: 800;
        font-family: 'JetBrains Mono', monospace;
        letter-spacing: 0.04em;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .wa-otp-autofill-btn:hover {
        background: #4ade80;
        transform: translateY(-1px);
    }
    .wa-chat-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 6px;
        font-size: 0.7rem;
        color: rgba(233, 237, 239, 0.72);
    }
    .wa-sim-close-btn {
        background: rgba(255, 255, 255, 0.14);
        border: none;
        color: #ffffff;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.78rem;
        transition: background 0.2s ease;
        flex-shrink: 0;
    }
    .wa-sim-close-btn:hover {
        background: rgba(255, 255, 255, 0.28);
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
    .climax-auth-form-side.has-wa-banner {
        padding-top: 235px;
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
        margin-bottom: 10px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .climax-auth-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.9rem, 3.2vw, 2.45rem);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        color: #ffffff;
        line-height: 1.08;
        margin-bottom: 8px;
    }
    .climax-auth-subtitle {
        color: #94a3b8;
        font-size: 0.86rem;
        line-height: 1.55;
        margin-bottom: 20px;
    }

    /* Step Indicator */
    .otp-stepper {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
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
        color: #94a3b8;
        background: rgba(255, 255, 255, 0.03);
    }
    .otp-step-pill.done {
        border-color: rgba(37, 211, 102, 0.35);
        color: #86efac;
        background: rgba(37, 211, 102, 0.08);
    }
    .otp-step-pill.active {
        border-color: rgba(37, 211, 102, 0.65);
        color: #25D366;
        background: rgba(37, 211, 102, 0.14);
        font-weight: 700;
    }
    .otp-step-line {
        flex: 1;
        height: 1px;
        background: rgba(37, 211, 102, 0.35);
    }

    .otp-target-phone-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 9px;
        padding: 10px 14px;
        margin-bottom: 18px;
        font-size: 0.82rem;
    }

    .climax-auth-label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        color: #94a3b8;
        text-transform: uppercase;
        margin-bottom: 7px;
        display: block;
    }
    .climax-auth-input {
        background: #0f1015 !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        padding: 12px 16px !important;
        font-size: 0.92rem !important;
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
    .climax-otp-input {
        font-family: 'JetBrains Mono', monospace !important;
        font-size: 1.35rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.45em !important;
        text-align: center !important;
        padding: 13px 16px !important;
    }
    .climax-auth-eye-btn {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 4px;
        transition: color 0.2s ease;
    }
    .climax-auth-eye-btn:hover {
        color: #ffffff;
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
        gap: 8px;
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
            min-height: 250px;
            padding: 40px 25px;
        }
        .climax-auth-form-side {
            padding: 36px 20px;
        }
        .climax-auth-form-side.has-wa-banner {
            padding-top: 36px;
        }
        .climax-auth-wrapper.has-wa-banner-mobile {
            padding-top: 225px;
        }
    }
</style>

<!-- KOTAK NOTIFIKASI SIMULASI PESAN WHATSAPP (BUBBLE CHAT HIJAU DI BAGIAN ATAS LAYAR) -->
@if(!empty($waSimulation))
<div class="wa-sim-top-banner" id="waOtpSimBanner" role="status" aria-live="polite">
    <div class="wa-sim-card">
        <div class="wa-sim-header">
            <div class="wa-sim-sender">
                <div class="wa-sim-avatar">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div class="text-truncate">
                    <div class="d-flex align-items-center gap-1.5">
                        <span class="text-white fw-bold" style="font-size: 0.86rem;">Climax Sport Official</span>
                        <i class="fa-solid fa-circle-check" style="color: #86efac; font-size: 0.72rem;" title="Verified Business"></i>
                    </div>
                    <div style="font-size: 0.69rem; color: rgba(255,255,255,0.82);" class="font-monospace">
                        SIMULASI WHATSAPP &bull; Ke {{ $waSimulation['display_phone'] ?? $displayPhone }}
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge font-monospace" id="otpCountdownBadge" style="background: rgba(0,0,0,0.28); color: #86efac; font-size: 0.68rem; border: 1px solid rgba(134,239,172,0.3);">
                    05:00
                </span>
                <button type="button" class="wa-sim-close-btn" onclick="closeWaBanner()" title="Tutup notifikasi">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        <div class="wa-sim-body">
            <div class="wa-chat-bubble">
                <div>
                    Halo <strong>{{ $waSimulation['customer_name'] ?? 'Member Climax Sport' }}</strong>, gunakan kode OTP berikut untuk mereset kata sandi akun Climax Sport Anda:
                </div>
                <div class="wa-otp-pill-row">
                    <span class="wa-otp-code-display" id="simOtpCodeText">{{ $waSimulation['otp_code'] }}</span>
                    <button type="button" class="wa-otp-autofill-btn" onclick="autoFillOtp('{{ $waSimulation['otp_code'] }}', this)">
                        <i class="fa-regular fa-copy me-1"></i>ISI OTOMATIS
                    </button>
                </div>
                <div style="font-size: 0.74rem; color: #cbd5e1;">
                    Kode berlaku selama <strong>5 menit</strong> (hingga {{ $waSimulation['expires_at_formatted'] ?? '' }} WIB). Jangan berikan kode ini kepada siapapun.
                </div>
                <div class="wa-chat-meta">
                    <span class="font-monospace" style="color: #86efac;">Climax Sport Security</span>
                    <span>{{ $waSimulation['sent_at'] ?? now()->format('H:i') }} <i class="fa-solid fa-check-double ms-1" style="color: #53bdeb;"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="climax-auth-wrapper {{ !empty($waSimulation) ? 'has-wa-banner-mobile' : '' }}" id="resetAuthWrapper">

    <!-- Floating Corner Account Icon (Back to Home) -->
    <a href="{{ route('home') }}" class="climax-auth-corner-btn" aria-label="Home" title="Kembali ke Beranda">
        <i class="fa-regular fa-circle-user"></i>
    </a>

    <!-- LEFT COLUMN: Supercar Visual Showcase -->
    <div class="climax-auth-visual">
        <div class="climax-auth-visual-overlay"></div>
        <div class="climax-auth-visual-content">
            <span class="climax-auth-brand-tag">
                CLIMAX SPORT &bull; VERIFICATION STEP
            </span>
            <h1 class="climax-auth-hero-title">
                VERIFY OTP &amp;<br>SECURE YOUR ACCOUNT
            </h1>
            <p class="climax-auth-hero-sub">
                Masukkan 6 digit kode OTP dari pesan simulasi WhatsApp di atas, lalu tetapkan kata sandi baru yang kuat untuk akun Anda.
            </p>
        </div>
    </div>

    <!-- RIGHT COLUMN: Step 2 Verify OTP & New Password Form -->
    <div class="climax-auth-form-side {{ !empty($waSimulation) ? 'has-wa-banner' : '' }}" id="resetAuthFormSide">
        <div class="climax-auth-form-container">

            <div class="climax-auth-badge">
                <i class="fa-solid fa-key"></i>
                <span>STEP 2 &bull; RESET PASSWORD</span>
            </div>

            <h2 class="climax-auth-title">
                VERIFIKASI<br>KODE OTP
            </h2>
            <p class="climax-auth-subtitle">
                Masukkan 6 digit kode OTP yang tampil pada notifikasi simulasi WhatsApp beserta password baru Anda.
            </p>

            <!-- 2-Step Progress -->
            <div class="otp-stepper">
                <span class="otp-step-pill done"><i class="fa-solid fa-check"></i> 01. Nomor WA</span>
                <span class="otp-step-line"></span>
                <span class="otp-step-pill active">02. Verifikasi &amp; Reset</span>
            </div>

            <!-- Target WhatsApp Phone Display -->
            <div class="otp-target-phone-bar">
                <div class="d-flex align-items-center gap-2 text-white">
                    <i class="fa-brands fa-whatsapp text-success fs-5"></i>
                    <span class="font-monospace fw-semibold">{{ $displayPhone }}</span>
                </div>
                <a href="{{ route('password.request') }}" class="text-decoration-none small font-monospace" style="color: #94a3b8; font-size: 0.72rem;">
                    Ganti Nomor
                </a>
            </div>

            <!-- Flash Messages -->
            @if ($errors->any())
                <div class="alert alert-danger border-0 py-2.5 px-3 rounded-3 mb-3 small d-flex align-items-center gap-2" style="background: rgba(227, 6, 19, 0.15); border: 1px solid rgba(227, 6, 19, 0.4) !important; color: #ffffff;">
                    <i class="fa-solid fa-circle-exclamation text-danger fs-6"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            @if(session('otp_resent'))
                <div class="alert alert-success border-0 py-2.5 px-3 rounded-3 mb-3 small d-flex align-items-center gap-2" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4) !important; color: #ffffff;">
                    <i class="fa-solid fa-circle-check text-success fs-6"></i>
                    <div>{{ session('otp_resent') }}</div>
                </div>
            @endif

            <!-- Reset Password Form -->
            <form action="{{ route('password.reset.otp.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="phone" value="{{ $phone }}">

                <div class="mb-3">
                    <label class="climax-auth-label" for="otpCodeInput">KODE OTP (6 DIGIT)</label>
                    <input
                        type="text"
                        id="otpCodeInput"
                        name="otp_code"
                        class="form-control climax-auth-input climax-otp-input"
                        placeholder="••••••"
                        value="{{ old('otp_code') }}"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        autocomplete="one-time-code"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label class="climax-auth-label" for="newPasswordInput">PASSWORD BARU</label>
                    <div class="position-relative">
                        <input
                            type="password"
                            id="newPasswordInput"
                            name="password"
                            class="form-control climax-auth-input pe-5"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            required
                        >
                        <button type="button" class="climax-auth-eye-btn" onclick="togglePasswordVisibility('newPasswordInput', this)" aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="climax-auth-label" for="confirmPasswordInput">KONFIRMASI PASSWORD BARU</label>
                    <div class="position-relative">
                        <input
                            type="password"
                            id="confirmPasswordInput"
                            name="password_confirmation"
                            class="form-control climax-auth-input pe-5"
                            placeholder="Ulangi password baru"
                            minlength="8"
                            required
                        >
                        <button type="button" class="climax-auth-eye-btn" onclick="togglePasswordVisibility('confirmPasswordInput', this)" aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="climax-auth-submit-btn">
                    <i class="fa-solid fa-lock-open"></i>
                    <span>PERBARUI PASSWORD</span>
                    <i class="fa-solid fa-arrow-right-long ms-1"></i>
                </button>
            </form>

            <!-- Resend OTP & Back to Login -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.08);">
                <form action="{{ route('password.otp.resend') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="phone" value="{{ $phone }}">
                    <button type="submit" class="btn btn-link p-0 text-decoration-none small" style="color: #25D366; font-size: 0.84rem; font-weight: 600;">
                        <i class="fa-solid fa-rotate-right me-1"></i>Kirim Ulang OTP
                    </button>
                </form>

                <a href="{{ route('login') }}" class="text-decoration-none small" style="color: #94a3b8; font-size: 0.84rem;">
                    Kembali ke <strong class="text-white">Sign In</strong>
                </a>
            </div>

        </div>
    </div>

</div>

<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function autoFillOtp(code, btn) {
        const otpInput = document.getElementById('otpCodeInput');
        if (otpInput) {
            otpInput.value = code;
            otpInput.focus();
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code).catch(() => {});
        }
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check me-1"></i>TERISI';
        setTimeout(() => {
            btn.innerHTML = originalHtml;
        }, 1500);
    }

    function closeWaBanner() {
        const banner = document.getElementById('waOtpSimBanner');
        const formSide = document.getElementById('resetAuthFormSide');
        const wrapper = document.getElementById('resetAuthWrapper');
        if (banner) banner.remove();
        if (formSide) formSide.classList.remove('has-wa-banner');
        if (wrapper) wrapper.classList.remove('has-wa-banner-mobile');
    }

    // Batasi input OTP hanya angka 0-9
    const otpField = document.getElementById('otpCodeInput');
    if (otpField) {
        otpField.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 6);
        });
    }

    // Hitung mundur masa berlaku OTP 5 menit pada bubble chat simulasi
    @if(!empty($waSimulation['expires_at_timestamp']))
    (function () {
        const expiresAtMs = {{ (int) $waSimulation['expires_at_timestamp'] }} * 1000;
        const badge = document.getElementById('otpCountdownBadge');
        if (!badge) return;

        function updateCountdown() {
            const diffSec = Math.max(0, Math.floor((expiresAtMs - Date.now()) / 1000));
            const mins = String(Math.floor(diffSec / 60)).padStart(2, '0');
            const secs = String(diffSec % 60).padStart(2, '0');
            if (diffSec <= 0) {
                badge.textContent = 'EXPIRED';
                badge.style.color = '#f87171';
                badge.style.borderColor = 'rgba(248, 113, 113, 0.45)';
                return;
            }
            badge.textContent = `${mins}:${secs}`;
            setTimeout(updateCountdown, 1000);
        }
        updateCountdown();
    })();
    @endif
</script>
@endsection
