@extends('admin.layout')

@section('title', '')

@section('content')
<div class="container-fluid px-0">

    <!-- Top Action & Title Header / Brand Garage Banner -->
    @if(!empty($activeBrand) && isset($brandDefinitions[$activeBrand]))
        @php
            $bInfo = $brandDefinitions[$activeBrand];
            $activeBrandModel = \App\Models\Brand::where('slug', $bInfo['slug'])->orWhere('name', $activeBrand)->first();
            $brandHasVideo = $activeBrandModel && !empty($activeBrandModel->video_source);
            $brandHasHeroImg = $activeBrandModel && !empty($activeBrandModel->hero_img_url) && !\Illuminate\Support\Str::startsWith((string) $activeBrandModel->hero_img, ['/images/brands/', 'http://', 'https://']);
        @endphp

        <!-- 1. HEADER BRAND (SESUAI FONT PLUS JAKARTA SANS SEPERTI CONTOH) -->
        <div class="d-flex align-items-center gap-3" style="margin-top: 14px; margin-bottom: 34px;">
            @if(!empty($bInfo['logo']))
                <div class="d-flex align-items-center justify-content-center bg-white rounded-circle shadow-xs" style="width: 56px; height: 56px; border: 1px solid #e2e8f0;">
                    <img src="{{ asset('images/brands/' . $bInfo['logo']) }}" alt="{{ $bInfo['name'] }}" style="width: 34px; height: 34px; object-fit: contain;">
                </div>
            @endif
            <h1 class="font-jakarta mb-0" style="font-weight: 750; letter-spacing: -0.035em; font-size: 2.75rem; line-height: 1.05; color: #0f172a;">
                {{ $bInfo['name'] }}
            </h1>
        </div>

        <!-- 2. PEMUTAR VIDEO / HERO BANNER CINEMATIC BESAR (STANDALONE TANPA GRID / CARD BOX) -->
        @if($activeBrandModel && ($brandHasVideo || $brandHasHeroImg))
            <div class="mb-4">
                <!-- Area Video / Gambar Banner Besar Standalone -->
                <div class="w-100 position-relative overflow-hidden bg-black rounded-4 shadow-sm" style="height: 440px;">
                    @if($brandHasVideo)
                        <video autoplay loop muted playsinline class="w-100 h-100 object-fit-cover d-block">
                            <source src="{{ $activeBrandModel->video_source }}" type="video/mp4">
                            Browser tidak mendukung tag video.
                        </video>
                    @else
                        <img src="{{ $activeBrandModel->hero_img_url }}" alt="Hero Banner {{ $activeBrandModel->name }}" class="w-100 h-100 object-fit-cover d-block">
                    @endif
                </div>

                <!-- Bilah Kontrol di Bawah Banner: Bersih & Minimalis -->
                <div class="d-flex align-items-center justify-content-end gap-2.5 mt-3 px-1 font-jakarta" style="margin-top: 16px !important;">
                    <!-- Tombol Ganti Banner Baru (Video / Gambar) -->
                    <button type="button" class="btn btn-white d-inline-flex align-items-center gap-2 fw-semibold text-dark shadow-xs" 
                            style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 40px; padding: 0 18px; font-size: 0.85rem; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                            onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)';" 
                            onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)';" 
                            onclick="document.getElementById('fileUploadVideoTop').click()">
                        <i class="bi bi-cloud-arrow-up text-secondary" style="font-size: 1.05rem;"></i>
                        <span>Ganti Banner (Video / Gambar)</span>
                    </button>

                    <!-- Tombol Hapus Banner -->
                    <form action="{{ route('admin.brand.delete-video', $activeBrandModel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus banner showroom {{ $activeBrandModel->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-white d-inline-flex align-items-center gap-2 fw-semibold shadow-xs" 
                                style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; height: 40px; padding: 0 18px; font-size: 0.85rem; color: #64748b; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                                onmouseover="this.style.background='#fef2f2'; this.style.borderColor='#fecaca'; this.style.color='#dc2626'; this.style.transform='translateY(-1px)';" 
                                onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; this.style.transform='translateY(0)';" 
                                title="Hapus Banner Showroom">
                            <i class="bi bi-trash3" style="font-size: 0.95rem;"></i>
                            <span>Hapus Banner</span>
                        </button>
                    </form>

                    <!-- Hidden File Input for Video / Image Banner Upload -->
                    <form action="{{ route('admin.brand.upload-video', $activeBrandModel->id) }}" method="POST" enctype="multipart/form-data" id="formUploadVideoTop" style="display: none;">
                        @csrf
                        <input type="file" id="fileUploadVideoTop" name="video_file" accept="video/mp4,video/webm,video/ogg,video/quicktime,image/jpeg,image/png,image/webp" onchange="this.form.submit()">
                    </form>
                </div>
            </div>
        @else
            <!-- STATE JIKA BELUM ADA BANNER SHOWROOM -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: #ffffff; border: 2px dashed #cbd5e1 !important;">
                <div class="card-body p-5 text-center">
                    <div class="bg-light rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 60px;">
                        <i class="bi bi-camera-reels fs-2 text-danger"></i>
                    </div>
                    <h5 class="fw-bold text-dark font-outfit mb-1">
                        Belum Ada Banner Showroom untuk {{ $bInfo['name'] }}
                    </h5>
                    <p class="text-muted small mx-auto mb-3" style="max-width: 520px;">
                        Upload file <strong>Video (MP4/WebM)</strong> atau <strong>Gambar Banner (JPG/PNG/WebP)</strong> hingga 128 MB agar halaman showroom web <strong>{{ $bInfo['name'] }}</strong> tampil penuh layar dan mewah.
                    </p>
                    @if($activeBrandModel)
                        <button type="button" class="btn btn-dark btn-sm px-4 py-2 font-jakarta fw-bold shadow-sm d-inline-flex align-items-center gap-2" style="background: #0f172a; border: none; border-radius: 10px; height: 40px;" onclick="document.getElementById('fileUploadVideoEmpty').click()">
                            <i class="bi bi-cloud-arrow-up-fill"></i> Upload Banner (Video / Gambar)
                        </button>

                        <!-- Hidden Upload Form -->
                        <form action="{{ route('admin.brand.upload-video', $activeBrandModel->id) }}" method="POST" enctype="multipart/form-data" id="formUploadVideoEmpty" style="display: none;">
                            @csrf
                            <input type="file" id="fileUploadVideoEmpty" name="video_file" accept="video/mp4,video/webm,video/ogg,video/quicktime,image/jpeg,image/png,image/webp" onchange="this.form.submit()">
                        </form>
                    @else
                        <div class="d-inline-flex flex-column align-items-center gap-2">
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-3 small fw-normal">
                                <i class="bi bi-info-circle me-1"></i> Data brand <strong>{{ $bInfo['name'] }}</strong> belum terdaftar di tabel brands.
                            </span>
                            <a href="{{ route('admin.brand.index') }}" class="btn btn-outline-dark btn-sm px-4 py-2 font-jakarta fw-semibold" style="border-radius: 10px;">
                                <i class="bi bi-tags me-1"></i> Kelola Data Brand
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    @else
        <!-- Header Default (Semua Brand) -->
        <div class="d-flex align-items-center" style="margin-top: 14px; margin-bottom: 34px;">
            <h1 class="font-jakarta mb-0 text-dark d-flex align-items-center" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.75rem); line-height: 1.1; color: #0f172a;">
                <i class="bi bi-grid-3x3-gap-fill me-3" style="font-size: 0.88em; color: #0f172a;"></i>
                <span>Inventaris Supercar & Luxury Collection</span>
            </h1>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div>
                    <strong class="d-block">Gagal Menyimpan Data:</strong>
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif



    <!-- ========================================== -->
    <!-- SEARCH, FILTER & ACTION BAR (LEGA & PROPORSIONAL) -->
    <!-- ========================================== -->
    <div class="my-4 py-3">
        <form action="{{ route('admin.kendaraan.index') }}" method="GET" class="d-flex flex-wrap align-items-center" style="gap: 16px;">
            
            @if(!empty($activeBrand))
                <input type="hidden" name="brand" value="{{ $activeBrand }}">
            @endif

            <!-- Search Input: Luas & Proporsional -->
            <div class="flex-grow-1 position-relative" style="min-width: 240px;">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                <input type="text" name="search" class="form-control" 
                       placeholder="{{ !empty($activeBrand) ? 'Cari model ' . $activeBrand . '...' : 'Cari nama mobil, model, tipe bodi...' }}" 
                       value="{{ request('search') }}" 
                       style="background: #ffffff; border: 1px solid #e2e8f0; color: #0f172a; border-radius: 10px; padding-left: 2.3rem; font-size: 0.875rem; height: 44px;">
                @if(request('search'))
                    <a href="{{ route('admin.kendaraan.index', array_filter(['brand' => $activeBrand, 'category' => request('category'), 'status' => request('status')])) }}" 
                       class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted" title="Hapus Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>

            <!-- Dropdown: All Categories -->
            <div style="min-width: 175px;">
                <select name="category" class="form-select" onchange="this.form.submit()" 
                        style="background-color: #ffffff; border: 1px solid #e2e8f0; color: #1e293b; font-weight: 500; border-radius: 10px; font-size: 0.875rem; height: 44px; padding-left: 0.9rem;">
                    <option value="all">All Categories</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ request('category') == $kat->id ? 'selected' : '' }}>{{ $kat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Dropdown: All Statuses -->
            <div style="min-width: 165px;">
                <select name="status" class="form-select" onchange="this.form.submit()" 
                        style="background-color: #ffffff; border: 1px solid #e2e8f0; color: #1e293b; font-weight: 500; border-radius: 10px; font-size: 0.875rem; height: 44px; padding-left: 0.9rem;">
                    <option value="all">All Statuses</option>
                    <option value="Available CBU" {{ request('status') == 'Available CBU' ? 'selected' : '' }}>Available CBU</option>
                    <option value="Ready Stock" {{ request('status') == 'Ready Stock' ? 'selected' : '' }}>Ready Stock</option>
                    <option value="Incoming" {{ request('status') == 'Incoming' ? 'selected' : '' }}>Incoming</option>
                    <option value="Reserved" {{ request('status') == 'Reserved' ? 'selected' : '' }}>Reserved</option>
                    <option value="Sold" {{ request('status') == 'Sold' ? 'selected' : '' }}>Sold</option>
                </select>
            </div>

            <!-- Brand Filter (Hanya tampil jika di halaman Semua Brand) -->
            @if(empty($activeBrand))
                <div style="min-width: 140px;">
                    <select name="brand" class="form-select" onchange="this.form.submit()" 
                            style="background-color: #ffffff; border: 1px solid #e2e8f0; color: #1e293b; font-weight: 500; border-radius: 10px; font-size: 0.875rem; height: 44px;">
                        <option value="all">All Brands</option>
                        @foreach($brandList ?? [] as $b)
                            <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- Reset Filter (Jika ada filter aktif) -->
            @if(request()->hasAny(['search', 'category', 'status']) || (empty($activeBrand) && request('brand')))
                <a href="{{ route('admin.kendaraan.index', !empty($activeBrand) ? ['brand' => $activeBrand] : []) }}" 
                   class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-3" 
                   style="height: 44px; border-radius: 10px; border-color: #e2e8f0; color: #64748b; background: #ffffff;" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif

            <!-- Tombol Hitam/Dark Luxury + Mobil Baru (Overlay Modal Persis Seperti Edit) -->
            <button type="button" class="btn btn-dark font-jakarta fw-bold d-inline-flex align-items-center justify-content-center gap-2 shadow-sm text-nowrap ms-auto ms-lg-0" 
                    data-bs-toggle="modal" data-bs-target="#modalQuickUpload" 
                    style="background: #0f172a; border: none; height: 44px; padding: 0 1.5rem; border-radius: 10px; font-size: 0.875rem; letter-spacing: 0.01em; color: #ffffff;">
                <i class="bi bi-plus-lg fs-6"></i>
                <span>{{ !empty($activeBrand) ? 'Upload ' . $activeBrand : 'Mobil Baru' }}</span>
            </button>

        </form>
    </div>

    <!-- ========================================== -->
    <!-- SUPERCAR CARD GRID VIEW (3 KOLOM: FOTO JERNIH DI ATAS, PANEL INFO & AKSI RAPI DI BAWAH) -->
    <!-- ========================================== -->
    @if($kendaraans->count() > 0)
        <div class="row g-4 mb-4" id="adminCarGrid">
            @foreach($kendaraans as $car)
                <div class="col-12 col-md-6 col-xl-4 admin-car-col" data-car-id="{{ $car->id }}" draggable="true">
                    <!-- Supercar Card: Full Image Style dengan Nama Mobil di Tengah (Sesuai Contoh SS) -->
                    <div class="card border-0 rounded-4 overflow-hidden position-relative supercar-card shadow-sm cursor-pointer" 
                         onclick="window.location.href='{{ route('admin.kendaraan.edit', ['kendaraan' => $car->id, 'return_brand' => $activeBrand ?? $car->brand]) }}'"
                         style="aspect-ratio: 4/3; min-height: 250px; background: #020617; border: 1px solid rgba(255,255,255,0.1) !important; cursor: pointer;">
                        
                        <!-- 1. Background Supercar Image -->
                        @if($car->image)
                            <img src="{{ $car->image_url }}" 
                                 alt="{{ $car->name }}" 
                                 class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover supercar-thumb"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=800';">
                        @else
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white-50 bg-secondary bg-opacity-25">
                                <i class="bi bi-camera-fill fs-1 mb-2"></i>
                                <span class="text-xs">Foto Belum Diunggah</span>
                            </div>
                        @endif

                        <!-- 2a. Base Bottom Gradient (Selalu Ada agar Tombol Edit & Delete Selalu Jelas) -->
                        <div class="position-absolute top-0 start-0 w-100 h-100 pointer-events-none" 
                             style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.1) 45%, rgba(0,0,0,0.45) 75%, rgba(0,0,0,0.85) 100%);"></div>

                        <!-- 2b. Center Dark Tint (Muncul Halus saat Hover untuk Nama Mobil) -->
                        <div class="position-absolute top-0 start-0 w-100 h-100 pointer-events-none supercar-overlay-bg" 
                             style="background: rgba(0, 0, 0, 0.38);"></div>

                        <!-- 3. Teks Nama Mobil di Tengah Gambar (Hanya Muncul saat Cursor Berada di Grid) -->
                        <div class="position-absolute top-50 start-50 text-center w-100 px-3 z-2 pointer-events-none font-jakarta supercar-title-overlay">
                            <h3 class="font-outfit fw-bold text-white mb-0" 
                                style="font-size: 1.35rem; letter-spacing: -0.02em; text-shadow: 0 3px 12px rgba(0,0,0,0.95); line-height: 1.25; max-width: 90%; margin: 0 auto;">
                                {{ $car->name }}
                            </h3>
                        </div>

                        <!-- 4. Tombol Aksi di Bawah: Edit di Kiri, Delete di Kanan (Tetap Selalu Tampil) -->
                        <div class="position-absolute z-3 font-jakarta d-flex align-items-center justify-content-between pointer-events-auto" 
                             style="bottom: 16px; left: 20px; right: 20px;" 
                             onclick="event.stopPropagation();">
                            <!-- Edit (Kiri Pojok Aman - Putih Bersih Non-Biru) -->
                            <a href="{{ route('admin.kendaraan.edit', ['kendaraan' => $car->id, 'return_brand' => $activeBrand ?? $car->brand]) }}" 
                               class="d-inline-flex align-items-center gap-1.5 text-decoration-none" 
                               style="color: #ffffff; font-size: 0.85rem; font-weight: 600; text-shadow: 0 2px 6px rgba(0,0,0,0.95); transition: all 0.2s ease;"
                               onmouseover="this.style.color='#cbd5e1'; this.style.transform='translateY(-1px)';"
                               onmouseout="this.style.color='#ffffff'; this.style.transform='translateY(0)';"
                               title="Edit Spesifikasi">
                                <i class="bi bi-pencil-square" style="font-size: 0.95rem; color: #ffffff;"></i>
                                <span>Edit</span>
                            </a>

                            <!-- Kontrol Geser Urutan (← #N →) di Tengah Bawah -->
                            <div class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill"
                                 style="background: rgba(15, 23, 42, 0.78); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.22);">
                                <button type="button"
                                        class="btn p-0 border-0 bg-transparent text-white d-inline-flex align-items-center justify-content-center btn-car-move-left"
                                        style="width: 22px; height: 22px; font-size: 0.8rem; line-height: 1;"
                                        onclick="event.stopPropagation(); moveCarCard(this, -1)"
                                        title="Pindah ke Kiri / Maju">
                                    <i class="bi bi-arrow-left-short fs-6"></i>
                                </button>
                                <span class="text-white font-monospace fw-bold car-order-badge" style="font-size: 0.72rem; min-width: 22px; text-align: center;">
                                    #{{ $loop->iteration + ($kendaraans->currentPage() - 1) * $kendaraans->perPage() }}
                                </span>
                                <button type="button"
                                        class="btn p-0 border-0 bg-transparent text-white d-inline-flex align-items-center justify-content-center btn-car-move-right"
                                        style="width: 22px; height: 22px; font-size: 0.8rem; line-height: 1;"
                                        onclick="event.stopPropagation(); moveCarCard(this, 1)"
                                        title="Pindah ke Kanan / Mundur">
                                    <i class="bi bi-arrow-right-short fs-6"></i>
                                </button>
                            </div>

                            <!-- Delete (Kanan Pojok Aman - Putih Bersih, Hover Merah) -->
                            <button type="button" 
                                    class="btn p-0 border-0 bg-transparent d-inline-flex align-items-center gap-1.5 shadow-none" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal{{ $car->id }}" 
                                    style="color: #ffffff; font-size: 0.85rem; font-weight: 600; text-shadow: 0 2px 6px rgba(0,0,0,0.95); transition: all 0.2s ease;"
                                    onmouseover="this.style.color='#f87171'; this.style.transform='translateY(-1px)';"
                                    onmouseout="this.style.color='#ffffff'; this.style.transform='translateY(0)';"
                                    title="Hapus Unit">
                                <i class="bi bi-trash" style="font-size: 0.95rem; color: #ffffff;"></i>
                                <span>Delete</span>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="deleteModal{{ $car->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-body text-center p-4">
                                <div class="text-danger mb-3">
                                    <i class="bi bi-exclamation-octagon-fill" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="fw-bold mb-1">Hapus Supercar?</h6>
                                <p class="text-muted small mb-4">Apakah Anda yakin ingin menghapus <strong>{{ $car->name }}</strong> dari katalog?</p>
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="button" class="btn btn-light btn-sm px-3" style="border-radius: 10px;" data-bs-dismiss="modal">Batal</button>
                                    <form action="{{ route('admin.kendaraan.destroy', $car->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm px-3" style="border-radius: 10px;">Ya, Hapus</button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination Links -->
        <div class="w-100 mt-4">
            {{ $kendaraans->links('pagination::bootstrap-5') }}
        </div>

    @else
        <!-- Empty State Khusus per Brand atau Umum -->
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center my-4" style="background: #ffffff;">
            <div class="card-body">
                <div class="text-danger mb-3">
                    <i class="bi {{ !empty($activeBrand) ? ($brandDefinitions[$activeBrand]['icon'] ?? 'bi-car-front') : 'bi-car-front' }}" style="font-size: 4rem; opacity: 0.85;"></i>
                </div>
                <h4 class="fw-bold font-outfit text-dark mb-1">
                    {{ !empty($activeBrand) ? 'Katalog ' . $activeBrand . ' Masih Kosong' : 'Belum Ada Data Kendaraan' }}
                </h4>
                <p class="text-muted small mx-auto mb-4" style="max-width: 450px;">
                    @if(!empty($activeBrand))
                        Belum ada unit supercar <strong>{{ $activeBrand }}</strong> yang terdaftar. Anda dapat langsung menambahkan unit pertama khusus untuk merk ini sekarang.
                    @else
                        Tidak ditemukan inventaris mobil yang sesuai dengan kata kunci atau filter yang Anda pilih.
                    @endif
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <button type="button" class="btn btn-dark btn-sm px-4 py-2 rounded-pill fw-bold font-jakarta shadow-xs" 
                            data-bs-toggle="modal" data-bs-target="#modalQuickUpload" 
                            style="background: #0f172a; border: none; color: #ffffff;">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Unit {{ $activeBrand ?? 'Baru' }} Sekarang
                    </button>
                    @if(!empty($activeBrand))
                        <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-pill">
                            Lihat Semua Brand
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

</div>

<!-- ========================================== -->
<!-- QUICK UPLOAD MODAL (Dukungan Preset Brand) -->
<!-- ========================================== -->
<div class="modal fade" id="modalQuickUpload" tabindex="-1" aria-labelledby="modalQuickUploadLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1020px;">
        <form action="{{ route('admin.kendaraan.store') }}" method="POST" enctype="multipart/form-data" id="modalSupercarForm" class="modal-content rounded-4 border-0 shadow-lg overflow-hidden" style="max-height: calc(100vh - 3.5rem); display: flex; flex-direction: column;">
            @csrf
            
            @if(!empty($activeBrand))
                <input type="hidden" name="return_brand" value="{{ $activeBrand }}">
            @endif
            <!-- Hidden input for designated main thumbnail URL -->
            <input type="hidden" name="image_url_input" id="modalDesignatedMainImageUrl" value="">

            <div class="modal-header border-bottom py-2.5 px-3.5 flex-shrink-0" style="background: #ffffff; color: #0f172a;">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge p-1.5 rounded-circle" style="background: #0f172a !important;">
                        <i class="bi bi-plus-circle-fill text-white" style="font-size: 0.85rem;"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold font-jakarta text-dark mb-0" id="modalQuickUploadLabel" style="font-size: 0.95rem;">
                            {{ !empty($activeBrand) ? 'Upload Supercar Baru — ' . $activeBrand : 'Upload Unit Supercar Baru' }}
                        </h6>
                        <small class="text-muted" style="font-size: 0.72rem;">
                            {{ !empty($activeBrand) ? 'Unit otomatis terdaftar dalam portofolio garasi ' . $activeBrand : 'Form upload unit dengan struktur dan spesifikasi lengkap showroom' }}
                        </small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto me-2">
                    <a href="{{ route('admin.kendaraan.create', !empty($activeBrand) ? ['brand' => $activeBrand] : []) }}" class="btn btn-sm btn-outline-dark rounded-pill font-jakarta text-xs px-2.5 py-1 fw-semibold" title="Buka Halaman Penuh" style="font-size: 0.75rem;">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Halaman Penuh
                    </a>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
            </div>

            <div class="modal-body p-3.5 font-jakarta flex-grow-1" style="background: #f8fafc; overflow-y: auto !important;">
                    
                    @if(!empty($activeBrand))
                        <div class="alert alert-secondary border py-1.5 px-3 mb-3 rounded-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border-color: #e2e8f0; color: #1e293b; font-size: 0.82rem;">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-shield-lock-fill text-dark me-2"></i>
                                <span>Garasi Terpilih: <strong>{{ $activeBrand }}</strong></span>
                            </div>
                            <span class="badge text-white font-jakarta" style="font-size: 0.65rem; background: #0f172a;">Otomatis Sesuai Brand</span>
                        </div>
                    @endif

                    <!-- ======================================================== -->
                    <!-- SECTION 01: FOTO & GALERI KENDARAAN (FOTO 1 = THUMBNAIL) -->
                    <!-- ======================================================== -->
                    <div class="mb-3.5 pb-1">
                        <!-- Header Section 01 -->
                        <div class="d-flex align-items-center justify-content-between mb-2 px-1">
                            <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.9rem;">
                                Foto Kendaraan & Galeri Slider
                            </h6>
                            <span class="badge font-monospace px-2 py-0.5" style="background: #ffffff; color: #475569; border: 1px solid #e2e8f0; font-size: 0.68rem;">
                                Showcase Galeri
                            </span>
                        </div>

                        <!-- 1. GAMBAR PREVIEW LEBIH COMPACT & SLEEK (210px Height) -->
                        <div class="position-relative w-100 rounded-4 overflow-hidden bg-dark shadow-xs mb-2" style="height: 210px;">
                            <img id="modalMainImagePreview" src="" alt="Preview Supercar" class="d-none" style="width: 100%; height: 100%; object-fit: cover; transition: opacity 0.25s ease;">
                            
                            <!-- Empty State: Ditampilkan saat belum ada foto terpilih -->
                            <div id="modalMainImageEmptyState" class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-center p-3" style="background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-xs" style="width: 48px; height: 48px; background: rgba(255,255,255,0.06); border: 1px dashed rgba(255,255,255,0.2);">
                                    <i class="bi bi-camera text-white-50 fs-5"></i>
                                </div>
                                <span class="fw-bold text-white font-jakarta" style="font-size: 0.85rem; letter-spacing: -0.01em;">Belum Ada Foto Terpilih</span>
                                <small class="text-white-50 text-xs mt-0.5" style="font-size: 0.73rem;">Unggah file foto atau masukkan link URL galeri di bawah</small>
                            </div>

                            <!-- Top Floating Badges (Left) -->
                            <div class="position-absolute top-0 start-0 p-2.5 align-items-center gap-2 z-2" id="modalPreviewBadgeGroup" style="display: none;">
                                <span class="badge text-white font-monospace px-2.5 py-1 rounded-pill shadow-xs" style="background: rgba(15,23,42,0.85); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2); font-size: 0.7rem;">
                                    <i class="bi bi-eye-fill me-1"></i> PREVIEW SHOWROOM
                                </span>
                                <span id="modalActivePreviewLabel" class="badge text-white font-monospace px-2 py-1 rounded-pill" style="background: rgba(0,0,0,0.65); backdrop-filter: blur(8px); font-size: 0.68rem;">
                                    Foto #1 (Thumbnail Utama)
                                </span>
                            </div>

                            <!-- Top Floating Button (Right) -->
                            <div class="position-absolute top-0 end-0 p-2.5 z-2" id="modalResetBtnGroup" style="display: none;">
                                <button type="button" class="btn btn-sm btn-white px-2.5 py-1 rounded-pill fw-semibold shadow-xs" style="background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.3); font-size: 0.72rem; color: #0f172a;" onclick="modalResetToFirstPhoto()">
                                    <i class="bi bi-star-fill text-warning me-1"></i> Tampilkan Foto Utama (#1)
                                </button>
                            </div>
                        </div>

                        <!-- 2. BILAH KONTROL: LABEL DERETAN FOTO & TOMBOL AKSI -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 font-jakarta">
                            <div class="d-flex align-items-center gap-1.5">
                                <span class="fw-bold text-dark" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                                    DERETAN SEMUA FOTO:
                                </span>
                                <span class="badge font-monospace" style="background: #0f172a; color: #ffffff; font-size: 0.68rem;" id="modalStripCountBadge">
                                    0 Foto
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-1.5 ms-auto">
                                <!-- Tombol Upload Foto -->
                                <button type="button" class="btn btn-white d-inline-flex align-items-center gap-1.5 fw-semibold text-dark shadow-xs" 
                                        style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; height: 34px; padding: 0 13px; font-size: 0.78rem; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                                        onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)';" 
                                        onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)';" 
                                        onclick="document.getElementById('modal_gallery_files').click()">
                                    <i class="bi bi-cloud-arrow-up text-secondary" style="font-size: 0.88rem;"></i>
                                    <span>Upload Foto</span>
                                </button>

                                <!-- Tombol Input URL -->
                                <button type="button" class="btn btn-white d-inline-flex align-items-center gap-1.5 fw-semibold text-dark shadow-xs" 
                                        style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; height: 34px; padding: 0 12px; font-size: 0.78rem; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                                        onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)';" 
                                        onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)';" 
                                        onclick="modalToggleUrlInputBar()">
                                    <i class="bi bi-link-45deg text-secondary" style="font-size: 0.88rem;"></i>
                                    <span>Input URL</span>
                                </button>

                                <!-- Tombol Hapus Foto -->
                                <button type="button" class="btn btn-white d-inline-flex align-items-center gap-1.5 fw-semibold shadow-xs" 
                                        style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; height: 34px; padding: 0 13px; font-size: 0.78rem; color: #64748b; transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);" 
                                        onmouseover="this.style.background='#fef2f2'; this.style.borderColor='#fecaca'; this.style.color='#dc2626'; this.style.transform='translateY(-1px)';" 
                                        onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'; this.style.color='#64748b'; this.style.transform='translateY(0)';" 
                                        onclick="modalDeleteActivePhoto()" 
                                        title="Hapus foto yang sedang aktif ditampilkan">
                                    <i class="bi bi-trash3" style="font-size: 0.82rem;"></i>
                                    <span>Hapus Foto</span>
                                </button>
                            </div>
                        </div>

                        <!-- Hidden File Input for Multi-Photo Upload -->
                        <input type="file" id="modal_gallery_files" name="gallery_files[]" accept="image/*" multiple style="display: none;" onchange="modalHandleGalleryUpload(this)">

                        <!-- Collapsible URL Input Bar -->
                        <div id="modalCollapsibleUrlBar" class="d-none mb-3 p-3 rounded-3 border bg-white shadow-xs" style="border-color: #e2e8f0 !important;">
                            <div class="d-flex align-items-center justify-content-between mb-1.5">
                                <label for="modal_gallery_urls" class="form-label fw-bold text-dark text-xs mb-0">
                                    <i class="bi bi-link-45deg me-1"></i>Masukkan Daftar URL Gambar (1 tautan per baris):
                                </label>
                                <button type="button" class="btn-close" style="font-size: 0.7rem;" onclick="modalToggleUrlInputBar()"></button>
                            </div>
                            <textarea class="form-control font-monospace text-xs bg-white" id="modal_gallery_urls" name="gallery_urls" rows="2" placeholder="https://images.unsplash.com/photo-1...&#10;https://images.unsplash.com/photo-2..." oninput="modalHandleGalleryUrls(this.value)"></textarea>
                        </div>

                        <!-- 3. DERETAN THUMBNAIL STRIP DI BAWAH (SCROLLABLE JIKA PENUH) -->
                        <div class="py-1">
                            <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1" id="modalThumbnailStripContainer" style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; min-height: 58px;">
                                <div class="text-muted small py-2 px-3 fst-italic" id="modalEmptyStripHint">
                                    <i class="bi bi-images me-1.5 text-muted"></i> Belum ada foto yang dimasukkan. Pilih file foto atau isi daftar URL di atas.
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ======================================================== -->
                    <!-- SECTION 02: NARASI & CERITA EKSKLUSIF SUPERCAR             -->
                    <!-- ======================================================== -->
                    <div class="card border-0 shadow-xs rounded-4 mb-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                        <div class="card-header bg-white py-3 px-3.5 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.95rem; letter-spacing: -0.01em;">
                                    Narasi & Cerita Eksklusif Supercar (Description)
                                </h6>
                            </div>
                            <span class="text-muted small" style="font-size: 0.8rem;">Deskripsi Profil Unit</span>
                        </div>

                        <div class="card-body p-3.5">
                            <textarea class="form-control font-jakarta" id="modalDescription" name="description" rows="4" placeholder="Tuliskan latar belakang keistimewaan unit ini, silsilah balap, homologasi, opsi bespoke, dan cerita eksklusif lainnya..." style="border-color: #cbd5e1; border-radius: 10px; font-size: 0.9rem;"></textarea>

                        </div>
                    </div>

                    <!-- ======================================================== -->
                    <!-- ROW: SECTION 03 (IDENTITAS POKOK) & SECTION 04 (PERFORMA UTAMA) PERSIS SEPERTI EDIT -->
                    <!-- ======================================================== -->
                    <div class="row g-4 mb-4 align-items-stretch">
                        
                        <!-- SECTION 03: IDENTITAS POKOK & PENJUALAN (COL-LG-7) -->
                        <div class="col-lg-7 col-12 d-flex flex-column">
                            <div class="card border-0 shadow-xs rounded-4 h-100 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                                <div class="card-header bg-white py-3 px-3.5 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.95rem; letter-spacing: -0.01em;">
                                            Identitas Pokok & Penjualan (Price & Core Specs)
                                        </h6>
                                    </div>
                                    <span class="badge font-monospace px-2.5 py-1" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem;">Wajib Diisi</span>
                                </div>

                                <div class="card-body p-3.5">
                                    
                                    <!-- Baris 1: 2 Atas (50% : 50%) -->
                                    <div class="row g-3" style="margin-bottom: 18px !important;">
                                        <!-- 1. Nama Model Supercar (50%) -->
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center justify-content-between mb-2" style="height: 22px;">
                                                <label for="modalCarName" class="form-label fw-semibold text-dark small mb-0">
                                                    Nama Model Mobil <span class="text-danger">*</span>
                                                </label>
                                            </div>
                                            <input type="text" class="form-control px-3.5 fw-bold text-dark" name="name" id="modalCarName" placeholder="Contoh: Mercedes-AMG ONE / Porsche 911 GT3 RS" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                        </div>

                                        <!-- 2. Merk / Brand (50%) -->
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center justify-content-between mb-2" style="height: 22px;">
                                                <label class="form-label fw-semibold text-dark small mb-0">
                                                    Merk / Brand Pabrikan <span class="text-danger">*</span>
                                                </label>
                                            </div>
                                            @if(!empty($activeBrand))
                                                <input type="hidden" name="brand" value="{{ $activeBrand }}">
                                                <input type="text" class="form-control px-3.5 fw-bold bg-white text-dark" value="{{ $activeBrand }}" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" readonly>
                                                <small class="text-muted text-xs mt-1 d-block">Otomatis dipilih: {{ $activeBrand }}</small>
                                            @else
                                                <input type="text" class="form-control px-3.5 fw-bold text-dark" name="brand" list="modalBrandList" placeholder="Mercedes-Benz, Porsche..." style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                                <datalist id="modalBrandList">
                                                    @foreach($brandDefinitions as $bName => $bData)
                                                        <option value="{{ $bName }}">
                                                    @endforeach
                                                </datalist>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Baris 2: 2 Tengah (50% : 50% - Lurus Sempurna) -->
                                    <div class="row g-3" style="margin-bottom: 18px !important;">
                                        <!-- 3. Kategori Koleksi (2 Tengah - 50%) -->
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center gap-2 mb-2" style="height: 22px;">
                                                <label for="selectKatQuick" class="form-label fw-semibold text-dark small mb-0 text-nowrap">
                                                    Kategori Koleksi <span class="text-danger">*</span>
                                                </label>
                                                <div class="d-inline-flex align-items-center gap-1">
                                                    <!-- Tombol Hapus / Kelola Kategori (Icon 20px) -->
                                                    <button type="button" class="btn btn-white border p-0 d-inline-flex align-items-center justify-content-center text-danger shadow-2xs" onclick="openCategoryManagerModal()" style="width: 20px; height: 20px; border-radius: 5px; border-color: #fecaca !important; background: #fffbfb; line-height: 1; transition: all 0.15s ease;" title="Hapus / Kelola Kategori" onmouseover="this.style.background='#fee2e2'; this.style.borderColor='#fca5a5';" onmouseout="this.style.background='#fffbfb'; this.style.borderColor='#fecaca';">
                                                        <i class="bi bi-trash3" style="font-size: 0.65rem;"></i>
                                                    </button>
                                                    <!-- Tombol Tambah Kategori Baru (Icon 20px) -->
                                                    <button type="button" class="btn btn-white border p-0 d-inline-flex align-items-center justify-content-center text-dark shadow-2xs" id="btnToggleKatQuick" onclick="toggleKatInputQuick()" style="width: 20px; height: 20px; border-radius: 5px; border-color: #cbd5e1 !important; background: #ffffff; line-height: 1; transition: all 0.15s ease;" title="Tambah Kategori Baru" onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#94a3b8';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1';">
                                                        <i class="bi bi-plus-lg" style="font-size: 0.65rem;"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div id="boxSelectKatQuick">
                                                <select class="form-select px-3.5 fw-medium text-dark" name="kategori_kendaraan_id" id="selectKatQuick" onchange="checkSelectKatQuick(this)" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                                    <option value="">-- Pilih Kategori --</option>
                                                    @foreach($kategoriList as $kat)
                                                        <option value="{{ $kat->id }}">{{ $kat->name }}</option>
                                                    @endforeach
                                                    <option value="__NEW__" class="fw-bold text-dark">+ Ketik Kategori Baru...</option>
                                                </select>
                                            </div>

                                            <div id="boxInputKatQuick" class="d-none">
                                                <div class="input-group input-group-seamless">
                                                    <input type="text" class="form-control px-3.5" name="kategori_baru" id="inputKatBaruQuick" placeholder="Nama kategori baru..." list="listKatDatalistQuick" style="height: 46px; font-size: 0.92rem;">
                                                    <button type="button" class="btn btn-light px-3 border-start" onclick="toggleKatInputQuick()" style="border-color: #e2e8f0 !important;" title="Kembali ke Pilihan Kategori">
                                                        <i class="bi bi-arrow-counterclockwise"></i>
                                                    </button>
                                                </div>
                                                <datalist id="listKatDatalistQuick">
                                                    @foreach($kategoriList as $kat)
                                                        <option value="{{ $kat->name }}">
                                                    @endforeach
                                                </datalist>
                                            </div>
                                        </div>

                                        <!-- 4. Bentuk Bodi / Style (BODY) (50%) -->
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center justify-content-between mb-2" style="height: 22px;">
                                                <label for="modalBodyType" class="form-label fw-semibold text-dark small mb-0">
                                                    Bentuk Bodi (BODY STYLE) <span class="text-danger">*</span>
                                                </label>
                                            </div>
                                            <input type="text" class="form-control px-3.5 fw-medium text-dark" id="modalBodyType" name="body_type" value="Coupe" list="modalBodyStyles" placeholder="Coupe, Spider, Hypercar..." style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                            <datalist id="modalBodyStyles">
                                                <option value="Coupe">
                                                <option value="Hypercar">
                                                <option value="Spider / Roadster">
                                                <option value="Convertible / Cabriolet">
                                                <option value="SUV Supercar">
                                                <option value="Sedan / Gran Coupe">
                                                <option value="Targa">
                                            </datalist>
                                        </div>
                                    </div>

                                    <!-- Baris 2.5: Varian & Ringkasan Tenaga (Model Subtext Kartu) -->
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                                            <label for="modalModel" class="form-label fw-semibold text-dark small mb-0">
                                                Varian / Ringkasan Mesin (Tampil di Subtitle Kartu Showroom) <span class="text-danger">*</span>
                                            </label>
                                            <span class="badge font-monospace text-xs" style="background: #f1f5f9; color: #475569; font-size: 0.7rem;">Subtitle Kartu</span>
                                        </div>
                                        <input type="text" class="form-control px-3.5 fw-bold text-dark" id="modalModel" name="model" placeholder="Contoh: 3.0L M TwinPower Turbo 460 HP RWD Pure Compact / 2.9L V6 Turbo Hybrid 830 HP" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.92rem;" required>
                                        <small class="text-muted text-xs mt-1 d-block">
                                            <i class="bi bi-info-circle me-1"></i>Teks ini akan tampil langsung di bawah nama mobil pada kartu katalog showroom dan fleet test drive.
                                        </small>
                                    </div>

                                    <!-- Baris 3: 3 Bawah (25% : 33% : 42%) -->
                                    <div class="row g-3">
                                        <!-- 5. Tahun (3 Bawah - 25%) -->
                                        <div class="col-md-3 col-sm-3 col-12">
                                            <div class="d-flex align-items-center mb-2" style="height: 24px;">
                                                <label for="modalYear" class="form-label fw-semibold text-dark small mb-0">
                                                    Tahun <span class="text-danger">*</span>
                                                </label>
                                            </div>
                                            <input type="text" inputmode="numeric" maxlength="4" class="form-control font-monospace fw-bold text-center" id="modalYear" name="year" value="{{ date('Y') }}" placeholder="2026" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.95rem;" required>
                                        </div>

                                        <!-- 6. Harga OTR / CBU (3 Bawah - 33%) -->
                                        <div class="col-md-4 col-sm-4 col-12">
                                            <div class="d-flex align-items-center mb-2" style="height: 24px;">
                                                <label for="modalPrice" class="form-label fw-semibold text-dark small mb-0">
                                                    Harga OTR / CBU <span class="text-danger">*</span>
                                                </label>
                                            </div>
                                            <div class="input-group input-group-seamless">
                                                <span class="input-group-text bg-light fw-bold font-monospace text-dark ps-3 pe-2" style="font-size: 0.88rem;">Rp</span>
                                                <input type="number" step="1000" class="form-control fw-bold font-monospace ps-2" id="modalPrice" name="price" placeholder="48500000000" style="height: 46px; font-size: 0.95rem;" oninput="updateModalPriceHelper(this.value)" required>
                                            </div>
                                            <div id="modalPriceHelper" class="form-text font-monospace fw-bold mt-1.5" style="font-size: 0.78rem; color: #0f172a; min-height: 18px;"></div>
                                        </div>

                                        <!-- 7. Status Ketersediaan (3 Bawah - 42%) -->
                                        <div class="col-md-5 col-sm-5 col-12">
                                            <div class="d-flex align-items-center mb-2" style="height: 24px;">
                                                <label for="modalStatus" class="form-label fw-semibold text-dark small mb-0">
                                                    Status Ketersediaan <span class="text-danger">*</span>
                                                </label>
                                            </div>
                                            <select class="form-select fw-medium text-dark px-3" id="modalStatus" name="status" style="border-color: #cbd5e1; border-radius: 10px; height: 46px; font-size: 0.88rem; background-color: #ffffff;">
                                                <option value="Available CBU Allocation" selected>🟢 Available CBU Allocation</option>
                                                <option value="Ready Stock PIK">🟢 Ready Stock Showroom PIK</option>
                                                <option value="Incoming Shipment">🔵 Incoming Shipment Eropa</option>
                                                <option value="Reserved">🟡 Reserved (DP Diterima)</option>
                                                <option value="Sold Out">⚪ Sold Out (Terjual)</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- SECTION 04: PERFORMA UTAMA (COL-LG-5 - PERSIS SEPERTI EDIT) -->
                        <div class="col-lg-5 col-12 d-flex flex-column">
                            <div class="card border-0 shadow-xs rounded-4 h-100 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                                <div class="card-header bg-white py-3 px-3.5 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.95rem; letter-spacing: -0.01em;">
                                            Performa Utama
                                        </h6>
                                    </div>
                                    <span class="badge font-monospace px-2.5 py-1 d-none d-sm-inline-block" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.72rem;">Cockpit</span>
                                </div>

                                <div class="card-body p-3.5 d-flex flex-column">
                                    <div class="row g-3 flex-grow-1">
                                        <!-- Tenaga HP -->
                                        <div class="col-6 d-flex flex-column">
                                            <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">TENAGA</span>
                                                    <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-lightning-charge-fill me-0.5"></i> HP</span>
                                                </div>
                                                <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" name="power" placeholder="Contoh: 1.063 HP" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                            </div>
                                        </div>

                                        <!-- Torsi Nm -->
                                        <div class="col-6 d-flex flex-column">
                                            <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">TORSI</span>
                                                    <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-gear-fill me-0.5"></i> Nm</span>
                                                </div>
                                                <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" name="torque" placeholder="Contoh: 1.050+ Nm" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                            </div>
                                        </div>

                                        <!-- Top Speed -->
                                        <div class="col-6 d-flex flex-column">
                                            <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">TOP SPEED</span>
                                                    <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-speedometer2 me-0.5"></i> km/h</span>
                                                </div>
                                                <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" name="top_speed" placeholder="Contoh: 352 km/jam" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                            </div>
                                        </div>

                                        <!-- Akselerasi 0-100 -->
                                        <div class="col-6 d-flex flex-column">
                                            <div class="p-3 rounded-4 border bg-light flex-grow-1 d-flex flex-column justify-content-center position-relative transition-all hover-border-dark" style="border-color: #e2e8f0 !important;">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="text-xs fw-bold text-muted text-uppercase" style="letter-spacing: 0.05em;">0-100 KM/H</span>
                                                    <span class="badge rounded-pill" style="background: #e2e8f0; color: #0f172a; font-size: 0.72rem;"><i class="bi bi-stopwatch me-0.5"></i> Sec</span>
                                                </div>
                                                <input type="text" class="form-control bg-white fw-semibold text-dark px-2.5" name="acceleration" placeholder="Contoh: 2.9 Detik" style="border-color: #cbd5e1; border-radius: 8px; height: 42px; font-size: 0.85rem;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ======================================================== -->
                    <!-- SECTION 05: DETAIL SPESIFIKASI TEKNIS (PERSIS SEPERTI EDIT) -->
                    <!-- ======================================================== -->
                    <div class="card border-0 shadow-xs rounded-4 mb-2 overflow-hidden bg-white" style="border: 1px solid #e2e8f0 !important;">
                        <div class="card-header bg-white py-3 px-3.5 border-bottom d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark font-jakarta" style="font-size: 0.95rem; letter-spacing: -0.01em;">
                                    Detail Spesifikasi Teknis (Engine, Gearbox, Color & Warranty)
                                </h6>
                            </div>
                            <span class="text-muted small" style="font-size: 0.8rem;">Tampil pada Bagian DETAILS</span>
                        </div>

                        <div class="card-body p-4 font-jakarta">
                            
                            <!-- Subsection A: Powertrain & Drivetrain (3 Kolom Seimbang) -->
                            <div class="mb-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                                    <i class="bi bi-cpu-fill text-dark"></i>
                                    <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em; font-size: 0.78rem;">Mesin & Sistem Penggerak</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Tipe Mesin (ENGINE)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-gear-wide"></i></span>
                                            <input type="text" class="form-control fw-medium text-dark ps-2" name="engine" placeholder="Contoh: 1.6L Turbocharged V6 Hybrid" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Bahan Bakar (FUEL TYPE)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-fuel-pump"></i></span>
                                            <input type="text" class="form-control fw-medium text-dark ps-2" name="fuel_type" list="modalFuelPresets" placeholder="PHEV / Bensin / EV" style="height: 44px; font-size: 0.88rem;">
                                            <datalist id="modalFuelPresets">
                                                <option value="Bensin High Performance (Euro 6)">
                                                <option value="Plug-in Hybrid (PHEV E-Performance)">
                                                <option value="100% Listrik (EV All-Electric)">
                                                <option value="Bensin V8/V12 Twin-Turbo High-Octane">
                                                <option value="Bensin Naturally Aspirated (V10/V12)">
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Transmisi (TRANSMISSION)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-sliders"></i></span>
                                            <input type="text" class="form-control fw-medium text-dark ps-2" name="transmission" placeholder="7-Speed Automated Manual" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Sistem Penggerak (DRIVE)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-compass"></i></span>
                                            <input type="text" class="form-control fw-medium text-dark ps-2" name="drive_type" placeholder="AMG Performance 4MATIC+" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Subsection B: Estetika & Interior (2 Kolom Seimbang) -->
                            <div class="mb-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                                    <i class="bi bi-palette-fill text-dark"></i>
                                    <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em; font-size: 0.78rem;">Warna & Finishing Interior</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Warna Eksterior (EXTERIOR)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-paint-bucket"></i></span>
                                            <input type="text" class="form-control fw-medium text-dark ps-2" name="exterior_color" placeholder="High-Tech Silver / Petronas Cyan" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Warna & Bahan Interior (INTERIOR)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-gem"></i></span>
                                            <input type="text" class="form-control fw-medium text-dark ps-2" name="interior_color" placeholder="Black Microfiber / Leather with Contrast Stitching" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Subsection C: Jarak Tempuh & Garansi (2 Kolom Seimbang) -->
                            <div class="mb-4">
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                                    <i class="bi bi-speedometer2 text-dark"></i>
                                    <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em; font-size: 0.78rem;">Odometer & Jaminan Garansi</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Jarak Tempuh (ODOMETER)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-speedometer"></i></span>
                                            <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" name="kilometer" value="0 KM" placeholder="0 KM (Brand New Delivery)" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Garansi (WARRANTY)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-shield-check"></i></span>
                                            <input type="text" class="form-control fw-medium text-dark ps-2" name="warranty" value="2 Tahun Garansi Resmi Climax Sport" placeholder="2 Tahun Garansi Resmi Climax Sport" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Subsection D: Alokasi Kuota & Spesifikasi Unit (3 Kolom Seimbang) -->
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom" style="border-color: #f1f5f9 !important;">
                                    <i class="bi bi-award-fill text-dark"></i>
                                    <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em; font-size: 0.78rem;">Alokasi Kuota & Spesifikasi Unit</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Alokasi Kuota (LIMITED TO)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-award"></i></span>
                                            <input type="text" class="form-control fw-medium text-dark ps-2" name="limited_to" placeholder="1 of 275 Worldwide" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Spesifikasi Pasar (SPECS)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-globe2"></i></span>
                                            <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" name="specs_origin" value="EUROPE SPECS" placeholder="EUROPE / GCC / JAPAN" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label class="form-label fw-semibold text-dark small mb-1.5">Kode ID Mobil (CAR ID)</label>
                                        <div class="input-group input-group-seamless">
                                            <span class="input-group-text bg-light text-muted ps-3 pe-2"><i class="bi bi-upc-scan"></i></span>
                                            <input type="text" class="form-control font-monospace fw-medium text-dark ps-2" name="car_id_code" value="CS-{{ rand(1000, 9999) }}" placeholder="CS-1001" style="height: 44px; font-size: 0.88rem;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Subsection E: Fitur Unggulan Supercar (Key Highlights) -->
                            <div class="mt-4 pt-3 border-top" style="border-color: #f1f5f9 !important;">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-stars text-warning fs-6"></i>
                                        <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.05em; font-size: 0.78rem;">Fitur Unggulan & Highlights Supercar (KEY FEATURES)</span>
                                    </div>
                                    <span class="badge font-monospace text-xs" style="background: #f1f5f9; color: #475569; font-size: 0.68rem;">1 Baris per Fitur</span>
                                </div>
                                <p class="text-muted small mb-2" style="font-size: 0.78rem;">
                                    Tuliskan opsi bespoke, aerodinamika, atau spesifikasi eksklusif (akan ditampilkan sebagai poin keunggulan di showroom):
                                </p>
                                <textarea class="form-control font-jakarta bg-white mb-2" id="modal_key_features" name="key_features" rows="3" placeholder="Sasis & Bodi Monocoque Full Carbon Fiber&#10;Drag Reduction System (DRS) Aktif&#10;Sistem Rem Karbon Keramik 398mm&#10;Interior Kokpit Balap F1 dengan Setir Alcantara Display&#10;Velg Forged Magnesium Baut Tengah" style="border-color: #cbd5e1; border-radius: 10px; font-size: 0.85rem; line-height: 1.5;"></textarea>
                                
                                <!-- Quick Add Feature Pills -->
                                <div class="d-flex flex-wrap align-items-center gap-1.5 pt-1">
                                    <span class="text-muted small me-1" style="font-size: 0.72rem;">Preset Cepat:</span>
                                    <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.7rem; color: #334155;" onclick="modalAppendKeyFeature('Sistem Rem Karbon Keramik')">+ Rem Keramik</button>
                                    <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.7rem; color: #334155;" onclick="modalAppendKeyFeature('Hydraulic Front Axle Lift System')">+ Front Axle Lift</button>
                                    <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.7rem; color: #334155;" onclick="modalAppendKeyFeature('Aerodinamika Serat Karbon Aktif (DRS)')">+ Carbon Aerokit</button>
                                    <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.7rem; color: #334155;" onclick="modalAppendKeyFeature('Sistem Knalpot Titanium Akrapovic / Sport Exhaust')">+ Knalpot Titanium</button>
                                    <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.7rem; color: #334155;" onclick="modalAppendKeyFeature('Lampu Depan Laserlight / Matrix LED')">+ Matrix Laserlight</button>
                                    <button type="button" class="btn btn-sm btn-white border py-0.5 px-2 rounded-pill" style="border-color: #e2e8f0; font-size: 0.7rem; color: #334155;" onclick="modalAppendKeyFeature('Interior Full Alcantara & Contrast Stitching')">+ Alcantara Cabin</button>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="modal-footer border-top bg-white py-3 px-4 d-flex align-items-center justify-content-between flex-shrink-0">
                    <div>
                        <a href="{{ route('admin.kendaraan.create', !empty($activeBrand) ? ['brand' => $activeBrand] : []) }}" class="btn btn-outline-dark btn-sm rounded-pill font-jakarta fw-semibold px-3" style="font-size: 0.82rem;">
                            <i class="bi bi-box-arrow-up-right me-1.5"></i> Buka di Halaman Penuh
                        </a>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-white border btn-sm rounded-pill px-3.5 font-jakarta fw-semibold text-secondary" data-bs-dismiss="modal" style="font-size: 0.85rem;">Batal</button>
                        <button type="submit" class="btn btn-dark btn-sm rounded-pill px-4 fw-bold font-jakarta shadow-xs d-flex align-items-center gap-1.5" style="background: #0f172a; border: none; font-size: 0.85rem; height: 38px;">
                            <i class="bi bi-check2-circle fs-6"></i> Simpan Unit {{ $activeBrand ?? '' }}
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>



