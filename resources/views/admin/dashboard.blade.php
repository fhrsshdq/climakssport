@extends('admin.layout')

@section('title', 'Dashboard Overview')

@section('content')
<div class="container-fluid px-0 font-jakarta">

    <!-- 1. HEADER -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" style="margin-top: 8px;">
        <div>
            <h1 class="mb-1 text-dark fw-bold" style="font-size: 1.65rem; letter-spacing: -0.02em; color: #0f172a;">
                Dashboard Overview
            </h1>
            <p class="text-secondary mb-0" style="font-size: 0.875rem;">
                Ringkasan operasional showroom, servis, dan transaksi CLIMAX SPORT.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-white border fw-semibold d-inline-flex align-items-center gap-2"
               style="height: 40px; padding: 0 1rem; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; border-color: #e2e8f0 !important;">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>Lihat Showroom</span>
            </a>
            <a href="{{ route('admin.kendaraan.create') }}" class="btn btn-dark fw-semibold d-inline-flex align-items-center gap-2"
               style="height: 40px; padding: 0 1.15rem; border-radius: 8px; font-size: 0.85rem; background: #0f172a; border: none;">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Unit</span>
            </a>
        </div>
    </div>

    <!-- 2. 4 KPI CARDS (MONOCHROME & CLEAN) -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border rounded-3 p-3 h-100 bg-white" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary small fw-medium">Total Pendapatan</span>
                    <i class="bi bi-wallet2 text-secondary"></i>
                </div>
                <div class="fw-bold text-dark mb-1" style="font-size: 1.35rem; letter-spacing: -0.02em;">
                    Rp {{ number_format($kpi['total_pendapatan'] ?? 0, 0, ',', '.') }}
                </div>
                <small class="text-muted">{{ $kpi['total_transaksi'] ?? 0 }} transaksi lunas/tercatat</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border rounded-3 p-3 h-100 bg-white" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary small fw-medium">Total Unit Kendaraan</span>
                    <i class="bi bi-car-front text-secondary"></i>
                </div>
                <div class="fw-bold text-dark mb-1" style="font-size: 1.35rem; letter-spacing: -0.02em;">
                    {{ $kpi['total_kendaraan'] ?? 0 }} <span class="fs-6 fw-normal text-secondary">Unit</span>
                </div>
                <small class="text-muted">{{ $kpi['ready_stock'] ?? 0 }} Ready &middot; {{ $kpi['allocation_cbu'] ?? 0 }} CBU</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border rounded-3 p-3 h-100 bg-white" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary small fw-medium">Booking Service</span>
                    <i class="bi bi-wrench-adjustable text-secondary"></i>
                </div>
                <div class="fw-bold text-dark mb-1" style="font-size: 1.35rem; letter-spacing: -0.02em;">
                    {{ $kpi['total_booking'] ?? 0 }} <span class="fs-6 fw-normal text-secondary">Jadwal</span>
                </div>
                <small class="text-muted">{{ $kpi['total_test_drive'] ?? 0 }} reservasi test drive</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border rounded-3 p-3 h-100 bg-white" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary small fw-medium">Total Customer</span>
                    <i class="bi bi-people text-secondary"></i>
                </div>
                <div class="fw-bold text-dark mb-1" style="font-size: 1.35rem; letter-spacing: -0.02em;">
                    {{ $kpi['total_customer'] ?? 0 }} <span class="fs-6 fw-normal text-secondary">Akun</span>
                </div>
                <small class="text-muted">{{ $kpi['total_sparepart'] ?? 0 }} item sparepart terdaftar</small>
            </div>
        </div>
    </div>

    <!-- 3. CHART & RECENT ACTIVITY -->
    <div class="row g-3 mb-4">
        <!-- Grafik Tren Bulanan -->
        <div class="col-12 col-lg-8">
            <div class="card border rounded-3 p-4 h-100 bg-white" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Tren Transaksi &amp; Kunjungan {{ date('Y') }}</h6>
                        <small class="text-muted">Data real-time bulanan berdasarkan transaksi lunas &amp; booking masuk</small>
                    </div>
                </div>
                <div style="height: 290px; position: relative;">
                    <canvas id="dashboardTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="col-12 col-lg-4">
            <div class="card border rounded-3 p-4 h-100 bg-white d-flex flex-column justify-content-between" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark mb-0">Booking Service Terbaru</h6>
                        <a href="{{ route('admin.booking-service.index') }}" class="text-decoration-none small fw-semibold text-dark">Lihat Semua &rarr;</a>
                    </div>

                    @forelse($recent_bookings as $bk)
                        <div class="py-2 border-bottom" style="border-color: #f1f5f9 !important;">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fw-semibold text-dark small">{{ $bk->customer->name ?? 'Customer' }}</span>
                                <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $bk->status }}</span>
                            </div>
                            <small class="text-muted d-block">
                                {{ $bk->schedule_date ? \Carbon\Carbon::parse($bk->schedule_date)->format('d M Y') : '-' }} &middot; {{ $bk->schedule_time ?? '-' }} WIB
                            </small>
                        </div>
                    @empty
                        <div class="text-center text-muted small py-5">
                            Belum ada booking service terbaru.
                        </div>
                    @endforelse
                </div>

                <div class="pt-3 mt-3 border-top" style="border-color: #f1f5f9 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold text-dark mb-0 small text-uppercase" style="letter-spacing: 0.04em;">Transaksi Terbaru</h6>
                        <a href="{{ route('admin.transaksi.index') }}" class="text-decoration-none small fw-semibold text-dark">Lihat &rarr;</a>
                    </div>
                    @forelse($recent_transaksi->take(3) as $trx)
                        <div class="d-flex align-items-center justify-content-between py-1.5 small">
                            <span class="text-dark fw-medium text-truncate" style="max-width: 150px;">#{{ $trx->invoice_number ?? $trx->id }}</span>
                            <span class="fw-bold text-dark">Rp {{ number_format($trx->total_amount ?? 0, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="text-muted small">Belum ada transaksi tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('dashboardTrendChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Penjualan (Miliar Rp)',
                    data: @json($monthlySales ?? array_fill(0, 12, 0)),
                    borderColor: '#0f172a',
                    backgroundColor: 'rgba(15, 23, 42, 0.06)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: '#0f172a',
                    yAxisID: 'y'
                },
                {
                    label: 'Booking & Test Drive',
                    data: @json($monthlyVisits ?? array_fill(0, 12, 0)),
                    borderColor: '#94a3b8',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    borderDash: [4, 4],
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: '#94a3b8',
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    align: 'end',
                    labels: { boxWidth: 10, usePointStyle: true, color: '#475569', font: { size: 12 } }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } },
                y: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { color: '#64748b', font: { size: 11 } }
                },
                y1: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 }
                }
            }
        }
    });
});
</script>
@endsection
