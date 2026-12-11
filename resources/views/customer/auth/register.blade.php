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
        flex: 1 1 52%;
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
        flex: 1 1 48%;
        background-color: #08080a;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 50px 35px;
        position: relative;
    }
    .climax-auth-form-container {
        width: 100%;
        max-width: 480px;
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
        margin-bottom: 24px;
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
    .climax-auth-input,
    .climax-auth-select {
        background: #0f1015 !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        padding: 12px 16px !important;
        font-size: 0.92rem !important;
        transition: all 0.2s ease !important;
    }
    .climax-auth-input:focus,
    .climax-auth-select:focus {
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
                THE WORLD OF<br>EXCEPTIONAL AUTOMOBILES
            </h1>
            <p class="climax-auth-hero-sub">
                Daftarkan akun member Anda untuk akses alokasi unit supercar CBU terbatas, undangan privat track day, dan layanan concierge resmi.
            </p>
        </div>
    </div>

    <!-- RIGHT COLUMN: Create Account Form -->
    <div class="climax-auth-form-side">
        <div class="climax-auth-form-container">

            <div class="climax-auth-badge">MEMBER ACCESS</div>
            <h2 class="climax-auth-title">
                CREATE<br>ACCOUNT
            </h2>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger border-0 py-2.5 px-3 rounded-3 mb-3 small d-flex align-items-center gap-2" style="background: rgba(227, 6, 19, 0.15); border: 1px solid rgba(227, 6, 19, 0.4) !important; color: #ffffff;">
                    <i class="fa-solid fa-circle-exclamation text-danger fs-6"></i>
                    <div>
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <!-- First Name & Last Name -->
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="climax-auth-label">FIRST NAME</label>
                        <input type="text" name="first_name" class="form-control climax-auth-input" placeholder="First name" value="{{ old('first_name') }}" required autofocus>
                    </div>
                    <div class="col-6">
                        <label class="climax-auth-label">LAST NAME</label>
                        <input type="text" name="last_name" class="form-control climax-auth-input" placeholder="Last name" value="{{ old('last_name') }}" required>
                    </div>
                </div>

                <!-- Email Address -->
                <div class="mb-3">
                    <label class="climax-auth-label">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control climax-auth-input" placeholder="you@example.com" value="{{ old('email') }}" required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="climax-auth-label">PASSWORD</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="registerPasswordInput" class="form-control climax-auth-input pe-5" placeholder="Min. 8 chars, letter + number" required>
                        <button type="button" class="climax-auth-eye-btn" onclick="togglePasswordVisibility('registerPasswordInput', this)" aria-label="Toggle password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <small style="color: #64748b; font-size: 0.74rem; margin-top: 4px; display: block;">
                        Use at least 8 characters with a letter and a number.
                    </small>
                </div>

                <!-- Phone Number with Prefix -->
                <div class="mb-3">
                    <label class="climax-auth-label">PHONE NUMBER</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-white font-monospace small px-2.5" style="border-color: rgba(255,255,255,0.12) !important; background: #0f1015 !important;">
                            🇮🇩 +62
                        </span>
                        <input type="tel" name="phone" class="form-control climax-auth-input border-start-0" placeholder="{{ config('services.whatsapp.national_number') }}" value="{{ old('phone') }}" required>
                    </div>
                </div>

                <!-- Gender Dropdown -->
                <div class="mb-3">
                    <label class="climax-auth-label">GENDER</label>
                    <select name="gender" class="form-select climax-auth-select">
                        <option value="Male" selected>Male</option>
                        <option value="Female">Female</option>
                        <option value="Prefer not to say">Prefer not to say</option>
                    </select>
                </div>

                <!-- Checkboxes -->
                <div class="mb-4">
                    <div class="form-check mb-2">
                        <input class="form-check-input climax-auth-check" type="checkbox" id="termsCheck" required checked>
                        <label class="form-check-label small" for="termsCheck" style="font-size: 0.82rem; color: #94a3b8; cursor: pointer;">
                            I agree to the <a href="javascript:void(0)" class="text-white text-decoration-underline">Terms and Conditions</a>
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input climax-auth-check" type="checkbox" id="newsCheck" checked>
                        <label class="form-check-label small" for="newsCheck" style="font-size: 0.82rem; color: #94a3b8; cursor: pointer;">
                            Receive our latest news and stories
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="climax-auth-submit-btn">
                    CREATE ACCOUNT <i class="fa-solid fa-arrow-right-long ms-1"></i>
                </button>
            </form>

            <!-- Bottom Prompt -->
            <div class="text-center mt-4">
                <span style="color: #64748b; font-size: 0.88rem;">Already have an account?</span>
                <a href="{{ route('login') }}" class="text-white fw-bold text-decoration-none ms-1" style="font-size: 0.88rem;">Sign in</a>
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
