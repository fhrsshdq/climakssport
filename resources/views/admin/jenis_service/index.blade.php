@extends('admin.layout')

@section('title', 'Jenis Service')

@section('content')
<style>
    .js-card-shell {
        background: #ffffff;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .js-slot-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.9rem 1rem;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }
    .js-slot-box:hover {
        border-color: #cbd5e1;
        background: #ffffff;
    }
    .js-slot-badge-ok {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.2rem 0.58rem;
        border-radius: 999px;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .js-slot-badge-full {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.2rem 0.58rem;
        border-radius: 999px;
        background: #fff1f2;
        color: #be123c;
        border: 1px solid #fecdd3;
    }
    .js-service-card {
        background: #ffffff;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        cursor: pointer;
    }
    .js-service-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -12px rgba(15, 23, 42, 0.14);
        border-color: #cbd5e1 !important;
    }
    .js-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.24rem 0.62rem;
        border-radius: 999px;
        border: 1px solid transparent;
        white-space: nowrap;
        line-height: 1.2;
    }
    .js-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .js-status-active {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }
    .js-status-active .js-status-dot { background: #10b981; }
    .js-status-inactive {
        background: #f8fafc;
        color: #64748b;
        border-color: #cbd5e1;
    }
    .js-status-inactive .js-status-dot { background: #94a3b8; }

    .js-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
        transition: all 0.16s ease;
        text-decoration: none;
    }
    .js-icon-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .js-icon-btn-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #fecdd3;
        color: #e11d48;
        transition: all 0.16s ease;
    }
    .js-icon-btn-danger:hover {
        background: #fff1f2;
        border-color: #fda4af;
        color: #be123c;
    }
    .js-admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .js-admin-table thead th {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.055em;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.85rem 0.9rem;
        white-space: nowrap;
    }
    .js-admin-table tbody td {
        padding: 0.95rem 0.9rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .js-admin-table tbody tr {
        transition: background-color 0.16s ease;
    }
    .js-admin-table tbody tr:hover {
        background-color: rgba(248, 250, 252, 0.85);
    }
    .js-admin-table tbody tr:last-child td {
        border-bottom: none;
    }
</style>

<div class="container-fluid px-0 font-jakarta">

    <!-- 1. TOP HEADER -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" style="margin-top: 4px;">
        <div>
            <h1 class="mb-1 text-dark fw-bold" style="font-size: 1.45rem; letter-spacing: -0.02em; color: #0f172a;">
                Manajemen Jenis Service
            </h1>
            <p class="text-muted mb-0" style="font-size: 0.82rem;">
                Kelola paket perawatan berkala, estimasi biaya, cakupan inspeksi, dan kuota slot harian bengkel CLIMAX SPORT.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('service.index') }}" target="_blank"
               class="btn btn-white border fw-semibold d-inline-flex align-items-center gap-2"
               style="height: 40px; padding: 0 1rem; border-radius: 9px; font-size: 0.82rem; color: #334155; background: #ffffff; border-color: #e2e8f0 !important;"
               title="Pratinjau Halaman Servis Showroom">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                <span>Lihat di Showroom</span>
            </a>
            <a href="{{ route('admin.jenis-service.create') }}"
               class="btn btn-dark fw-semibold d-inline-flex align-items-center gap-2 text-nowrap"
               style="background: #0f172a; border: none; height: 40px; padding: 0 1.15rem; border-radius: 9px; font-size: 0.82rem; color: #ffffff;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Tambah Paket Baru</span>
            </a>
        </div>
    </div>

    <!-- 2. KONTROL KUOTA SLOT JADWAL SERVICE -->
    <div class="js-card-shell p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2" style="font-size: 0.92rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span>Kuota Slot Jadwal Service Showroom</span>
                </h6>
                <small class="text-muted" style="font-size: 0.78rem;">Tentukan jumlah slot tersedia per jam. Slot otomatis berkurang saat customer melakukan booking.</small>
            </div>
            <form action="{{ route('admin.jenis-service.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="hidden" name="view" value="{{ $viewMode }}">
                <input type="date" name="date" value="{{ $selectedDate }}" class="form-control form-control-sm" onchange="this.form.submit()" style="width: 158px; border-radius: 8px; border-color: #e2e8f0; font-size: 0.8rem;">
            </form>
        </div>

        <form action="{{ route('admin.jenis-service.slot-quotas') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $selectedDate }}">
            <div class="row g-3">
                @foreach($slotControls as $slot)
                    <div class="col-6 col-md-3">
                        <div class="js-slot-box h-100">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="fw-bold text-dark d-inline-flex align-items-center gap-1.5" style="font-size: 0.82rem;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                    <span>{{ $slot['label'] }}</span>
                                </span>
                                @if($slot['left'] === 0)
                                    <span class="js-slot-badge-full">Penuh</span>
                                @else
                                    <span class="js-slot-badge-ok">Sisa {{ $slot['left'] }}</span>
                                @endif
                            </div>
                            <div class="text-muted mb-2" style="font-size: 0.74rem;">
                                Terpakai: <strong class="text-dark">{{ $slot['used'] }}</strong> slot
                            </div>
                            <label class="form-label fw-semibold mb-1 text-secondary" style="font-size: 0.72rem;">Kuota Maksimal</label>
                            <input type="number"
                                   name="quotas[{{ $slot['time'] }}]"
                                   value="{{ $slot['quota'] }}"
                                   min="0"
                                   max="50"
                                   class="form-control form-control-sm fw-bold font-monospace"
                                   style="height: 36px; border-radius: 8px; border-color: #e2e8f0; font-size: 0.84rem;"
                                   required>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-3 d-flex justify-content-end">
                <button type="submit" class="btn btn-dark btn-sm fw-semibold d-inline-flex align-items-center gap-1.5 px-3 py-2" style="border-radius: 8px; font-size: 0.8rem; background: #0f172a; border: none;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    <span>Simpan Kuota Slot</span>
                </button>
            </div>
        </form>
    </div>

    <!-- 3. FILTER, SEARCH & VIEW SWITCHER -->
    <div class="js-card-shell p-3 mb-4">
        <form action="{{ route('admin.jenis-service.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2.5">
            <input type="hidden" name="view" value="{{ $viewMode }}">

            <!-- Search Bar Input -->
            <div class="flex-grow-1 position-relative" style="min-width: 240px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position: absolute; left: 13px; top: 50%; transform: translateY(-50%); pointer-events: none;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                       placeholder="Cari nama paket servis, kategori, atau pekerjaan..."
                       style="padding-left: 38px; border-color: #e2e8f0; border-radius: 9px; font-size: 0.84rem; height: 40px;">
            </div>

            <!-- Filter Kategori Dropdown -->
            <div style="min-width: 205px;">
                <select name="category" class="form-select" onchange="this.form.submit()"
                        style="border-color: #e2e8f0; border-radius: 9px; font-size: 0.84rem; height: 40px; color: #1e293b; font-weight: 500;">
                    <option value="all">Semua Kategori Servis</option>
                    @foreach($categoriesList as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Reset Filter Button -->
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('admin.jenis-service.index', ['view' => $viewMode]) }}"
                   class="btn btn-white border d-flex align-items-center justify-content-center"
                   style="height: 40px; width: 40px; border-radius: 9px; border-color: #e2e8f0; color: #64748b; background: #ffffff;"
                   title="Reset Filter">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                </a>
            @endif

            <!-- Grid vs Tabel Switcher -->
            <div class="d-inline-flex p-1 rounded-3 ms-auto" style="background: #f1f5f9; border: 1px solid #e2e8f0; height: 40px;">
                <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}"
                   class="btn btn-sm d-inline-flex align-items-center gap-1.5 px-3 rounded-2 fw-semibold {{ $viewMode === 'grid' ? 'bg-white text-dark shadow-sm' : 'text-secondary border-0' }}"
                   style="font-size: 0.8rem;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span>Grid</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}"
                   class="btn btn-sm d-inline-flex align-items-center gap-1.5 px-3 rounded-2 fw-semibold {{ $viewMode === 'table' ? 'bg-white text-dark shadow-sm' : 'text-secondary border-0' }}"
                   style="font-size: 0.8rem;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    <span>Tabel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- 4. VIEW CONTENT -->
    @if($jenisServices->count() > 0)

        @if($viewMode === 'grid')
            <!-- ========================================================= -->
            <!-- GRID VIEW: EQUAL HEIGHT LUXURY CARDS                      -->
            <!-- ========================================================= -->
            <div class="row g-4 mb-4">
                @foreach($jenisServices as $srv)
                    @php
                        $parts = $srv->parts_list;
                        $inspections = $srv->inspection_list;
                        $nameLower = strtolower($srv->name);
                        $svgKey = match(true) {
                            str_contains($nameLower, 'diagnostic') || str_contains($nameLower, 'computer') => 'cpu',
                            str_contains($nameLower, 'brake') || str_contains($nameLower, 'rem') || str_contains($nameLower, 'menengah') => 'disc',
                            str_contains($nameLower, 'major') || str_contains($nameLower, 'besar') || str_contains($nameLower, 'tune') => 'cog',
                            str_contains($nameLower, 'coating') || str_contains($nameLower, 'paint') => 'shield',
                            default => 'wrench',
                        };
                    @endphp

                    <div class="col-12 col-md-6 col-xl-4 d-flex">
                        <div class="js-service-card w-100 h-100 d-flex flex-column justify-content-between p-4"
                             onclick="window.location.href='{{ route('admin.jenis-service.edit', $srv->id) }}'">

                            <div class="d-flex flex-column flex-grow-1">
                                <!-- Top Bar: Kategori Badge & Status Pill -->
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill text-truncate"
                                          style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.7rem; font-weight: 600; color: #475569; max-width: 185px;"
                                          title="{{ $srv->category ?: 'Layanan Supercar' }}">
                                        <span class="text-truncate">{{ $srv->category ?: 'Layanan Supercar' }}</span>
                                    </span>

                                    @if($srv->is_active)
                                        <span class="js-status-pill js-status-active flex-shrink-0">
                                            <span class="js-status-dot"></span>
                                            <span>Aktif Showroom</span>
                                        </span>
                                    @else
                                        <span class="js-status-pill js-status-inactive flex-shrink-0">
                                            <span class="js-status-dot"></span>
                                            <span>Non-Aktif</span>
                                        </span>
                                    @endif
                                </div>

                                <!-- Nama Paket Layanan -->
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width: 40px; height: 40px; background: #0f172a; color: #ffffff;">
                                        @if($svgKey === 'disc')
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/></svg>
                                        @elseif($svgKey === 'cog')
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                        @elseif($svgKey === 'cpu')
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
                                        @elseif($svgKey === 'shield')
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                        @else
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <h5 class="fw-bold mb-0 text-dark"
                                            style="font-size: 0.96rem; line-height: 1.4; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.8em;"
                                            title="{{ $srv->name }}">
                                            {{ $srv->name }}
                                        </h5>
                                    </div>
                                </div>

                                <!-- Deskripsi Ringkas -->
                                <p class="mb-3"
                                   style="font-size: 0.8rem; line-height: 1.55; color: #64748b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 3.1em;">
                                    {{ $srv->description ?: 'Paket servis profesional untuk performa mesin dan keselamatan berkendara supercar.' }}
                                </p>

                                <!-- Duration & Warranty Pills -->
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    @if($srv->estimated_duration)
                                        <span class="d-inline-flex align-items-center gap-1.5 rounded-2 fw-medium"
                                              style="background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem; padding: 0.22rem 0.55rem;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                            <span>{{ $srv->estimated_duration }}</span>
                                        </span>
                                    @endif
                                    @if($srv->warranty)
                                        <span class="d-inline-flex align-items-center gap-1.5 rounded-2 fw-medium"
                                              style="background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem; padding: 0.22rem 0.55rem;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                                            <span>{{ $srv->warranty }}</span>
                                        </span>
                                    @endif
                                </div>

                                <!-- Rincian 1: Sparepart / Item Diganti -->
                                @if(count($parts) > 0)
                                    <div class="p-3 rounded-3 mb-2.5" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="text-uppercase fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.67rem; letter-spacing: 0.05em; color: #334155;">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                                                <span>Sparepart / Item Diganti</span>
                                            </span>
                                            <span class="badge rounded-pill" style="background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; font-size: 0.64rem; font-weight: 600;">
                                                {{ count($parts) }} Item
                                            </span>
                                        </div>
                                        <ul class="list-unstyled mb-0 d-flex flex-column gap-1.5" style="font-size: 0.76rem;">
                                            @foreach(array_slice($parts, 0, 2) as $partItem)
                                                <li class="d-flex align-items-start gap-1.5" style="color: #1e293b; line-height: 1.45;">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-top: 3px; flex-shrink: 0;"><polyline points="9 18 15 12 9 6"/></svg>
                                                    <span class="text-truncate">{{ $partItem }}</span>
                                                </li>
                                            @endforeach
                                            @if(count($parts) > 2)
                                                <li style="font-size: 0.71rem; color: #94a3b8; padding-left: 18px;">
                                                    + {{ count($parts) - 2 }} sparepart OEM lainnya
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif

                                <!-- Rincian 2: Cakupan Servis & Inspeksi -->
                                @if(count($inspections) > 0)
                                    <div class="p-3 rounded-3 mb-3" style="background: #ffffff; border: 1px solid #f1f5f9;">
                                        <div class="text-uppercase fw-bold d-inline-flex align-items-center gap-1.5 mb-2" style="font-size: 0.67rem; letter-spacing: 0.05em; color: #64748b;">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                            <span>Cakupan Servis &amp; Inspeksi</span>
                                        </div>
                                        <ul class="list-unstyled mb-0 d-flex flex-column gap-1.5" style="font-size: 0.76rem;">
                                            @foreach(array_slice($inspections, 0, 2) as $insp)
                                                <li class="d-flex align-items-start gap-1.5" style="color: #475569; line-height: 1.45;">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="margin-top: 2px; flex-shrink: 0;"><polyline points="20 6 9 17 4 12"/></svg>
                                                    <span class="text-truncate">{{ $insp }}</span>
                                                </li>
                                            @endforeach
                                            @if(count($inspections) > 2)
                                                <li style="font-size: 0.71rem; color: #94a3b8; padding-left: 19px;">
                                                    + {{ count($inspections) - 2 }} titik inspeksi lainnya
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <!-- Footer Card (Selalu sejajar di paling bawah) -->
                            <div class="mt-auto pt-3 d-flex align-items-center justify-content-between"
                                 style="border-top: 1px solid #f1f5f9;"
                                 onclick="event.stopPropagation();">
                                <div>
                                    <span class="d-block" style="font-size: 0.7rem; color: #64748b;">Estimasi Biaya</span>
                                    <span class="fw-bold font-monospace" style="font-size: 1.05rem; color: #0f172a; letter-spacing: -0.02em;">
                                        @if($srv->estimated_cost)
                                            Rp {{ number_format($srv->estimated_cost, 0, ',', '.') }}
                                        @else
                                            <span class="fw-medium font-jakarta" style="font-size: 0.84rem; color: #64748b;">Sesuai Inspeksi</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-1.5">
                                    <a href="{{ route('admin.jenis-service.edit', $srv->id) }}"
                                       class="js-icon-btn"
                                       title="Edit Paket Layanan">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                    </a>
                                    <button type="button"
                                            class="js-icon-btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteServiceModal{{ $srv->id }}"
                                            title="Hapus Paket Layanan">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- ========================================================= -->
            <!-- TABEL VIEW: SELARAS DENGAN BOOKING SERVICE & TEST DRIVE   -->
            <!-- ========================================================= -->
            <div class="js-card-shell overflow-hidden mb-4">
                <div class="table-responsive">
                    <table class="js-admin-table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4" style="width: 48px;">#</th>
                                <th>Paket Layanan</th>
                                <th>Kategori</th>
                                <th>Durasi &amp; Garansi</th>
                                <th>Estimasi Biaya</th>
                                <th class="text-center" style="width: 120px;">Status</th>
                                <th class="pe-4 text-center" style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jenisServices as $srv)
                                <tr>
                                    <td class="ps-4 text-muted font-monospace" style="font-size: 0.78rem;">
                                        {{ $loop->iteration + ($jenisServices->currentPage() - 1) * $jenisServices->perPage() }}
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.jenis-service.edit', $srv->id) }}"
                                           class="fw-semibold text-decoration-none d-block"
                                           style="color: #0f172a; font-size: 0.85rem; line-height: 1.35;">
                                            {{ $srv->name }}
                                        </a>
                                        <span style="font-size: 0.75rem; color: #64748b;">{{ Str::limit($srv->description, 60) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill" style="background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; font-size: 0.7rem; font-weight: 600;">
                                            {{ $srv->category ?: 'Universal' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="d-inline-flex align-items-center gap-1.5" style="font-size: 0.76rem; color: #0f172a;">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                                <span>{{ $srv->estimated_duration ?: '-' }}</span>
                                            </span>
                                            <span class="d-inline-flex align-items-center gap-1.5" style="font-size: 0.74rem; color: #64748b;">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                                <span>{{ $srv->warranty ?: 'Standar' }}</span>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-semibold font-monospace" style="font-size: 0.84rem; color: #0f172a;">
                                            @if($srv->estimated_cost)
                                                Rp {{ number_format($srv->estimated_cost, 0, ',', '.') }}
                                            @else
                                                <span class="text-muted fw-normal font-jakarta" style="font-size: 0.78rem;">Sesuai Inspeksi</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($srv->is_active)
                                            <span class="js-status-pill js-status-active">
                                                <span class="js-status-dot"></span>
                                                <span>Aktif</span>
                                            </span>
                                        @else
                                            <span class="js-status-pill js-status-inactive">
                                                <span class="js-status-dot"></span>
                                                <span>Non-Aktif</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-center">
                                        <div class="d-inline-flex align-items-center gap-1.5">
                                            <a href="{{ route('admin.jenis-service.edit', $srv->id) }}" class="js-icon-btn" title="Edit">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                            </a>
                                            <button type="button" class="js-icon-btn-danger" data-bs-toggle="modal" data-bs-target="#deleteServiceModal{{ $srv->id }}" title="Hapus">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Modals Konfirmasi Hapus (Berlaku untuk Grid & Tabel) -->
        @foreach($jenisServices as $srv)
            <div class="modal fade" id="deleteServiceModal{{ $srv->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content rounded-4 border-0 shadow-lg font-jakarta">
                        <div class="modal-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: #fff1f2; color: #e11d48;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark">Hapus Paket Servis?</h6>
                            <p class="text-secondary small mb-3">
                                Paket <strong>"{{ $srv->name }}"</strong> akan dihapus permanen dari sistem.
                            </p>
                            <form action="{{ route('admin.jenis-service.destroy', $srv->id) }}" method="POST" class="d-flex justify-content-center gap-2">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-light border px-3 fw-semibold rounded-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-sm btn-dark px-3 fw-semibold rounded-3" style="background: #0f172a;">Ya, Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Pagination -->
        @if($jenisServices->hasPages())
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 py-3 border-top mt-2" style="border-color: #f1f5f9 !important;">
                <div class="text-secondary small font-jakarta">
                    Menampilkan <strong>{{ $jenisServices->firstItem() }}</strong> - <strong>{{ $jenisServices->lastItem() }}</strong> dari total <strong>{{ $jenisServices->total() }}</strong> paket layanan
                </div>
                <div>
                    {{ $jenisServices->links() }}
                </div>
            </div>
        @endif

    @else
        <!-- Empty State -->
        <div class="card border-0 rounded-4 text-center py-5 my-4" style="background: #ffffff; border: 1px dashed #cbd5e1 !important;">
            <div class="py-4 font-jakarta">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: #f8fafc; border: 1px solid #e2e8f0; color: #94a3b8;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                </div>
                <h6 class="fw-bold text-dark mb-1">Belum Ada Paket Servis Ditemukan</h6>
                <p class="text-muted small mb-3">Tambahkan paket layanan baru atau ubah kata kunci pencarian Anda.</p>
                <a href="{{ route('admin.jenis-service.create') }}" class="btn btn-sm btn-dark rounded-3 px-3 fw-semibold">
                    + Tambah Paket Baru
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
