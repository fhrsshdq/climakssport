@php
    $isEdit = isset($jenisService) && $jenisService->exists;
    $formAction = $isEdit ? route('admin.jenis-service.update', $jenisService->id) : route('admin.jenis-service.store');
    $attachedParts = $isEdit ? $jenisService->spareparts->keyBy('id') : collect();
    $oldSpareparts = old('spareparts', $isEdit ? $attachedParts->keys()->toArray() : []);
    $selectedIcon = old('icon', $isEdit ? ($jenisService->icon ?: 'bi-wrench-adjustable') : 'bi-wrench-adjustable');
    $isActiveChecked = $isEdit ? (bool) old('is_active', $jenisService->is_active) : (bool) old('is_active', true);

    $iconOptions = [
        ['val' => 'bi-wrench-adjustable',  'label' => 'Mekanikal',  'svg' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>'],
        ['val' => 'bi-cpu',                'label' => 'ECU',        'svg' => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/>'],
        ['val' => 'bi-disc',               'label' => 'Rem',        'svg' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/>'],
        ['val' => 'bi-gear-wide-connected','label' => 'Transmisi',  'svg' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4"/>'],
        ['val' => 'bi-wind',               'label' => 'AC/Cool',    'svg' => '<path d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"/>'],
        ['val' => 'bi-shield-check',       'label' => 'Detailing',  'svg' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/>'],
        ['val' => 'bi-speedometer2',       'label' => 'Performa',   'svg' => '<path d="M22 12A10 10 0 1 0 3.2 16.8"/><path d="M12 12l4-4"/><circle cx="12" cy="12" r="1.5"/>'],
        ['val' => 'bi-droplet-half',       'label' => 'Pelumas',    'svg' => '<path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>'],
    ];
@endphp

<style>
    .srv-tab-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 1.15rem;
    }
    .srv-tab-btn {
        background: transparent;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 0.65rem 1.05rem;
        font-size: 0.83rem;
        font-weight: 600;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        cursor: pointer;
        transition: all 0.16s ease;
        margin-bottom: -1px;
    }
    .srv-tab-btn:hover {
        color: #0f172a;
    }
    .srv-tab-btn.active {
        color: #0f172a;
        border-bottom-color: #0f172a;
    }
    .srv-tab-badge {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.1rem 0.48rem;
        border-radius: 999px;
        background: #f1f5f9;
        color: #475569;
    }
    .srv-tab-btn.active .srv-tab-badge {
        background: #0f172a;
        color: #ffffff;
    }
    .srv-card {
        background: #ffffff;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .srv-icon-tile {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        padding: 0.5rem 0.25rem;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
        text-align: center;
    }
    .srv-icon-tile:hover {
        border-color: #94a3b8;
        color: #0f172a;
    }
    .srv-icon-radio:checked + .srv-icon-tile {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    .srv-input {
        height: 40px;
        font-size: 0.85rem;
        border-radius: 9px !important;
        border-color: #e2e8f0;
    }
    .srv-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.3rem;
    }
</style>

<div class="container-fluid px-0 pb-4 font-jakarta">
    <form action="{{ $formAction }}" method="POST" id="servicePackageForm">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- 1. COMPACT HEADER & ACTION BAR -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3 pt-1">
            <div class="min-w-0">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <a href="{{ route('admin.jenis-service.index') }}" class="text-secondary text-decoration-none d-inline-flex align-items-center gap-1 fw-medium" style="font-size: 0.76rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        <span>Kembali ke Daftar Paket</span>
                    </a>
                    @if($isEdit)
                        <span class="text-muted" style="font-size: 0.72rem;">&bull;</span>
                        <span class="badge font-monospace" style="background: #0f172a; color: #ffffff; font-size: 0.66rem;">ID #{{ $jenisService->id }}</span>
                    @endif
                </div>
                <h1 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1.38rem; letter-spacing: -0.02em; color: #0f172a;">
                    {{ $isEdit ? $jenisService->name : 'Tambah Paket Jenis Service Baru' }}
                </h1>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.jenis-service.index') }}"
                   class="btn btn-sm btn-white border rounded-3 fw-semibold text-secondary px-3 d-inline-flex align-items-center"
                   style="height: 38px; background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.8rem;">
                    Batal
                </a>
                @if($isEdit)
                    <button type="button"
                            class="btn btn-sm rounded-3 fw-semibold px-3 d-inline-flex align-items-center gap-1.5"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteServiceModal{{ $jenisService->id }}"
                            style="height: 38px; background: #ffffff; color: #e11d48; border: 1px solid #fecdd3; font-size: 0.8rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                        <span>Hapus Paket</span>
                    </button>
                @endif
                <button type="submit"
                        class="btn btn-sm btn-dark rounded-3 fw-semibold px-3.5 d-inline-flex align-items-center gap-1.5"
                        style="height: 38px; background: #0f172a; border: none; font-size: 0.8rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Paket Service' }}</span>
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-3 py-2.5 px-3" style="background: #fef2f2; border: 1px solid #fecaca !important; font-size: 0.8rem;">
                <strong class="text-danger d-block mb-1">Terdapat kesalahan pada pengisian form:</strong>
                <ul class="mb-0 ps-3 text-danger">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 2. HORIZONTAL TAB NAVIGATION (3 TABS) -->
        <div class="srv-tab-bar" role="tablist">
            <button type="button" class="srv-tab-btn active" data-tab="info" onclick="switchServiceTab('info', this)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>Informasi Dasar &amp; Tarif</span>
            </button>
            <button type="button" class="srv-tab-btn" data-tab="parts" onclick="switchServiceTab('parts', this)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                <span>Suku Cadang Terpasang</span>
                <span class="srv-tab-badge" id="tabPartsCountBadge">{{ count($oldSpareparts) }}</span>
            </button>
            <button type="button" class="srv-tab-btn" data-tab="scope" onclick="switchServiceTab('scope', this)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>Cakupan Inspeksi &amp; Keunggulan</span>
            </button>
        </div>

        <!-- ======================================================== -->
        <!-- TAB 1: INFORMASI DASAR & TARIF                           -->
        <!-- ======================================================== -->
        <div id="srvTabPanel_info" class="srv-tab-panel">
            <div class="srv-card p-4">
                <div class="row g-4">
                    <!-- Kolom Kiri -->
                    <div class="col-12 col-lg-7">
                        <div class="mb-3">
                            <label class="form-label srv-label">Nama Paket Layanan <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $isEdit ? $jenisService->name : '') }}"
                                   required
                                   class="form-control srv-input @error('name') is-invalid @enderror"
                                   placeholder="Contoh: Paket Servis Ringan (Minor Service - 10.000 KM)">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label srv-label">Kategori Bidang Servis</label>
                                <input type="text"
                                       name="category"
                                       list="categorySuggestions"
                                       value="{{ old('category', $isEdit ? $jenisService->category : '') }}"
                                       class="form-control srv-input"
                                       placeholder="Pilih atau ketik kategori...">
                                <datalist id="categorySuggestions">
                                    <option value="Perawatan Rutin & Mesin">
                                    <option value="Sistem Pengereman & Pendingin">
                                    <option value="Major Service & Tune-Up Total">
                                    <option value="Diagnosis & Komputer ECU">
                                    <option value="Detailing & Proteksi Bodi">
                                </datalist>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label srv-label">Estimasi Waktu Pengerjaan</label>
                                <input type="text"
                                       name="estimated_duration"
                                       value="{{ old('estimated_duration', $isEdit ? ($jenisService->estimated_duration ?: '1.5 - 2 Jam') : '1.5 - 2 Jam') }}"
                                       class="form-control srv-input"
                                       placeholder="Contoh: 1.5 - 2 Jam">
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label class="form-label srv-label mb-0">Estimasi Biaya Paket (Rp)</label>
                                    <button type="button"
                                            id="btnApplySubtotalTop"
                                            onclick="applySubtotalToPrice()"
                                            class="btn btn-link p-0 text-decoration-none fw-semibold"
                                            style="font-size: 0.72rem; color: #0f172a;">
                                        Hitung dari Suku Cadang
                                    </button>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 fw-bold text-dark font-monospace" style="border-radius: 9px 0 0 9px; border-color: #e2e8f0; font-size: 0.84rem;">Rp</span>
                                    <input type="number"
                                           name="estimated_cost"
                                           id="estimatedCostInput"
                                           value="{{ old('estimated_cost', $isEdit && $jenisService->estimated_cost ? (int) $jenisService->estimated_cost : null) }}"
                                           min="0"
                                           step="10000"
                                           class="form-control border-start-0 fw-bold font-monospace @error('estimated_cost') is-invalid @enderror"
                                           placeholder="2500000"
                                           style="height: 40px; font-size: 0.9rem; border-radius: 0 9px 9px 0; border-color: #e2e8f0;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.71rem;">
                                    Subtotal suku cadang saat ini: <strong class="text-dark font-monospace" id="sideSubtotalText">Rp 0</strong>
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label srv-label">Jaminan Garansi Layanan</label>
                                <input type="text"
                                       name="warranty"
                                       value="{{ old('warranty', $isEdit ? $jenisService->warranty : 'Garansi 3 Bulan / 3.000 KM') }}"
                                       class="form-control srv-input"
                                       placeholder="Contoh: Garansi 3 Bulan / 3.000 KM">
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="col-12 col-lg-5 border-start-lg">
                        <!-- Toggle Publikasikan -->
                        <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="form-check form-switch d-flex align-items-center justify-content-between ps-0 mb-0">
                                <div class="pe-2">
                                    <label class="form-check-label fw-semibold text-dark d-block" for="is_active" style="font-size: 0.84rem;">
                                        Publikasikan ke Showroom
                                    </label>
                                    <small class="text-muted d-block" style="font-size: 0.72rem;">
                                        Tampil di halaman booking servis customer.
                                    </small>
                                </div>
                                <input class="form-check-input m-0 flex-shrink-0" type="checkbox" role="switch" name="is_active" id="is_active" value="1"
                                       {{ $isActiveChecked ? 'checked' : '' }} style="width: 2.5em; height: 1.35em; cursor: pointer;">
                            </div>
                        </div>

                        <!-- Compact 4-Col Icon Grid -->
                        <div class="mb-3">
                            <label class="form-label srv-label d-block">Simbol / Icon Representatif</label>
                            <div class="row g-1.5">
                                @foreach($iconOptions as $opt)
                                    <div class="col-3">
                                        <input type="radio"
                                               name="icon"
                                               id="iconOpt_{{ $loop->index }}"
                                               value="{{ $opt['val'] }}"
                                               {{ $selectedIcon === $opt['val'] ? 'checked' : '' }}
                                               class="d-none srv-icon-radio">
                                        <label for="iconOpt_{{ $loop->index }}" class="srv-icon-tile w-100">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $opt['svg'] !!}</svg>
                                            <span style="font-size: 0.66rem; font-weight: 600; line-height: 1.15;">{{ $opt['label'] }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Deskripsi Ringkas -->
                        <div>
                            <label class="form-label srv-label">Deskripsi Ringkas Layanan</label>
                            <textarea name="description"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Ringkasan singkat manfaat dan tujuan paket servis..."
                                      style="font-size: 0.82rem; border-radius: 9px; border-color: #e2e8f0; line-height: 1.5;">{{ old('description', $isEdit ? $jenisService->description : '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TAB 2: SUKU CADANG TERPASANG                             -->
        <!-- ======================================================== -->
        <div id="srvTabPanel_parts" class="srv-tab-panel d-none">
            <div class="srv-card overflow-hidden">
                <div class="px-4 py-3 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: #f1f5f9 !important;">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">Suku Cadang &amp; Komponen Diganti Baru</h6>
                            <span class="badge font-monospace" id="selectedSparepartsCountBadge" style="background: #f1f5f9; color: #0f172a; font-size: 0.7rem;">
                                {{ count($oldSpareparts) }} Item
                            </span>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">Komponen resmi yang terpasang pada paket ini dan tampil transparan saat booking.</small>
                    </div>
                    <button type="button"
                            class="btn btn-sm btn-dark rounded-3 fw-semibold d-inline-flex align-items-center gap-1.5 px-3"
                            data-bs-toggle="modal"
                            data-bs-target="#sparepartCatalogModal"
                            style="height: 36px; background: #0f172a; border: none; font-size: 0.78rem;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        <span>Tambah Sparepart dari Katalog</span>
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead style="background: #f8fafc; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">
                            <tr>
                                <th class="ps-4 py-2.5" style="width: 36%;">Komponen Suku Cadang</th>
                                <th class="py-2.5" style="width: 15%;">Harga Satuan</th>
                                <th class="py-2.5 text-center" style="width: 14%;">Qty</th>
                                <th class="py-2.5" style="width: 20%;">Catatan</th>
                                <th class="py-2.5 text-end" style="width: 15%;">Subtotal</th>
                                <th class="pe-4 py-2.5 text-center" style="width: 56px;">Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="selectedSparepartsTableBody">
                            @foreach($allSpareparts as $part)
                                @if(in_array($part->id, $oldSpareparts))
                                    @php
                                        $qty = old("sparepart_quantities.{$part->id}", $isEdit ? ($attachedParts[$part->id]->pivot->quantity ?? 1) : 1);
                                        $note = old("sparepart_notes.{$part->id}", $isEdit ? ($attachedParts[$part->id]->pivot->notes ?? '') : '');
                                        $rowSubtotal = (float) $part->price * $qty;
                                    @endphp
                                    <tr id="tableRow_{{ $part->id }}" data-id="{{ $part->id }}" data-price="{{ (float) $part->price }}">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2.5">
                                                @if($part->image)
                                                    <img src="{{ $part->image }}" alt="{{ $part->name }}" class="rounded-2 object-fit-cover border" style="width: 38px; height: 38px; min-width: 38px;">
                                                @else
                                                    <div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 38px; height: 38px; min-width: 38px;">
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                                    </div>
                                                @endif
                                                <div class="min-w-0">
                                                    <div class="fw-semibold text-dark text-truncate" title="{{ $part->name }}" style="font-size: 0.83rem;">{{ $part->name }}</div>
                                                    <div class="d-flex align-items-center gap-1.5">
                                                        <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.66rem;">{{ $part->sku }}</span>
                                                        <span class="text-muted" style="font-size: 0.7rem;">Stok: {{ $part->stock }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="spareparts[]" value="{{ $part->id }}">
                                        </td>
                                        <td class="font-monospace text-dark">Rp {{ number_format($part->price, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <div class="input-group input-group-sm justify-content-center mx-auto" style="width: 98px;">
                                                <button type="button" class="btn btn-outline-secondary px-2 py-0.5" onclick="adjustQty({{ $part->id }}, -1)">-</button>
                                                <input type="number" name="sparepart_quantities[{{ $part->id }}]" id="tableQty_{{ $part->id }}"
                                                       value="{{ $qty }}" min="1" max="99"
                                                       class="form-control text-center fw-bold font-monospace px-1"
                                                       style="font-size: 0.82rem;" onchange="recalculateTable()">
                                                <button type="button" class="btn btn-outline-secondary px-2 py-0.5" onclick="adjustQty({{ $part->id }}, 1)">+</button>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" name="sparepart_notes[{{ $part->id }}]" value="{{ $note }}"
                                                   placeholder="Contoh: 4 Botol"
                                                   class="form-control form-control-sm" style="font-size: 0.78rem; height: 32px; border-radius: 7px;">
                                        </td>
                                        <td class="text-end fw-bold font-monospace text-dark" id="rowSubtotal_{{ $part->id }}">
                                            Rp {{ number_format($rowSubtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="pe-4 text-center">
                                            <button type="button" class="btn btn-sm p-1 rounded-2" style="color: #e11d48; border: 1px solid #fecdd3; background: #fff;" title="Hapus" onclick="removeSelectedPart({{ $part->id }})">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Compact Empty State -->
                    <div id="emptyPartsState" class="text-center py-4 px-3 text-muted {{ count($oldSpareparts) > 0 ? 'd-none' : '' }}">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 40px; height: 40px; background: #f8fafc; border: 1px solid #e2e8f0; color: #94a3b8;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        </div>
                        <div class="fw-semibold text-dark small mb-1">Belum ada suku cadang terpasang</div>
                        <div class="text-muted mb-2.5" style="font-size: 0.76rem;">Pilih komponen resmi dari katalog inventaris jika paket ini mencakup penggantian part.</div>
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-3 px-3 fw-semibold" style="font-size: 0.76rem;" data-bs-toggle="modal" data-bs-target="#sparepartCatalogModal">
                            Buka Katalog Sparepart
                        </button>
                    </div>
                </div>

                <!-- Subtotal Footer -->
                <div class="px-4 py-3 bg-light bg-opacity-50 border-top d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: #f1f5f9 !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small">Total Nilai Suku Cadang Terpasang:</span>
                        <span class="fw-bold font-monospace text-dark" style="font-size: 0.98rem;" id="sparepartsSubtotalText">Rp 0</span>
                    </div>
                    <button type="button" onclick="applySubtotalToPrice(); switchServiceTab('info', document.querySelector('[data-tab=info]'));" class="btn btn-sm btn-outline-dark rounded-3 fw-semibold px-3" style="font-size: 0.76rem;">
                        Terapkan ke Estimasi Biaya Paket
                    </button>
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TAB 3: CAKUPAN INSPEKSI & KEUNGGULAN                     -->
        <!-- ======================================================== -->
        <div id="srvTabPanel_scope" class="srv-tab-panel d-none">
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="srv-card h-100 overflow-hidden">
                        <div class="px-4 py-3 bg-white border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div class="d-flex align-items-center gap-2">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.88rem;">Apa Saja yang Di-service / Diperiksa</h6>
                            </div>
                            <span class="badge font-monospace text-muted" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.68rem;">1 baris = 1 poin</span>
                        </div>
                        <div class="p-4">
                            <textarea name="inspection_points"
                                      rows="6"
                                      class="form-control font-monospace"
                                      placeholder="Pengurasan total oli mesin lama &amp; flushing ruang karter&#10;Pengecekan 25 titik keselamatan berkendara&#10;Pembersihan elemen saringan udara&#10;Pengecekan voltase baterai / aki"
                                      style="font-size: 0.82rem; border-radius: 9px; border-color: #e2e8f0; line-height: 1.6;">{{ old('inspection_points', $isEdit ? $jenisService->inspection_points : '') }}</textarea>
                            <small class="text-muted d-block mt-2" style="font-size: 0.72rem;">Setiap baris otomatis tampil sebagai checklist pengerjaan di showroom.</small>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="srv-card h-100 overflow-hidden">
                        <div class="px-4 py-3 bg-white border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div class="d-flex align-items-center gap-2">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.88rem;">Keunggulan Fasilitas Showroom</h6>
                            </div>
                            <span class="badge font-monospace text-muted" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.68rem;">1 baris = 1 keunggulan</span>
                        </div>
                        <div class="p-4">
                            <textarea name="advantages"
                                      rows="6"
                                      class="form-control font-monospace"
                                      placeholder="Pengerjaan cepat &amp; presisi (Express 90-Minute Pitstop)&#10;100% Produk pelumas resmi bersegel original pabrikan&#10;Dedicated Low-Chassis Hydraulic Lift&#10;Free Hydrophobic Foam Wash &amp; Vacuum Interior"
                                      style="font-size: 0.82rem; border-radius: 9px; border-color: #e2e8f0; line-height: 1.6;">{{ old('advantages', $isEdit ? $jenisService->advantages : '') }}</textarea>
                            <small class="text-muted d-block mt-2" style="font-size: 0.72rem;">Keunggulan layanan showroom yang tampil pada detail paket servis.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @if($isEdit)
        <!-- Modal Konfirmasi Hapus Paket Servis -->
        <div class="modal fade" id="deleteServiceModal{{ $jenisService->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content rounded-4 border-0 shadow-lg font-jakarta">
                    <div class="modal-body text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 46px; height: 46px; background: #fff1f2; color: #e11d48;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">Hapus Paket Servis?</h6>
                        <p class="text-muted small mb-3">
                            Paket <strong>"{{ $jenisService->name }}"</strong> akan dihapus permanen.
                        </p>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-light border w-50 rounded-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('admin.jenis-service.destroy', $jenisService->id) }}" method="POST" class="w-50">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100 rounded-3 fw-semibold">Ya, Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL KATALOG SPAREPART -->
    <div class="modal fade" id="sparepartCatalogModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg font-jakarta">
                <div class="modal-header border-bottom px-4 py-3" style="border-color: #f1f5f9 !important;">
                    <div>
                        <h6 class="fw-bold text-dark mb-0" style="font-size: 0.92rem;">Katalog Suku Cadang &amp; Pelumas</h6>
                        <small class="text-muted" style="font-size: 0.74rem;">Pilih komponen inventaris yang ingin dimasukkan ke paket servis ini</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="position-relative mb-3">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%);"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" id="modalPartSearchInput" class="form-control form-control-sm"
                               placeholder="Ketik nama komponen atau nomor SKU..."
                               style="height: 38px; padding-left: 34px; font-size: 0.82rem; border-radius: 8px;" oninput="filterModalSpareparts()">
                    </div>

                    <div class="row g-2.5" id="modalSparepartsGrid">
                        @foreach($allSpareparts as $part)
                            @php $isAttached = in_array($part->id, $oldSpareparts); @endphp
                            <div class="col-12 col-md-6 modal-part-card"
                                 id="modalPartCard_{{ $part->id }}"
                                 data-id="{{ $part->id }}"
                                 data-name="{{ strtolower($part->name) }}"
                                 data-sku="{{ strtolower($part->sku) }}">
                                <div class="p-2.5 rounded-3 border bg-white h-100 d-flex align-items-center justify-content-between gap-2" style="border-color: #e2e8f0 !important;">
                                    <div class="d-flex align-items-center gap-2.5 min-w-0 flex-grow-1">
                                        @if($part->image)
                                            <img src="{{ $part->image }}" alt="{{ $part->name }}" class="rounded-2 object-fit-cover border flex-shrink-0" style="width: 40px; height: 40px;">
                                        @else
                                            <div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-muted flex-shrink-0" style="width: 40px; height: 40px;">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="fw-semibold text-dark text-truncate" title="{{ $part->name }}" style="font-size: 0.82rem;">{{ $part->name }}</div>
                                            <div class="d-flex align-items-center gap-1.5 mt-0.5" style="font-size: 0.7rem;">
                                                <span class="badge bg-light text-secondary border font-monospace">{{ $part->sku }}</span>
                                                <span class="text-dark fw-bold font-monospace">Rp {{ number_format($part->price, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button"
                                            class="btn btn-sm px-2.5 py-1 rounded-2 fw-semibold flex-shrink-0 {{ $isAttached ? 'btn-light border text-success' : 'btn-dark' }}"
                                            id="modalBtn_{{ $part->id }}"
                                            style="font-size: 0.74rem;"
                                            onclick="togglePartFromModal({{ $part->id }})">
                                        {{ $isAttached ? 'Terpasang' : '+ Pilih' }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-2.5 d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                    <span class="text-muted small" id="modalActiveCountText">{{ count($oldSpareparts) }} Suku Cadang Terpasang</span>
                    <button type="button" class="btn btn-sm btn-dark px-4 fw-semibold rounded-3" data-bs-dismiss="modal" style="height: 36px; font-size: 0.8rem;">
                        Selesai Memilih
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchServiceTab(tabKey, btnEl) {
        document.querySelectorAll('.srv-tab-panel').forEach(p => p.classList.add('d-none'));
        document.querySelectorAll('.srv-tab-btn').forEach(b => b.classList.remove('active'));
        const target = document.getElementById('srvTabPanel_' + tabKey);
        if (target) target.classList.remove('d-none');
        if (btnEl) btnEl.classList.add('active');
    }

    const catalogData = @json($allSpareparts->keyBy('id'));
    let currentTotalSubtotal = 0;

    function recalculateTable() {
        const rows = document.querySelectorAll('#selectedSparepartsTableBody tr');
        let total = 0;
        const count = rows.length;

        rows.forEach(tr => {
            const partId = tr.getAttribute('data-id');
            const unitPrice = parseFloat(tr.getAttribute('data-price')) || 0;
            const qtyInput = document.getElementById('tableQty_' + partId);
            const qty = qtyInput ? (parseInt(qtyInput.value) || 1) : 1;
            const rowSubtotal = unitPrice * qty;
            total += rowSubtotal;

            const rowSubtotalElem = document.getElementById('rowSubtotal_' + partId);
            if (rowSubtotalElem) {
                rowSubtotalElem.innerText = 'Rp ' + rowSubtotal.toLocaleString('id-ID');
            }
        });

        currentTotalSubtotal = total;

        const tabBadge = document.getElementById('tabPartsCountBadge');
        if (tabBadge) tabBadge.innerText = count;

        const badge = document.getElementById('selectedSparepartsCountBadge');
        if (badge) badge.innerText = count + ' Item';

        const modalCountText = document.getElementById('modalActiveCountText');
        if (modalCountText) modalCountText.innerText = count + ' Suku Cadang Terpasang';

        const subtotalText = document.getElementById('sparepartsSubtotalText');
        if (subtotalText) subtotalText.innerText = 'Rp ' + total.toLocaleString('id-ID');

        const sideSubtotalText = document.getElementById('sideSubtotalText');
        if (sideSubtotalText) sideSubtotalText.innerText = 'Rp ' + total.toLocaleString('id-ID');

        const btnApplyTop = document.getElementById('btnApplySubtotalTop');
        if (btnApplyTop) {
            btnApplyTop.style.opacity = total > 0 ? '1' : '0.45';
            btnApplyTop.disabled = total <= 0;
        }

        const emptyState = document.getElementById('emptyPartsState');
        if (emptyState) emptyState.classList.toggle('d-none', count > 0);
    }

    function adjustQty(partId, delta) {
        const input = document.getElementById('tableQty_' + partId);
        if (input) {
            let val = (parseInt(input.value) || 1) + delta;
            if (val < 1) val = 1;
            if (val > 99) val = 99;
            input.value = val;
            recalculateTable();
        }
    }

    function removeSelectedPart(partId) {
        const tr = document.getElementById('tableRow_' + partId);
        if (tr) tr.remove();
        const modalBtn = document.getElementById('modalBtn_' + partId);
        if (modalBtn) {
            modalBtn.className = 'btn btn-sm btn-dark px-2.5 py-1 rounded-2 fw-semibold flex-shrink-0';
            modalBtn.textContent = '+ Pilih';
        }
        recalculateTable();
    }

    function togglePartFromModal(partId) {
        const part = catalogData[partId];
        if (!part) return;

        const existingRow = document.getElementById('tableRow_' + partId);
        const modalBtn = document.getElementById('modalBtn_' + partId);

        if (existingRow) {
            existingRow.remove();
            if (modalBtn) {
                modalBtn.className = 'btn btn-sm btn-dark px-2.5 py-1 rounded-2 fw-semibold flex-shrink-0';
                modalBtn.textContent = '+ Pilih';
            }
        } else {
            const tbody = document.getElementById('selectedSparepartsTableBody');
            const unitPrice = parseFloat(part.price) || 0;
            const priceFormatted = unitPrice.toLocaleString('id-ID');

            const imgHtml = part.image
                ? `<img src="${part.image}" alt="${part.name}" class="rounded-2 object-fit-cover border" style="width: 38px; height: 38px; min-width: 38px;">`
                : `<div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 38px; height: 38px; min-width: 38px;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div>`;

            const trHtml = `
                <tr id="tableRow_${part.id}" data-id="${part.id}" data-price="${unitPrice}">
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2.5">
                            ${imgHtml}
                            <div class="min-w-0">
                                <div class="fw-semibold text-dark text-truncate" title="${part.name}" style="font-size: 0.83rem;">${part.name}</div>
                                <div class="d-flex align-items-center gap-1.5">
                                    <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.66rem;">${part.sku}</span>
                                    <span class="text-muted" style="font-size: 0.7rem;">Stok: ${part.stock}</span>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="spareparts[]" value="${part.id}">
                    </td>
                    <td class="font-monospace text-dark">Rp ${priceFormatted}</td>
                    <td class="text-center">
                        <div class="input-group input-group-sm justify-content-center mx-auto" style="width: 98px;">
                            <button type="button" class="btn btn-outline-secondary px-2 py-0.5" onclick="adjustQty(${part.id}, -1)">-</button>
                            <input type="number" name="sparepart_quantities[${part.id}]" id="tableQty_${part.id}"
                                   value="1" min="1" max="99"
                                   class="form-control text-center fw-bold font-monospace px-1"
                                   style="font-size: 0.82rem;" onchange="recalculateTable()">
                            <button type="button" class="btn btn-outline-secondary px-2 py-0.5" onclick="adjustQty(${part.id}, 1)">+</button>
                        </div>
                    </td>
                    <td>
                        <input type="text" name="sparepart_notes[${part.id}]" value=""
                               placeholder="Contoh: 1 Set Baru"
                               class="form-control form-control-sm" style="font-size: 0.78rem; height: 32px; border-radius: 7px;">
                    </td>
                    <td class="text-end fw-bold font-monospace text-dark" id="rowSubtotal_${part.id}">
                        Rp ${priceFormatted}
                    </td>
                    <td class="pe-4 text-center">
                        <button type="button" class="btn btn-sm p-1 rounded-2" style="color: #e11d48; border: 1px solid #fecdd3; background: #fff;" title="Hapus" onclick="removeSelectedPart(${part.id})">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                        </button>
                    </td>
                </tr>
            `;

            tbody.insertAdjacentHTML('beforeend', trHtml);

            if (modalBtn) {
                modalBtn.className = 'btn btn-sm btn-light border text-success px-2.5 py-1 rounded-2 fw-semibold flex-shrink-0';
                modalBtn.textContent = 'Terpasang';
            }
        }

        recalculateTable();
    }

    function filterModalSpareparts() {
        const filter = (document.getElementById('modalPartSearchInput')?.value || '').toLowerCase().trim();
        document.querySelectorAll('.modal-part-card').forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const sku = card.getAttribute('data-sku') || '';
            card.style.display = (!filter || name.includes(filter) || sku.includes(filter)) ? '' : 'none';
        });
    }

    function applySubtotalToPrice() {
        if (currentTotalSubtotal > 0) {
            const costInput = document.getElementById('estimatedCostInput');
            if (costInput) costInput.value = Math.round(currentTotalSubtotal);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        recalculateTable();
    });
</script>
