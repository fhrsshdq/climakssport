<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CLIMAX SPORT Admin Portal</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --brand-red: #e30613;
            --brand-red-hover: #c4000d;
            --brand-red-subtle: rgba(227, 6, 19, 0.08);
            --input-bg: #eef2ff;
            --input-border: #e0e7ff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .brand-font {
            font-family: 'Outfit', sans-serif;
        }

        .split-wrapper {
            min-height: 100vh;
        }

        /* -------------------------------------------
           LEFT SIDE: Supercar Photographic Experience
        ------------------------------------------- */
        .car-hero-side {
            position: relative;
            background: 
                linear-gradient(145deg, rgba(10, 12, 18, 0.5) 0%, rgba(8, 9, 13, 0.88) 100%),
                url('https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 56px 60px;
            color: #ffffff;
            overflow: hidden;
        }

        /* Ambient light accent */
        .car-hero-side::before {
            content: '';
            position: absolute;
            top: -15%;
            left: -15%;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(227, 6, 19, 0.28) 0%, transparent 70%);
            filter: blur(80px);
            pointer-events: none;
        }

        .car-side-top {
            position: relative;
            z-index: 5;
        }

        .btn-back-home {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 20px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 9999px;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            transition: all 0.25s ease;
        }

        .btn-back-home:hover {
            background: rgba(227, 6, 19, 0.85);
            border-color: var(--brand-red);
            color: #ffffff;
            transform: translateX(-3px);
        }

        .car-side-content {
            position: relative;
            z-index: 5;
            max-width: 580px;
            margin: auto 0;
            padding: 40px 0;
        }

        .badge-official-portal {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: rgba(227, 6, 19, 0.2);
            border: 1px solid rgba(227, 6, 19, 0.45);
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #ff9da3;
            margin-bottom: 22px;
        }

        .badge-official-portal .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--brand-red);
            box-shadow: 0 0 10px var(--brand-red);
        }

        .car-side-title {
            font-size: 3.2rem;
            font-weight: 900;
            line-height: 1.08;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 16px;
            text-transform: uppercase;
        }

        .car-side-title span {
            color: var(--brand-red);
        }

        .car-side-subtitle {
            font-size: 1.25rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 18px;
            line-height: 1.4;
        }

        .car-side-desc {
            font-size: 0.98rem;
            color: rgba(255, 255, 255, 0.72);
            line-height: 1.65;
            font-weight: 400;
            margin-bottom: 0;
        }

        .car-side-footer {
            position: relative;
            z-index: 5;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.5);
        }

        /* -------------------------------------------
           RIGHT SIDE: Pure White Clean Login Form
        ------------------------------------------- */
        .login-side-white {
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            position: relative;
            min-height: 100vh;
        }

        .login-card-container {
            width: 100%;
            max-width: 400px;
            padding: 10px 0;
        }

        /* Title & Subtitle matching the reference */
        .login-main-title {
            font-size: 2.3rem;
            font-weight: 800;
            color: var(--text-dark);
            text-align: center;
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }

        .login-sub-title {
            font-size: 1rem;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 34px;
            font-weight: 500;
        }

        /* Form Inputs with Soft Blue Background */
        .form-input-group {
            margin-bottom: 18px;
            position: relative;
        }

        .form-control-custom {
            width: 100%;
            height: 52px;
            background-color: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 10px;
            padding: 12px 18px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            color: var(--text-dark);
            font-weight: 500;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-control-custom::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: var(--brand-red);
            box-shadow: 0 0 0 3px rgba(227, 6, 19, 0.12);
        }

        /* Password input with toggle icon */
        .pwd-input-wrapper {
            position: relative;
        }

        .pwd-input-wrapper .form-control-custom {
            padding-right: 48px;
        }

        .btn-toggle-eye {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 1rem;
            cursor: pointer;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .btn-toggle-eye:hover {
            color: var(--text-dark);
        }

        /* Solid Red Login Button */
        .btn-login-submit {
            width: 100%;
            height: 52px;
            background-color: var(--brand-red);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 22px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(227, 6, 19, 0.3);
        }

        .btn-login-submit:hover {
            background-color: var(--brand-red-hover);
            box-shadow: 0 6px 20px rgba(227, 6, 19, 0.42);
            transform: translateY(-1px);
            color: #ffffff;
        }

        .btn-login-submit:active {
            transform: translateY(0);
        }

        /* Forgot Password Link */
        .forgot-link-wrapper {
            text-align: center;
            margin-top: 18px;
        }

        .btn-forgot-password {
            color: var(--text-muted);
            font-size: 0.92rem;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .btn-forgot-password:hover {
            color: var(--brand-red);
            text-decoration: underline;
        }

        /* Alert error */
        .alert-error-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Quick Credentials Box */
        .quick-helper-box {
            margin-top: 36px;
            padding: 14px 18px;
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .quick-helper-text {
            font-size: 0.82rem;
            color: var(--text-muted);
            line-height: 1.35;
        }

        .quick-helper-text strong {
            color: var(--text-dark);
            display: block;
        }

        .btn-quick-fill {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: var(--text-dark);
            font-size: 0.78rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-quick-fill:hover {
            background-color: var(--brand-red);
            border-color: var(--brand-red);
            color: #ffffff;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .car-hero-side {
                padding: 40px 24px;
                min-height: 380px;
            }
            .car-side-title {
                font-size: 2.2rem;
            }
            .login-side-white {
                min-height: auto;
                padding: 40px 20px 60px;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0 split-wrapper">
        <div class="row g-0 min-vh-100">
            
            <!-- ==========================================
                 LEFT SIDE: Supercar Photographic Hero
            =========================================== -->
            <div class="col-12 col-lg-6 car-hero-side">
                
                <!-- Top: Back to Public Showroom -->
                <div class="car-side-top">
                    <a href="{{ route('home') }}" class="btn-back-home" title="Kembali ke Web Showroom">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Kembali ke Showroom</span>
                    </a>
                </div>

                <!-- Center Content: Brand & System Introduction -->
                <div class="car-side-content">
                    <div class="badge-official-portal">
                        <span class="pulse-dot"></span>
                        <span>PORTAL ADMINISTRATOR</span>
                    </div>

                    <h1 class="car-side-title">CLIMAX <span>SPORT</span></h1>
                    <h3 class="car-side-subtitle">Sistem Manajemen Showroom & Supercar Eksklusif</h3>
                    <p class="car-side-desc">
                        Aplikasi ini mempermudah proses pengelolaan armada supercar, reservasi VIP test drive, 
                        katalog suku cadang performa tinggi, serta analitik operasional terpadu secara presisi, objektif, dan transparan.
                    </p>
                </div>

                <!-- Bottom: Copyright & Legal -->
                <div class="car-side-footer d-flex align-items-center justify-content-between">
                    <span>&copy; {{ date('Y') }} CLIMAX SPORT INDONESIA</span>
                    <span class="d-none d-md-inline"><i class="fa-solid fa-shield-halved text-danger me-1"></i> SSL 256-Bit Protected</span>
                </div>

            </div>

            <!-- ==========================================
                 RIGHT SIDE: Pure White Clean Login Form
            =========================================== -->
            <div class="col-12 col-lg-6 login-side-white">
                
                <div class="login-card-container">
                    
                    <!-- Title matching reference -->
                    <h1 class="login-main-title">Login</h1>
                    <p class="login-sub-title">CLIMAX SPORT</p>

                    <!-- Error & Status Alerts -->
                    @if(session('error'))
                        <div class="alert-error-box mb-4">
                            <i class="fa-solid fa-circle-exclamation fs-5"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="mb-4 p-3 rounded-3 d-flex align-items-center gap-2" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.9rem;">
                            <i class="fa-solid fa-circle-check fs-5 text-success"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    @if(isset($errors) && $errors->any())
                        <div class="alert-error-box mb-4">
                            <i class="fa-solid fa-circle-exclamation fs-5"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form action="{{ route('admin.login') }}" method="POST" id="adminLoginForm">
                        @csrf

                        <!-- Email Input -->
                        <div class="form-input-group">
                            <input type="email" 
                                   id="adminEmail" 
                                   name="email" 
                                   class="form-control-custom" 
                                   placeholder="admin@climaxsport.com" 
                                   value="{{ old('email', 'admin@climaxsport.com') }}" 
                                   required 
                                   autocomplete="email" 
                                   autofocus>
                        </div>

                        <!-- Password Input with Toggle Eye -->
                        <div class="form-input-group pwd-input-wrapper">
                            <input type="password" 
                                   id="adminPassword" 
                                   name="password" 
                                   class="form-control-custom" 
                                   placeholder="Password" 
                                   value="admin123" 
                                   required 
                                   autocomplete="current-password">
                            <button type="button" class="btn-toggle-eye" id="toggleEyeBtn" onclick="togglePasswordVisibility()" title="Tampilkan / Sembunyikan Password">
                                <i class="fa-regular fa-eye" id="toggleEyeIcon"></i>
                            </button>
                        </div>

                        <!-- Remember session hidden by default -->
                        <input type="hidden" name="remember" value="1">

                        <!-- Solid Red Login Button -->
                        <button type="submit" class="btn-login-submit" id="loginBtn">
                            <span>Login</span>
                        </button>

                        <!-- Forgot Your Password? Link -->
                        <div class="forgot-link-wrapper">
                            <a href="javascript:void(0)" onclick="handleForgotPassword()" class="btn-forgot-password">
                                Forgot Your Password?
                            </a>
                        </div>

                        <!-- Quick Fill Helper for Easy Admin Testing -->
                        <div class="quick-helper-box">
                            <div class="quick-helper-text">
                                <strong>Akun Bawaan:</strong>
                                <span>admin@climaxsport.com &bull; admin123</span>
                            </div>
                            <button type="button" class="btn-quick-fill" onclick="autoFillDefaultCredentials()">
                                Isi Cepat
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('adminPassword');
            const icon = document.getElementById('toggleEyeIcon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                pwdInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function autoFillDefaultCredentials() {
            document.getElementById('adminEmail').value = 'admin@climaxsport.com';
            document.getElementById('adminPassword').value = 'admin123';
            const btn = document.getElementById('loginBtn');
            btn.style.transform = 'scale(1.02)';
            setTimeout(() => {
                btn.style.transform = 'scale(1)';
            }, 200);
        }

        function handleForgotPassword() {
            alert("Informasi Pemulihan Akun:\n\nJika Anda lupa password administrator, Anda dapat mereset kredensial default dengan membuka URL '/setup-admin' pada browser Anda.\n\nEmail Default: admin@climaxsport.com\nPassword Default: admin123");
        }

        // Form submit state
        document.getElementById('adminLoginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> <span>Memproses Login...</span>';
            btn.style.opacity = '0.85';
            btn.style.pointerEvents = 'none';
        });

        // Auto-refresh token if page is revisited after long idle (>20 mins)
        let pageOpenedAt = Date.now();
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                if (Date.now() - pageOpenedAt > 20 * 60 * 1000) {
                    window.location.reload();
                }
            }
        });
    </script>

</body>
</html>
