@extends('admin.layout')

@section('title', 'Kelola VIP Test Drive')

@section('content')
<style>
    .td-stat-card {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        background: #ffffff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        transition: border-color 0.2s ease;
    }
    .td-stat-card:hover {
        border-color: #cbd5e1 !important;
    }
    .td-filter-pill {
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
    .td-filter-pill:hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #cbd5e1;
    }
    .td-filter-pill.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .td-filter-pill .pill-count {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.08rem 0.42rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.07);
        color: inherit;
    }
    .td-filter-pill.active .pill-count {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
    }
    .td-admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: auto;
    }
    .td-admin-table thead th {
        font-size: 0.69rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.055em;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.85rem 0.65rem;
        white-space: nowrap;
    }
    .td-admin-table tbody td {
        padding: 0.95rem 0.65rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .td-admin-table tbody tr {
        transition: background-color 0.16s ease;
    }
    .td-admin-table tbody tr:hover {
        background-color: rgba(248, 250, 252, 0.85);
    }
    .td-admin-table tbody tr:last-child td {
        border-bottom: none;
    }
    .td-vip-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.61rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 0.14rem 0.48rem;
        border-radius: 999px;
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
        line-height: 1.25;
    }
    .td-loc-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.67rem;
        font-weight: 600;
        padding: 0.18rem 0.52rem;
        border-radius: 6px;
        line-height: 1.3;
        max-width: 195px;
    }
    .td-loc-showroom {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }
    .td-loc-private {
        background: #fffbeb;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    .td-meta-row {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.74rem;
        color: #64748b;
        line-height: 1.35;
    }
    .td-meta-icon {
        width: 13px;
        height: 13px;
        color: #94a3b8;
        flex-shrink: 0;
    }
    .td-notes-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 0.76rem;
        line-height: 1.4;
        color: #475569;
        max-width: 165px;
    }
    .td-status-select {
        font-size: 0.74rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.3rem 1.75rem 0.3rem 0.72rem !important;
        width: 122px;
        cursor: pointer;
        background-position: right 0.6rem center !important;
        background-size: 10px 8px !important;
    }
    .td-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.74rem;
        font-weight: 600;
        color: #0f172a;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.34rem 0.62rem;
        transition: all 0.16s ease;
        white-space: nowrap;
    }
    .td-action-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .td-delete-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        color: #e11d48;
        background: #ffffff;
        border: 1px solid #fecdd3;
        border-radius: 8px;
        transition: all 0.16s ease;
        flex-shrink: 0;
    }
    .td-delete-btn:hover {
        background: #fff1f2;
        border-color: #fda4af;
        color: #be123c;
    }
</style>

@php
    $curStatus = $statusFilter ?? 'all';
@endphp

