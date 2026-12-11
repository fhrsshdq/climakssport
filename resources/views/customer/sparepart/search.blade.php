@extends('customer.layout')

@section('title', 'Hasil Pencarian ' . $catInfo['title'] . ' - CLIMAX SPORT')

@section('content')
<style>
    .navbar, header {
        background: #09090b !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    #sparepartFilterAccordion .accordion-button:not(.collapsed) {
        background-color: #ffffff !important;
        color: #0f172a !important;
        box-shadow: none !important;
    }
</style>
<div style="background: #f8fafc; min-height: 85vh; padding-top: 144px; padding-bottom: 64px;">
    <div class="container">
        <div class="row g-4 align-items-start">

            <!-- ==================================================== -->
            <!-- LEFT SIDEBAR: PENCARIAN SAAT INI & FILTER ACCORDION  -->
            <!-- ==================================================== -->
            <div class="col-lg-3">
                <div class="bg-white rounded-3 border overflow-hidden shadow-sm" style="border-color: #e2e8f0 !important;">
                    <!-- Pencarian Saat Ini -->
                    <div class="p-4 border-bottom d-flex align-items-center gap-3" style="border-color: #f1f5f9 !important;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 42px; height: 42px; background: #f1f5f9; color: #0f172a;">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-uppercase fw-bold text-muted" style="font-size: 0.68rem; letter-spacing: 0.06em;">
                                Pencarian Saat Ini
                            </div>
                            <div class="fw-bold text-dark text-truncate" style="font-size: 0.95rem;" title="{{ $searchSummary }}">
                                {{ $searchSummary }}
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Filters -->
                    <div class="accordion accordion-flush" id="sparepartFilterAccordion">

                        @if($category === 'oli')
                        <!-- 1. Cari Oli -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterCariOli" style="font-size: 0.88rem; box-shadow: none;">
                                    Cari Oli
                                </button>
                            </h2>
                            <div id="filterCariOli" class="accordion-collapse collapse" data-bs-parent="#sparepartFilterAccordion">
                                <div class="accordion-body pt-0 pb-3">
                                    <form onsubmit="event.preventDefault(); const eng=this.engine.value, lo=this.low.value, hi=this.high.value; const q=(lo&&hi)?`${lo}-${hi}`:(lo||hi||eng); window.location.href=`{{ route('sparepart.search') }}?category=oli&q=${encodeURIComponent(q)}&summary=${encodeURIComponent('Oli - ' + [eng,lo,hi].filter(Boolean).join(' '))}`;">
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Jenis Mesin</label>
                                            <select name="engine" class="form-select form-select-sm">
                                                <option value="">Pilih Jenis Mesin</option>
                                                <option value="Bensin">Bensin</option>
                                                <option value="Diesel">Diesel</option>
                                                <option value="Hybrid Supercar">Hybrid Supercar</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Viskositas dalam suhu rendah</label>
                                            <select name="low" class="form-select form-select-sm">
                                                <option value="">Pilih Viskositas</option>
                                                @foreach(['0W','5W','10W','15W','20W'] as $v)
                                                    <option value="{{ $v }}">{{ $v }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Viskositas dalam suhu tinggi</label>
                                            <select name="high" class="form-select form-select-sm">
                                                <option value="">Pilih Viskositas</option>
                                                @foreach(['20','30','40','50','60'] as $v)
                                                    <option value="{{ $v }}">{{ $v }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @elseif($category === 'shock')
                        <!-- 1. Cari Shock -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterCariShock" style="font-size: 0.88rem; box-shadow: none;">
                                    Cari Shock
                                </button>
                            </h2>
                            <div id="filterCariShock" class="accordion-collapse collapse" data-bs-parent="#sparepartFilterAccordion">
                                <div class="accordion-body pt-0 pb-3">
                                    <form onsubmit="event.preventDefault(); const m=this.merek.value, mod=this.model.value, y=this.tahun.value; const q=m||mod||''; window.location.href=`{{ route('sparepart.search') }}?category=shock&q=${encodeURIComponent(q)}&summary=${encodeURIComponent('Shock Kendaraan ' + [m,mod,y].filter(Boolean).join(' '))}`;">
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Merek Mobil</label>
                                            <select name="merek" class="form-select form-select-sm">
                                                <option value="">-- Select Brand --</option>
                                                <option value="Porsche">Porsche</option>
                                                <option value="Ferrari">Ferrari</option>
                                                <option value="Lamborghini">Lamborghini</option>
                                                <option value="Mercedes-AMG">Mercedes-AMG</option>
                                                <option value="BMW M">BMW M</option>
                                                <option value="McLaren">McLaren</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Model Mobil</label>
                                            <select name="model" class="form-select form-select-sm">
                                                <option value="">-- Select Model --</option>
                                                <option value="911 GT3 RS">911 GT3 RS</option>
                                                <option value="SF90 Stradale">SF90 Stradale</option>
                                                <option value="Revuelto">Revuelto</option>
                                                <option value="AMG GT Black Series">AMG GT Black Series</option>
                                                <option value="M4 CSL">M4 CSL</option>
                                                <option value="750S">750S</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Tahun</label>
                                            <select name="tahun" class="form-select form-select-sm">
                                                <option value="">-- Select Year --</option>
                                                @for($y = 2026; $y >= 2018; $y--)
                                                    <option value="{{ $y }}">{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @elseif($category === 'rem')
                        <!-- 1. Cari Rem -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterCariRem" style="font-size: 0.88rem; box-shadow: none;">
                                    Cari Rem
                                </button>
                            </h2>
                            <div id="filterCariRem" class="accordion-collapse collapse" data-bs-parent="#sparepartFilterAccordion">
                                <div class="accordion-body pt-0 pb-3">
                                    <form onsubmit="event.preventDefault(); const m=this.merek.value, y=this.tahun.value, t=this.tipe.value; const q=t||m||''; window.location.href=`{{ route('sparepart.search') }}?category=rem&q=${encodeURIComponent(q)}&summary=${encodeURIComponent('Rem Kendaraan ' + [m,t,y].filter(Boolean).join(' '))}`;">
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Merek Mobil</label>
                                            <select name="merek" class="form-select form-select-sm">
                                                <option value="">-- Pilih Merek --</option>
                                                <option value="Porsche">Porsche</option>
                                                <option value="Ferrari">Ferrari</option>
                                                <option value="Lamborghini">Lamborghini</option>
                                                <option value="Mercedes-AMG">Mercedes-AMG</option>
                                                <option value="BMW M">BMW M</option>
                                                <option value="McLaren">McLaren</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Tahun</label>
                                            <select name="tahun" class="form-select form-select-sm">
                                                <option value="">-- Pilih Tahun --</option>
                                                @for($y = 2026; $y >= 2018; $y--)
                                                    <option value="{{ $y }}">{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Komponen Rem</label>
                                            <select name="tipe" class="form-select form-select-sm">
                                                <option value="">-- Pilih Komponen --</option>
                                                <option value="Carbon Ceramic">Carbon Ceramic</option>
                                                <option value="Kampas Rem">Kampas Rem (Brake Pad)</option>
                                                <option value="Disc Rotor">Disc Rotor</option>
                                                <option value="Caliper">Caliper</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @elseif($category === 'aki')
                        <!-- 1. Cari Aki -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterCariAki" style="font-size: 0.88rem; box-shadow: none;">
                                    Cari Aki
                                </button>
                            </h2>
                            <div id="filterCariAki" class="accordion-collapse collapse" data-bs-parent="#sparepartFilterAccordion">
                                <div class="accordion-body pt-0 pb-3">
                                    <form onsubmit="event.preventDefault(); const amp=this.ampere.value; window.location.href=`{{ route('sparepart.search') }}?category=aki&q=${encodeURIComponent(amp)}&summary=${encodeURIComponent('Aki - ' + (amp||'75 Amp'))}`;">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Kapasitas Ampere</label>
                                            <select name="ampere" class="form-select form-select-sm">
                                                <option value="">-- Select Ampere --</option>
                                                <option value="60 Amp">60 Amp</option>
                                                <option value="75 Amp">75 Amp</option>
                                                <option value="80 Amp">80 Amp</option>
                                                <option value="95 Amp">95 Amp</option>
                                                <option value="105 Amp">105 Amp</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @else
                        <!-- 1. Berdasarkan Ukuran -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterSpec" style="font-size: 0.88rem; box-shadow: none;">
                                    Berdasarkan Ukuran
                                </button>
                            </h2>
                            <div id="filterSpec" class="accordion-collapse collapse" data-bs-parent="#sparepartFilterAccordion">
                                <div class="accordion-body pt-0 pb-3">
                                    <form onsubmit="event.preventDefault(); const w=this.lebar.value, r=this.rasio.value, d=this.ring.value; const q=[w,r,d].filter(Boolean).join('/'); window.location.href=`{{ route('sparepart.search') }}?category={{ $category }}&q=${encodeURIComponent(q)}&summary=${encodeURIComponent('Ban ' + (w||'295') + '/' + (r||'30') + 'R' + (d||'20'))}`;">
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Lebar (mm)</label>
                                            <select name="lebar" class="form-select form-select-sm">
                                                <option value="">Pilih Lebar</option>
                                                @foreach(['245','255','265','275','285','295','305','315','325'] as $w)
                                                    <option value="{{ $w }}">{{ $w }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Aspek Rasio</label>
                                            <select name="rasio" class="form-select form-select-sm">
                                                <option value="">Pilih Rasio</option>
                                                @foreach(['25','30','35','40','45'] as $r)
                                                    <option value="{{ $r }}">{{ $r }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Diameter Ring</label>
                                            <select name="ring" class="form-select form-select-sm">
                                                <option value="">Pilih Ring</option>
                                                @foreach(['19','20','21','22'] as $d)
                                                    <option value="{{ $d }}">{{ $d }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Berdasarkan Kendaraan -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterVehicle" style="font-size: 0.88rem; box-shadow: none;">
                                    Berdasarkan Kendaraan
                                </button>
                            </h2>
                            <div id="filterVehicle" class="accordion-collapse collapse" data-bs-parent="#sparepartFilterAccordion">
                                <div class="accordion-body pt-0 pb-3">
                                    <form onsubmit="event.preventDefault(); const m=this.merek.value, mod=this.model.value, y=this.tahun.value; const q=m||mod||''; window.location.href=`{{ route('sparepart.search') }}?category={{ $category }}&q=${encodeURIComponent(q)}&summary=${encodeURIComponent('{{ $catInfo['title'] }} ' + [m,mod,y].filter(Boolean).join(' '))}`;">
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Merek Mobil</label>
                                            <select name="merek" class="form-select form-select-sm">
                                                <option value="">Pilih Merek</option>
                                                <option value="Porsche">Porsche</option>
                                                <option value="Ferrari">Ferrari</option>
                                                <option value="Lamborghini">Lamborghini</option>
                                                <option value="Mercedes-AMG">Mercedes-AMG</option>
                                                <option value="BMW M">BMW M</option>
                                                <option value="McLaren">McLaren</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small text-muted mb-1">Model</label>
                                            <select name="model" class="form-select form-select-sm">
                                                <option value="">Pilih Model</option>
                                                <option value="911 GT3 RS">911 GT3 RS</option>
                                                <option value="SF90 Stradale">SF90 Stradale</option>
                                                <option value="Revuelto">Revuelto</option>
                                                <option value="AMG GT Black Series">AMG GT Black Series</option>
                                                <option value="M4 CSL">M4 CSL</option>
                                                <option value="750S">750S</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted mb-1">Tahun</label>
                                            <select name="tahun" class="form-select form-select-sm">
                                                <option value="">Pilih Tahun</option>
                                                @for($y = 2026; $y >= 2018; $y--)
                                                    <option value="{{ $y }}">{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- 3. Harga -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterPrice" style="font-size: 0.88rem; box-shadow: none;">
                                    Harga
                                </button>
                            </h2>
                            <div id="filterPrice" class="accordion-collapse collapse" data-bs-parent="#sparepartFilterAccordion">
                                <div class="accordion-body pt-0 pb-3">
                                    <form action="{{ route('sparepart.search') }}" method="GET">
                                        <input type="hidden" name="category" value="{{ $category }}">
                                        @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <input type="number" name="min_price" id="minPriceInput" value="{{ request('min_price', 0) }}" class="form-control form-control-sm" placeholder="Min Rp">
                                            <span class="text-muted small">ke</span>
                                            <input type="number" name="max_price" id="maxPriceInput" value="{{ request('max_price', 50000000) }}" class="form-control form-control-sm" placeholder="Max Rp">
                                        </div>
                                        <input type="range" class="form-range mb-2" min="0" max="50000000" step="250000" value="{{ request('max_price', 50000000) }}" oninput="document.getElementById('maxPriceInput').value = this.value">
                                        <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Merek -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterBrand" style="font-size: 0.88rem; box-shadow: none;">
                                    Merek
                                </button>
                            </h2>
                            <div id="filterBrand" class="accordion-collapse collapse" data-bs-parent="#sparepartFilterAccordion">
                                <div class="accordion-body pt-0 pb-3">
                                    <form action="{{ route('sparepart.search') }}" method="GET">
                                        <input type="hidden" name="category" value="{{ $category }}">
                                        @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                                        @foreach($availableBrands as $brand)
                                            <div class="form-check mb-1">
                                                <input class="form-check-input" type="checkbox" name="brands[]" value="{{ $brand }}" id="brand_{{ $loop->index }}"
                                                       {{ in_array($brand, (array) request('brands', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label small text-dark" for="brand_{{ $loop->index }}">
                                                    {{ $brand }}
                                                </label>
                                            </div>
                                        @endforeach
                                        <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3 mt-2">Search</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('sparepart.index') }}" class="btn btn-outline-secondary btn-sm w-100 fw-semibold py-2">
                        &larr; Kembali ke Kategori Sparepart
                    </a>
                </div>
            </div>

            <!-- ==================================================== -->
            <!-- RIGHT MAIN AREA: TOP BAR & PRODUCT GRID              -->
            <!-- ==================================================== -->
            <div class="col-lg-9">
                <!-- Top Bar -->
                <div class="bg-white rounded-3 border px-3 py-2.5 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-sm" style="border-color: #e2e8f0 !important;">
                    <div class="small text-muted">
                        @if($spareparts->total() > 0)
                            Menampilkan <strong>{{ $spareparts->firstItem() }} - {{ $spareparts->lastItem() }}</strong> dari <strong>{{ $spareparts->total() }}</strong> {{ $catInfo['title'] }}
                        @else
                            Menampilkan <strong>0</strong> {{ $catInfo['title'] }}
                        @endif
                    </div>

                    <form action="{{ route('sparepart.search') }}" method="GET" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="category" value="{{ $category }}">
                        @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
                        <span class="small text-muted">Urutkan:</span>
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 190px;">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>-- Urutkan Berdasarkan --</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </form>
                </div>

                <!-- Product Cards Grid -->
                <div class="row g-4">
                    @forelse($spareparts as $item)
                        <div class="col-12 col-md-6">
                            <div class="card h-100 border rounded-3 bg-white shadow-sm overflow-hidden d-flex flex-column justify-content-between" style="border-color: #e2e8f0 !important;">
                                <!-- Image -->
                                <div class="p-4 text-center bg-white" style="height: 290px; display: flex; align-items: center; justify-content: center;">
                                    @if($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" style="max-height: 260px; max-width: 100%; object-fit: contain;">
                                    @else
                                        <div class="text-muted small d-flex flex-column align-items-center gap-2">
                                            <i class="fa-solid fa-box-open fs-1 opacity-25"></i>
                                            <span>Belum ada foto</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Body -->
                                <div class="p-4 pt-0 d-flex flex-column flex-grow-1 justify-content-between">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="badge bg-dark text-white px-2 py-1" style="font-size: 0.7rem;">
                                                {{ strtoupper($item->kategori->name ?? $catInfo['title']) }}
                                            </span>
                                            <a href="{{ url('/contact') }}" class="text-danger text-decoration-none small fw-semibold" style="font-size: 0.78rem;">
                                                Hubungi Kami
                                            </a>
                                        </div>

                                        <h6 class="fw-bold text-dark mb-2" style="font-size: 0.95rem; line-height: 1.4;">
                                            {{ $item->name }}
                                        </h6>

                                        <div class="d-flex flex-wrap gap-1 mb-3">
                                            <span class="badge bg-light text-secondary border fw-normal" style="font-size: 0.7rem;">
                                                SKU: {{ $item->sku ?? '-' }}
                                            </span>
                                            <span class="badge bg-light text-secondary border fw-normal" style="font-size: 0.7rem;">
                                                Stok: {{ $item->stock ?? 0 }}
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="fw-bold text-dark mb-3" style="font-size: 1.15rem;">
                                            Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}
                                        </div>

                                        @auth('customer')
                                            <button type="button"
                                                    class="btn btn-dark w-100 fw-semibold py-2"
                                                    style="border-radius: 8px; font-size: 0.85rem;"
                                                    onclick="openBuyModal({{ $item->id }}, @js($item->name), {{ (int) ($item->price ?? 0) }}, {{ max(1, (int) ($item->stock ?? 1)) }})">
                                                Buy
                                            </button>
                                        @else
                                            <button type="button"
                                                    class="btn btn-dark w-100 fw-semibold py-2"
                                                    style="border-radius: 8px; font-size: 0.85rem;"
                                                    onclick="requireCustomerAuth('membeli & checkout Sparepart')">
                                                <i class="fa-solid fa-lock me-1"></i> Buy
                                            </button>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="bg-white border rounded-3 p-5 text-center">
                                <i class="fa-solid fa-magnifying-glass fs-2 text-muted mb-3 d-block"></i>
                                <h6 class="fw-bold text-dark mb-1">Produk tidak tersedia</h6>
                                <p class="text-muted small mb-3">Coba ubah filter pencarian atau hubungi tim bengkel Climax Sport untuk pemesanan khusus.</p>
                                <a href="{{ route('sparepart.search', ['category' => $category]) }}" class="btn btn-dark btn-sm px-4">Reset Filter</a>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if($spareparts->hasPages())
                    <div class="mt-4">
                        {{ $spareparts->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

@auth('customer')
@push('modals')
<!-- Modal Checkout / Buy Sparepart (Unified Quiet-Luxury Style) -->
<div class="modal fade cs-lux-modal" id="buySparepartModal" tabindex="-1" aria-hidden="true" style="z-index: 99999; overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered" style="z-index: 100000; position: relative;">
        <form action="{{ route('sparepart.buy') }}" method="POST" class="modal-content position-relative">
            @csrf
            <div class="cs-lux-modal-accent"></div>
            <input type="hidden" name="sparepart_id" id="buySparepartId">

            <div class="modal-header">
                <div>
                    <span class="cs-lux-pill">CLIMAX SPORT &bull; SPAREPART ORDER</span>
                    <h5 class="cs-lux-title mb-0" style="font-size: 1.15rem;">CHECKOUT SPAREPART</h5>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="cs-lux-card mb-3">
                    <div class="fw-semibold" id="buyProductName" style="color: #F5F5F7; font-size: 0.96rem;">-</div>
                    <div class="font-monospace mt-1" id="buyProductPrice" style="color: #C8A96E; font-size: 0.86rem;">Rp 0</div>
                </div>

                @php
                    $loggedCustomer = auth('customer')->user();
                @endphp
                <div class="cs-lux-card mb-3">
                    <div class="fw-semibold" style="color: #F5F5F7; font-size: 0.86rem;">{{ $loggedCustomer->name }}</div>
                    <div class="font-monospace" style="color: #8E8E93; font-size: 0.74rem;">{{ $loggedCustomer->phone ?? '-' }} &middot; {{ $loggedCustomer->email }}</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <label class="cs-lux-label" for="buyQty">JUMLAH <span class="req">*</span></label>
                        <input type="number" name="qty" id="buyQty" class="form-control cs-lux-input" value="1" min="1" required oninput="updateBuyTotal()">
                    </div>
                    <div class="col-8">
                        <label class="cs-lux-label">TOTAL PEMBAYARAN</label>
                        <input type="text" id="buyTotalDisplay" class="form-control cs-lux-input font-monospace fw-semibold" style="color: #C8A96E !important;" readonly>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="cs-lux-label" for="buyPaymentMethod">METODE PEMBAYARAN <span class="req">*</span></label>
                    <select name="payment_method" id="buyPaymentMethod" class="form-select cs-lux-input" required>
                        <option value="BCA Virtual Account">BCA Virtual Account</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Bayar di Showroom">Bayar di Showroom</option>
                    </select>
                </div>

                <button type="submit" class="cs-lux-btn-primary">
                    BUAT INVOICE PEMBAYARAN
                </button>
            </div>
        </form>
    </div>
</div>
@endpush

<script>
    let currentBuyPrice = 0;
    function openBuyModal(id, name, price, maxStock) {
        currentBuyPrice = price;
        document.getElementById('buySparepartId').value = id;
        document.getElementById('buyProductName').textContent = name;
        document.getElementById('buyProductPrice').textContent = 'Rp ' + price.toLocaleString('id-ID');
        const qtyEl = document.getElementById('buyQty');
        qtyEl.value = 1;
        qtyEl.max = maxStock;
        updateBuyTotal();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('buySparepartModal')).show();
    }
    function updateBuyTotal() {
        const qty = Math.max(1, parseInt(document.getElementById('buyQty').value || '1', 10));
        document.getElementById('buyTotalDisplay').value = 'Rp ' + (currentBuyPrice * qty).toLocaleString('id-ID');
    }
</script>
@endauth
@endsection
