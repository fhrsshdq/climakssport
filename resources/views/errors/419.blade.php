<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 - Sesi Kedaluwarsa | CLIMAX SPORT</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background-color: #0b0b0e;
            color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
        }

        .error-card {
            background: rgba(18, 18, 24, 0.95);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.9);
            max-width: 580px;
            width: 90%;
            position: relative;
            padding: 48px 40px;
            text-align: center;
        }

        .error-top-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #e30613, transparent);
            border-radius: 24px 24px 0 0;
        }

        .error-code {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(3.5rem, 8vw, 5.5rem);
            font-weight: 900;
            line-height: 1;
            letter-spacing: -2px;
            background: linear-gradient(135deg, #ffffff 0%, #cbd5e1 50%, #e30613 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .btn-reload {
            background: linear-gradient(135deg, #e30613 0%, #b3040e 100%);
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 1px;
            border-radius: 12px;
            border: none;
            padding: 14px 28px;
            box-shadow: 0 8px 24px rgba(227, 6, 19, 0.4);
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-reload:hover {
            background: linear-gradient(135deg, #ff1a27 0%, #c50510 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(227, 6, 19, 0.6);
        }

        .btn-home {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
            border-radius: 12px;
            padding: 14px 24px;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-home:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-top-line"></div>

        <div class="mb-3">
            <span class="badge px-3 py-2 text-uppercase" style="background: rgba(227,6,19,0.15); color: #ff6b72; border: 1px solid rgba(227,6,19,0.4); letter-spacing: 2px; font-size: 0.72rem; font-weight: 700;">
                <i class="fa-solid fa-clock-rotate-left me-1"></i> SECURITY TIMEOUT
            </span>
        </div>

        <div class="error-code">419</div>
        <h4 class="fw-bold text-white text-uppercase font-monospace mb-2" style="letter-spacing: 1px;">
            Sesi Telah Kedaluwarsa
        </h4>
        <p class="mb-4" style="color: #cbd5e1; font-size: 0.95rem; line-height: 1.6;">
            Halaman ini telah terbuka terlalu lama tanpa aktivitas sehingga token keamanan CSRF kedaluwarsa demi menjaga keamanan akun Anda.
        </p>

        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
            <a href="javascript:void(0)" onclick="window.location.reload(true)" class="btn-reload">
                <i class="fa-solid fa-arrows-rotate"></i> Muat Ulang &amp; Coba Lagi
            </a>
            <a href="{{ url('/admin/login') }}" class="btn-home">
                <i class="fa-solid fa-right-to-bracket"></i> Login Admin
            </a>
        </div>

        <div class="mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
            <small style="color: #94a3b8; font-size: 0.78rem;">
                <i class="fa-solid fa-shield-halved text-danger me-1"></i> CLIMAX SPORT Protected Security Gateway
            </small>
        </div>
    </div>
</body>
</html>
