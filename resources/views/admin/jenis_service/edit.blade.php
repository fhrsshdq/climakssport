@extends('admin.layout')

@section('title', 'Edit Paket - ' . $jenisService->name)

@section('content')
<div class="container-fluid px-0 pb-5 font-jakarta">

    <form action="{{ route('admin.jenis-service.update', $jenisService->id) }}" method="POST" id="editServiceForm">
        @csrf
        @method('PUT')

        <!-- ======================================================== -->
        <!-- TOP HEADER & ACTION BAR                                  -->
        <!-- ======================================================== -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pt-1">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1.5">
                    <a href="{{ route('admin.jenis-service.index') }}" class="text-secondary small text-decoration-none d-inline-flex align-items-center gap-1 fw-medium">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Paket
                    </a>
                    <span class="text-muted small">&bull;</span>
                    <span class="badge font-outfit text-uppercase px-2 py-0.5" style="background: #0f172a; color: #ffffff; font-size: 0.68rem;">
                        ID Paket #{{ $jenisService->id }}
                    </span>
                </div>
                <h1 class="font-jakarta mb-0 text-dark" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.5rem); line-height: 1.15; color: #0f172a;">
                    {{ $jenisService->name }}
                </h1>
                <p class="text-muted small mb-0 mt-1">
                    Atur tarif biaya, durasi waktu, rincian suku cadang yang diganti, serta titik inspeksi servis showroom.
                </p>
            </div>

            <!-- Tombol Aksi di Header Atas (Bisa Langsung Simpan Tanpa Perlu Scroll) -->
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.jenis-service.index') }}" class="btn btn-white border px-3 rounded-3 fw-semibold text-secondary shadow-2xs" style="height: 42px; line-height: 26px; font-size: 0.85rem; background: #ffffff;">
                    Batal
                </a>
                <button type="submit" class="btn btn-dark px-4 rounded-3 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="background: #0f172a; height: 42px; font-size: 0.85rem; color: #ffffff;">
                    <i class="bi bi-check2-circle fs-6"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 p-3.5" style="background: #fef2f2; border: 1px solid #fecaca !important;">
                <div class="d-flex align-items-start gap-2.5">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-danger mt-0.5"></i>
                    <div>
                        <strong class="d-block mb-1 text-danger">Terdapat kesalahan pada pengisian form:</strong>
                        <ul class="mb-0 small ps-3 text-danger-emphasis">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- ======================================================== -->
        <!-- SEKSI 1: INFORMASI UTAMA & PENGATURAN PAKET (2 KOLOM)    -->
        <!-- ======================================================== -->
        <div class="row g-4 mb-4 align-items-stretch">
            
            <!-- KOLOM KIRI: Identitas Layanan & Estimasi Biaya (Col-7) -->
            <div class="col-12 col-lg-7 d-flex flex-column">
                <div class="card border-0 rounded-4 shadow-2xs h-100 bg-white overflow-hidden" style="border: 1px solid #edf2f7 !important;">
                    <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge text-uppercase font-outfit" style="background: #0f172a; color: #ffffff; font-size: 0.65rem;">
                                01
                            </span>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem;">
                                Identitas Layanan &amp; Estimasi Tarif
                            </h6>
                        </div>
                        <span class="badge font-monospace text-muted px-2 py-0.5" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.7rem;">
                            Wajib Diisi
                        </span>
                    </div>

                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <!-- Nama Paket Layanan -->
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark small mb-1">
                                    Nama Paket Layanan <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name', $jenisService->name) }}" required 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       placeholder="Contoh: Paket Servis Ringan (Minor Service - 10.000 KM)" 
                                       style="height: 44px; font-size: 0.92rem; border-radius: 10px;">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Baris 2 Kolom: Kategori & Durasi -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">
                                        Kategori Bidang Servis
                                    </label>
                                    <input type="text" name="category" list="categorySuggestions" value="{{ old('category', $jenisService->category) }}" 
                                           class="form-control" 
                                           placeholder="Pilih atau ketik kategori..." 
                                           style="height: 44px; font-size: 0.88rem; border-radius: 10px;">
                                    <datalist id="categorySuggestions">
                                        <option value="Perawatan Rutin & Mesin">
                                        <option value="Sistem Pengereman & Pendingin">
                                        <option value="Major Service & Tune-Up Total">
                                        <option value="Diagnosis & Komputer ECU">
                                        <option value="Detailing & Proteksi Bodi">
                                    </datalist>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">
                                        Estimasi Waktu Pengerjaan
                                    </label>
                                    <input type="text" name="estimated_duration" value="{{ old('estimated_duration', $jenisService->estimated_duration ?: '1.5 - 2 Jam') }}" 
                                           class="form-control" 
                                           placeholder="Contoh: 1.5 - 2 Jam / 3 - 4 Jam" 
                                           style="height: 44px; font-size: 0.88rem; border-radius: 10px;">
                                </div>
                            </div>

                            <!-- Baris 2 Kolom: Estimasi Biaya & Garansi -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <label class="form-label fw-bold text-dark small mb-0">
                                            Estimasi Biaya Paket (Rp)
                                        </label>
                                        <button type="button" class="btn btn-link p-0 text-decoration-none small text-dark fw-semibold" id="btnApplySubtotalTop" style="font-size: 0.72rem; display: none;" onclick="applySubtotalToPrice()">
                                            <i class="bi bi-magic me-0.5"></i> Salin Subtotal
                                        </button>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 fw-bold text-dark font-outfit" style="border-radius: 10px 0 0 10px; font-size: 0.9rem;">
                                            Rp
                                        </span>
                                        <input type="number" name="estimated_cost" id="estimatedCostInput" value="{{ old('estimated_cost', $jenisService->estimated_cost ? (int)$jenisService->estimated_cost : null) }}" min="0" step="10000" 
                                               class="form-control border-start-0 font-outfit fw-bold @error('estimated_cost') is-invalid @enderror" 
                                               placeholder="2500000" 
                                               style="height: 44px; font-size: 0.95rem; border-radius: 0 10px 10px 0;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark small mb-1">
                                        Jaminan Garansi Layanan
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 10px 0 0 10px;">
                                            <i class="bi bi-shield-check text-dark"></i>
                                        </span>
                                        <input type="text" name="warranty" value="{{ old('warranty', $jenisService->warranty) }}" 
                                               class="form-control border-start-0 font-jakarta" 
                                               placeholder="Contoh: Garansi 3 Bulan / 3.000 KM" 
                                               style="height: 44px; font-size: 0.88rem; border-radius: 0 10px 10px 0;">
                                    </div>
                                </div>
                            </div>

                            <!-- Deskripsi Ringkas Layanan -->
                            <div class="mb-0">
                                <label class="form-label fw-bold text-dark small mb-1">
                                    Deskripsi Ringkas Layanan
                                </label>
                                <textarea name="description" rows="2" class="form-control" 
                                          placeholder="Ringkasan penjelasan mengenai manfaat dan tujuan paket servis ini..." 
                                          style="font-size: 0.85rem; border-radius: 10px; line-height: 1.5;">{{ old('description', $jenisService->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Simbol Icon, Status Showroom & Box Subtotal (Col-5) -->
            <div class="col-12 col-lg-5 d-flex flex-column">
                <div class="card border-0 rounded-4 shadow-2xs h-100 bg-white overflow-hidden" style="border: 1px solid #edf2f7 !important;">
                    <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge text-uppercase font-outfit" style="background: #0f172a; color: #ffffff; font-size: 0.65rem;">
                                02
                            </span>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem;">
                                Visibilitas &amp; Simbol Layanan
                            </h6>
                        </div>
                    </div>

                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <!-- Toggle Publikasi Showroom -->
                            <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="form-check form-switch d-flex align-items-center justify-content-between ps-0 mb-0">
                                    <div>
                                        <label class="form-check-label fw-bold text-dark d-block" for="is_active" style="font-size: 0.88rem;">
                                            Publikasikan ke Showroom
                                        </label>
                                        <small class="text-secondary d-block" style="font-size: 0.74rem;">
                                            Customer dapat langsung memilih paket ini saat booking servis.
                                        </small>
                                    </div>
                                    <input class="form-check-input ms-3" type="checkbox" role="switch" name="is_active" id="is_active" value="1" 
                                           {{ old('is_active', $jenisService->is_active) ? 'checked' : '' }} style="width: 2.75em; height: 1.45em; cursor: pointer;">
                                </div>
                            </div>

                            <!-- Pilihan Simbol Icon Layanan (Grid 4x2 Rapi) -->
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark small mb-1 d-block">
                                    Simbol / Icon Representatif
                                </label>
                                
                                @php
                                    $iconOptions = [
                                        ['val' => 'bi-wrench-adjustable',  'label' => 'Mekanikal & Mesin'],
                                        ['val' => 'bi-cpu',                'label' => 'Diagnosis ECU'],
                                        ['val' => 'bi-disc',               'label' => 'Pengereman & Rem'],
                                        ['val' => 'bi-gear-wide-connected', 'label' => 'Transmisi & Gear'],
                                        ['val' => 'bi-wind',               'label' => 'Cooling & AC'],
                                        ['val' => 'bi-shield-check',       'label' => 'Detailing & PPF'],
                                        ['val' => 'bi-speedometer2',       'label' => 'Performa & Dyno'],
                                        ['val' => 'bi-droplet-half',       'label' => 'Fluida & Pelumas'],
                                    ];
                                    $selectedIcon = old('icon', $jenisService->icon ?: 'bi-wrench-adjustable');
                                @endphp

                                <div class="row g-2">
                                    @foreach($iconOptions as $opt)
                                        <div class="col-6">
                                            <label class="p-2 rounded-3 border d-flex align-items-center gap-2 cursor-pointer w-100" 
                                                   style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.76rem; transition: all 0.15s ease;">
                                                <input type="radio" name="icon" value="{{ $opt['val'] }}" {{ $selectedIcon === $opt['val'] ? 'checked' : '' }} class="form-check-input my-0">
                                                <i class="bi {{ $opt['val'] }} text-dark fs-6"></i>
                                                <span class="text-dark fw-medium text-truncate">{{ $opt['label'] }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Info Ringkasan Subtotal Suku Cadang Terpasang -->
                        <div class="p-3 rounded-3 mt-2" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="text-secondary d-block" style="font-size: 0.72rem;">Subtotal Nilai Suku Cadang:</small>
                                    <span class="fw-bold font-outfit text-dark fs-6" id="sideSubtotalText">Rp 0</span>
                                </div>
                                <button type="button" class="btn btn-outline-dark btn-sm rounded-3 fw-semibold" style="font-size: 0.75rem;" onclick="applySubtotalToPrice()">
                                    <i class="bi bi-magic me-1"></i> Terapkan ke Biaya
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- ======================================================== -->
        <!-- SEKSI 2: TABEL SUKU CADANG TERPILIH (FULL WIDTH CARD)   -->
        <!-- ======================================================== -->
        @php
            $attachedParts = $jenisService->spareparts->keyBy('id');
            $oldSpareparts = old('spareparts', $attachedParts->keys()->toArray());
        @endphp

        <div class="card border-0 rounded-4 shadow-2xs mb-4 bg-white overflow-hidden" style="border: 1px solid #edf2f7 !important;">
            <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" style="border-color: #f1f5f9 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #0f172a; color: #ffffff;">
                        <i class="bi bi-box-seam fs-6"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.98rem; letter-spacing: -0.01em;">
                                Suku Cadang &amp; Komponen yang Diganti Baru
                            </h6>
                            <span class="badge font-outfit fw-bold px-2.5 py-1" id="selectedSparepartsCountBadge" style="background: #0f172a; color: #ffffff; font-size: 0.72rem;">
                                {{ count($oldSpareparts) }} Item Terpasang
                            </span>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">
                            Suku cadang resmi yang otomatis terpasang pada kendaraan dan tampil transparan saat customer booking di showroom.
                        </small>
                    </div>
                </div>

                <!-- Tombol Buka Katalog Sparepart -->
                <div>
                    <button type="button" class="btn btn-dark rounded-3 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" 
                            data-bs-toggle="modal" data-bs-target="#sparepartCatalogModal" 
                            style="background: #0f172a; height: 40px; padding: 0 18px; font-size: 0.84rem;">
                        <i class="bi bi-plus-circle fs-6"></i>
                        <span>Tambah Sparepart dari Katalog</span>
                    </button>
                </div>
            </div>

            <div class="card-body p-0">
                <!-- TABEL PENUH DAFTAR SPAREPART TERPILIH -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 font-jakarta" style="font-size: 0.84rem;">
                        <thead class="table-light text-secondary font-monospace text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                            <tr>
                                <th style="padding-left: 1.5rem; width: 35%;">Komponen Suku Cadang</th>
                                <th style="width: 15%;">Harga Satuan</th>
                                <th style="width: 15%;" class="text-center">Jumlah (Qty)</th>
                                <th style="width: 20%;">Catatan / Keterangan</th>
                                <th style="width: 15%; text-align: right; padding-right: 1.5rem;">Subtotal</th>
                                <th style="width: 60px;" class="text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="selectedSparepartsTableBody">
                            @foreach($allSpareparts as $part)
                                @if(in_array($part->id, $oldSpareparts))
                                    @php
                                        $qty = old("sparepart_quantities.{$part->id}", $attachedParts[$part->id]->pivot->quantity ?? 1);
                                        $note = old("sparepart_notes.{$part->id}", $attachedParts[$part->id]->pivot->notes ?? '');
                                        $rowSubtotal = (float)$part->price * $qty;
                                    @endphp
                                    <tr id="tableRow_{{ $part->id }}" data-id="{{ $part->id }}" data-price="{{ (float)$part->price }}">
                                        <td style="padding-left: 1.5rem;">
                                            <div class="d-flex align-items-center gap-3">
                                                @if($part->image)
                                                    <img src="{{ $part->image }}" alt="{{ $part->name }}" class="rounded-2 object-fit-cover border shadow-2xs" style="width: 44px; height: 44px; min-width: 44px;">
                                                @else
                                                    <div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 44px; height: 44px; min-width: 44px;">
                                                        <i class="bi bi-box-seam fs-5"></i>
                                                    </div>
                                                @endif
                                                <div class="text-truncate">
                                                    <div class="fw-bold text-dark text-truncate" title="{{ $part->name }}" style="font-size: 0.88rem;">{{ $part->name }}</div>
                                                    <div class="d-flex align-items-center gap-2 mt-0.5">
                                                        <span class="badge bg-light text-secondary border font-monospace px-1.5 py-0.5" style="font-size: 0.7rem;">{{ $part->sku }}</span>
                                                        <span class="text-muted small" style="font-size: 0.72rem;">Stok: {{ $part->stock }} Unit</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Hidden input ID terkirim saat form disubmit -->
                                            <input type="hidden" name="spareparts[]" value="{{ $part->id }}">
                                        </td>
                                        <td>
                                            <span class="font-outfit fw-medium text-dark">Rp {{ number_format($part->price, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="input-group input-group-sm justify-content-center mx-auto" style="width: 105px;">
                                                <button type="button" class="btn btn-outline-secondary px-2.5 py-1" onclick="adjustQty({{ $part->id }}, -1)">-</button>
                                                <input type="number" name="sparepart_quantities[{{ $part->id }}]" id="tableQty_{{ $part->id }}" 
                                                       value="{{ $qty }}" min="1" max="99" 
                                                       class="form-control text-center font-outfit fw-bold px-1" 
                                                       style="font-size: 0.86rem;" onchange="recalculateTable()">
                                                <button type="button" class="btn btn-outline-secondary px-2.5 py-1" onclick="adjustQty({{ $part->id }}, 1)">+</button>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" name="sparepart_notes[{{ $part->id }}]" value="{{ $note }}" 
                                                   placeholder="Contoh: 4 Botol, 1 Set Depan" 
                                                   class="form-control form-control-sm" style="font-size: 0.8rem; height: 34px; border-radius: 8px;">
                                        </td>
                                        <td style="text-align: right; padding-right: 1.5rem;">
                                            <span class="fw-bold font-outfit text-dark fs-6" id="rowSubtotal_{{ $part->id }}">
                                                Rp {{ number_format($rowSubtotal, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm p-1.5 rounded-2" title="Hapus komponen dari paket" onclick="removeSelectedPart({{ $part->id }})">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>

                    <!-- State Kosong jika belum ada sparepart yang dipilih -->
                    <div id="emptyPartsState" class="text-center py-5 text-muted small {{ count($oldSpareparts) > 0 ? 'd-none' : '' }}">
                        <i class="bi bi-box-seam fs-2 d-block text-secondary mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">Belum Ada Suku Cadang Terpasang</h6>
                        <p class="text-secondary small mb-3">Klik tombol di bawah untuk memilih komponen resmi dari katalog inventaris showroom.</p>
                        <button type="button" class="btn btn-dark btn-sm px-3.5 py-2 rounded-3 fw-bold" data-bs-toggle="modal" data-bs-target="#sparepartCatalogModal">
                            <i class="bi bi-plus-circle me-1.5"></i> Buka Katalog Sparepart
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card Footer: Subtotal Bar -->
            <div class="card-footer bg-light px-4 py-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-3" style="border-color: #f1f5f9 !important;">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-secondary small">Total Nilai Suku Cadang Terpasang:</span>
                    <span class="fw-bold font-outfit text-dark fs-5" id="sparepartsSubtotalText">Rp 0</span>
                </div>
                <div class="text-end">
                    <span class="text-muted small">*Data suku cadang otomatis tersinkronisasi dengan modul inventaris Climax Sport</span>
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- SEKSI 3: CAKUPAN SERVIS & KEUNGGULAN SHOWROOM (2 KOLOM)  -->
        <!-- ======================================================== -->
        <div class="row g-4 mb-4">
            
            <!-- KOLOM KIRI: Apa Saja yang Di-service / Diperiksa -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 rounded-4 shadow-2xs h-100 bg-white overflow-hidden" style="border: 1px solid #edf2f7 !important;">
                    <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-tools text-dark"></i>
                            <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.95rem;">
                                Apa Saja yang Di-service / Diperiksa?
                            </h6>
                        </div>
                        <span class="badge text-muted font-monospace" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.7rem;">
                            1 baris = 1 poin inspeksi
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <textarea name="inspection_points" rows="6" class="form-control font-monospace" 
                                  placeholder="Pengurasan total oli mesin lama & flushing ruang karter mesin&#10;Pengecekan 25 titik keselamatan berkendara (tekanan ban, rem, lampu)&#10;Pembersihan elemen saringan udara (air cleaner)&#10;Pengecekan voltase baterai / aki mobil" 
                                  style="font-size: 0.84rem; border-radius: 10px; line-height: 1.6;">{{ old('inspection_points', $jenisService->inspection_points) }}</textarea>
                        <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">
                            <i class="bi bi-info-circle me-1"></i> Setiap baris teks otomatis ditampilkan sebagai poin checklist pengerjaan bagi customer showroom.
                        </small>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Keunggulan Showroom Climax Sport -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 rounded-4 shadow-2xs h-100 bg-white overflow-hidden" style="border: 1px solid #edf2f7 !important;">
                    <div class="card-header bg-white py-3.5 px-4 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-star-fill text-warning"></i>
                            <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.95rem;">
                                Keunggulan Fasilitas Showroom Kita
                            </h6>
                        </div>
                        <span class="badge text-muted font-monospace" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.7rem;">
                            1 baris = 1 keunggulan
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <textarea name="advantages" rows="6" class="form-control font-monospace" 
                                  placeholder="Pengerjaan cepat & presisi (Express 90-Minute Pitstop Service)&#10;100% Produk pelumas resmi bersegel original pabrikan&#10;Dedicated Low-Chassis Hydraulic Lift (Aman untuk mobil ceper < 90mm)&#10;Free Hydrophobic Foam Wash & Vacuum Interior sebelum serah terima unit" 
                                  style="font-size: 0.84rem; border-radius: 10px; line-height: 1.6;">{{ old('advantages', $jenisService->advantages) }}</textarea>
                        <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">
                            <i class="bi bi-info-circle me-1"></i> Alasan kuat mengapa customer harus memilih servis di showroom Climax Sport dibanding bengkel umum.
                        </small>
                    </div>
                </div>
            </div>

        </div>

        <!-- ======================================================== -->
        <!-- BOTTOM ACTION BAR                                        -->
        <!-- ======================================================== -->
        <div class="card border-0 rounded-4 shadow-2xs p-3.5 bg-white d-flex flex-row align-items-center justify-content-between" style="border: 1px solid #edf2f7 !important;">
            <button type="button" class="btn btn-outline-danger px-3.5 rounded-3 fw-semibold d-inline-flex align-items-center gap-1.5" 
                    data-bs-toggle="modal" data-bs-target="#deleteServiceModal{{ $jenisService->id }}" style="height: 44px; font-size: 0.85rem;">
                <i class="bi bi-trash3"></i>
                <span>Hapus Paket Ini</span>
            </button>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.jenis-service.index') }}" class="btn btn-white border px-4 rounded-3 fw-semibold text-secondary" style="height: 44px; line-height: 28px; font-size: 0.88rem;">
                    Batal
                </a>
                <button type="submit" class="btn btn-dark px-4 rounded-3 fw-bold d-inline-flex align-items-center gap-2" style="background: #0f172a; height: 44px; font-size: 0.88rem; color: #ffffff;">
                    <i class="bi bi-check2-circle fs-6"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>

    </form>

    <!-- Modal Konfirmasi Hapus Paket Servis -->
    <div class="modal fade" id="deleteServiceModal{{ $jenisService->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-4 border-0 shadow font-jakarta">
                <div class="modal-body text-center p-4">
                    <div class="mb-3 text-secondary">
                        <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Hapus Paket Servis?</h5>
                    <p class="text-muted small mb-4">
                        Paket <strong>"{{ $jenisService->name }}"</strong> akan dihapus permanen dari sistem.
                    </p>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light w-50 rounded-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('admin.jenis-service.destroy', $jenisService->id) }}" method="POST" class="w-50">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100 rounded-3 fw-bold">Ya, Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL KATALOG SPAREPART (UNTUK MEMILIH KOMPONEN)         -->
    <!-- ======================================================== -->
    <div class="modal fade" id="sparepartCatalogModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg font-jakarta">
                <div class="modal-header border-bottom px-4 py-3" style="border-color: #f1f5f9 !important;">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #0f172a; color: #ffffff;">
                            <i class="bi bi-box-seam fs-6"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">Katalog Suku Cadang &amp; Pelumas</h6>
                            <small class="text-muted" style="font-size: 0.74rem;">Pilih komponen inventaris yang ingin dimasukkan ke dalam paket servis ini</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <!-- Search Input Filter -->
                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 8px 0 0 8px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="modalPartSearchInput" class="form-control border-start-0" 
                               placeholder="Ketik nama komponen atau nomor SKU untuk mencari..." 
                               style="height: 38px; font-size: 0.82rem; border-radius: 0 8px 8px 0;" oninput="filterModalSpareparts()">
                    </div>

                    <!-- Grid Spareparts List in Modal -->
                    <div class="row g-2.5" id="modalSparepartsGrid">
                        @foreach($allSpareparts as $part)
                            @php
                                $isAttached = in_array($part->id, $oldSpareparts);
                            @endphp
                            <div class="col-12 col-md-6 modal-part-card" 
                                 id="modalPartCard_{{ $part->id }}"
                                 data-id="{{ $part->id }}"
                                 data-name="{{ strtolower($part->name) }}"
                                 data-sku="{{ strtolower($part->sku) }}">
                                <div class="p-2.5 rounded-3 border bg-white h-100 d-flex align-items-center justify-content-between gap-2 shadow-2xs" 
                                     style="border-color: #e2e8f0 !important;">
                                    <div class="d-flex align-items-center gap-2.5" style="min-width: 0; flex: 1;">
                                        @if($part->image)
                                            <img src="{{ $part->image }}" alt="{{ $part->name }}" class="rounded-2 object-fit-cover border" style="width: 44px; height: 44px; min-width: 44px;">
                                        @else
                                            <div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 44px; height: 44px; min-width: 44px;">
                                                <i class="bi bi-box-seam fs-5"></i>
                                            </div>
                                        @endif
                                        <div class="text-truncate">
                                            <div class="fw-bold text-dark text-truncate" title="{{ $part->name }}" style="font-size: 0.84rem;">
                                                {{ $part->name }}
                                            </div>
                                            <div class="d-flex align-items-center gap-2 mt-0.5" style="font-size: 0.72rem;">
                                                <span class="badge bg-light text-secondary border font-monospace px-1 py-0">{{ $part->sku }}</span>
                                                <span class="text-dark fw-bold font-outfit">Rp {{ number_format($part->price, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-sm px-2.5 py-1 rounded-2 fw-semibold {{ $isAttached ? 'btn-light border text-success' : 'btn-dark' }}" 
                                                id="modalBtn_{{ $part->id }}" 
                                                style="font-size: 0.75rem;" 
                                                onclick="togglePartFromModal({{ $part->id }})">
                                            @if($isAttached)
                                                <i class="bi bi-check-lg me-1"></i> Terpasang
                                            @else
                                                <i class="bi bi-plus-lg me-1"></i> Pilih
                                            @endif
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-2.5 d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                    <span class="text-muted small" id="modalActiveCountText">{{ count($oldSpareparts) }} Suku Cadang Terpasang</span>
                    <button type="button" class="btn btn-dark px-4 fw-bold rounded-3" data-bs-dismiss="modal" style="height: 38px; font-size: 0.82rem;">
                        Selesai Memilih
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- JAVASCRIPT: Interaktivitas Tabel Sparepart & Modal Katalog -->
<script>
    // Data JSON seluruh katalog sparepart
    const catalogData = @json($allSpareparts->keyBy('id'));
    let currentTotalSubtotal = 0;

    function recalculateTable() {
        const rows = document.querySelectorAll('#selectedSparepartsTableBody tr');
        let total = 0;
        let count = rows.length;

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

        // Update badge jumlah item
        const badge = document.getElementById('selectedSparepartsCountBadge');
        if (badge) {
            badge.innerText = count + ' Item Terpasang';
        }

        const modalCountText = document.getElementById('modalActiveCountText');
        if (modalCountText) {
            modalCountText.innerText = count + ' Suku Cadang Terpasang';
        }

        // Update teks subtotal
        const subtotalText = document.getElementById('sparepartsSubtotalText');
        if (subtotalText) {
            subtotalText.innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        const sideSubtotalText = document.getElementById('sideSubtotalText');
        if (sideSubtotalText) {
            sideSubtotalText.innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Tombol terapkan subtotal di atas
        const btnApplyTop = document.getElementById('btnApplySubtotalTop');
        if (btnApplyTop) {
            if (total > 0) {
                btnApplyTop.style.display = 'inline-block';
            } else {
                btnApplyTop.style.display = 'none';
            }
        }

        // Tampilkan/sembunyikan empty state
        const emptyState = document.getElementById('emptyPartsState');
        if (emptyState) {
            if (count === 0) {
                emptyState.classList.remove('d-none');
            } else {
                emptyState.classList.add('d-none');
            }
        }
    }

    function adjustQty(partId, delta) {
        const input = document.getElementById('tableQty_' + partId);
        if (input) {
            let val = parseInt(input.value) || 1;
            val += delta;
            if (val < 1) val = 1;
            if (val > 99) val = 99;
            input.value = val;
            recalculateTable();
        }
    }

    function removeSelectedPart(partId) {
        const tr = document.getElementById('tableRow_' + partId);
        if (tr) {
            tr.remove();
        }

        // Update tombol di modal katalog
        const modalBtn = document.getElementById('modalBtn_' + partId);
        if (modalBtn) {
            modalBtn.className = 'btn btn-sm btn-dark px-2.5 py-1 rounded-2 fw-semibold';
            modalBtn.innerHTML = '<i class="bi bi-plus-lg me-1"></i> Pilih';
        }

        recalculateTable();
    }

    function togglePartFromModal(partId) {
        const part = catalogData[partId];
        if (!part) return;

        const existingRow = document.getElementById('tableRow_' + partId);
        const modalBtn = document.getElementById('modalBtn_' + partId);

        if (existingRow) {
            // Jika sudah ada, hapus
            existingRow.remove();
            if (modalBtn) {
                modalBtn.className = 'btn btn-sm btn-dark px-2.5 py-1 rounded-2 fw-semibold';
                modalBtn.innerHTML = '<i class="bi bi-plus-lg me-1"></i> Pilih';
            }
        } else {
            // Tambahkan baris baru ke tabel
            const tbody = document.getElementById('selectedSparepartsTableBody');
            const unitPrice = parseFloat(part.price) || 0;
            const priceFormatted = unitPrice.toLocaleString('id-ID');

            const imgHtml = part.image 
                ? `<img src="${part.image}" alt="${part.name}" class="rounded-2 object-fit-cover border shadow-2xs" style="width: 44px; height: 44px; min-width: 44px;">`
                : `<div class="rounded-2 bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 44px; height: 44px; min-width: 44px;"><i class="bi bi-box-seam fs-5"></i></div>`;

            const trHtml = `
                <tr id="tableRow_${part.id}" data-id="${part.id}" data-price="${unitPrice}">
                    <td style="padding-left: 1.5rem;">
                        <div class="d-flex align-items-center gap-3">
                            ${imgHtml}
                            <div class="text-truncate">
                                <div class="fw-bold text-dark text-truncate" title="${part.name}" style="font-size: 0.88rem;">${part.name}</div>
                                <div class="d-flex align-items-center gap-2 mt-0.5">
                                    <span class="badge bg-light text-secondary border font-monospace px-1.5 py-0.5" style="font-size: 0.7rem;">${part.sku}</span>
                                    <span class="text-muted small" style="font-size: 0.72rem;">Stok: ${part.stock} Unit</span>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="spareparts[]" value="${part.id}">
                    </td>
                    <td>
                        <span class="font-outfit fw-medium text-dark">Rp ${priceFormatted}</span>
                    </td>
                    <td class="text-center">
                        <div class="input-group input-group-sm justify-content-center mx-auto" style="width: 105px;">
                            <button type="button" class="btn btn-outline-secondary px-2.5 py-1" onclick="adjustQty(${part.id}, -1)">-</button>
                            <input type="number" name="sparepart_quantities[${part.id}]" id="tableQty_${part.id}" 
                                   value="1" min="1" max="99" 
                                   class="form-control text-center font-outfit fw-bold px-1" 
                                   style="font-size: 0.86rem;" onchange="recalculateTable()">
                            <button type="button" class="btn btn-outline-secondary px-2.5 py-1" onclick="adjustQty(${part.id}, 1)">+</button>
                        </div>
                    </td>
                    <td>
                        <input type="text" name="sparepart_notes[${part.id}]" value="" 
                               placeholder="Contoh: 1 Set Baru" 
                               class="form-control form-control-sm" style="font-size: 0.8rem; height: 34px; border-radius: 8px;">
                    </td>
                    <td style="text-align: right; padding-right: 1.5rem;">
                        <span class="fw-bold font-outfit text-dark fs-6" id="rowSubtotal_${part.id}">
                            Rp ${priceFormatted}
                        </span>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm p-1.5 rounded-2" title="Hapus komponen dari paket" onclick="removeSelectedPart(${part.id})">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </td>
                </tr>
            `;

            tbody.insertAdjacentHTML('beforeend', trHtml);

            if (modalBtn) {
                modalBtn.className = 'btn btn-sm btn-light border text-success px-2.5 py-1 rounded-2 fw-semibold';
                modalBtn.innerHTML = '<i class="bi bi-check-lg me-1"></i> Terpasang';
            }
        }

        recalculateTable();
    }

    function filterModalSpareparts() {
        const input = document.getElementById('modalPartSearchInput');
        const filter = input ? input.value.toLowerCase().trim() : '';
        const cards = document.querySelectorAll('.modal-part-card');

        cards.forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const sku = card.getAttribute('data-sku') || '';

            if (filter === '' || name.includes(filter) || sku.includes(filter)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function applySubtotalToPrice() {
        if (currentTotalSubtotal > 0) {
            const costInput = document.getElementById('estimatedCostInput');
            if (costInput) {
                costInput.value = Math.round(currentTotalSubtotal);
            }
        }
    }

    // Inisialisasi hitung subtotal saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        recalculateTable();
    });
</script>
@endsection