<!-- Extra Styling -->
<style>
    .supercar-card {
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.35s ease;
    }
    .supercar-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.28) !important;
        border-color: rgba(255, 255, 255, 0.22) !important;
    }
    .supercar-card:hover .supercar-thumb {
        transform: scale(1.05);
    }
    .supercar-thumb {
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Hanya Nama Mobil di Tengah yang Hilang Saat Cursor di Luar Grid, Muncul Saat Hover */
    .supercar-overlay-bg {
        opacity: 0;
        transition: opacity 0.35s ease;
    }
    .supercar-card:hover .supercar-overlay-bg {
        opacity: 1;
    }

    .supercar-title-overlay {
        opacity: 0;
        transform: translate(-50%, -42%);
        transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .supercar-card:hover .supercar-title-overlay {
        opacity: 1;
        transform: translate(-50%, -50%);
    }

    /* Fallback untuk perangkat layar sentuh / mobile tanpa cursor */
    @media (hover: none) {
        .supercar-overlay-bg,
        .supercar-title-overlay {
            opacity: 1 !important;
            transform: translate(-50%, -50%) !important;
        }
    }

    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .text-xs {
        font-size: 0.72rem;
    }
    .hover-pill-item:hover {
        background-color: #f1f5f9;
        color: #0f172a !important;
    }
    .hover-pill-item:hover i {
        color: #0f172a !important;
    }

    /* Seamless input styling matching edit / create */
    .input-group-seamless {
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
    }
    .input-group-seamless .input-group-text {
        border: none;
        background-color: transparent !important;
    }
    .input-group-seamless .form-control,
    .input-group-seamless .form-select {
        border: none !important;
        box-shadow: none !important;
    }
    .input-group-seamless:focus-within {
        border-color: #0f172a !important;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08) !important;
    }
    .hover-border-dark {
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }
    .hover-border-dark:hover {
        border-color: #0f172a !important;
        background-color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }
    .hover-border-dark:focus-within {
        border-color: #0f172a !important;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
    }

    /* Modal scrollable fix & smooth custom scrollbar */
    #modalQuickUpload .modal-dialog-scrollable .modal-content {
        max-height: calc(100vh - 3rem) !important;
        overflow: hidden !important;
    }
    #modalQuickUpload .modal-body {
        overflow-y: auto !important;
        max-height: calc(100vh - 170px) !important;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }
    #modalQuickUpload .modal-body::-webkit-scrollbar {
        width: 8px;
    }
    #modalQuickUpload .modal-body::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 9999px;
    }
    #modalQuickUpload .modal-body::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 9999px;
    }
    #modalQuickUpload .modal-body::-webkit-scrollbar-thumb:hover {
        background-color: #94a3b8;
    }
