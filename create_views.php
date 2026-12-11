<?php
// create_views.php
$views = [
    'admin/layout.blade.php' => <<<EOT
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Climax Sport - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 10px; }
        .sidebar a:hover { color: white; background: #495057; }
    </style>
</head>
<body>
    <div class="d-flex">
        <div class="sidebar p-3" style="width: 250px;">
            <h4>Climax Admin</h4>
            <hr>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="#">Kendaraan</a>
            <a href="#">Sparepart</a>
            <a href="#">Transaksi</a>
            <a href="#">Test Drive</a>
            <a href="#">Booking Service</a>
            <hr>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Logout</button>
            </form>
        </div>
        <div class="flex-grow-1 p-4">
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
EOT,
    'admin/dashboard.blade.php' => <<<EOT
@extends('admin.layout')

@section('content')
<h2>Dashboard</h2>
<div class="row mt-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Kendaraan</h5>
                <h3>{{ \$kpi['total_kendaraan'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Sparepart</h5>
                <h3>{{ \$kpi['total_sparepart'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Customer</h5>
                <h3>{{ \$kpi['total_customer'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-danger shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Total Pendapatan</h5>
                <h3>Rp {{ number_format(\$kpi['total_pendapatan'], 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection
EOT,
    'admin/auth/login.blade.php' => <<<EOT
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Climax Sport</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow border-0" style="width: 400px; border-radius: 15px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4 fw-bold">Admin Panel</h3>
            @if(\$errors->any())
                <div class="alert alert-danger">{{ \$errors->first() }}</div>
            @endif
            <form action="{{ route('admin.login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-2">Login to Dashboard</button>
            </form>
        </div>
    </div>
</body>
</html>
EOT,
    'customer/layout.blade.php' => <<<EOT
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Climax Sport - Premium Car Dealer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; color: #fff !important; }
        .navbar { background-color: #1a1a1a !important; }
        .nav-link { color: #ccc !important; transition: 0.3s; }
        .nav-link:hover { color: #fff !important; }
        .hero { 
            background: linear-gradient(135deg, rgba(31,28,44,0.9), rgba(146,141,171,0.9)), url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; 
            color: white; padding: 120px 0; text-align: center; 
        }
        .card { transition: transform 0.3s ease, box-shadow 0.3s ease; border-radius: 12px; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .btn-primary { background-color: #e63946; border: none; padding: 10px 25px; border-radius: 30px; font-weight: 600; transition: 0.3s; }
        .btn-primary:hover { background-color: #d62828; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg py-3 sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">CLIMAX SPORT</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#">Katalog Mobil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Sparepart</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Booking Service</a></li>
                    @auth('customer')
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light ms-lg-3 mt-2 mt-lg-0 rounded-pill px-4">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="btn btn-primary ms-lg-3 mt-2 mt-lg-0 px-4" href="{{ route('login') }}">Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    @yield('content')
    
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Climax Sport. All rights reserved.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
EOT,
    'customer/home.blade.php' => <<<EOT
@extends('customer.layout')

@section('content')
<div class="hero">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Drive Your Dream Today</h1>
        <p class="lead mb-4">Temukan kendaraan premium dan layanan purna jual terbaik hanya di Climax Sport.</p>
        <a href="#" class="btn btn-primary shadow-lg">Jelajahi Katalog</a>
    </div>
</div>
<div class="container mt-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Layanan Kami</h2>
        <p class="text-muted">Solusi lengkap untuk kebutuhan otomotif Anda.</p>
    </div>
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card p-5 shadow-sm border-0 h-100 bg-white">
                <div class="mb-3">
                    <img src="https://cdn-icons-png.flaticon.com/512/3204/3204044.png" width="64" alt="Test Drive">
                </div>
                <h5 class="fw-bold">Test Drive</h5>
                <p class="text-muted">Rasakan pengalaman berkendara sebelum membeli. Reservasi mudah dengan sales profesional kami.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-5 shadow-sm border-0 h-100 bg-white">
                <div class="mb-3">
                    <img src="https://cdn-icons-png.flaticon.com/512/1005/1005141.png" width="64" alt="Sparepart">
                </div>
                <h5 class="fw-bold">Sparepart Asli</h5>
                <p class="text-muted">Suku cadang terjamin kualitasnya untuk performa maksimal. Belanja online dan dapatkan invoice langsung.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-5 shadow-sm border-0 h-100 bg-white">
                <div class="mb-3">
                    <img src="https://cdn-icons-png.flaticon.com/512/4608/4608511.png" width="64" alt="Service">
                </div>
                <h5 class="fw-bold">Booking Service</h5>
                <p class="text-muted">Perawatan kendaraan dengan teknisi ahli. Pilih jadwal yang sesuai dengan waktu Anda.</p>
            </div>
        </div>
    </div>
</div>
@endsection
EOT,
    'customer/auth/login.blade.php' => <<<EOT
@extends('customer.layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 fw-bold">Selamat Datang</h3>
                    @if(\$errors->any())
                        <div class="alert alert-danger">{{ \$errors->first() }}</div>
                    @endif
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>
                        <div class="mt-4 text-center">
                            <p class="text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-primary">Daftar di sini</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
EOT,
    'customer/auth/register.blade.php' => <<<EOT
@extends('customer.layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4 fw-bold">Daftar Akun Baru</h3>
                    @if(\$errors->any())
                        <div class="alert alert-danger">{{ \$errors->first() }}</div>
                    @endif
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Telepon</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Alamat</label>
                            <textarea name="address" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Daftar Sekarang</button>
                        <div class="mt-4 text-center">
                            <p class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-primary">Login di sini</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
EOT,
];

foreach ($views as $path => $content) {
    $fullPath = __DIR__ . '/resources/views/' . $path;
    $dir = dirname($fullPath);
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    file_put_contents($fullPath, $content);
}
echo "Views created successfully.\n";
