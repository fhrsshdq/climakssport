@extends('admin.layout')

@section('title', '')

@section('content')
<div class="container-fluid px-0 font-jakarta">

    <!-- 1. TOP HEADER BANNER (SELARAS DENGAN KENDARAAN) -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" style="margin-top: 14px;">
        <div>
            @if(!empty($activeCategory))
                @php
                    $cName = strtolower($activeCategory->name);
                    $catIcon = 'bi-box-seam';
                    if (str_contains($cName, 'oli') || str_contains($cName, 'pelumas') || str_contains($cName, 'fluida')) $catIcon = 'bi-droplet-half';
                    elseif (str_contains($cName, 'chemical') || str_contains($cName, 'additive') || str_contains($cName, 'cleaner')) $catIcon = 'bi-flask';
                    elseif (str_contains($cName, 'ac') || str_contains($cName, 'kabin') || str_contains($cName, 'radiator') || str_contains($cName, 'pendingin') || str_contains($cName, 'coolant')) $catIcon = 'bi-wind';
                    elseif (str_contains($cName, 'detail') || str_contains($cName, 'proteksi') || str_contains($cName, 'care') || str_contains($cName, 'bodi') || str_contains($cName, 'body')) $catIcon = 'bi-shield-check';
                    elseif (str_contains($cName, 'fast') || str_contains($cName, 'consumable') || str_contains($cName, 'rutin')) $catIcon = 'bi-arrow-repeat';
                    elseif (str_contains($cName, 'filter') || str_contains($cName, 'filtrasi')) $catIcon = 'bi-funnel';
                    elseif (str_contains($cName, 'rem') || str_contains($cName, 'brake')) $catIcon = 'bi-disc';
                    elseif (str_contains($cName, 'busi') || str_contains($cName, 'pengapian') || str_contains($cName, 'ignition')) $catIcon = 'bi-fire';
                    elseif (str_contains($cName, 'transmisi') || str_contains($cName, 'gear') || str_contains($cName, 'drivetrain')) $catIcon = 'bi-gear-wide-connected';
                    elseif (str_contains($cName, 'aki') || str_contains($cName, 'listrik') || str_contains($cName, 'battery')) $catIcon = 'bi-battery-charging';
                @endphp
                <h1 class="font-jakarta mb-0 text-dark d-flex align-items-center" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.75rem); line-height: 1.1; color: #0f172a;">
                    <i class="bi {{ $catIcon }} me-3 text-dark" style="font-size: 0.88em;"></i>
                    <span>{{ $activeCategory->name }}</span>
                </h1>
            @else
                <h1 class="font-jakarta mb-0 text-dark d-flex align-items-center" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.75rem); line-height: 1.1; color: #0f172a;">
                    <i class="bi bi-box-seam-fill me-3" style="font-size: 0.88em; color: #0f172a;"></i>
                    <span>Inventaris Suku Cadang &amp; Servis</span>
                </h1>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.kategori-sparepart.index') }}" 
               class="btn btn-outline-secondary btn-sm px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2" 
               style="height: 42px; border-radius: 10px; background: #ffffff; border-color: #cbd5e1; color: #334155;">
                <i class="bi bi-tags-fill text-secondary"></i>
                <span>Kelola Kategori</span>
            </a>
            <a href="{{ route('admin.sparepart.create', !empty($activeCategory) ? ['category' => $activeCategory->id] : []) }}" 
               class="btn btn-dark btn-sm px-3.5 py-2 fw-bold font-jakarta d-inline-flex align-items-center gap-2 shadow-sm" 
               style="background: #0f172a; border: none; border-radius: 10px; height: 42px; color: #ffffff;">
                <i class="bi bi-plus-lg fs-6 text-white"></i>
                <span>Tambah Sparepart Baru</span>
            </a>
        </div>
    </div>

    <!-- 3. SEARCH & CATEGORY FILTER BAR -->
    <div class="card border-0 shadow-xs rounded-4 p-3 mb-4" style="background: #ffffff; border: 1px solid #edf2f7 !important;">
        <form action="{{ route('admin.sparepart.index') }}" method="GET" class="row g-2 align-items-center">
            
            <!-- Input Pencarian -->
            <div class="col-12 col-md-5">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                    <input type="text" name="search" class="form-control ps-5" placeholder="Cari sparepart, SKU, atau spesifikasi..." value="{{ request('search') }}" style="height: 44px; border-radius: 10px; border-color: #cbd5e1; font-size: 0.9rem;">
                </div>
            </div>

            <!-- Filter Kategori -->
            <div class="col-12 col-md-4">
                <select name="category" class="form-select" onchange="this.form.submit()" style="height: 44px; border-radius: 10px; border-color: #cbd5e1; font-size: 0.9rem;">
                    <option value="all">Semua Kategori Sparepart ({{ $stats['total_items'] }})</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ request('category') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->name }} ({{ $kat->spareparts_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Filter & Reset -->
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1 font-jakarta fw-semibold" style="height: 44px; border-radius: 10px; background: #0f172a; border: none; font-size: 0.88rem;">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->filled('search') || request()->filled('category'))
                    <a href="{{ route('admin.sparepart.index') }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center" style="height: 44px; border-radius: 10px; border-color: #cbd5e1;" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- 4. PRODUCT CARD GRID VIEW (BACKGROUND PUTIH BERSIH) -->
        @if($spareparts->count() > 0)
            <div class="row g-4 mb-4">
                @foreach($spareparts as $item)
                    @php
                        $spImageSrc = $item->image 
                            ? (str_starts_with($item->image, 'http') ? $item->image : asset('storage/' . $item->image))
                            : 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?q=80&w=600&auto=format&fit=crop';

                        $bName = strtolower($item->kategori->name ?? '');
                        $bIcon = 'bi-box-seam';
                        if (str_contains($bName, 'oli') || str_contains($bName, 'pelumas') || str_contains($bName, 'fluida')) $bIcon = 'bi-droplet-half';
                        elseif (str_contains($bName, 'chemical') || str_contains($bName, 'additive') || str_contains($bName, 'cleaner')) $bIcon = 'bi-flask';
                        elseif (str_contains($bName, 'ac') || str_contains($bName, 'kabin') || str_contains($bName, 'radiator') || str_contains($bName, 'pendingin') || str_contains($bName, 'coolant')) $bIcon = 'bi-wind';
                        elseif (str_contains($bName, 'detail') || str_contains($bName, 'proteksi') || str_contains($bName, 'care') || str_contains($bName, 'bodi') || str_contains($bName, 'body')) $bIcon = 'bi-shield-check';
                        elseif (str_contains($bName, 'fast') || str_contains($bName, 'consumable') || str_contains($bName, 'rutin')) $bIcon = 'bi-arrow-repeat';
                        elseif (str_contains($bName, 'filter') || str_contains($bName, 'filtrasi')) $bIcon = 'bi-funnel';
                        elseif (str_contains($bName, 'rem') || str_contains($bName, 'brake')) $bIcon = 'bi-disc';
                        elseif (str_contains($bName, 'busi') || str_contains($bName, 'pengapian') || str_contains($bName, 'ignition')) $bIcon = 'bi-fire';
                        elseif (str_contains($bName, 'transmisi') || str_contains($bName, 'gear') || str_contains($bName, 'drivetrain')) $bIcon = 'bi-gear-wide-connected';
                        elseif (str_contains($bName, 'aki') || str_contains($bName, 'battery')) $bIcon = 'bi-battery-charging';
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                        <!-- Clean White Card: Background Putih, Teks Gelap Netral, Tanpa Warna Merah -->
                        <div class="card border-0 rounded-4 overflow-hidden position-relative sparepart-white-card h-100 d-flex flex-column" 
                             style="background: #ffffff; border: 1px solid #edf2f7 !important; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); cursor: pointer;"
                             onclick="window.location.href='{{ route('admin.sparepart.edit', $item->id) }}'">
                            
                            <!-- 1. Foto Produk di Atas -->
                            <div class="position-relative overflow-hidden" style="aspect-ratio: 16/10; min-height: 190px; background: #f8fafc;">
                                <img src="{{ $spImageSrc }}" 
                                     alt="{{ $item->name }}" 
                                     class="w-100 h-100 object-fit-cover sparepart-thumb" 
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?q=80&w=600&auto=format&fit=crop';">

                                <!-- Floating Badge Kategori (Kiri Atas - Kapsul Putih Bersih) -->
                                <div class="position-absolute top-0 start-0 m-2.5 z-2" onclick="event.stopPropagation();">
                                    <span class="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill" 
                                          style="background: #ffffff; border: 1px solid #e2e8f0; font-size: 0.72rem; font-weight: 600; color: #0f172a; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
                                        <i class="bi {{ $bIcon }} text-dark"></i>
                                        <span>{{ $item->kategori->name ?? 'Universal' }}</span>
                                    </span>
                                </div>

                                <!-- Floating Badge Stok (Kanan Atas) -->
                                <div class="position-absolute top-0 end-0 m-2.5 z-2" onclick="event.stopPropagation();">
                                    @if($item->stock > 5)
                                        <span class="badge px-2.5 py-1 rounded-pill fw-semibold" 
                                              style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 0.72rem;">
                                            <i class="bi bi-check-circle-fill me-1"></i> {{ $item->stock }} Unit
                                        </span>
                                    @elseif($item->stock > 0)
                                        <span class="badge px-2.5 py-1 rounded-pill fw-semibold" 
                                              style="background: #fffbeb; color: #d97706; border: 1px solid #fde68a; font-size: 0.72rem;">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $item->stock }} Unit
                                        </span>
                                    @else
                                        <span class="badge px-2.5 py-1 rounded-pill fw-semibold" 
                                              style="background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; font-size: 0.72rem;">
                                            <i class="bi bi-x-circle-fill me-1"></i> Habis
                                        </span>
                                    @endif
                                </div>

                                <!-- Floating SKU Monospace Pill (Kiri Bawah Gambar) -->
                                <div class="position-absolute bottom-0 start-0 m-2.5 z-2" onclick="event.stopPropagation();">
                                    <span class="font-monospace fw-medium" 
                                          style="background: rgba(15, 23, 42, 0.88); backdrop-filter: blur(4px); color: #ffffff; font-size: 0.68rem; padding: 2px 7px; border-radius: 5px;">
                                        {{ $item->sku }}
                                    </span>
                                </div>
                            </div>

                            <!-- 2. Informasi Produk (Body Putih Bersih) -->
                            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between" style="background: #ffffff;">
                                <div>
                                    <!-- Nama Produk: Proporsional, Halus & Rapi (#0f172a) -->
                                    <h6 class="fw-semibold mb-0 sparepart-title font-jakarta" 
                                        style="font-size: 0.88rem; line-height: 1.35; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.4em;" 
                                        title="{{ $item->name }}">
                                        {{ $item->name }}
                                    </h6>
                                </div>

                                <!-- 3. Footer Card: Harga Gelap (#0f172a) & Tombol Aksi Rapi -->
                                <div class="pt-2.5 d-flex align-items-center justify-content-between mt-auto font-jakarta" 
                                     style="border-top: 1px solid #f1f5f9;" 
                                     onclick="event.stopPropagation();">
                                    <div>
                                        <!-- Harga: Hitam/Charcoal Gelap (#0f172a), ukuran pas dan tegas -->
                                        <span class="font-outfit fw-bold" style="font-size: 1.05rem; line-height: 1; color: #0f172a;">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <!-- Tombol Aksi: Edit & Delete -->
                                    <div class="d-flex align-items-center gap-1.5">
                                        <!-- Edit Icon -->
                                        <a href="{{ route('admin.sparepart.edit', $item->id) }}" 
                                           class="btn btn-white border d-inline-flex align-items-center justify-content-center rounded-3 shadow-2xs" 
                                           style="width: 32px; height: 32px; color: #334155; background: #ffffff; border-color: #cbd5e1; transition: all 0.2s ease;" 
                                           onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#0f172a'; this.style.color='#0f172a';" 
                                           onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1'; this.style.color='#334155';" 
                                           title="Edit Data Produk">
                                            <i class="bi bi-pencil" style="font-size: 0.82rem;"></i>
                                        </a>

                                        <!-- Delete -->
                                        <button type="button" 
                                                class="btn btn-white border d-inline-flex align-items-center justify-content-center rounded-3 shadow-2xs" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteSparepartModal{{ $item->id }}" 
                                                style="width: 32px; height: 32px; color: #64748b; background: #ffffff; border-color: #cbd5e1; transition: all 0.2s ease;" 
                                                onmouseover="this.style.background='#fef2f2'; this.style.borderColor='#fecaca'; this.style.color='#dc2626'; this.style.transform='translateY(-1px)';" 
                                                onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1'; this.style.color='#64748b'; this.style.transform='translateY(0)';" 
                                                title="Hapus Produk">
                                            <i class="bi bi-trash3" style="font-size: 0.82rem;"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Modal Konfirmasi Hapus Produk -->
                    <div class="modal fade" id="deleteSparepartModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content rounded-4 border-0 shadow font-jakarta">
                                <div class="modal-body text-center p-4">
                                    <div class="mb-3 text-secondary">
                                        <i class="bi bi-exclamation-octagon-fill" style="font-size: 3rem;"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 text-dark">Hapus Sparepart?</h6>
                                    <p class="text-muted small mb-4">
                                        Apakah Anda yakin ingin menghapus <strong>{{ $item->name }}</strong> dari inventaris?
                                    </p>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button type="button" class="btn btn-light btn-sm px-3 fw-semibold" style="border-radius: 8px;" data-bs-dismiss="modal">Batal</button>
                                        <form action="{{ route('admin.sparepart.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-dark btn-sm px-3 fw-bold" style="border-radius: 8px; background: #0f172a;">Ya, Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @endforeach
            </div>
        @else
            <!-- Empty State Grid -->
            <div class="card border-0 rounded-4 p-5 text-center shadow-xs bg-white mb-4" style="border: 1px solid #edf2f7 !important;">
                <div class="py-4">
                    <i class="bi bi-box-seam text-secondary" style="font-size: 3.5rem; opacity: 0.35;"></i>
                    <h5 class="fw-bold font-jakarta text-dark mt-3 mb-1">Tidak Ada Data Sparepart</h5>
                    <p class="text-muted small mb-4" style="max-width: 420px; margin: 0 auto;">
                        Tidak ditemukan suku cadang atau produk yang cocok dengan pencarian atau filter kategori yang dipilih.
                    </p>
                    <a href="{{ route('admin.sparepart.create', !empty($activeCategory) ? ['category' => $activeCategory->id] : []) }}" 
                       class="btn btn-dark btn-sm rounded-pill px-4 py-2 font-jakarta fw-bold shadow-sm" 
                       style="background: #0f172a; color: #ffffff;">
                        <i class="bi bi-plus-lg me-1 text-white"></i> Tambah Sparepart Baru
                    </a>
                </div>
            </div>
        @endif

    <!-- 5. PAGINASI -->
    @if($spareparts->hasPages())
        <div class="d-flex justify-content-center my-4">
            {{ $spareparts->links() }}
        </div>
    @endif

</div>

<!-- CSS Styling Khusus Grid Sparepart (Clean White Card Theme) -->
<style>
    .sparepart-white-card {
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .sparepart-white-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px -4px rgba(15, 23, 42, 0.1) !important;
        border-color: #cbd5e1 !important;
    }
    .sparepart-white-card .sparepart-thumb {
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .sparepart-white-card:hover .sparepart-thumb {
        transform: scale(1.04);
    }
    .sparepart-white-card .sparepart-title {
        transition: color 0.2s ease;
    }
    .sparepart-white-card:hover .sparepart-title {
        color: #334155 !important;
    }
</style>
@endsection