</style>

@push('scripts')
<script>
    // ==========================================
    // MODAL QUICK UPLOAD: GALLERY & PREVIEW ENGINE
    // ==========================================
    let modalUploadedFiles = [];
    let modalUrls = [];
    let modalActiveCard = null;

    function modalShowEmptyPreview() {
        const bigImg = document.getElementById('modalMainImagePreview');
        const emptyState = document.getElementById('modalMainImageEmptyState');
        const badgeGroup = document.getElementById('modalPreviewBadgeGroup');
        const resetBtn = document.getElementById('modalResetBtnGroup');
        const previewLbl = document.getElementById('modalActivePreviewLabel');
        const designated = document.getElementById('modalDesignatedMainImageUrl');

        if (bigImg) {
            bigImg.classList.add('d-none');
            bigImg.src = '';
        }
        if (emptyState) {
            emptyState.classList.remove('d-none');
        }
        if (badgeGroup) badgeGroup.style.display = 'none';
        if (resetBtn) resetBtn.style.display = 'none';
        if (previewLbl) previewLbl.textContent = 'Belum Ada Foto';
        if (designated) designated.value = '';
    }

    function modalPreviewThisThumbnail(el, srcUrl, labelText) {
        document.querySelectorAll('#modalThumbnailStripContainer .thumb-card').forEach(item => {
            item.classList.remove('active-preview');
        });
        if (el) {
            el.classList.add('active-preview');
            modalActiveCard = el;
        }

        const bigImg = document.getElementById('modalMainImagePreview');
        const emptyState = document.getElementById('modalMainImageEmptyState');
        const badgeGroup = document.getElementById('modalPreviewBadgeGroup');
        const resetBtn = document.getElementById('modalResetBtnGroup');
        const previewLbl = document.getElementById('modalActivePreviewLabel');

        if (emptyState) emptyState.classList.add('d-none');
        if (badgeGroup) badgeGroup.style.display = 'flex';
        if (resetBtn) resetBtn.style.display = 'block';

        if (bigImg) {
            bigImg.classList.remove('d-none');
            bigImg.style.opacity = '0.5';
            setTimeout(() => {
                bigImg.src = srcUrl;
                bigImg.style.opacity = '1';
                if (previewLbl) previewLbl.textContent = labelText || 'Preview Foto';
            }, 80);
        }
    }

    function modalResetToFirstPhoto() {
        const container = document.getElementById('modalThumbnailStripContainer');
        const firstCard = container ? container.querySelector('.thumb-card') : null;
        if (firstCard) {
            const src = firstCard.getAttribute('data-src');
            const isCover = firstCard.classList.contains('is-cover-thumb');
            modalPreviewThisThumbnail(firstCard, src, isCover ? 'Foto #1 (Thumbnail Utama)' : 'Preview Foto');
        } else {
            modalShowEmptyPreview();
        }
    }

    function modalToggleUrlInputBar() {
        const bar = document.getElementById('modalCollapsibleUrlBar');
        if (bar) {
            bar.classList.toggle('d-none');
            if (!bar.classList.contains('d-none')) {
                const area = document.getElementById('modal_gallery_urls');
                if (area) area.focus();
            }
        }
    }

    function modalDeleteActivePhoto() {
        if (!modalActiveCard) {
            modalActiveCard = document.querySelector('#modalThumbnailStripContainer .thumb-card');
        }

        if (modalActiveCard) {
            if (modalActiveCard.hasAttribute('data-file-idx')) {
                const idx = parseInt(modalActiveCard.getAttribute('data-file-idx'));
                modalRemoveFileByIndex(idx);
            } else if (modalActiveCard.id && modalActiveCard.id.startsWith('modal-thumb-url-')) {
                const idx = parseInt(modalActiveCard.id.replace('modal-thumb-url-', ''));
                modalRemoveUrlByIndex(idx);
            } else {
                modalActiveCard.remove();
                modalResetToFirstPhoto();
            }
            modalActiveCard = null;
        } else {
            alert('Tidak ada foto yang dipilih untuk dihapus.');
        }
    }

    function modalHandleGalleryUpload(input) {
        if (!input.files || input.files.length === 0) return;
        modalUploadedFiles = Array.from(input.files);
        modalUrls = [];
        const urlArea = document.getElementById('modal_gallery_urls');
        if (urlArea) urlArea.value = '';
        modalRenderFileThumbnails();
    }

    function modalRenderFileThumbnails() {
        const container = document.getElementById('modalThumbnailStripContainer');
        if (!container) return;
        container.innerHTML = '';

        if (modalUploadedFiles.length === 0) {
            container.innerHTML = `
                <div class="text-muted small py-2 px-3 fst-italic" id="modalEmptyStripHint">
                    <i class="bi bi-images me-1.5 text-muted"></i> Belum ada foto yang dimasukkan. Pilih file foto atau isi daftar URL di atas.
                </div>
            `;
            modalShowEmptyPreview();
            modalUpdateTotalCount(0);
            return;
        }

        const readPromises = modalUploadedFiles.map(file => {
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onload = (e) => resolve({ file, dataUrl: e.target.result });
                reader.readAsDataURL(file);
            });
        });

        Promise.all(readPromises).then(results => {
            container.innerHTML = '';
            results.forEach((item, idx) => {
                const isCover = (idx === 0);
                const thumbDiv = document.createElement('div');
                thumbDiv.className = `thumb-card position-relative ${isCover ? 'is-cover-thumb' : ''}`;
                thumbDiv.id = `modal-thumb-file-${idx}`;
                thumbDiv.style.flex = '0 0 78px';
                thumbDiv.style.height = '52px';
                thumbDiv.style.borderRadius = '8px';
                thumbDiv.style.overflow = 'hidden';
                thumbDiv.style.cursor = 'pointer';
                thumbDiv.style.border = isCover ? '2px solid #0f172a' : '1px solid #cbd5e1';
                thumbDiv.style.transition = 'all 0.2s ease';
                thumbDiv.setAttribute('data-src', item.dataUrl);
                thumbDiv.setAttribute('data-file-idx', idx);
                thumbDiv.onclick = function() {
                    modalPreviewThisThumbnail(thumbDiv, item.dataUrl, isCover ? 'Foto #1 (Thumbnail Utama)' : `Foto #${idx + 1}`);
                };

                let starBtnHtml = '';
                if (!isCover) {
                    starBtnHtml = `
                        <button type="button" class="btn-make-cover" 
                                style="width: 17px; height: 17px; border-radius: 50%; background: #0f172a; color: #facc15; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: transform 0.15s ease;" 
                                onmouseover="this.style.transform='scale(1.15)';" 
                                onmouseout="this.style.transform='scale(1)';"
                                onclick="event.stopPropagation(); modalSetCoverFile(${idx})" 
                                title="Jadikan Thumbnail Utama">
                            <i class="bi bi-star-fill" style="font-size: 0.52rem;"></i>
                        </button>
                    `;
                }

                thumbDiv.innerHTML = `
                    <img src="${item.dataUrl}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    
                    <div class="position-absolute top-0 end-0 p-1 d-flex align-items-center gap-1 top-actions" style="z-index: 30;">
                        ${starBtnHtml}
                        <button type="button" class="btn-delete-thumb" 
                                style="width: 17px; height: 17px; border-radius: 50%; background: #ef4444; color: #ffffff; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: all 0.15s ease;" 
                                onmouseover="this.style.transform='scale(1.15)'; this.style.background='#dc2626';" 
                                onmouseout="this.style.transform='scale(1)'; this.style.background='#ef4444';"
                                onclick="event.stopPropagation(); modalRemoveFileByIndex(${idx})" 
                                title="Hapus foto ini">
                            <i class="bi bi-x-lg" style="font-size: 0.55rem; -webkit-text-stroke: 0.3px;"></i>
                        </button>
                    </div>

                    <span class="badge text-white position-absolute bottom-0 start-0 end-0 text-center py-0.5 thumb-badge-lbl" 
                          style="background: ${isCover ? 'rgba(15,23,42,0.92)' : 'rgba(0,0,0,0.72)'}; font-size: 0.52rem; font-family: monospace; z-index: 20; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px; line-height: 1.1;">
                        ${isCover ? '★ Thumbnail' : 'Foto #' + (idx + 1)}
                    </span>
                `;
                container.appendChild(thumbDiv);

                if (isCover) {
                    modalPreviewThisThumbnail(thumbDiv, item.dataUrl, 'Foto #1 (Thumbnail Utama)');
                }
            });

            modalSyncFileInputFiles();
            modalUpdateTotalCount(results.length);
        });
    }

    function modalSetCoverFile(idx) {
        if (idx > 0 && idx < modalUploadedFiles.length) {
            const chosen = modalUploadedFiles.splice(idx, 1)[0];
            modalUploadedFiles.unshift(chosen);
            modalRenderFileThumbnails();
        }
    }

    function modalRemoveFileByIndex(idx) {
        if (idx >= 0 && idx < modalUploadedFiles.length) {
            modalUploadedFiles.splice(idx, 1);
            modalRenderFileThumbnails();
            modalResetToFirstPhoto();
        }
    }

    function modalSyncFileInputFiles() {
        const input = document.getElementById('modal_gallery_files');
        if (!input) return;
        try {
            const dt = new DataTransfer();
            modalUploadedFiles.forEach(f => dt.items.add(f));
            input.files = dt.files;
        } catch(err) {
            console.warn('DataTransfer sync warning:', err);
        }
    }

    function modalHandleGalleryUrls(val) {
        const fileInput = document.getElementById('modal_gallery_files');
        if (fileInput && fileInput.files && fileInput.files.length > 0) return;

        if (!val || !val.trim()) {
            modalUrls = [];
            modalRenderUrlThumbnails();
            return;
        }

        modalUrls = val.split(/\r?\n/).map(l => l.trim()).filter(l => l.startsWith('http://') || l.startsWith('https://'));
        modalRenderUrlThumbnails();
    }

    function modalRenderUrlThumbnails() {
        const container = document.getElementById('modalThumbnailStripContainer');
        if (!container) return;
        container.innerHTML = '';

        if (modalUrls.length === 0) {
            container.innerHTML = `
                <div class="text-muted small py-2 px-3 fst-italic" id="modalEmptyStripHint">
                    <i class="bi bi-images me-1.5 text-muted"></i> Belum ada foto yang dimasukkan. Pilih file foto atau isi daftar URL di atas.
                </div>
            `;
            modalShowEmptyPreview();
            modalUpdateTotalCount(0);
            return;
        }

        modalUrls.forEach((url, idx) => {
            const isCover = (idx === 0);
            const thumbDiv = document.createElement('div');
            thumbDiv.className = `thumb-card position-relative ${isCover ? 'is-cover-thumb' : ''}`;
            thumbDiv.id = `modal-thumb-url-${idx}`;
            thumbDiv.style.flex = '0 0 78px';
            thumbDiv.style.height = '52px';
            thumbDiv.style.borderRadius = '8px';
            thumbDiv.style.overflow = 'hidden';
            thumbDiv.style.cursor = 'pointer';
            thumbDiv.style.border = isCover ? '2px solid #0f172a' : '1px solid #cbd5e1';
            thumbDiv.style.transition = 'all 0.2s ease';
            thumbDiv.setAttribute('data-src', url);
            thumbDiv.onclick = function() {
                modalPreviewThisThumbnail(thumbDiv, url, isCover ? 'Foto #1 (Thumbnail Utama)' : `Foto #${idx + 1}`);
            };

            let starBtnHtml = '';
            if (!isCover) {
                starBtnHtml = `
                    <button type="button" class="btn-make-cover" 
                            style="width: 17px; height: 17px; border-radius: 50%; background: #0f172a; color: #facc15; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: transform 0.15s ease;" 
                            onmouseover="this.style.transform='scale(1.15)';" 
                            onmouseout="this.style.transform='scale(1)';"
                            onclick="event.stopPropagation(); modalSetCoverUrl(${idx})" 
                            title="Jadikan Thumbnail Utama">
                        <i class="bi bi-star-fill" style="font-size: 0.52rem;"></i>
                    </button>
                `;
            }

            thumbDiv.innerHTML = `
                <img src="${url}" style="width: 100%; height: 100%; object-fit: cover; display: block;" onerror="this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=200';">
                
                <div class="position-absolute top-0 end-0 p-1 d-flex align-items-center gap-1 top-actions" style="z-index: 30;">
                    ${starBtnHtml}
                    <button type="button" class="btn-delete-thumb" 
                            style="width: 17px; height: 17px; border-radius: 50%; background: #ef4444; color: #ffffff; border: 1px solid #ffffff; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.3); transition: all 0.15s ease;" 
                            onmouseover="this.style.transform='scale(1.15)'; this.style.background='#dc2626';" 
                            onmouseout="this.style.transform='scale(1)'; this.style.background='#ef4444';"
                            onclick="event.stopPropagation(); modalRemoveUrlByIndex(${idx})" 
                            title="Hapus foto ini">
                        <i class="bi bi-x-lg" style="font-size: 0.55rem; -webkit-text-stroke: 0.3px;"></i>
                    </button>
                </div>

                <span class="badge text-white position-absolute bottom-0 start-0 end-0 text-center py-0.5 thumb-badge-lbl" 
                      style="background: ${isCover ? 'rgba(15,23,42,0.92)' : 'rgba(0,0,0,0.72)'}; font-size: 0.52rem; font-family: monospace; z-index: 20; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px; line-height: 1.1;">
                    ${isCover ? '★ Thumbnail' : 'Foto #' + (idx + 1)}
                </span>
            `;
            container.appendChild(thumbDiv);

            if (isCover) {
                modalPreviewThisThumbnail(thumbDiv, url, 'Foto #1 (Thumbnail Utama)');
                const designated = document.getElementById('modalDesignatedMainImageUrl');
                if (designated) designated.value = url;
            }
        });

        modalSyncTextareaUrls();
        modalUpdateTotalCount(modalUrls.length);
    }

    function modalSetCoverUrl(idx) {
        if (idx > 0 && idx < modalUrls.length) {
            const chosen = modalUrls.splice(idx, 1)[0];
            modalUrls.unshift(chosen);
            modalSyncTextareaUrls();
            modalRenderUrlThumbnails();
        }
    }

    function modalRemoveUrlByIndex(idx) {
        if (idx >= 0 && idx < modalUrls.length) {
            modalUrls.splice(idx, 1);
            modalSyncTextareaUrls();
            modalRenderUrlThumbnails();
            modalResetToFirstPhoto();
        }
    }

    function modalSyncTextareaUrls() {
        const area = document.getElementById('modal_gallery_urls');
        if (area) area.value = modalUrls.join('\n');
        const hidden = document.getElementById('modalDesignatedMainImageUrl');
        if (hidden) hidden.value = modalUrls.length > 0 ? modalUrls[0] : '';
    }

    function modalUpdateTotalCount(count) {
        const countBadge = document.getElementById('modalStripCountBadge');
        if (countBadge) countBadge.textContent = count + ' Foto';
    }

    // ==========================================
    // PRICE FORMATTER & CATEGORY TOGGLE
    // ==========================================
    function updateModalPriceHelper(val) {
        const helper = document.getElementById('modalPriceHelper');
        if (!helper) return;
        if (!val || isNaN(val)) {
            helper.textContent = '';
            return;
        }
        const num = parseFloat(val);
        const formatted = new Intl.NumberFormat('id-ID').format(num);
        let inWords = '';
        if (num >= 1000000000) {
            inWords = ' (' + (num / 1000000000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Miliar)';
        } else if (num >= 1000000) {
            inWords = ' (' + (num / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' Juta)';
        }
        helper.textContent = 'Rp ' + formatted + inWords;
    }

    function toggleKatInputQuick() {
        const boxSelect = document.getElementById('boxSelectKatQuick');
        const boxInput = document.getElementById('boxInputKatQuick');
        const select = document.getElementById('selectKatQuick');
        const input = document.getElementById('inputKatBaruQuick');
        const btn = document.getElementById('btnToggleKatQuick');

        if (boxInput.classList.contains('d-none')) {
            boxInput.classList.remove('d-none');
            boxSelect.classList.add('d-none');
            select.removeAttribute('required');
            input.setAttribute('required', 'required');
            input.focus();
            if (btn) {
                btn.innerHTML = '<i class="bi bi-arrow-counterclockwise" style="font-size: 0.65rem;"></i>';
                btn.title = 'Kembali ke Pilihan Kategori';
            }
        } else {
            boxInput.classList.add('d-none');
            boxSelect.classList.remove('d-none');
            input.removeAttribute('required');
            input.value = '';
            select.setAttribute('required', 'required');
            select.value = '';
            if (btn) {
                btn.innerHTML = '<i class="bi bi-plus-lg" style="font-size: 0.65rem;"></i>';
                btn.title = 'Tambah Kategori Baru';
            }
        }
    }

    function modalAppendKeyFeature(text) {
        const ta = document.getElementById('modal_key_features');
        if (!ta) return;
        const currentVal = ta.value.trim();
        if (currentVal.length === 0) {
            ta.value = text;
        } else {
            const lines = currentVal.split('\n').map(l => l.trim());
            if (!lines.includes(text)) {
                ta.value = currentVal + '\n' + text;
            }
        }
        ta.focus();
    }

    function checkSelectKatQuick(sel) {
        if (sel.value === '__NEW__') {
            toggleKatInputQuick();
        }
    }

    // =========================================================================
    // REORDER KARTU MOBIL (← / → & DRAG-AND-DROP) + AJAX SYNC KE SQLITE
    // =========================================================================
    const CAR_REORDER_URL = "{{ route('admin.kendaraan.reorder') }}";
    const CAR_REORDER_CSRF = "{{ csrf_token() }}";
    const CAR_PAGE_OFFSET = {{ ($kendaraans->currentPage() - 1) * $kendaraans->perPage() }};

    function showReorderToast(msg, isError = false) {
        let toast = document.getElementById('carReorderToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'carReorderToast';
            toast.style.cssText = 'position:fixed; bottom:24px; right:24px; z-index:9999; padding:10px 18px; border-radius:10px; font-size:0.82rem; font-weight:600; color:#fff; box-shadow:0 10px 25px rgba(0,0,0,0.28); transition:opacity 0.25s ease;';
            document.body.appendChild(toast);
        }
        toast.style.background = isError ? '#dc2626' : '#0f172a';
        toast.innerHTML = `<i class="bi ${isError ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill text-success'} me-2"></i>${msg}`;
        toast.style.opacity = '1';
        clearTimeout(toast._hideTimer);
        toast._hideTimer = setTimeout(() => { toast.style.opacity = '0'; }, 2200);
    }

    function refreshCarOrderUI() {
        const grid = document.getElementById('adminCarGrid');
        if (!grid) return;
        const cols = Array.from(grid.querySelectorAll(':scope > .admin-car-col'));
        cols.forEach((col, idx) => {
            const badge = col.querySelector('.car-order-badge');
            if (badge) badge.textContent = '#' + (CAR_PAGE_OFFSET + idx + 1);
            const leftBtn = col.querySelector('.btn-car-move-left');
            const rightBtn = col.querySelector('.btn-car-move-right');
            if (leftBtn) {
                leftBtn.disabled = idx === 0;
                leftBtn.style.opacity = idx === 0 ? '0.3' : '1';
            }
            if (rightBtn) {
                rightBtn.disabled = idx === cols.length - 1;
                rightBtn.style.opacity = idx === cols.length - 1 ? '0.3' : '1';
            }
        });
    }

    async function persistCarOrder() {
        const grid = document.getElementById('adminCarGrid');
        if (!grid) return;
        const orderedIds = Array.from(grid.querySelectorAll(':scope > .admin-car-col'))
            .map(col => parseInt(col.getAttribute('data-car-id'), 10))
            .filter(id => !isNaN(id));

        if (orderedIds.length === 0) return;

        try {
            const res = await fetch(CAR_REORDER_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CAR_REORDER_CSRF
                },
                body: JSON.stringify({ ordered_ids: orderedIds })
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            showReorderToast('Urutan mobil disimpan & tersinkron ke halaman User!');
        } catch (err) {
            console.error('Reorder failed:', err);
            showReorderToast('Gagal menyimpan urutan mobil.', true);
        }
    }

    function moveCarCard(btnEl, direction) {
        const col = btnEl.closest('.admin-car-col');
        const grid = document.getElementById('adminCarGrid');
        if (!col || !grid) return;

        const cols = Array.from(grid.querySelectorAll(':scope > .admin-car-col'));
        const idx = cols.indexOf(col);
        const targetIdx = idx + direction;
        if (idx === -1 || targetIdx < 0 || targetIdx >= cols.length) return;

        if (direction < 0) {
            grid.insertBefore(col, cols[targetIdx]);
        } else {
            grid.insertBefore(col, cols[targetIdx].nextSibling);
        }

        refreshCarOrderUI();
        persistCarOrder();
    }

    document.addEventListener('DOMContentLoaded', function () {
        refreshCarOrderUI();

        const grid = document.getElementById('adminCarGrid');
        if (!grid) return;

        let draggedCol = null;
        grid.querySelectorAll(':scope > .admin-car-col').forEach(col => {
            col.addEventListener('dragstart', function (e) {
                draggedCol = col;
                col.style.opacity = '0.5';
                if (e.dataTransfer) {
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', col.getAttribute('data-car-id') || '');
                }
            });
            col.addEventListener('dragend', function () {
                col.style.opacity = '1';
                draggedCol = null;
                grid.querySelectorAll(':scope > .admin-car-col .supercar-card').forEach(c => c.style.outline = '');
            });
            col.addEventListener('dragover', function (e) {
                e.preventDefault();
                if (draggedCol && draggedCol !== col) {
                    const card = col.querySelector('.supercar-card');
                    if (card) card.style.outline = '2px dashed #e30613';
                }
            });
            col.addEventListener('dragleave', function () {
                const card = col.querySelector('.supercar-card');
                if (card) card.style.outline = '';
            });
            col.addEventListener('drop', function (e) {
                e.preventDefault();
                const card = col.querySelector('.supercar-card');
                if (card) card.style.outline = '';
                if (!draggedCol || draggedCol === col) return;

                const cols = Array.from(grid.querySelectorAll(':scope > .admin-car-col'));
                const fromIdx = cols.indexOf(draggedCol);
                const toIdx = cols.indexOf(col);
                if (fromIdx === -1 || toIdx === -1) return;

                if (fromIdx < toIdx) {
                    grid.insertBefore(draggedCol, col.nextSibling);
                } else {
                    grid.insertBefore(draggedCol, col);
                }

                refreshCarOrderUI();
                persistCarOrder();
            });
        });
    });
</script>
@include('admin.kendaraan.partials.modal_manage_categories')
@endpush

@endsection
