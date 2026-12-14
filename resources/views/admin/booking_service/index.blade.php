@extends('admin.layout')

@section('title', 'Booking Service')

@section('content')
<style>
    .bs-stat-card {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        background: #ffffff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        transition: border-color 0.2s ease;
    }
    .bs-stat-card:hover {
        border-color: #cbd5e1 !important;
    }
    .bs-filter-pill {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.36rem 0.9rem;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.18s ease;
    }
    .bs-filter-pill:hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #cbd5e1;
    }
    .bs-filter-pill.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .bs-filter-pill .pill-count {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.08rem 0.42rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.07);
        color: inherit;
    }
    .bs-filter-pill.active .pill-count {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }
    .bs-admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .bs-admin-table thead th {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.85rem 0.9rem;
        white-space: nowrap;
    }
    .bs-admin-table tbody td {
        padding: 1rem 0.9rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .bs-admin-table tbody tr {
        transition: background-color 0.16s ease;
    }
    .bs-admin-table tbody tr:hover {
        background-color: rgba(248, 250, 252, 0.85);
    }
    .bs-admin-table tbody tr:last-child td {
        border-bottom: none;
    }
    .bs-pkg-title {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.84rem;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.38;
    }
    .bs-plate-badge {
        display: inline-flex;
        align-items: center;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        background: #0f172a;
        color: #ffffff;
        padding: 0.18rem 0.52rem;
        border-radius: 5px;
        line-height: 1.25;
    }
    .bs-unit-badge {
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
        padding: 0.18rem 0.5rem;
        border-radius: 5px;
        line-height: 1.25;
    }
    .bs-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        border: 1px solid transparent;
        white-space: nowrap;
        line-height: 1.2;
    }
    .bs-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .bs-status-confirmed {
        background: #f0f9ff;
        color: #0369a1;
        border-color: #bae6fd;
    }
    .bs-status-confirmed .bs-status-dot { background: #0284c7; }
    .bs-status-processing {
        background: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }
    .bs-status-processing .bs-status-dot { background: #d97706; }
    .bs-status-done {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }
    .bs-status-done .bs-status-dot { background: #10b981; }
    .bs-status-pending {
        background: #f8fafc;
        color: #475569;
        border-color: #cbd5e1;
    }
    .bs-status-pending .bs-status-dot { background: #64748b; }
    .bs-status-cancelled {
        background: #fff1f2;
        color: #be123c;
        border-color: #fecdd3;
    }
    .bs-status-cancelled .bs-status-dot { background: #e11d48; }

    .bs-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.76rem;
        font-weight: 600;
        color: #0f172a;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.36rem 0.72rem;
        transition: all 0.16s ease;
        white-space: nowrap;
    }
    .bs-action-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .bs-delete-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        color: #e11d48;
        background: #ffffff;
        border: 1px solid #fecdd3;
        border-radius: 8px;
        transition: all 0.16s ease;
    }
    .bs-delete-btn:hover {
        background: #fff1f2;
        border-color: #fda4af;
        color: #be123c;
    }
    .bs-meta-row {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.76rem;
        color: #64748b;
        line-height: 1.4;
    }
    .bs-meta-icon {
        width: 13px;
        height: 13px;
        color: #94a3b8;
        flex-shrink: 0;
    }
</style>

@php
    $curStatus = $statusFilter ?? 'all';
    $st = $stats ?? [
        'total' => $bookings->total(),
        'menunggu' => 0,
        'dikonfirmasi' => 0,
        'diproses' => 0,
        'selesai' => 0,
        'dibatalkan' => 0,
    ];
@endphp

<div class="container-fluid px-0">

    <!-- 1. Page Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">
                Daftar Booking Service Clinic
            </h4>
            <p class="text-muted mb-0" style="font-size: 0.82rem;">
                Kelola antrean perawatan berkala, inspeksi bengkel, estimasi biaya, dan pembaruan status pengerjaan unit pelanggan.
            </p>
        </div>
    </div>

    <!-- 2. Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="bs-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Total Antrean</div>
                    <div class="fs-4 fw-bold text-dark font-monospace lh-1">{{ $st['total'] }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f1f5f9; color: #0f172a;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6"/><path d="M9 16h4"/></svg>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bs-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Menunggu Konfirmasi</div>
                    <div class="fs-4 fw-bold font-monospace lh-1" style="color: #b45309;">{{ $st['menunggu'] }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #fffbeb; color: #d97706;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bs-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Dikonfirmasi / Diproses</div>
                    <div class="fs-4 fw-bold font-monospace lh-1" style="color: #0369a1;">{{ ($st['dikonfirmasi'] ?? 0) + ($st['diproses'] ?? 0) }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f0f9ff; color: #0284c7;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="bs-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Selesai</div>
                    <div class="fs-4 fw-bold font-monospace lh-1" style="color: #047857;">{{ $st['selesai'] }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #ecfdf5; color: #10b981;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Filter Pills & Search Bar -->
    <div class="card border shadow-none rounded-4 mb-4 bg-white" style="border-color: #e2e8f0 !important;">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.booking-service.index', array_filter(['search' => request('search')])) }}"
                   class="bs-filter-pill {{ $curStatus === 'all' ? 'active' : '' }}">
                    <span>Semua</span>
                    <span class="pill-count">{{ $st['total'] }}</span>
                </a>
                <a href="{{ route('admin.booking-service.index', array_filter(['status' => 'menunggu', 'search' => request('search')])) }}"
                   class="bs-filter-pill {{ $curStatus === 'menunggu' ? 'active' : '' }}">
                    <span>Menunggu Konfirmasi</span>
                    <span class="pill-count">{{ $st['menunggu'] }}</span>
                </a>
                <a href="{{ route('admin.booking-service.index', array_filter(['status' => 'dikonfirmasi', 'search' => request('search')])) }}"
                   class="bs-filter-pill {{ $curStatus === 'dikonfirmasi' ? 'active' : '' }}">
                    <span>Dikonfirmasi</span>
                    <span class="pill-count">{{ $st['dikonfirmasi'] }}</span>
                </a>
                <a href="{{ route('admin.booking-service.index', array_filter(['status' => 'diproses', 'search' => request('search')])) }}"
                   class="bs-filter-pill {{ $curStatus === 'diproses' ? 'active' : '' }}">
                    <span>Diproses</span>
                    <span class="pill-count">{{ $st['diproses'] }}</span>
                </a>
                <a href="{{ route('admin.booking-service.index', array_filter(['status' => 'selesai', 'search' => request('search')])) }}"
                   class="bs-filter-pill {{ $curStatus === 'selesai' ? 'active' : '' }}">
                    <span>Selesai</span>
                    <span class="pill-count">{{ $st['selesai'] }}</span>
                </a>
            </div>

            <form action="{{ route('admin.booking-service.index') }}" method="GET" class="d-flex align-items-center gap-2" style="min-width: 270px;">
                @if($curStatus !== 'all')
                    <input type="hidden" name="status" value="{{ $curStatus }}">
                @endif
                <div class="position-relative flex-grow-1">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); pointer-events: none;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text"
                           name="search"
                           class="form-control form-control-sm rounded-3"
                           style="padding-left: 32px; font-size: 0.8rem; border-color: #e2e8f0;"
                           value="{{ request('search') }}"
                           placeholder="Cari customer, telepon, plat nomor...">
                </div>
                <button type="submit" class="btn btn-sm btn-dark rounded-3 px-3 fw-semibold" style="font-size: 0.78rem;">Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.booking-service.index', $curStatus !== 'all' ? ['status' => $curStatus] : []) }}" class="btn btn-sm btn-light border rounded-3 px-2" title="Reset Pencarian">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- 4. Main Data Table -->
    <div class="card border shadow-none rounded-4 overflow-hidden bg-white" style="border-color: #e2e8f0 !important;">
        <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between border-bottom" style="border-color: #f1f5f9 !important;">
            <div class="d-flex align-items-center gap-2">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#e30613" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.92rem;">Antrean Service Clinic</h6>
            </div>
            <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.72rem; padding: 0.35rem 0.65rem;">{{ $bookings->total() }} Data</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="bs-admin-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 46px;" class="ps-4">#</th>
                            <th style="min-width: 170px;">Customer</th>
                            <th style="min-width: 245px; max-width: 290px;">Paket &amp; Biaya Service</th>
                            <th style="min-width: 175px;">Kendaraan</th>
                            <th style="min-width: 225px; max-width: 265px;">Jadwal &amp; Lokasi</th>
                            <th style="width: 140px;">Status</th>
                            <th style="width: 165px;" class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $item)
                            @php
                                $statusLower = strtolower(trim((string) ($item->status ?? 'menunggu')));
                                $custName = $item->customer->name ?? '-';
                                $custPhone = $item->customer->phone ?? '';
                                $waDigits = preg_replace('/\D+/', '', $custPhone);
                                if (str_starts_with($waDigits, '0')) {
                                    $waDigits = '62' . substr($waDigits, 1);
                                }
                                $isExternalUnit = !$item->kendaraan && $item->custom_vehicle_name;

                                if (in_array($statusLower, ['dikonfirmasi', 'confirmed'])) {
                                    $statusClass = 'bs-status-confirmed';
                                    $statusLabel = 'Dikonfirmasi';
                                } elseif (in_array($statusLower, ['diproses', 'proses', 'processed', 'processing', 'in_progress', 'pengerjaan'])) {
                                    $statusClass = 'bs-status-processing';
                                    $statusLabel = 'Diproses';
                                } elseif (in_array($statusLower, ['selesai', 'completed', 'done'])) {
                                    $statusClass = 'bs-status-done';
                                    $statusLabel = 'Selesai';
                                } elseif (in_array($statusLower, ['dibatalkan', 'batal', 'cancelled', 'canceled', 'rejected'])) {
                                    $statusClass = 'bs-status-cancelled';
                                    $statusLabel = 'Dibatalkan';
                                } else {
                                    $statusClass = 'bs-status-pending';
                                    $statusLabel = 'Menunggu';
                                }
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted font-monospace" style="font-size: 0.78rem;">
                                    {{ $loop->iteration + ($bookings->currentPage() - 1) * $bookings->perPage() }}
                                </td>

                                <!-- Customer -->
                                <td>
                                    <div class="fw-semibold" style="color: #0f172a; font-size: 0.85rem; line-height: 1.35;">
                                        {{ $custName }}
                                    </div>
                                    @if($custPhone)
                                        <a href="https://wa.me/{{ $waDigits }}" target="_blank"
                                           class="d-inline-flex align-items-center gap-1.5 text-decoration-none mt-1"
                                           style="font-size: 0.75rem; color: #64748b;"
                                           title="Hubungi via WhatsApp">
                                            <svg class="bs-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                            <span>{{ $custPhone }}</span>
                                        </a>
                                    @else
                                        <div class="text-muted mt-1" style="font-size: 0.75rem;">-</div>
                                    @endif
                                </td>

                                <!-- Paket & Biaya Service -->
                                <td style="max-width: 290px;">
                                    <div class="bs-pkg-title" title="{{ $item->jenisService->name ?? 'Konsultasi / Custom Service' }}">
                                        {{ $item->jenisService->name ?? 'Konsultasi / Custom Service' }}
                                    </div>
                                    <div class="mt-1">
                                        @if($item->effective_cost)
                                            <span class="fw-semibold font-monospace" style="font-size: 0.78rem; color: #1e293b;">
                                                Rp {{ number_format($item->effective_cost, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="d-inline-flex align-items-center gap-1" style="font-size: 0.74rem; color: #b45309; font-weight: 500;">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                                Menunggu diagnosa bengkel
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Kendaraan -->
                                <td>
                                    <div class="fw-semibold" style="color: #0f172a; font-size: 0.84rem; line-height: 1.35;">
                                        {{ $item->vehicle_display_name }}
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-1.5 mt-1.5">
                                        <span class="bs-plate-badge">{{ $item->police_number ?: '-' }}</span>
                                        <span class="bs-unit-badge">{{ $isExternalUnit ? 'Unit Luar' : 'Unit Showroom' }}</span>
                                    </div>
                                </td>

                                <!-- Jadwal & Lokasi -->
                                <td style="max-width: 265px;">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="bs-meta-row" style="color: #0f172a; font-weight: 600;">
                                            <svg class="bs-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            <span>{{ $item->schedule_date ? \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') : '-' }}</span>
                                        </span>
                                        <span class="bs-meta-row font-monospace">
                                            <svg class="bs-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                            <span>{{ $item->schedule_time ?? '-' }} WIB</span>
                                        </span>
                                    </div>
                                    <div class="bs-meta-row mt-1">
                                        <svg class="bs-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        <span class="text-truncate">{{ $item->service_location ?: 'Climax Flagship BSD' }}</span>
                                    </div>
                                    @if($item->complaint)
                                        <div class="bs-meta-row mt-1" title="{{ $item->complaint }}">
                                            <svg class="bs-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                            <span class="text-truncate fst-italic" style="max-width: 215px; color: #64748b;">{{ $item->complaint }}</span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Status -->
                                <td>
                                    <span class="bs-status-pill {{ $statusClass }}">
                                        <span class="bs-status-dot"></span>
                                        <span>{{ $statusLabel }}</span>
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="text-center pe-4" style="white-space: nowrap;">
                                    <div class="d-inline-flex align-items-center gap-1.5">
                                        <button type="button"
                                                class="bs-action-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editBookingModal{{ $item->id }}">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                            <span>Ubah Status</span>
                                        </button>
                                        <form action="{{ route('admin.booking-service.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data booking service ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bs-delete-btn" title="Hapus Booking">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted" style="font-size: 0.85rem;">
                                    Tidak ada data booking service yang sesuai filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($bookings->hasPages())
            <div class="card-footer bg-white py-3 px-4 border-top" style="border-color: #f1f5f9 !important;">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modals Update Status (Di luar tabel agar markup HTML bersih & tidak terpotong) -->
@foreach($bookings as $item)
    @php
        $statusLower = strtolower(trim((string) ($item->status ?? 'menunggu')));
    @endphp
    <div class="modal fade" id="editBookingModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <form action="{{ route('admin.booking-service.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-white border-bottom px-4 py-3">
                        <div>
                            <h6 class="modal-title fw-bold text-dark mb-0">Update Status Service Clinic</h6>
                            <small class="text-muted">Booking #{{ $item->id }} &middot; {{ $item->customer->name ?? '-' }}</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 py-3">
                        <div class="p-3 rounded-3 mb-3 border" style="background: #f8fafc; border-color: #e2e8f0 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="text-muted small">Customer</span>
                                <span class="fw-semibold text-dark small">{{ $item->customer->name ?? '-' }} ({{ $item->customer->phone ?? '-' }})</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="text-muted small">Unit Kendaraan</span>
                                <span class="fw-semibold text-dark small">{{ $item->vehicle_display_name }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="text-muted small">Plat Nomor</span>
                                <span class="bs-plate-badge">{{ $item->police_number ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-1.5">
                                <span class="text-muted small flex-shrink-0">Paket Servis</span>
                                <span class="fw-semibold text-dark small text-end">{{ $item->jenisService->name ?? 'Konsultasi / Custom Service' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="text-muted small">Jadwal &amp; Bengkel</span>
                                <span class="fw-semibold text-dark small text-end">
                                    {{ $item->schedule_date ? \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') : '-' }} &middot; {{ $item->schedule_time ?? '-' }} WIB
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Lokasi Bengkel</span>
                                <span class="small text-secondary">{{ $item->service_location ?: 'Climax Flagship BSD' }}</span>
                            </div>
                            @if($item->complaint)
                                <div class="mt-2.5 pt-2.5 border-top" style="border-color: #e2e8f0 !important;">
                                    <span class="text-muted small d-block mb-1">Keluhan / Catatan Pelanggan</span>
                                    <div class="small p-2 bg-white rounded-2 border text-secondary">{{ $item->complaint }}</div>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Status Layanan</label>
                            <select name="status" class="form-select form-select-sm rounded-3 py-2" required>
                                <option value="Menunggu" {{ in_array($statusLower, ['menunggu', 'pending']) ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                <option value="Dikonfirmasi" {{ in_array($statusLower, ['dikonfirmasi', 'confirmed']) ? 'selected' : '' }}>Dikonfirmasi</option>
                                <option value="Diproses" {{ in_array($statusLower, ['diproses', 'proses', 'processed', 'processing', 'in_progress', 'pengerjaan']) ? 'selected' : '' }}>Diproses (Di Bengkel)</option>
                                <option value="Selesai" {{ in_array($statusLower, ['selesai', 'completed', 'done']) ? 'selected' : '' }}>Selesai</option>
                                <option value="Dibatalkan" {{ in_array($statusLower, ['dibatalkan', 'batal', 'cancelled', 'canceled', 'rejected']) ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">
                                Estimasi / Total Biaya (Rp) <span class="text-muted fw-normal">(opsional)</span>
                            </label>
                            <input type="number" name="estimated_cost" class="form-control form-control-sm rounded-3 py-2" min="0" step="1000" value="{{ old('estimated_cost', $item->estimated_cost ? (int) $item->estimated_cost : '') }}" placeholder="Isi biaya hasil inspeksi, mis. 750000">
                            <div class="form-text" style="font-size: 0.74rem;">Kosongkan bila belum ada diagnosa; customer akan melihat "Menunggu Diagnosa Bengkel".</div>
                        </div>

                        <div class="mb-1">
                            <label class="form-label fw-semibold small text-dark">
                                Catatan Teknisi / Diagnosa <span class="text-muted fw-normal">(opsional)</span>
                            </label>
                            <textarea name="technician_notes" class="form-control form-control-sm rounded-3" rows="3" maxlength="2000" placeholder="Hasil inspeksi, pekerjaan yang diperlukan, dsb.">{{ old('technician_notes', $item->technician_notes) }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light bg-opacity-50 border-top px-4 py-3">
                        <button type="button" class="btn btn-sm btn-light border rounded-3 px-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-dark rounded-3 px-4 fw-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
