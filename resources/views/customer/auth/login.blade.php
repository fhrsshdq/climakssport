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
        background: linear-gradient(180deg, rgba(8,8,10,0.15) 0%, rgba(8,8,10,0.4) 45%, rgba(8,8,10,0.92) 88%),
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
        color: #ffffff;
        opacity: 0.85;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .climax-auth-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(2.2rem, 3.6vw, 2.85rem);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        color: #ffffff;
        line-height: 1.05;
        margin-bottom: 8px;
    }
    .climax-auth-subtitle {
        color: #64748b;
        font-size: 0.92rem;
        margin-bottom: 24px;
    }
    .climax-auth-google-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #111116;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #ffffff;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 500;
        transition: all 0.25s ease;
        text-decoration: none;
        cursor: pointer;
    }
    .climax-auth-google-btn:hover {
        background: #171720;
        border-color: rgba(255, 255, 255, 0.28);
        color: #ffffff;
    }
    .climax-auth-divider {
        display: flex;
        align-items: center;
        margin: 22px 0;
        color: #475569;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.7rem;
        letter-spacing: 0.15em;
    }
    .climax-auth-divider::before,
    .climax-auth-divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid rgba(255, 255, 255, 0.09);
    }
    .climax-auth-divider span {
        padding: 0 14px;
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
        font-size: 0.92rem !important;
        transition: all 0.2s ease !important;
    }
    .climax-auth-input:focus {
        border-color: #ffffff !important;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.12) !important;
        outline: none !important;
    }
    .climax-auth-input::placeholder {
        color: #475569 !important;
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
    .climax-auth-check {
        background-color: #0f1015 !important;
        border-color: rgba(255, 255, 255, 0.2) !important;
        border-radius: 4px !important;
    }
    .climax-auth-check:checked {
        background-color: #ffffff !important;
        border-color: #ffffff !important;
    }
    .climax-auth-submit-btn {
        background: #ffffff;
        color: #080808;
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 0.92rem;
        letter-spacing: 0.1em;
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
    .climax-auth-submit-btn i {
        transition: transform 0.25s ease;
    }
    .climax-auth-submit-btn:hover i {
        transform: translateX(4px);
    }

    @media (max-width: 991.98px) {
        .climax-auth-wrapper {
            flex-direction: column;
        }
        .climax-auth-visual {
            min-height: 320px;
            padding: 45px 25px;
        }
        .climax-auth-form-side {
            padding: 40px 20px;
        }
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
    @media (max-width: 768px) {
        .climax-auth-corner-btn {
            top: 16px;
            right: 16px;
            width: 40px;
            height: 40px;
        }
        .climax-auth-corner-btn i {
            font-size: 1.2rem;
        }
    }
</style>

<div class="climax-auth-wrapper">

    <!-- Floating Corner Account Icon (Back to Home) -->
    <a href="{{ route('home') }}" class="climax-auth-corner-btn" aria-label="Home" title="Kembali ke Beranda">
        <i class="fa-regular fa-circle-user"></i>
    </a>

    <!-- LEFT COLUMN: Supercar Visual Showcase & Editorial Tagline -->
    <div class="climax-auth-visual">
        <div class="climax-auth-visual-overlay"></div>
        <div class="climax-auth-visual-content">
            <span class="climax-auth-brand-tag">
                CLIMAX SPORT &bull; PRIVATE CLIENT SUITE
            </span>
            <h1 class="climax-auth-hero-title">
                THE PINNACLE OF<br>PERFORMANCE &amp; LUXURY
            </h1>
            <p class="climax-auth-hero-sub">
                Akses privat untuk kurasi supercar eksklusif, reservasi VIP test drive, dan layanan purnajual resmi bersertifikasi.
            </p>
        </div>
    </div>

    <!-- RIGHT COLUMN: Member Sign In Form -->
    <div class="climax-auth-form-side">
        <div class="climax-auth-form-container">

            <div class="climax-auth-badge">MEMBER ACCESS</div>
            <h2 class="climax-auth-title">
                WELCOME<br>BACK
            </h2>
            <p class="climax-auth-subtitle">
                Sign in to continue to your account.
            </p>

            <!-- Flash Error Message -->
            @if ($errors->any())
                <div class="alert alert-danger border-0 py-2.5 px-3 rounded-3 mb-3 small d-flex align-items-center gap-2" style="background: rgba(227, 6, 19, 0.15); border: 1px solid rgba(227, 6, 19, 0.4) !important; color: #ffffff;">
                    <i class="fa-solid fa-circle-exclamation text-danger fs-6"></i>
                    <div>
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success border-0 py-2.5 px-3 rounded-3 mb-3 small d-flex align-items-center gap-2" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4) !important; color: #ffffff;">
                    <i class="fa-solid fa-circle-check text-success fs-6"></i>
                    <div>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Continue with Google Button -->
            <button type="button" class="climax-auth-google-btn" onclick="alert('Google Sign-In akan segera aktif untuk akun member resmi Climax Sport.')">
                <svg width="18" height="18" viewBox="0 0 24 24" class="me-2">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                </svg>
                Continue with Google
            </button>

            <!-- OR Divider -->
            <div class="climax-auth-divider">
                <span>OR</span>
            </div>

            <!-- Email & Password Sign In Form -->
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="climax-auth-label">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control climax-auth-input" placeholder="you@example.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="climax-auth-label">PASSWORD</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="loginPasswordInput" class="form-control climax-auth-input pe-5" placeholder="Enter your password" required>
                        <button type="button" class="climax-auth-eye-btn" onclick="togglePasswordVisibility('loginPasswordInput', this)" aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input climax-auth-check" type="checkbox" name="remember" id="rememberMe" checked>
                        <label class="form-check-label small" for="rememberMe" style="font-size: 0.85rem; color: #94a3b8; cursor: pointer;">
                            Remember me
                        </label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-decoration-none small" style="font-size: 0.85rem; color: #94a3b8;">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" class="climax-auth-submit-btn">
                    SIGN IN <i class="fa-solid fa-arrow-right-long ms-1"></i>
                </button>
            </form>

            <!-- Footer Sign Up Prompt -->
            <div class="text-center mt-4">
                <span style="color: #64748b; font-size: 0.88rem;">Don't have an account yet?</span>
                <a href="{{ route('register') }}" class="text-white fw-bold text-decoration-none ms-1" style="font-size: 0.88rem;">Sign up</a>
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
</script>
@endsection