<div class="container-fluid px-0">

    <!-- 1. Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">
                Kelola VIP Test Drive
            </h4>
            <p class="text-muted mb-0" style="font-size: 0.82rem;">
                Pantau, jadwalkan, dan tugaskan sales pendamping untuk seluruh pengajuan VIP Test Drive &amp; Showroom Viewing.
            </p>
        </div>
    </div>

    <!-- 2. Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="td-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Total Pengajuan</div>
                    <div class="fs-4 fw-bold text-dark font-monospace lh-1">{{ $stats['total'] ?? 0 }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f1f5f9; color: #0f172a;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="td-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Pending</div>
                    <div class="fs-4 fw-bold font-monospace lh-1" style="color: #b45309;">{{ $stats['pending'] ?? 0 }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #fffbeb; color: #d97706;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="td-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Dijadwalkan</div>
                    <div class="fs-4 fw-bold font-monospace lh-1" style="color: #047857;">{{ $stats['approved'] ?? 0 }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #ecfdf5; color: #10b981;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="td-stat-card p-3 h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">Selesai</div>
                    <div class="fs-4 fw-bold font-monospace lh-1" style="color: #0369a1;">{{ $stats['selesai'] ?? 0 }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f0f9ff; color: #0284c7;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Filter & Search Bar -->
    <div class="card border shadow-none rounded-4 mb-4 bg-white" style="border-color: #e2e8f0 !important;">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.test-drive.index', array_filter(['search' => request('search')])) }}"
                   class="td-filter-pill {{ !$curStatus || $curStatus === 'all' ? 'active' : '' }}">
                    <span>Semua</span>
                    <span class="pill-count">{{ $stats['total'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.test-drive.index', array_filter(['status' => 'pending', 'search' => request('search')])) }}"
                   class="td-filter-pill {{ $curStatus === 'pending' ? 'active' : '' }}">
                    <span>Pending</span>
                    <span class="pill-count">{{ $stats['pending'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.test-drive.index', array_filter(['status' => 'approved', 'search' => request('search')])) }}"
                   class="td-filter-pill {{ $curStatus === 'approved' ? 'active' : '' }}">
                    <span>Dijadwalkan</span>
                    <span class="pill-count">{{ $stats['approved'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.test-drive.index', array_filter(['status' => 'selesai', 'search' => request('search')])) }}"
                   class="td-filter-pill {{ $curStatus === 'selesai' ? 'active' : '' }}">
                    <span>Selesai</span>
                    <span class="pill-count">{{ $stats['selesai'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.test-drive.index', array_filter(['status' => 'dibatalkan', 'search' => request('search')])) }}"
                   class="td-filter-pill {{ $curStatus === 'dibatalkan' ? 'active' : '' }}">
                    <span>Dibatalkan</span>
                    <span class="pill-count">{{ $stats['dibatalkan'] ?? 0 }}</span>
                </a>
            </div>

            <form action="{{ route('admin.test-drive.index') }}" method="GET" class="d-flex align-items-center gap-2" style="min-width: 260px;">
                @if($curStatus && $curStatus !== 'all')
                    <input type="hidden" name="status" value="{{ $curStatus }}">
                @endif
                <div class="position-relative flex-grow-1">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); pointer-events: none;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text"
                           name="search"
                           class="form-control form-control-sm rounded-3"
                           style="padding-left: 32px; font-size: 0.8rem; border-color: #e2e8f0;"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, WA, unit mobil...">
                </div>
                <button type="submit" class="btn btn-sm btn-dark rounded-3 px-3 fw-semibold" style="font-size: 0.78rem;">Cari</button>
                @if(request('search'))
                    <a href="{{ route('admin.test-drive.index', ($curStatus && $curStatus !== 'all') ? ['status' => $curStatus] : []) }}" class="btn btn-sm btn-light border rounded-3 px-2" title="Reset Pencarian">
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
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e30613" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.92rem;">Daftar Pengajuan VIP Test Drive</h6>
            </div>
            <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.72rem; padding: 0.35rem 0.65rem;">{{ $testDrives->total() }} Data</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="td-admin-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 38px;" class="ps-3">#</th>
                            <th>Customer &amp; WhatsApp</th>
                            <th>Unit Supercar</th>
                            <th>Jadwal &amp; Lokasi</th>
                            <th>Catatan</th>
                            <th style="width: 132px;">Status</th>
                            <th style="width: 112px;" class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testDrives as $item)
                            @php
                                $custName = $item->customer->name ?? $item->name ?? 'Guest';
                                $custPhone = $item->customer->phone ?? $item->phone ?? '';
                                $waDigits = preg_replace('/\D+/', '', $custPhone);
                                if (str_starts_with($waDigits, '0')) {
                                    $waDigits = '62' . substr($waDigits, 1);
                                }
                                $carName = $item->kendaraan ? \App\Models\Transaksi::formatVehicleName($item->kendaraan) : ($item->car_model ?? '-');
                                $carBrand = $item->kendaraan->brand ?? 'Supercar';
                                $carImg = $item->kendaraan?->image_url;

                                $rawStatus = $item->status ?? 'Pending';
                                $isApproved = in_array($rawStatus, ['Approved', 'Dijadwalkan', 'Dikonfirmasi'], true);
                                $isPending = in_array($rawStatus, ['Pending', 'Menunggu'], true);
                                $isPrivateLoc = $item->test_drive_location && str_contains($item->test_drive_location, 'Private Delivery');
                            @endphp
                            <tr>
                                <td class="ps-3 text-muted font-monospace" style="font-size: 0.76rem;">
                                    {{ $loop->iteration + ($testDrives->currentPage() - 1) * $testDrives->perPage() }}
                                </td>

                                <!-- Customer & WhatsApp -->
                                <td>
                                    <div class="fw-semibold" style="color: #0f172a; font-size: 0.83rem; line-height: 1.3;">
                                        {{ $custName }}
                                    </div>
                                    @if($item->is_vip_priority || $item->customer?->isVip())
                                        <div class="mt-1">
                                            <span class="td-vip-pill">
                                                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" stroke="none"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                VIP Priority
                                            </span>
                                        </div>
                                    @endif
                                    @if($custPhone)
                                        <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Halo ' . $custName . ', kami dari Climax Sport ingin mengonfirmasi jadwal VIP Test Drive untuk unit ' . $carName . ' pada ' . \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') . ' pukul ' . ($item->schedule_time ?? '-') . ' WIB.') }}"
                                           target="_blank"
                                           class="d-inline-flex align-items-center gap-1 text-decoration-none mt-1"
                                           style="font-size: 0.74rem; color: #059669; font-weight: 500;"
                                           title="Hubungi via WhatsApp">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                            <span>{{ $custPhone }}</span>
                                        </a>
                                    @else
                                        <div class="text-muted mt-1" style="font-size: 0.74rem;">-</div>
                                    @endif
                                </td>

                                <!-- Unit Supercar -->
                                <td>
                                    <div class="d-flex align-items-center gap-2.5">
                                        @if($carImg)
                                            <img src="{{ $carImg }}" alt="{{ $carName }}" class="rounded-3 border flex-shrink-0" style="width: 54px; height: 38px; object-fit: cover; border-color: #e2e8f0 !important;">
                                        @endif
                                        <div class="min-w-0">
                                            <div class="fw-semibold" style="color: #0f172a; font-size: 0.82rem; line-height: 1.32;">{{ $carName }}</div>
                                            <div style="font-size: 0.72rem; color: #64748b;">{{ $carBrand }}</div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Jadwal & Lokasi -->
                                <td>
                                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                        <span class="fw-semibold" style="color: #0f172a; font-size: 0.78rem;">{{ \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') }}</span>
                                        <span class="td-meta-row font-monospace" style="font-size: 0.72rem;">
                                            <svg class="td-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                            <span>{{ $item->schedule_time ?? '-' }} WIB</span>
                                        </span>
                                    </div>
                                    @if($item->test_drive_location)
                                        <div class="mt-1">
                                            <span class="td-loc-pill {{ $isPrivateLoc ? 'td-loc-private' : 'td-loc-showroom' }}" title="{{ $item->test_drive_location }}">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                                <span class="text-truncate">{{ $item->test_drive_location }}</span>
                                            </span>
                                        </div>
                                    @endif
                                    @if($item->sales)
                                        <div class="td-meta-row mt-1">
                                            <svg class="td-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                            <span>{{ $item->sales->name }}</span>
                                        </div>
                                    @endif
                                </td>

                                <!-- Catatan -->
                                <td>
                                    @if($item->notes)
                                        <div class="td-notes-clamp" title="{{ $item->notes }}">
                                            {{ $item->notes }}
                                        </div>
                                    @else
                                        <span class="text-muted fst-italic" style="font-size: 0.74rem;">Tidak ada catatan</span>
                                    @endif
                                </td>

                                <!-- Status -->
                                <td>
                                    <form action="{{ route('admin.test-drive.update', $item->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('PUT')
                                        <select name="status"
                                                onchange="this.form.submit()"
                                                class="form-select form-select-sm td-status-select"
                                                style="
                                                    @if($isApproved) background-color: #ecfdf5; color: #047857; border-color: #a7f3d0;
                                                    @elseif($rawStatus === 'Selesai') background-color: #f0f9ff; color: #0369a1; border-color: #bae6fd;
                                                    @elseif($rawStatus === 'Dibatalkan') background-color: #fff1f2; color: #be123c; border-color: #fecdd3;
                                                    @else background-color: #fffbeb; color: #b45309; border-color: #fde68a;
                                                    @endif">
                                            <option value="Pending" {{ $isPending ? 'selected' : '' }}>Pending</option>
                                            <option value="Approved" {{ $isApproved ? 'selected' : '' }}>Dijadwalkan</option>
                                            <option value="Selesai" {{ $rawStatus === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="Dibatalkan" {{ $rawStatus === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>

                                <!-- Aksi -->
                                <td class="text-center pe-3" style="white-space: nowrap;">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button type="button"
                                                class="td-action-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editStatusModal{{ $item->id }}"
                                                title="Detail &amp; Tugaskan Sales">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                                            <span>Detail</span>
                                        </button>
                                        <form action="{{ route('admin.test-drive.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengajuan VIP Test Drive ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="td-delete-btn" title="Hapus">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted" style="font-size: 0.85rem;">
                                    Belum ada pengajuan VIP Test Drive yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($testDrives->hasPages())
            <div class="card-footer bg-white py-3 px-4 border-top" style="border-color: #f1f5f9 !important;">
                {{ $testDrives->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modals Detail & Update Status / Sales (Di luar tabel agar markup bersih) -->
@foreach($testDrives as $item)
    @php
        $custName = $item->customer->name ?? $item->name ?? 'Guest';
        $custPhone = $item->customer->phone ?? $item->phone ?? '';
        $carName = $item->kendaraan ? \App\Models\Transaksi::formatVehicleName($item->kendaraan) : ($item->car_model ?? '-');
        $rawStatus = $item->status ?? 'Pending';
        $isApproved = in_array($rawStatus, ['Approved', 'Dijadwalkan', 'Dikonfirmasi'], true);
        $isPending = in_array($rawStatus, ['Pending', 'Menunggu'], true);
    @endphp
    <div class="modal fade" id="editStatusModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <form action="{{ route('admin.test-drive.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-white border-bottom px-4 py-3">
                        <div>
                            <h6 class="modal-title fw-bold text-dark mb-0">Detail Pengajuan VIP Test Drive</h6>
                            <small class="text-muted">Reservasi #{{ $item->id }} &middot; {{ $custName }}</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 py-3">
                        <div class="p-3 rounded-3 mb-3 border" style="background: #f8fafc; border-color: #e2e8f0 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="text-muted small">Customer</span>
                                <span class="fw-semibold text-dark small">{{ $custName }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="text-muted small">Nomor WhatsApp</span>
                                <span class="fw-semibold small" style="color: #059669;">{{ $custPhone ?: '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="text-muted small">Unit Supercar</span>
                                <span class="fw-semibold text-dark small">{{ $carName }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1.5">
                                <span class="text-muted small">Jadwal Sesi</span>
                                <span class="fw-semibold text-dark small">{{ \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') }} &middot; {{ $item->schedule_time ?? '-' }} WIB</span>
                            </div>
                            @if($item->test_drive_location)
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Lokasi</span>
                                    <span class="small text-secondary">{{ $item->test_drive_location }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Status Pengajuan</label>
                            <select name="status" class="form-select form-select-sm rounded-3 py-2" required>
                                <option value="Pending" {{ $isPending ? 'selected' : '' }}>Pending</option>
                                <option value="Approved" {{ $isApproved ? 'selected' : '' }}>Dijadwalkan</option>
                                <option value="Selesai" {{ $rawStatus === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="Dibatalkan" {{ $rawStatus === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Tugaskan Sales Pendamping</label>
                            <select name="sales_id" class="form-select form-select-sm rounded-3 py-2">
                                <option value="">-- Pilih Sales Executive --</option>
                                @foreach($salesList as $sales)
                                    <option value="{{ $sales->id }}" {{ $item->sales_id == $sales->id ? 'selected' : '' }}>{{ $sales->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold small text-dark">Catatan</label>
                            <textarea name="notes" class="form-control form-control-sm rounded-3" rows="3" placeholder="Catatan customer atau catatan internal showroom...">{{ $item->notes }}</textarea>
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
