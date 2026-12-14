@extends('admin.layout')

@section('title', 'Dashboard Overview')

@section('content')
@php
    $role = $adminRole ?? (auth()->user()->admin_role ?? 'superadmin');
    $subtitle = match ($role) {
        'showroom'     => 'Ringkasan inventaris kendaraan, brand resmi, dan jadwal Test Drive / Viewing.',
        'suku_cadang'  => 'Ringkasan stok sparepart CBU, paket perawatan, dan antrean Service Clinic.',
        'administrasi' => 'Ringkasan pendapatan lunas, verifikasi transaksi, data customer VIP, dan tim sales.',
        'owner'        => 'Ringkasan eksekutif pendapatan dan performa penjualan CLIMAX SPORT.',
        default        => 'Ringkasan operasional showroom, servis, dan transaksi CLIMAX SPORT.',
    };
@endphp

<style>
    .dash-kpi-card {
        padding: 1rem 1.1rem !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
    }
    .dash-kpi-title {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        line-height: 1.3;
    }
    .dash-kpi-value {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.02em;
        line-height: 1.3;
        white-space: nowrap;
    }
    .dash-kpi-value-currency {
        font-size: 1.02rem;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.025em;
        line-height: 1.3;
        white-space: nowrap;
    }
    .dash-kpi-unit {
        font-size: 0.8rem;
        font-weight: 500;
        color: #64748b;
        margin-left: 2px;
    }
    .dash-kpi-sub {
        font-size: 0.72rem;
        color: #94a3b8;
        line-height: 1.35;
        display: block;
    }
</style>

