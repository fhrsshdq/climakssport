@extends('admin.layout')

@section('title', 'Kelola Showcase Brand & Video Supercar')

@section('content')
<div class="container-fluid px-0">

    <!-- Top Header Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: #ffffff; border: 1px solid #edf2f7 !important;">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge px-2.5 py-1 text-uppercase fw-bold font-outfit bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                            <i class="bi bi-camera-reels-fill me-1"></i> BRAND SHOWCASE &amp; VIDEO MANAGER
                        </span>
                        <span class="text-muted small">Kelola Konten Brand &amp; Video Background</span>
                    </div>
                    <h3 class="fw-black mb-1 font-outfit text-dark" style="letter-spacing: -0.02em;">
                        Kelola Showcase Brand &amp; Video Showroom
                    </h3>
                    <p class="text-muted small mb-0">
                        Atur foto cover kartu showcase di halaman depan, judul koleksi, serta upload file video khusus (MP4) yang berputar otomatis di background showroom masing-masing brand supercar.
                    </p>
                </div>
                <div class="col-12 col-lg-4 text-lg-end">
                    <a href="{{ route('home') }}#models-section" target="_blank" class="btn btn-outline-dark btn-sm px-3.5 py-2 rounded-pill font-outfit fw-semibold">
                        <i class="bi bi-box-arrow-up-right me-1.5"></i> Lihat Tampilan di Web
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                <div>
                    <strong class="d-block">Gagal Menyimpan Perubahan:</strong>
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

    <!-- Section Heading (Persis Kartu Showcase di Screenshot User) -->
    <div class="d-flex align-items-center justify-content-between mb-3 px-1">
        <div>
            <h5 class="fw-bold text-dark font-outfit mb-0">
                <i class="bi bi-collection-fill text-danger me-2"></i> 6 Brand Supercar Resmi
            </h5>
            <small class="text-muted">Kartu-kartu di bawah ini tampil di halaman depan website dan showroom resmi.</small>
        </div>
        <span class="badge bg-secondary-subtle text-secondary px-3 py-1.5 rounded-pill font-outfit">
            Total 6 Brand Terdaftar
        </span>
    </div>

    <!-- Brand Showcase Grid (2 Kolom Seperti di Screenshot User) -->
    <div class="row g-4 mb-5">
        @foreach($brands as $brand)
            @php
                $vCount = $brand->vehicle_count;
                $hasVideo = !empty($brand->video_source);
            @endphp
            <div class="col-12 col-lg-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative brand-showcase-admin-card" style="background: #ffffff; border: 1px solid #edf2f7 !important;">
                    
                    <!-- Cover Photo Container (Aspect 16:9) -->
                    <div class="position-relative overflow-hidden bg-dark" style="aspect-ratio: 16/9;">
                        <img src="{{ $brand->cover_image_url }}" 
                             alt="{{ $brand->name }}" 
                             class="w-100 h-100 object-fit-cover transition-all"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200';">

                        <!-- Dark Gradient Overlay for Readability -->
                        <div class="position-absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.85) 100%); top:0; left:0; right:0; bottom:0;"></div>

                        <!-- Top Badges Overlay -->
                        <div class="position-absolute top-0 start-0 end-0 p-3 d-flex align-items-center justify-content-between">
                            <!-- Official Brand Logo -->
                            <div class="d-flex align-items-center gap-2 px-3 py-1.5 rounded-pill bg-black bg-opacity-75 border border-white border-opacity-20 shadow-sm" style="backdrop-filter: blur(8px);">
                                @if(!empty($brand->logo))
                                    <img src="{{ asset('images/brands/' . $brand->logo) }}" alt="{{ $brand->name }}" style="width: 20px; height: 20px; object-fit: contain;">
                                @endif
                                <span class="fw-bold text-white font-outfit text-xs text-uppercase tracking-wider">
                                    {{ $brand->name }}
                                </span>
                            </div>

                            <!-- Video Status Pill -->
                            @if($hasVideo)
                                <span class="badge bg-success text-white px-2.5 py-1.5 rounded-pill font-outfit d-flex align-items-center gap-1 shadow-sm" style="font-size: 0.68rem;">
                                    <i class="bi bi-camera-video-fill"></i> Video Aktif
                                </span>
                            @else
                                <span class="badge bg-dark bg-opacity-75 text-white-50 border border-white border-opacity-20 px-2.5 py-1.5 rounded-pill font-outfit" style="font-size: 0.68rem;">
                                    <i class="bi bi-camera-video-off me-1"></i> Belum Ada Video
                                </span>
                            @endif
                        </div>

                        <!-- Bottom Content (Persis Teks Screenshot) -->
                        <div class="position-absolute bottom-0 start-0 end-0 p-3.5 p-md-4 text-white">
                            <div class="d-flex align-items-end justify-content-between">
                                <div class="min-w-0 pe-2">
                                    <h4 class="fw-black text-uppercase font-outfit mb-1 text-white text-truncate" style="letter-spacing: 0.02em;">
                                        {{ strtoupper($brand->name) }}
                                    </h4>
                                    <p class="small text-white-50 mb-0 font-outfit text-truncate" style="font-size: 0.82rem;">
                                        {{ $brand->collection_title ?: ($brand->name . ' Collection') }}
                                    </p>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <span class="badge bg-white text-dark fw-bold font-outfit text-xs px-2.5 py-1.5 rounded-pill shadow-sm">
                                        {{ $vCount }} MODEL
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Body Details & Video Preview -->
                    <div class="card-body p-3.5">
                        <div class="d-flex align-items-center justify-content-between mb-3 text-xs text-muted">
                            <div>
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $brand->origin ?: 'Pabrikan Resmi' }}
                            </div>
                            <div>
                                <i class="bi bi-chat-quote-fill me-1"></i> {{ $brand->slogan ?: $brand->tagline }}
                            </div>
                        </div>

                        <!-- Video Preview Box (if available) -->
                        @if($hasVideo)
                            <div class="p-2.5 rounded-3 mb-3 border bg-light d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <i class="bi bi-film text-danger fs-5 flex-shrink-0"></i>
                                    <div class="min-w-0">
                                        <div class="text-xs fw-bold text-dark text-truncate">
                                            {{ $brand->video_path ? basename($brand->video_path) : 'Video URL Terpasang' }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.68rem;">
                                            Diputar otomatis di background showroom {{ $brand->name }}
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger px-2.5 py-1 rounded-pill flex-shrink-0" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#modalPlayVideo{{ $brand->id }}">
                                    <i class="bi bi-play-circle-fill me-1"></i> Putar Video
                                </button>
                            </div>
                        @else
                            <div class="p-2.5 rounded-3 mb-3 border border-dashed bg-light text-center text-muted text-xs">
                                <i class="bi bi-info-circle me-1"></i> Belum ada video khusus yang diupload untuk brand ini. Silakan klik <strong>Edit &amp; Upload Video</strong> di bawah.
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                            <div class="d-flex gap-2">
                                <!-- Tombol Buka Showroom Web -->
                                <a href="{{ route('brand.show', $brand->slug) }}" target="_blank" class="btn btn-outline-secondary btn-sm px-3 rounded-pill" style="font-size: 0.78rem;" title="Lihat di Halaman Showroom Web">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Showroom
                                </a>

                                <!-- Tombol Buka Garasi Admin -->
                                <a href="{{ route('admin.kendaraan.index', ['brand' => $brand->name]) }}" class="btn btn-outline-dark btn-sm px-3 rounded-pill" style="font-size: 0.78rem;" title="Lihat Mobil {{ $brand->name }} di Admin">
                                    <i class="bi bi-car-front-fill me-1"></i> Garasi Unit ({{ $vCount }})
                                </a>
                            </div>

                            <!-- Tombol Edit & Upload Video Modal -->
                            <button type="button" class="btn btn-danger btn-sm px-3.5 py-1.5 rounded-pill font-outfit fw-bold text-uppercase shadow-sm" style="background: #e30613; border: none; font-size: 0.78rem;" data-bs-toggle="modal" data-bs-target="#modalEditBrand{{ $brand->id }}">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Edit &amp; Upload Video
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL: EDIT BRAND, COVER SHOWCASE & UPLOAD VIDEO -->
            <div class="modal fade" id="modalEditBrand{{ $brand->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                        
                        <div class="modal-header bg-dark text-white p-3.5 px-4 border-0">
                            <div class="d-flex align-items-center gap-2">
                                @if(!empty($brand->logo))
                                    <img src="{{ asset('images/brands/' . $brand->logo) }}" alt="{{ $brand->name }}" style="width: 24px; height: 24px; object-fit: contain;">
                                @endif
                                <div>
                                    <h5 class="modal-title font-outfit fw-bold mb-0 text-white">
                                        Edit Showcase &amp; Upload Video: {{ $brand->name }}
                                    </h5>
                                    <span class="text-white-50 small" style="font-size: 0.72rem;">Perbarui foto cover kartu homepage dan video showroom</span>
                                </div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <form action="{{ route('admin.brand.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-body p-4">
                                
                                <!-- =========================== -->
                                <!-- 1. SECTION UPLOAD VIDEO -->
                                <!-- =========================== -->
                                <div class="p-3.5 rounded-3 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; border-left: 5px solid #e30613;">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-camera-reels-fill text-danger fs-5"></i>
                                        <h6 class="fw-bold text-dark font-outfit mb-0">1. Hero Banner Showroom (Video / Gambar)</h6>
                                    </div>
                                    <p class="text-muted small mb-3" style="font-size: 0.78rem;">
                                        Upload <strong>Video (MP4/WebM)</strong> atau <strong>Gambar Banner (JPG/PNG/WebP)</strong> untuk latar belakang penuh layar pada header showroom <strong>{{ $brand->name }}</strong>.
                                    </p>

                                    <!-- Current Video or Hero Image Preview -->
                                    @if($hasVideo)
                                        <div class="mb-3 p-2 bg-white rounded-3 border">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <span class="text-xs fw-semibold text-success">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Video yang sedang aktif saat ini:
                                                </span>
                                                <span class="text-xs text-muted">{{ $brand->video_path ?: 'External URL' }}</span>
                                            </div>
                                            <div class="ratio ratio-16x9 rounded-2 overflow-hidden bg-black" style="max-height: 200px;">
                                                <video controls playsinline preload="metadata" style="max-height: 200px;">
                                                    <source src="{{ $brand->video_source }}" type="video/mp4">
                                                    Browser tidak mendukung tag video.
                                                </video>
                                            </div>
                                        </div>
                                    @elseif(!empty($brand->hero_img_url))
                                        <div class="mb-3 p-2 bg-white rounded-3 border">
                                            <div class="d-flex align-items-center justify-content-between mb-1">
                                                <span class="text-xs fw-semibold text-primary">
                                                    <i class="bi bi-image-fill me-1"></i> Gambar Hero Banner aktif saat ini:
                                                </span>
                                                <span class="text-xs text-muted">{{ basename($brand->hero_img) }}</span>
                                            </div>
                                            <div class="rounded-2 overflow-hidden bg-black" style="max-height: 180px;">
                                                <img src="{{ $brand->hero_img_url }}" alt="Hero Banner {{ $brand->name }}" class="w-100 h-100 object-fit-cover" style="max-height: 180px;">
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Upload File Video atau Gambar -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small text-dark mb-1">
                                            Upload Video (MP4, WebM) atau Gambar Hero Banner (JPG, PNG, WebP):
                                        </label>
                                        <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/ogg,video/quicktime,image/jpeg,image/png,image/webp">
                                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                            Ukuran maksimal hingga <strong>128 MB</strong>. Rekomendasi rasio landscape 16:9 (1080p untuk video atau resolusi tajam untuk gambar).
                                        </small>
                                    </div>

                                    <!-- Atau Input URL Video -->
                                    <div>
                                        <label class="form-label fw-semibold small text-muted mb-1">
                                            Atau Menggunakan URL Video Eksternal (CDN / Direct Link MP4):
                                        </label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white"><i class="bi bi-link-45deg"></i></span>
                                            <input type="url" name="video_url" class="form-control" placeholder="https://example.com/videos/brand.mp4" value="{{ $brand->video_url }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- =========================== -->
                                <!-- 2. SECTION COVER IMAGE SHOWCASE -->
                                <!-- =========================== -->
                                <div class="p-3.5 rounded-3 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; border-left: 5px solid #0f172a;">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-image-fill text-dark fs-5"></i>
                                        <h6 class="fw-bold text-dark font-outfit mb-0">2. Foto Kartu Showcase (Halaman Depan)</h6>
                                    </div>
                                    <p class="text-muted small mb-3" style="font-size: 0.78rem;">
                                        Foto mobil yang tampil sebagai cover kartu brand pada bagian <em>"Your Climax Sport journey starts now"</em> di halaman depan website.
                                    </p>

                                    <!-- Current Cover Image Preview -->
                                    <div class="row g-3 align-items-center mb-3">
                                        <div class="col-auto">
                                            <img src="{{ $brand->cover_image_url }}" alt="Preview Cover" class="rounded-3 border object-fit-cover shadow-sm" style="width: 140px; height: 80px;">
                                        </div>
                                        <div class="col">
                                            <label class="form-label fw-bold small text-dark mb-1">
                                                Upload Foto Cover Baru:
                                            </label>
                                            <input type="file" name="cover_image_file" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                                Format JPG, PNG, atau WebP resolusi tajam (Landscape 16:9 atau 16:10).
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Atau Input URL Gambar -->
                                    <div>
                                        <label class="form-label fw-semibold small text-muted mb-1">
                                            Atau URL Gambar Unsplash / Web:
                                        </label>
                                        <input type="url" name="cover_image_url" class="form-control form-control-sm" placeholder="https://images.unsplash.com/..." value="{{ $brand->cover_image }}">
                                    </div>
                                </div>

                                <!-- =========================== -->
                                <!-- 3. SECTION TEKS & METADATA -->
                                <!-- =========================== -->
                                <div class="p-3.5 rounded-3" style="background: #ffffff; border: 1px solid #e2e8f0;">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-card-text text-danger fs-5"></i>
                                        <h6 class="fw-bold text-dark font-outfit mb-0">3. Informasi &amp; Teks Koleksi</h6>
                                    </div>

                                    <div class="row g-3">
                                        <!-- Collection Title (Subjudul Kartu) -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small text-dark mb-1">
                                                Judul Koleksi (*Collection Title*):
                                            </label>
                                            <input type="text" name="collection_title" class="form-control form-control-sm" value="{{ $brand->collection_title }}" placeholder="contoh: Mercedes-Benz & AMG Collection">
                                            <small class="text-muted" style="font-size: 0.7rem;">Teks subjudul yang tampil di kartu halaman depan.</small>
                                        </div>

                                        <!-- Tagline / Slogan -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small text-dark mb-1">
                                                Slogan / Tagline Brand:
                                            </label>
                                            <input type="text" name="slogan" class="form-control form-control-sm" value="{{ $brand->slogan }}" placeholder="contoh: The Best or Nothing">
                                        </div>

                                        <!-- Origin Pabrikan -->
                                        <div class="col-12 col-md-8">
                                            <label class="form-label fw-bold small text-dark mb-1">
                                                Asal Pabrikan (*Origin*):
                                            </label>
                                            <input type="text" name="origin" class="form-control form-control-sm" value="{{ $brand->origin }}" placeholder="contoh: Affalterbach & Stuttgart, Jerman 🇩🇪">
                                        </div>

                                        <!-- Urutan Tampil -->
                                        <div class="col-12 col-md-4">
                                            <label class="form-label fw-bold small text-dark mb-1">
                                                Urutan Tampil (*Order*):
                                            </label>
                                            <input type="number" name="order" class="form-control form-control-sm" value="{{ $brand->order }}" min="1" max="99">
                                        </div>

                                        <!-- Deskripsi Singkat -->
                                        <div class="col-12">
                                            <label class="form-label fw-bold small text-dark mb-1">
                                                Deskripsi Filosofi Brand:
                                            </label>
                                            <textarea name="desc" class="form-control form-control-sm" rows="3" placeholder="Deskripsi filosofi dan daya tarik brand...">{{ $brand->desc }}</textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer p-3 bg-light border-top">
                                <button type="button" class="btn btn-outline-secondary btn-sm px-3.5 rounded-pill" data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-danger btn-sm px-4 py-2 rounded-pill font-outfit fw-bold text-uppercase shadow-sm" style="background: #e30613; border: none;">
                                    <i class="bi bi-check-lg me-1"></i> Simpan &amp; Perbarui Brand
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <!-- MODAL: PLAY VIDEO PREVIEW -->
            @if($hasVideo)
                <div class="modal fade" id="modalPlayVideo{{ $brand->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-black">
                            <div class="modal-header border-0 p-3 text-white">
                                <h6 class="modal-title font-outfit fw-bold text-white mb-0">
                                    <i class="bi bi-play-circle-fill text-danger me-2"></i> Preview Video {{ $brand->name }}
                                </h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="ratio ratio-16x9">
                                    <video controls autoplay muted playsinline class="w-100 h-100">
                                        <source src="{{ $brand->video_source }}" type="video/mp4">
                                        Browser tidak mendukung tag video.
                                    </video>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        @endforeach
    </div>

</div>
@endsection
