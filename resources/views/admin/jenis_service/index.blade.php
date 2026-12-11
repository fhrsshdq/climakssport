@extends('admin.layout')

@section('title', 'Jenis Service')

@section('content')
<div class="container-fluid px-0 font-jakarta">

    <!-- 1. TOP HEADER BANNER -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" style="margin-top: 14px;">
        <div>
            <h1 class="font-jakarta mb-0 text-dark d-flex align-items-center" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.5rem); line-height: 1.1; color: #0f172a;">
                <i class="bi bi-wrench-adjustable me-3 text-dark" style="font-size: 0.88em;"></i>
                <span>Manajemen Jenis Service</span>
            </h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('service.index') }}" target="_blank" class="btn btn-white border font-jakarta fw-semibold d-inline-flex align-items-center gap-2 shadow-2xs" 
               style="height: 44px; padding: 0 1.25rem; border-radius: 10px; font-size: 0.875rem; color: #334155; background: #ffffff;" title="Pratinjau Halaman Servis Showroom">
                <i class="bi bi-box-arrow-up-right fs-6"></i>
                <span>Lihat di Showroom</span>
            </a>
            <a href="{{ route('admin.jenis-service.create') }}" class="btn btn-dark font-jakarta fw-bold d-inline-flex align-items-center gap-2 shadow-sm text-nowrap" 
               style="background: #0f172a; border: none; height: 44px; padding: 0 1.5rem; border-radius: 10px; font-size: 0.875rem; letter-spacing: 0.01em; color: #ffffff;">
                <i class="bi bi-plus-lg fs-6"></i>
                <span>Tambah Paket Baru</span>
            </a>
        </div>
    </div>

    <!-- 2.5 KONTROL KUOTA SLOT JADWAL SERVICE -->
    <div class="card border-0 rounded-4 p-3 mb-4" style="background: #ffffff; border: 1px solid #edf2f7 !important; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-calendar2-week me-2 text-danger"></i>Kuota Slot Jadwal Service Showroom</h6>
                <small class="text-muted">Tentukan jumlah slot yang tersedia per jam. Slot otomatis berkurang saat customer melakukan booking.</small>
            </div>
            <form action="{{ route('admin.jenis-service.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="date" name="date" value="{{ $selectedDate }}" class="form-control form-control-sm" onchange="this.form.submit()" style="width: 160px; border-radius: 8px;">
            </form>
        </div>

        <form action="{{ route('admin.jenis-service.slot-quotas') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $selectedDate }}">
            <div class="row g-3 align-items-end">
                @foreach($slotControls as $slot)
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="fw-bold text-dark small"><i class="bi bi-clock me-1"></i>{{ $slot['label'] }}</span>
                                @if($slot['left'] === 0)
                                    <span class="badge bg-danger">Penuh / Habis</span>
                                @else
                                    <span class="badge bg-success">Sisa {{ $slot['left'] }}</span>
                                @endif
                            </div>
                            <div class="small text-muted mb-2">Terpakai: <strong>{{ $slot['used'] }}</strong> slot</div>
                            <label class="form-label small fw-semibold mb-1 text-secondary">Kuota Maksimal</label>
                            <input type="number" name="quotas[{{ $slot['time'] }}]" value="{{ $slot['quota'] }}" min="0" max="50" class="form-control form-control-sm fw-bold" required>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3" style="border-radius: 8px;">
                    <i class="bi bi-save me-1"></i> Simpan Kuota Slot
                </button>
            </div>
        </form>
    </div>

    <!-- 3. FILTER, SEARCH & VIEW SWITCHER (PERSIS SEPERTI MOBIL & SPAREPART) -->
    <div class="card border-0 rounded-4 p-3 mb-4" style="background: #ffffff; border: 1px solid #edf2f7 !important; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
        <form action="{{ route('admin.jenis-service.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2.5">
            <input type="hidden" name="view" value="{{ $viewMode }}">

            <!-- Search Bar Input -->
            <div class="flex-grow-1" style="min-width: 250px;">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-color: #e2e8f0; border-radius: 10px 0 0 10px; color: #94a3b8;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" 
                           placeholder="Cari nama paket servis, kategori, atau pekerjaan..." 
                           style="border-color: #e2e8f0; border-radius: 0 10px 10px 0; font-size: 0.875rem; height: 44px;">
                </div>
            </div>

            <!-- Filter Kategori Dropdown -->
            <div style="min-width: 210px;">
                <select name="category" class="form-select" onchange="this.form.submit()" 
                        style="border-color: #e2e8f0; border-radius: 10px; font-size: 0.875rem; height: 44px; color: #1e293b; font-weight: 500;">
                    <option value="all">Semua Kategori Servis</option>
                    @foreach($categoriesList as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Reset Filter Button -->
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('admin.jenis-service.index', ['view' => $viewMode]) }}" 
                   class="btn btn-outline-secondary d-flex align-items-center justify-content-center" 
                   style="height: 44px; width: 44px; border-radius: 10px; border-color: #e2e8f0; color: #64748b; background: #ffffff;" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise fs-6"></i>
                </a>
            @endif

            <!-- Grid vs Tabel Switcher -->
            <div class="btn-group p-1 rounded-3 ms-auto" style="background: #f1f5f9; border: 1px solid #e2e8f0; height: 44px;">
                <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" 
                   class="btn btn-sm d-inline-flex align-items-center gap-1.5 px-3 rounded-2 fw-semibold {{ $viewMode === 'grid' ? 'bg-white text-dark shadow-xs' : 'text-secondary' }}" 
                   style="font-size: 0.82rem; transition: all 0.2s ease;">
                    <i class="bi bi-grid-fill"></i>
                    <span>Grid</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}" 
                   class="btn btn-sm d-inline-flex align-items-center gap-1.5 px-3 rounded-2 fw-semibold {{ $viewMode === 'table' ? 'bg-white text-dark shadow-xs' : 'text-secondary' }}" 
                   style="font-size: 0.82rem; transition: all 0.2s ease;">
                    <i class="bi bi-list-ul"></i>
                    <span>Tabel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- 4. VIEW CONTENT -->
    @if($jenisServices->count() > 0)
        
        @if($viewMode === 'grid')
            <!-- ========================================================= -->
            <!-- GRID VIEW: CARD MEWAH DENGAN CHECKLIST & BIAYA ESTIMASI   -->
            <!-- ========================================================= -->
            <div class="row g-4 mb-4">
                @foreach($jenisServices as $srv)
                    @php
                        $iconClass = $srv->icon ?: match(true) {
                            str_contains(strtolower($srv->name), 'diagnostic') || str_contains(strtolower($srv->name), 'computer') => 'bi-cpu',
                            str_contains(strtolower($srv->name), 'brake') || str_contains(strtolower($srv->name), 'ceramic') => 'bi-disc',
                            str_contains(strtolower($srv->name), 'transmission') || str_contains(strtolower($srv->name), 'pdk') => 'bi-gear-wide-connected',
                            str_contains(strtolower($srv->name), 'cooling') || str_contains($strtolower($srv->name), 'radiator') => 'bi-wind',
                            str_contains(strtolower($srv->name), 'paint') || str_contains(strtolower($srv->name), 'ceramic') || str_contains(strtolower($srv->name), 'coating') => 'bi-shield-check',
                            default => 'bi-wrench-adjustable',
                        };
                    @endphp

                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card border-0 rounded-4 h-100 d-flex flex-column justify-content-between p-4 position-relative service-grid-card shadow-2xs" 
                             style="background: #ffffff; border: 1px solid #edf2f7 !important; transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1); cursor: pointer;"
                             onclick="window.location.href='{{ route('admin.jenis-service.edit', $srv->id) }}'"
                             onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 12px 24px -10px rgba(15,23,42,0.12)'; this.style.borderColor='#cbd5e1 !important';" 
                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.04)'; this.style.borderColor='#edf2f7 !important';">
                            
                            <div>
                                <!-- Top Bar: Kategori Badge & Status Pill -->
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill text-truncate" 
                                          style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.72rem; font-weight: 600; color: #334155; max-width: 195px;" title="{{ $srv->category ?: 'Layanan Supercar' }}">
                                        <i class="bi {{ $iconClass }} text-dark flex-shrink-0"></i>
                                        <span class="text-truncate">{{ $srv->category ?: 'Layanan Supercar' }}</span>
                                    </span>

                                    @if($srv->is_active)
                                        <span class="badge px-2 py-1 rounded-pill fw-semibold text-nowrap flex-shrink-0" 
                                              style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 0.7rem;">
                                            <i class="bi bi-check-circle-fill me-1"></i> Aktif Showroom
                                        </span>
                                    @else
                                        <span class="badge px-2 py-1 rounded-pill fw-semibold text-nowrap flex-shrink-0" 
                                              style="background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; font-size: 0.7rem;">
                                            <i class="bi bi-pause-circle me-1"></i> Non-Aktif
                                        </span>
                                    @endif
                                </div>

                                <!-- Nama Paket Layanan -->
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" 
                                         style="width: 42px; height: 42px; background: #0f172a; color: #ffffff;">
                                        <i class="bi {{ $iconClass }}" style="font-size: 1.15rem;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-0 text-dark font-jakarta" 
                                            style="font-size: 1rem; line-height: 1.4; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.8em;">
                                            {{ $srv->name }}
                                        </h5>
                                    </div>
                                </div>

                                <!-- Deskripsi Ringkas -->
                                <p class="text-secondary small mb-3 font-jakarta" 
                                   style="font-size: 0.83rem; line-height: 1.55; color: #64748b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $srv->description ?: 'Paket servis profesional untuk performa mesin dan keselamatan berkendara supercar.' }}
                                </p>

                                <!-- Duration & Warranty Pills -->
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3 font-jakarta">
                                    @if($srv->estimated_duration)
                                        <span class="badge rounded-2 fw-medium d-inline-flex align-items-center" 
                                              style="background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; font-size: 0.72rem; padding: 4px 8px;">
                                            <i class="bi bi-clock me-1 text-dark"></i> {{ $srv->estimated_duration }}
                                        </span>
                                    @endif
                                    @if($srv->warranty)
                                        <span class="badge rounded-2 fw-medium d-inline-flex align-items-center" 
                                              style="background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem; padding: 4px 8px;">
                                            <i class="bi bi-shield-check me-1 text-dark"></i> {{ $srv->warranty }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Rincian 1: Item / Sparepart yang Diganti Baru -->
                                @php
                                    $parts = $srv->parts_list;
                                    $inspections = $srv->inspection_list;
                                    $advs = $srv->advantages_list;
                                @endphp

                                @if(count($parts) > 0)
                                    <div class="p-2.5 rounded-3 mb-2" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                                            <span class="text-uppercase fw-bold text-dark d-inline-flex align-items-center gap-1" style="font-size: 0.7rem; letter-spacing: 0.04em;">
                                                <i class="bi bi-box-seam-fill text-dark"></i> Sparepart / Item Diganti:
                                            </span>
                                            <span class="badge rounded-pill" style="background: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; font-size: 0.65rem;">
                                                {{ count($parts) }} Item Baru
                                            </span>
                                        </div>
                                        <ul class="list-unstyled mb-0 d-flex flex-column gap-1 font-jakarta" style="font-size: 0.75rem;">
                                            @foreach(array_slice($parts, 0, 2) as $partItem)
                                                <li class="d-flex align-items-start gap-1.5" style="color: #1e293b; line-height: 1.35;">
                                                    <i class="bi bi-arrow-return-right text-secondary mt-0.5" style="font-size: 0.72rem;"></i>
                                                    <span style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ $partItem }}</span>
                                                </li>
                                            @endforeach
                                            @if(count($parts) > 2)
                                                <li class="text-muted small ps-3" style="font-size: 0.7rem;">
                                                    + {{ count($parts) - 2 }} sparepart OEM lainnya...
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif

                                <!-- Rincian 2: Apa Saja yang Di-service / Diperiksa -->
                                @if(count($inspections) > 0)
                                    <div class="p-2.5 rounded-3 mb-3" style="background: #ffffff; border: 1px solid #f1f5f9;">
                                        <div class="text-uppercase fw-bold text-secondary mb-1.5" style="font-size: 0.68rem; letter-spacing: 0.04em;">
                                            <i class="bi bi-tools text-dark me-1"></i> Cakupan Servis &amp; Inspeksi:
                                        </div>
                                        <ul class="list-unstyled mb-0 d-flex flex-column gap-1 font-jakarta" style="font-size: 0.75rem;">
                                            @foreach(array_slice($inspections, 0, 2) as $insp)
                                                <li class="d-flex align-items-start gap-1.5" style="color: #475569; line-height: 1.35;">
                                                    <i class="bi bi-check2 text-success mt-0.5" style="font-weight: 800; font-size: 0.8rem;"></i>
                                                    <span style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ $insp }}</span>
                                                </li>
                                            @endforeach
                                            @if(count($inspections) > 2)
                                                <li class="text-muted small ps-3" style="font-size: 0.7rem;">
                                                    + {{ count($inspections) - 2 }} titik inspeksi lainnya...
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                @endif
                            </div>

                            <!-- Footer Card: Estimasi Biaya & Tombol Aksi -->
                            <div class="pt-3 d-flex align-items-center justify-content-between mt-auto font-jakarta" 
                                 style="border-top: 1px solid #f1f5f9;" 
                                 onclick="event.stopPropagation();">
                                <div>
                                    <span class="text-secondary small d-block" style="font-size: 0.7rem;">Estimasi Biaya</span>
                                    <span class="font-outfit fw-bold text-dark" style="font-size: 1.15rem; line-height: 1; color: #0f172a;">
                                        @if($srv->estimated_cost)
                                            Rp {{ number_format($srv->estimated_cost, 0, ',', '.') }}
                                        @else
                                            <span class="text-secondary fw-medium" style="font-size: 0.88rem;">Sesuai Hasil Inspeksi</span>
                                        @endif
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-1.5">
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.jenis-service.edit', $srv->id) }}" 
                                       class="btn btn-white border d-inline-flex align-items-center justify-content-center rounded-3 shadow-2xs" 
                                       style="width: 32px; height: 32px; color: #334155; background: #ffffff; border-color: #cbd5e1; transition: all 0.2s ease;" 
                                       onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#0f172a'; this.style.color='#0f172a';" 
                                       onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1'; this.style.color='#334155';" 
                                       title="Edit Paket Layanan">
                                        <i class="bi bi-pencil" style="font-size: 0.82rem;"></i>
                                    </a>

                                    <!-- Delete Button -->
                                    <button type="button" 
                                            class="btn btn-white border d-inline-flex align-items-center justify-content-center rounded-3 shadow-2xs" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteServiceModal{{ $srv->id }}" 
                                            style="width: 32px; height: 32px; color: #64748b; background: #ffffff; border-color: #cbd5e1; transition: all 0.2s ease;" 
                                            onmouseover="this.style.background='#fef2f2'; this.style.borderColor='#fecaca'; this.style.color='#dc2626'; this.style.transform='translateY(-1px)';" 
                                            onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1'; this.style.color='#64748b'; this.style.transform='translateY(0)';" 
                                            title="Hapus Paket Layanan">
                                        <i class="bi bi-trash3" style="font-size: 0.82rem;"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Modal Konfirmasi Hapus Paket Servis -->
                    <div class="modal fade" id="deleteServiceModal{{ $srv->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content rounded-4 border-0 shadow font-jakarta">
                                <div class="modal-body text-center p-4">
                                    <div class="mb-3 text-secondary">
                                        <i class="bi bi-exclamation-octagon-fill" style="font-size: 3rem;"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 text-dark">Hapus Paket Servis?</h6>
                                    <p class="text-secondary small mb-3">
                                        Paket <strong>"{{ $srv->name }}"</strong> akan dihapus permanen dari sistem dan tidak dapat dipilih customer di showroom.
                                    </p>
                                    <form action="{{ route('admin.jenis-service.destroy', $srv->id) }}" method="POST" class="d-flex justify-content-center gap-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-light px-3 fw-semibold rounded-3" data-bs-dismiss="modal" style="font-size: 0.82rem;">
                                            Batal
                                        </button>
                                        <button type="submit" class="btn btn-dark px-3 fw-semibold rounded-3" style="font-size: 0.82rem; background: #0f172a;">
                                            Ya, Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- ========================================================= -->
            <!-- TABEL VIEW: TAMPILAN TABULAR DATA LENGKAP                  -->
            <!-- ========================================================= -->
            <div class="card border-0 rounded-4 overflow-hidden mb-4" style="background: #ffffff; border: 1px solid #edf2f7 !important; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 font-jakarta">
                        <thead style="background: #f8fafc; border-bottom: 1px solid #edf2f7;">
                            <tr>
                                <th class="ps-4 py-3 text-secondary text-uppercase font-outfit small fw-bold" style="width: 60px;">#</th>
                                <th class="py-3 text-secondary text-uppercase font-outfit small fw-bold">Paket Layanan</th>
                                <th class="py-3 text-secondary text-uppercase font-outfit small fw-bold">Kategori</th>
                                <th class="py-3 text-secondary text-uppercase font-outfit small fw-bold">Durasi &amp; Garansi</th>
                                <th class="py-3 text-secondary text-uppercase font-outfit small fw-bold">Estimasi Biaya</th>
                                <th class="py-3 text-secondary text-uppercase font-outfit small fw-bold text-center" style="width: 100px;">Status</th>
                                <th class="pe-4 py-3 text-secondary text-uppercase font-outfit small fw-bold text-end" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jenisServices as $srv)
                                @php
                                    $iconClass = $srv->icon ?: 'bi-wrench-adjustable';
                                @endphp
                                <tr>
                                    <td class="ps-4 text-muted font-monospace small">
                                        {{ $loop->iteration + ($jenisServices->currentPage() - 1) * $jenisServices->perPage() }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2.5">
                                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" 
                                                 style="width: 36px; height: 36px; background: #0f172a; color: #ffffff;">
                                                <i class="bi {{ $iconClass }}" style="font-size: 0.95rem;"></i>
                                            </div>
                                            <div>
                                                <a href="{{ route('admin.jenis-service.edit', $srv->id) }}" class="fw-bold text-dark text-decoration-none d-block font-jakarta" style="font-size: 0.9rem;">
                                                    {{ $srv->name }}
                                                </a>
                                                <span class="text-secondary small" style="font-size: 0.78rem;">{{ Str::limit($srv->description, 50) }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge px-2.5 py-1 rounded-pill" style="background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; font-size: 0.72rem;">
                                            {{ $srv->category ?: 'Universal' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="text-dark small"><i class="bi bi-clock me-1 text-secondary"></i> {{ $srv->estimated_duration ?: '-' }}</span>
                                            <span class="text-muted small"><i class="bi bi-shield-check me-1 text-secondary"></i> {{ $srv->warranty ?: 'Standar' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-outfit fw-bold text-dark" style="font-size: 1rem;">
                                            @if($srv->estimated_cost)
                                                Rp {{ number_format($srv->estimated_cost, 0, ',', '.') }}
                                            @else
                                                <span class="text-secondary fw-normal small">Sesuai Inspeksi</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($srv->is_active)
                                            <span class="badge px-2.5 py-1 rounded-pill" style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 0.7rem;">Aktif</span>
                                        @else
                                            <span class="badge px-2.5 py-1 rounded-pill" style="background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; font-size: 0.7rem;">Non-Aktif</span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="d-inline-flex align-items-center gap-1.5">
                                            <a href="{{ route('admin.jenis-service.edit', $srv->id) }}" 
                                               class="btn btn-white border d-inline-flex align-items-center justify-content-center rounded-3 shadow-2xs" 
                                               style="width: 32px; height: 32px; color: #334155; background: #ffffff; border-color: #cbd5e1;" title="Edit">
                                                <i class="bi bi-pencil" style="font-size: 0.82rem;"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-white border d-inline-flex align-items-center justify-content-center rounded-3 shadow-2xs" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteServiceModal{{ $srv->id }}" 
                                                    style="width: 32px; height: 32px; color: #64748b; background: #ffffff; border-color: #cbd5e1;" title="Hapus">
                                                <i class="bi bi-trash3" style="font-size: 0.82rem;"></i>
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
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: #f8fafc; border: 1px solid #e2e8f0;">
                    <i class="bi bi-inbox fs-2 text-secondary"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">Belum Ada Paket Jenis Service</h5>
                <p class="text-secondary small mb-4" style="max-width: 450px; margin: 0 auto;">
                    Belum ditemukan data layanan yang sesuai dengan pencarian atau filter yang Anda terapkan.
                </p>
                <a href="{{ route('admin.jenis-service.create') }}" class="btn btn-dark font-jakarta fw-semibold px-4 rounded-3" style="background: #0f172a; height: 42px; line-height: 28px;">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Paket Baru
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