<div class="container-fluid px-0 font-jakarta">

    <!-- 1. HEADER -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" style="margin-top: 4px;">
        <div>
            <h1 class="mb-1 text-dark fw-bold" style="font-size: 1.4rem; letter-spacing: -0.02em; color: #0f172a;">
                Dashboard Overview
            </h1>
            <p class="text-secondary mb-0" style="font-size: 0.82rem;">
                {{ $subtitle }}
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-white border fw-semibold d-inline-flex align-items-center gap-2"
               style="height: 40px; padding: 0 1rem; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; border-color: #e2e8f0 !important;">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>Lihat Showroom</span>
            </a>

            @if(in_array($role, ['superadmin', 'showroom'], true))
                <a href="{{ route('admin.kendaraan.create') }}" class="btn btn-dark fw-semibold d-inline-flex align-items-center gap-2"
                   style="height: 40px; padding: 0 1.15rem; border-radius: 8px; font-size: 0.85rem; background: #0f172a; border: none;">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Unit</span>
                </a>
            @elseif($role === 'suku_cadang')
                <a href="{{ route('admin.sparepart.create') }}" class="btn btn-dark fw-semibold d-inline-flex align-items-center gap-2"
                   style="height: 40px; padding: 0 1.15rem; border-radius: 8px; font-size: 0.85rem; background: #0f172a; border: none;">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Sparepart</span>
                </a>
            @endif
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- VIEW 1: SHOWROOM ROLE DASHBOARD                                       --}}
    {{-- ===================================================================== --}}
    @if($role === 'showroom')
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Unit Kendaraan</span>
                        <i class="bi bi-car-front text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['total_kendaraan'] ?? 0 }}<span class="dash-kpi-unit">Unit</span></div>
                    <span class="dash-kpi-sub">{{ $kpi['ready_stock'] ?? 0 }} Ready &middot; {{ $kpi['allocation_cbu'] ?? 0 }} CBU</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Brand Resmi</span>
                        <i class="bi bi-award text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['total_brands'] ?? 0 }}<span class="dash-kpi-unit">Brand</span></div>
                    <span class="dash-kpi-sub">Katalog showroom aktif</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Test Drive Pending</span>
                        <i class="bi bi-hourglass-split text-warning flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['pending_test_drive'] ?? 0 }}<span class="dash-kpi-unit">Antrean</span></div>
                    <span class="dash-kpi-sub">Menunggu konfirmasi showroom</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Test Drive Disetujui</span>
                        <i class="bi bi-check2-circle text-success flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['completed_test_drive'] ?? 0 }}<span class="dash-kpi-unit">Jadwal</span></div>
                    <span class="dash-kpi-sub">Dari {{ $kpi['total_test_drive'] ?? 0 }} total pengajuan</span>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <!-- Daftar Unit Kendaraan Terbaru -->
            <div class="col-12 col-lg-7">
                <div class="card border rounded-3 p-4 h-100 bg-white" style="border-color: #e2e8f0 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark mb-0">Unit Kendaraan Terbaru</h6>
                        <a href="{{ route('admin.kendaraan.index') }}" class="text-decoration-none small fw-semibold text-dark">Kelola Semua &rarr;</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-muted">
                                    <th>Unit</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($featuredCars as $car)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2.5">
                                                <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="rounded-2 object-fit-cover flex-shrink-0" style="width: 52px; height: 36px;">
                                                <div>
                                                    <div class="fw-semibold text-dark small">{{ \App\Models\Transaksi::formatVehicleName($car) }}</div>
                                                    <small class="text-muted font-monospace">{{ $car->year }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="small text-muted">{{ $car->kategori->name ?? '-' }}</td>
                                        <td><span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $car->status ?? 'Available' }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.kendaraan.edit', $car->id) }}" class="btn btn-sm btn-outline-dark py-0.5 px-2" style="font-size: 0.75rem;">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted small py-4">Belum ada unit kendaraan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Jadwal Test Drive Terbaru -->
            <div class="col-12 col-lg-5">
                <div class="card border rounded-3 p-4 h-100 bg-white" style="border-color: #e2e8f0 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark mb-0">Jadwal Test Drive &amp; Viewing Terbaru</h6>
                        <a href="{{ route('admin.test-drive.index') }}" class="text-decoration-none small fw-semibold text-dark">Lihat Semua &rarr;</a>
                    </div>
                    @forelse($recent_test_drives as $td)
                        <div class="py-2.5 border-bottom" style="border-color: #f1f5f9 !important;">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-semibold text-dark small">{{ $td->customer->name ?? 'Customer' }}</span>
                                <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $td->status ?? 'Pending' }}</span>
                            </div>
                            <div class="small text-dark">{{ $td->kendaraan ? \App\Models\Transaksi::formatVehicleName($td->kendaraan) : 'Supercar Unit' }}</div>
                            <small class="text-muted">
                                {{ $td->schedule_date ? \Carbon\Carbon::parse($td->schedule_date)->format('d M Y') : '-' }}
                                @if($td->schedule_time) &middot; {{ $td->schedule_time }} @endif
                            </small>
                        </div>
                    @empty
                        <div class="text-center text-muted small py-5">Belum ada jadwal test drive terbaru.</div>
                    @endforelse
                </div>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- VIEW 2: SUKU CADANG & BENGKEL ROLE DASHBOARD                          --}}
    {{-- ===================================================================== --}}
    @elseif($role === 'suku_cadang')
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Item Sparepart</span>
                        <i class="bi bi-box-seam text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['total_sparepart'] ?? 0 }}<span class="dash-kpi-unit">Item</span></div>
                    <span class="dash-kpi-sub">Katalog suku cadang CBU</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Stok Sparepart Menipis</span>
                        <i class="bi bi-exclamation-triangle text-danger flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value text-danger mb-1">{{ $kpi['low_stock_sparepart'] ?? 0 }}<span class="dash-kpi-unit">Item</span></div>
                    <span class="dash-kpi-sub">Stok &le; 5 unit perlu restock</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Paket Service</span>
                        <i class="bi bi-wrench-adjustable-circle text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['total_paket_service'] ?? 0 }}<span class="dash-kpi-unit">Paket</span></div>
                    <span class="dash-kpi-sub">Layanan Service Clinic aktif</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Booking Service Aktif</span>
                        <i class="bi bi-calendar-check text-primary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['active_booking'] ?? 0 }}<span class="dash-kpi-unit">Jadwal</span></div>
                    <span class="dash-kpi-sub">Dari {{ $kpi['total_booking'] ?? 0 }} total riwayat servis</span>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <!-- Jadwal Booking Service Terbaru -->
            <div class="col-12 col-lg-6">
                <div class="card border rounded-3 p-4 h-100 bg-white" style="border-color: #e2e8f0 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark mb-0">Jadwal Booking Service Terbaru</h6>
                        <a href="{{ route('admin.booking-service.index') }}" class="text-decoration-none small fw-semibold text-dark">Kelola Antrean &rarr;</a>
                    </div>
                    @forelse($recent_bookings as $bk)
                        <div class="py-2.5 border-bottom" style="border-color: #f1f5f9 !important;">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-semibold text-dark small">{{ $bk->customer->name ?? 'Customer' }} &mdash; {{ $bk->vehicle_display_name }}</span>
                                <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $bk->status }}</span>
                            </div>
                            <div class="small text-muted">
                                {{ $bk->jenisService->name ?? 'Konsultasi / Custom Service' }} &middot;
                                {{ $bk->schedule_date ? \Carbon\Carbon::parse($bk->schedule_date)->format('d M Y') : '-' }} ({{ $bk->schedule_time ?? '-' }} WIB)
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted small py-5">Belum ada jadwal booking service.</div>
                    @endforelse
                </div>
            </div>

            <!-- Daftar Sparepart Terbaru -->
            <div class="col-12 col-lg-6">
                <div class="card border rounded-3 p-4 h-100 bg-white" style="border-color: #e2e8f0 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark mb-0">Daftar Sparepart Terbaru</h6>
                        <a href="{{ route('admin.sparepart.index') }}" class="text-decoration-none small fw-semibold text-dark">Lihat Semua &rarr;</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-muted">
                                    <th>Sparepart</th>
                                    <th>Stok</th>
                                    <th class="text-end">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_spareparts as $sp)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark small">{{ $sp->name }}</div>
                                            <small class="text-muted">{{ $sp->kategori->name ?? 'OEM Part' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge {{ ($sp->stock ?? 0) <= 5 ? 'bg-danger' : 'bg-light text-dark border' }}" style="font-size: 0.7rem;">
                                                {{ $sp->stock ?? 0 }} pcs
                                            </span>
                                        </td>
                                        <td class="text-end fw-semibold small font-monospace">Rp {{ number_format($sp->price ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted small py-4">Belum ada data sparepart.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- VIEW 3: ADMINISTRASI & KEUANGAN ROLE DASHBOARD                        --}}
    {{-- ===================================================================== --}}
    @elseif($role === 'administrasi')
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Pendapatan Lunas</span>
                        <i class="bi bi-wallet2 text-success flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value-currency mb-1">Rp {{ number_format($kpi['total_pendapatan'] ?? 0, 0, ',', '.') }}</div>
                    <span class="dash-kpi-sub">{{ $kpi['total_transaksi'] ?? 0 }} total transaksi tercatat</span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Menunggu Verifikasi</span>
                        <i class="bi bi-clock-history text-warning flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value text-danger mb-1">{{ $kpi['pending_transaksi'] ?? 0 }}<span class="dash-kpi-unit">Invoice</span></div>
                    <span class="dash-kpi-sub">Perlu verifikasi pembayaran</span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Customer &amp; VIP</span>
                        <i class="bi bi-people text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['total_customer'] ?? 0 }}<span class="dash-kpi-unit">Akun</span></div>
                    <span class="dash-kpi-sub">{{ $kpi['vip_customer'] ?? 0 }} Member VIP aktif</span>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Tim Sales Aktif</span>
                        <i class="bi bi-person-badge text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">{{ $kpi['active_sales'] ?? 0 }}<span class="dash-kpi-unit">Sales</span></div>
                    <span class="dash-kpi-sub">Executive pendamping aktif</span>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-lg-7">
                <div class="card border rounded-3 p-4 h-100 bg-white" style="border-color: #e2e8f0 !important;">
                    <div class="mb-3">
                        <h6 class="fw-bold text-dark mb-0">Tren Transaksi Penjualan {{ date('Y') }}</h6>
                        <small class="text-muted">Akumulasi pendapatan lunas bulanan (Miliar Rp)</small>
                    </div>
                    <div style="height: 280px; position: relative;">
                        <canvas id="dashboardTrendChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="card border rounded-3 p-4 h-100 bg-white" style="border-color: #e2e8f0 !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold text-dark mb-0">Daftar Transaksi Terbaru</h6>
                        <a href="{{ route('admin.transaksi.index') }}" class="text-decoration-none small fw-semibold text-dark">Lihat Semua &rarr;</a>
                    </div>
                    @forelse($recent_transaksi as $trx)
                        <a href="{{ route('admin.transaksi.show', $trx->id) }}" class="d-block py-2.5 border-bottom text-decoration-none" style="border-color: #f1f5f9 !important;">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span class="fw-bold text-dark font-monospace small">#{{ $trx->invoice_number ?? $trx->id }}</span>
                                <span class="badge {{ $trx->status === 'Lunas' ? 'bg-success' : ($trx->status === 'Dibatalkan' ? 'bg-danger' : 'bg-warning text-dark') }}" style="font-size: 0.66rem;">{{ $trx->status }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-1">
                                <small class="text-muted">{{ $trx->customer->name ?? 'Guest' }}</small>
                                <span class="fw-bold text-danger small font-monospace">Rp {{ number_format($trx->total_amount ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="text-center text-muted small py-5">Belum ada transaksi tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- VIEW 3B: OWNER EXECUTIVE REVENUE DASHBOARD (INTERAKTIF & RAPI)        --}}
    {{-- ===================================================================== --}}
    @elseif($role === 'owner')
        <style>
            .owner-kpi-card {
                cursor: pointer;
                transition: all 0.2s ease;
                border: 1.5px solid #e2e8f0 !important;
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            }
            .owner-kpi-card:hover {
                border-color: #94a3b8 !important;
                transform: translateY(-2px);
                box-shadow: 0 6px 18px rgba(15, 23, 42, 0.07);
            }
            .owner-kpi-card.is-selected {
                border: 2px solid #0f172a !important;
                background: #f8fafc !important;
                box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
            }
            .owner-kpi-title {
                font-size: 0.78rem;
                font-weight: 600;
                color: #64748b;
                line-height: 1.3;
            }
            .owner-kpi-amount {
                font-size: 1.02rem;
                font-weight: 700;
                color: #0f172a;
                letter-spacing: -0.025em;
                line-height: 1.3;
                white-space: nowrap;
            }
            .owner-kpi-sub {
                font-size: 0.72rem;
                color: #94a3b8;
            }
        </style>

        <!-- 4 Executive Revenue KPI Cards (Klik untuk ganti grafik & filter tabel) -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 p-3 h-100 bg-white owner-kpi-card is-selected" data-rev-mode="all" onclick="selectOwnerRevenueChart('all', this)">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="owner-kpi-title text-truncate">Total Pendapatan</span>
                        <i class="bi bi-wallet2 text-dark flex-shrink-0"></i>
                    </div>
                    <div class="owner-kpi-amount mb-1">
                        Rp {{ number_format($ownerRevenue['total_revenue'] ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="owner-kpi-sub">{{ $ownerRevenue['total_paid_count'] ?? 0 }} transaksi lunas</span>
                        <span class="owner-kpi-sub text-dark fw-semibold"><i class="bi bi-graph-up-arrow"></i></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 p-3 h-100 bg-white owner-kpi-card" data-rev-mode="car" onclick="selectOwnerRevenueChart('car', this)">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="owner-kpi-title text-truncate">Penjualan Unit Mobil</span>
                        <i class="bi bi-car-front-fill text-danger flex-shrink-0"></i>
                    </div>
                    <div class="owner-kpi-amount mb-1">
                        Rp {{ number_format($ownerRevenue['car_revenue'] ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="owner-kpi-sub">{{ $ownerRevenue['car_count'] ?? 0 }} transaksi unit lunas</span>
                        <span class="owner-kpi-sub text-danger fw-semibold"><i class="bi bi-graph-up-arrow"></i></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 p-3 h-100 bg-white owner-kpi-card" data-rev-mode="sparepart" onclick="selectOwnerRevenueChart('sparepart', this)">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="owner-kpi-title text-truncate">Penjualan Sparepart</span>
                        <i class="bi bi-box-seam-fill text-warning flex-shrink-0"></i>
                    </div>
                    <div class="owner-kpi-amount mb-1">
                        Rp {{ number_format($ownerRevenue['sparepart_revenue'] ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="owner-kpi-sub">{{ $ownerRevenue['sparepart_count'] ?? 0 }} order sparepart lunas</span>
                        <span class="owner-kpi-sub text-warning fw-semibold"><i class="bi bi-graph-up-arrow"></i></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 p-3 h-100 bg-white owner-kpi-card" data-rev-mode="service" onclick="selectOwnerRevenueChart('service', this)">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="owner-kpi-title text-truncate">Layanan Bengkel / Service</span>
                        <i class="bi bi-tools text-primary flex-shrink-0"></i>
                    </div>
                    <div class="owner-kpi-amount mb-1">
                        Rp {{ number_format($ownerRevenue['service_revenue'] ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="owner-kpi-sub">{{ $ownerRevenue['service_count'] ?? 0 }} servis selesai / lunas</span>
                        <span class="owner-kpi-sub text-primary fw-semibold"><i class="bi bi-graph-up-arrow"></i></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full-Width Dominant Revenue Chart (Berubah dinamis saat kartu KPI diklik) -->
        <div class="card border rounded-3 p-4 mb-4 bg-white" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0" id="ownerChartTitle">Grafik Tren Pendapatan Keseluruhan {{ date('Y') }}</h5>
                    <small class="text-muted" id="ownerChartSubtitle">Klik salah satu kartu KPI di atas untuk memfokuskan grafik per lini bisnis (dalam Miliar Rp)</small>
                </div>
                <button type="button" id="toggleOwnerReportBtn" onclick="toggleOwnerFullReport()" class="btn btn-sm btn-outline-dark fw-semibold px-3 d-inline-flex align-items-center gap-1">
                    <span>Laporan Transaksi Lengkap</span>
                    <i class="bi bi-chevron-down" id="toggleOwnerReportIcon"></i>
                </button>
            </div>
            <div style="height: 350px; position: relative;">
                <canvas id="dashboardTrendChart"></canvas>
            </div>
        </div>

        <!-- Laporan Transaksi Lengkap (Muncul di bawah grafik saat tombol diklik) -->
        <div id="ownerFullReportSection" class="card border rounded-3 bg-white overflow-hidden {{ request()->boolean('laporan') ? '' : 'd-none' }}" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
            <div class="card-header bg-white py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom">
                <div>
                    <h6 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-bar-graph me-1.5 text-dark"></i>Laporan Transaksi Lunas Lengkap</h6>
                    <small class="text-muted" id="ownerTableSubtitle">Menampilkan seluruh kategori pembayaran lunas</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary fw-semibold px-3">
                        <i class="bi bi-printer me-1"></i>Cetak
                    </button>
                    <button type="button" onclick="toggleOwnerFullReport(false)" class="btn btn-sm btn-light border fw-semibold px-2.5" title="Tutup Laporan">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Filter Bar Laporan -->
            <div class="px-4 py-3 bg-light bg-opacity-50 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex flex-wrap align-items-center gap-1.5" id="ownerReportCatPills">
                    <button type="button" class="btn btn-sm btn-dark fw-semibold px-3 owner-cat-pill" data-cat="all" onclick="setOwnerReportCategory('all')">Semua</button>
                    <button type="button" class="btn btn-sm btn-white bg-white border text-dark fw-semibold px-3 owner-cat-pill" data-cat="car" onclick="setOwnerReportCategory('car')">Unit Mobil</button>
                    <button type="button" class="btn btn-sm btn-white bg-white border text-dark fw-semibold px-3 owner-cat-pill" data-cat="sparepart" onclick="setOwnerReportCategory('sparepart')">Sparepart</button>
                    <button type="button" class="btn btn-sm btn-white bg-white border text-dark fw-semibold px-3 owner-cat-pill" data-cat="service" onclick="setOwnerReportCategory('service')">Service Clinic</button>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="ownerReportMonthFilter" class="form-select form-select-sm" style="width: 150px;" onchange="applyOwnerReportFilters()">
                        <option value="all">Semua Bulan</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                    <input type="text" id="ownerReportSearch" class="form-control form-control-sm" style="width: 210px;" placeholder="Cari invoice / customer..." oninput="applyOwnerReportFilters()">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th class="ps-4">Nomor Invoice</th>
                            <th>Customer</th>
                            <th>Kategori &amp; Item</th>
                            <th>Metode</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-end pe-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody id="ownerPaidTxBody">
                        @forelse($recent_paid_transaksi as $ptx)
                            @php
                                $rcat = $ptx->revenue_category ?? 'other';
                                $catBadge = match ($rcat) {
                                    'car'       => ['label' => 'Unit Mobil',     'class' => 'bg-dark text-white'],
                                    'sparepart' => ['label' => 'Sparepart',      'class' => 'bg-warning text-dark'],
                                    'service'   => ['label' => 'Service Clinic', 'class' => 'bg-primary text-white'],
                                    default     => ['label' => 'Transaksi',      'class' => 'bg-secondary text-white'],
                                };
                                $itemDesc = '-';
                                if ($rcat === 'car') {
                                    $carObj = $ptx->kendaraan ?: $ptx->resolveKendaraan();
                                    $itemDesc = $carObj ? \App\Models\Transaksi::formatVehicleName($carObj) : \Illuminate\Support\Str::limit((string) ($ptx->notes ?? 'Unit Supercar'), 45);
                                } elseif ($rcat === 'sparepart') {
                                    $firstPart = $ptx->details->firstWhere('sparepart_id', '!=', null)?->sparepart;
                                    $itemDesc = $firstPart ? $firstPart->name : \Illuminate\Support\Str::limit((string) ($ptx->notes ?? 'Sparepart CBU'), 45);
                                } elseif ($rcat === 'service') {
                                    $itemDesc = $ptx->bookingService?->jenisService?->name ?? \Illuminate\Support\Str::limit((string) ($ptx->notes ?? 'Service Clinic'), 45);
                                }
                                $txMonth = $ptx->created_at ? (int) $ptx->created_at->format('n') : 0;
                                $searchHaystack = strtolower(($ptx->invoice_number ?? '') . ' ' . ($ptx->customer->name ?? '') . ' ' . $itemDesc . ' ' . ($ptx->payment_method ?? ''));
                            @endphp
                            <tr class="owner-tx-row"
                                data-tx-cat="{{ $rcat }}"
                                data-tx-month="{{ $txMonth }}"
                                data-tx-amount="{{ (float) ($ptx->total_amount ?? 0) }}"
                                data-tx-search="{{ $searchHaystack }}">
                                <td class="ps-4 font-monospace fw-bold text-dark small">#{{ $ptx->invoice_number ?? 'INV-'.$ptx->id }}</td>
                                <td class="small fw-semibold text-dark">{{ $ptx->customer->name ?? 'Guest' }}</td>
                                <td>
                                    <span class="badge {{ $catBadge['class'] }} me-1" style="font-size: 0.66rem;">{{ $catBadge['label'] }}</span>
                                    <span class="small text-secondary">{{ $itemDesc }}</span>
                                </td>
                                <td class="small text-muted">{{ $ptx->payment_method ?? '-' }}</td>
                                <td class="text-end fw-bold font-monospace text-dark small">
                                    Rp {{ number_format($ptx->total_amount ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="text-end pe-4 small text-muted font-monospace">
                                    {{ \Carbon\Carbon::parse($ptx->created_at)->format('d M Y, H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted small py-5">Belum ada transaksi lunas tercatat.</td>
                            </tr>
                        @endforelse
                        <tr id="ownerTxEmptyFilterRow" class="d-none">
                            <td colspan="6" class="text-center text-muted small py-4">Tidak ada transaksi lunas yang sesuai filter.</td>
                        </tr>
                    </tbody>
                    <tfoot class="table-light border-top">
                        <tr>
                            <td colspan="4" class="ps-4 py-3 small fw-bold text-dark">
                                Total Pendapatan Terfilter (<span id="ownerReportFilteredCount">{{ $recent_paid_transaksi->count() }}</span> transaksi)
                            </td>
                            <td class="text-end py-3 fw-bold font-monospace text-dark" id="ownerReportFilteredTotal">
                                Rp {{ number_format($recent_paid_transaksi->sum('total_amount'), 0, ',', '.') }}
                            </td>
                            <td class="pe-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    {{-- ===================================================================== --}}
    {{-- VIEW 4: SUPERADMIN GLOBAL DASHBOARD                                   --}}
    {{-- ===================================================================== --}}
    @else
        <!-- 2. 4 KPI CARDS (MONOCHROME & CLEAN) -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Pendapatan</span>
                        <i class="bi bi-wallet2 text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value-currency mb-1">
                        Rp {{ number_format($kpi['total_pendapatan'] ?? 0, 0, ',', '.') }}
                    </div>
                    <span class="dash-kpi-sub">{{ $kpi['total_transaksi'] ?? 0 }} transaksi lunas/tercatat</span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Unit Kendaraan</span>
                        <i class="bi bi-car-front text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">
                        {{ $kpi['total_kendaraan'] ?? 0 }}<span class="dash-kpi-unit">Unit</span>
                    </div>
                    <span class="dash-kpi-sub">{{ $kpi['ready_stock'] ?? 0 }} Ready &middot; {{ $kpi['allocation_cbu'] ?? 0 }} CBU</span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Booking Service</span>
                        <i class="bi bi-wrench-adjustable text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">
                        {{ $kpi['total_booking'] ?? 0 }}<span class="dash-kpi-unit">Jadwal</span>
                    </div>
                    <span class="dash-kpi-sub">{{ $kpi['total_test_drive'] ?? 0 }} reservasi test drive</span>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card rounded-3 h-100 bg-white dash-kpi-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="dash-kpi-title text-truncate">Total Customer</span>
                        <i class="bi bi-people text-secondary flex-shrink-0"></i>
                    </div>
                    <div class="dash-kpi-value mb-1">
                        {{ $kpi['total_customer'] ?? 0 }}<span class="dash-kpi-unit">Akun</span>
                    </div>
                    <span class="dash-kpi-sub">{{ $kpi['total_sparepart'] ?? 0 }} item sparepart terdaftar</span>
                </div>
            </div>
        </div>

        <!-- 3. CHART & RECENT ACTIVITY -->
        <div class="row g-3 mb-4">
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

            <div class="col-12 col-lg-4">
                <div class="card border rounded-3 p-4 h-100 bg-white d-flex flex-column justify-content-between" style="border-color: #e2e8f0 !important; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="fw-bold text-dark mb-0">Booking Service Terbaru</h6>
                            <a href="{{ route('admin.booking-service.index') }}" class="text-decoration-none small fw-semibold text-dark">Lihat Semua &rarr;</a>
                        </div>

                        @forelse($recent_bookings->take(4) as $bk)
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
    @endif

</div>

@if(in_array($role, ['owner', 'superadmin', 'administrasi'], true))
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('dashboardTrendChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const datasets = [
        @if($role === 'owner')
        {
            label: 'Total Pendapatan (Miliar Rp)',
            data: @json($monthlySales ?? array_fill(0, 12, 0)),
            borderColor: '#0f172a',
            backgroundColor: 'rgba(15, 23, 42, 0.08)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.35,
            pointRadius: 3.5,
            pointBackgroundColor: '#0f172a',
            yAxisID: 'y'
        },
        {
            label: 'Unit Mobil (Miliar Rp)',
            data: @json($monthlyCarSales ?? array_fill(0, 12, 0)),
            borderColor: '#dc2626',
            backgroundColor: 'transparent',
            borderWidth: 2,
            borderDash: [5, 4],
            tension: 0.35,
            pointRadius: 3,
            pointBackgroundColor: '#dc2626',
            yAxisID: 'y'
        },
        {
            label: 'Sparepart & Servis (Miliar Rp)',
            data: @json($monthlyPartsServiceSales ?? array_fill(0, 12, 0)),
            borderColor: '#ca8a04',
            backgroundColor: 'transparent',
            borderWidth: 2,
            tension: 0.35,
            pointRadius: 3,
            pointBackgroundColor: '#ca8a04',
            yAxisID: 'y'
        }
        @else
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
        }
        @endif
    ];
    @if(!in_array($role, ['administrasi', 'owner'], true))
    datasets.push({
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
    });
    @endif

    const chartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: datasets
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
                }
                @if(!in_array($role, ['administrasi', 'owner'], true))
                ,y1: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 }
                }
                @endif
            }
        }
    });

    @if($role === 'owner')
    const ownerChartModes = {
        all: {
            title: 'Grafik Tren Pendapatan Keseluruhan {{ date('Y') }}',
            subtitle: 'Perbandingan seluruh lini bisnis (dalam Miliar Rp)',
            tableSub: 'Menampilkan seluruh kategori pembayaran lunas terbaru',
            datasets: datasets
        },
        car: {
            title: 'Grafik Pendapatan Penjualan Unit Mobil {{ date('Y') }}',
            subtitle: 'Tren bulanan penjualan unit supercar lunas (dalam Miliar Rp)',
            tableSub: 'Filter aktif: Penjualan Unit Mobil',
            datasets: [{
                label: 'Unit Mobil (Miliar Rp)',
                data: @json($monthlyCarSales ?? array_fill(0, 12, 0)),
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220, 38, 38, 0.08)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#dc2626',
                yAxisID: 'y'
            }]
        },
        sparepart: {
            title: 'Grafik Pendapatan Penjualan Sparepart {{ date('Y') }}',
            subtitle: 'Tren bulanan penjualan suku cadang CBU lunas (dalam Juta Rp)',
            tableSub: 'Filter aktif: Penjualan Sparepart',
            datasets: [{
                label: 'Sparepart (Juta Rp)',
                data: @json($monthlySparepartSalesJuta ?? array_fill(0, 12, 0)),
                borderColor: '#ca8a04',
                backgroundColor: 'rgba(202, 138, 4, 0.12)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#ca8a04',
                yAxisID: 'y'
            }]
        },
        service: {
            title: 'Grafik Pendapatan Layanan Bengkel / Service {{ date('Y') }}',
            subtitle: 'Tren bulanan pendapatan Service Clinic lunas (dalam Juta Rp)',
            tableSub: 'Filter aktif: Layanan Bengkel / Service',
            datasets: [{
                label: 'Service Clinic (Juta Rp)',
                data: @json($monthlyServiceSalesJuta ?? array_fill(0, 12, 0)),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.10)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#2563eb',
                yAxisID: 'y'
            }]
        }
    };

    let ownerCurrentCat = 'all';

    window.toggleOwnerFullReport = function (forceOpen) {
        const sec = document.getElementById('ownerFullReportSection');
        const icon = document.getElementById('toggleOwnerReportIcon');
        const btn = document.getElementById('toggleOwnerReportBtn');
        if (!sec) return;
        const willShow = (typeof forceOpen === 'boolean') ? forceOpen : sec.classList.contains('d-none');
        sec.classList.toggle('d-none', !willShow);
        if (icon) {
            icon.className = willShow ? 'bi bi-chevron-up' : 'bi bi-chevron-down';
        }
        if (btn) {
            btn.classList.toggle('btn-dark', willShow);
            btn.classList.toggle('btn-outline-dark', !willShow);
        }
        if (willShow) {
            applyOwnerReportFilters();
            sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    window.setOwnerReportCategory = function (cat) {
        ownerCurrentCat = cat || 'all';
        document.querySelectorAll('.owner-cat-pill').forEach(pill => {
            const active = pill.getAttribute('data-cat') === ownerCurrentCat;
            pill.classList.toggle('btn-dark', active);
            pill.classList.toggle('btn-white', !active);
            pill.classList.toggle('bg-white', !active);
            pill.classList.toggle('border', !active);
            pill.classList.toggle('text-dark', !active);
        });
        const cfg = ownerChartModes[ownerCurrentCat] || ownerChartModes.all;
        const tblSubEl = document.getElementById('ownerTableSubtitle');
        if (tblSubEl) tblSubEl.textContent = cfg.tableSub;
        applyOwnerReportFilters();
    };

    window.applyOwnerReportFilters = function () {
        const monthVal = document.getElementById('ownerReportMonthFilter')?.value || 'all';
        const q = (document.getElementById('ownerReportSearch')?.value || '').trim().toLowerCase();
        const rows = document.querySelectorAll('#ownerPaidTxBody .owner-tx-row');
        let visible = 0;
        let totalSum = 0;

        rows.forEach(r => {
            const catMatch = (ownerCurrentCat === 'all') || (r.getAttribute('data-tx-cat') === ownerCurrentCat);
            const monthMatch = (monthVal === 'all') || (r.getAttribute('data-tx-month') === monthVal);
            const searchMatch = !q || (r.getAttribute('data-tx-search') || '').includes(q);
            const show = catMatch && monthMatch && searchMatch;
            r.classList.toggle('d-none', !show);
            if (show) {
                visible++;
                totalSum += parseFloat(r.getAttribute('data-tx-amount') || '0');
            }
        });

        const emptyRow = document.getElementById('ownerTxEmptyFilterRow');
        if (emptyRow) emptyRow.classList.toggle('d-none', rows.length === 0 || visible > 0);

        const countEl = document.getElementById('ownerReportFilteredCount');
        const totalEl = document.getElementById('ownerReportFilteredTotal');
        if (countEl) countEl.textContent = visible;
        if (totalEl) totalEl.textContent = 'Rp ' + Math.round(totalSum).toLocaleString('id-ID');
    };

    window.selectOwnerRevenueChart = function (mode, cardEl) {
        const cfg = ownerChartModes[mode] || ownerChartModes.all;
        document.querySelectorAll('.owner-kpi-card').forEach(c => c.classList.remove('is-selected'));
        if (cardEl) cardEl.classList.add('is-selected');

        const titleEl = document.getElementById('ownerChartTitle');
        const subEl = document.getElementById('ownerChartSubtitle');
        if (titleEl) titleEl.textContent = cfg.title;
        if (subEl) subEl.textContent = cfg.subtitle;

        chartInstance.data.datasets = cfg.datasets;
        chartInstance.update();

        // Sinkronkan filter kategori laporan di bawah grafik
        setOwnerReportCategory(mode);
    };

    @if(request()->boolean('laporan'))
    toggleOwnerFullReport(true);
    @endif
    @endif
});
</script>
@endif
@endsection
