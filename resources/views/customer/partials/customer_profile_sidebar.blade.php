@auth('customer')
@php
    $customerId = Auth::guard('customer')->id();
    $myTestDrives = \App\Models\ReservasiTestDrive::where('customer_id', $customerId)->with('kendaraan')->latest()->take(10)->get();
    $myBookings = \App\Models\BookingService::where('customer_id', $customerId)->with(['kendaraan', 'jenisService'])->latest()->take(10)->get();
    $featuredSupercars = \App\Models\Kendaraan::latest()->take(3)->get();
@endphp

<!-- Sidebar Slide Bar dari Samping (Offcanvas Right - Climax VIP Concierge) -->
<div class="offcanvas offcanvas-end customer-profile-offcanvas text-white border-0" 
     tabindex="-1" 
     id="userProfileSidebar" 
     aria-labelledby="userProfileSidebarLabel"
     style="width: 400px; max-width: 90vw; height: 100vh; height: 100%; top: 0; bottom: 0; border-radius: 0 !important; background: rgba(10, 11, 16, 0.85) !important; backdrop-filter: blur(28px) saturate(180%) !important; -webkit-backdrop-filter: blur(28px) saturate(180%) !important; border-left: 1px solid rgba(255, 255, 255, 0.12) !important; z-index: 1060; overflow: hidden; padding: 0 !important;">

    <span class="visually-hidden" id="userProfileSidebarLabel">Akun Saya</span>

    <!-- Master Container for All Pages / Panels -->
    <div class="sidebar-panels-container">

        <!-- ========================================== -->
        <!-- VIEW 1: MAIN MENU (TAMPILAN UTAMA SIDEBAR) -->
        <!-- ========================================== -->
        <div id="sidebar-panel-main" class="sidebar-page-panel is-active">
            <!-- Top Profile Header (Clean Dark Background Tanpa Gambar) -->
            <div class="position-relative text-center px-4 pt-3 pb-4 border-bottom border-white border-opacity-10 flex-shrink-0">
                
                <!-- Close Button (Top Right) -->
                <div class="d-flex justify-content-end mb-1">
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>

                <!-- Avatar in Center -->
                <div class="d-inline-block mb-2">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold shadow-lg" 
                         style="width: 70px; height: 70px; background: linear-gradient(135deg, #2f303a 0%, #15161d 100%); border: 1.5px solid rgba(255, 255, 255, 0.22); font-size: 1.6rem; font-family: 'Outfit', sans-serif;">
                        {{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}
                    </div>
                </div>

                <!-- Name & Details Below Avatar in Center -->
                <div>
                    <h4 class="text-white fw-bold mb-1 font-outfit" style="font-size: 1.22rem; letter-spacing: 0.3px;">
                        {{ Auth::guard('customer')->user()->name }}
                    </h4>
                    <div class="text-white-50 font-inter small mb-2 text-truncate" style="font-size: 0.8rem;">
                        {{ Auth::guard('customer')->user()->email }}
                    </div>
                    @php $sidebarIsVip = Auth::guard('customer')->user()->isVip(); @endphp
                    <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                        @if($sidebarIsVip)
                            <span class="badge" style="background: rgba(200, 169, 110, 0.12); color: #C8A96E; border: 1px solid rgba(200, 169, 110, 0.4); font-size: 0.68rem; font-family: 'JetBrains Mono', monospace; letter-spacing: 0.5px;">
                                <i class="fa-solid fa-crown me-1"></i>VIP CLIENT
                            </span>
                        @else
                            <span class="badge" style="background: rgba(255, 255, 255, 0.08); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.15); font-size: 0.68rem; font-family: 'JetBrains Mono', monospace; letter-spacing: 0.5px;">
                                <i class="fa-regular fa-user me-1"></i>REGULAR MEMBER
                            </span>
                        @endif
                        @if(Auth::guard('customer')->user()->phone)
                            <span class="text-white-50 small font-monospace" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-phone me-1"></i>{{ Auth::guard('customer')->user()->phone }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Body Menu Navigation -->
            <div class="p-4 pt-3 d-flex flex-column justify-content-between flex-grow-1" style="overflow-y: auto;">
                <div>
                    <!-- Direct Link to Dedicated Platform Profile -->
                    <div class="mb-3 px-1">
                        <a href="{{ route('customer.profile') }}" class="btn btn-outline-light w-100 py-2 d-flex align-items-center justify-content-center gap-2 font-monospace text-uppercase" style="font-size: 0.76rem; border-radius: 8px; border-color: rgba(255,255,255,0.2); background: rgba(255,255,255,0.06);">
                            <i class="fa-solid fa-gauge-high text-warning"></i>
                            <span>Buka Platform Profil &rarr;</span>
                        </a>
                    </div>

                    <div class="text-white-50 font-monospace text-uppercase mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 1.5px;">Aktivitas &amp; Pengaturan Akun</div>
                    <div class="d-flex flex-column gap-1">
                        <!-- 0. Riwayat Transaksi & Invoice Unit -->
                        <a href="{{ route('customer.profile', ['tab' => 'transactions']) }}" class="sidebar-luxury-link py-2.5">
                            <div class="d-flex align-items-center justify-content-between w-100">
                                <span class="sidebar-link-title">Riwayat Transaksi &amp; Invoice</span>
                                <span class="badge" style="background: rgba(250, 204, 21, 0.16); color: #fde047; border: 1px solid rgba(250, 204, 21, 0.35); font-size: 0.62rem; font-family: 'JetBrains Mono', monospace; font-weight: 600;">UNIT</span>
                            </div>
                        </a>

                        <!-- 1. Notifikasi -->
                        <a href="javascript:void(0)" class="sidebar-luxury-link py-2.5" onclick="navigateToSidebarPage('notifications')">
                            <div class="d-flex align-items-center justify-content-between w-100">
                                <span class="sidebar-link-title">Notifikasi &amp; Pembaruan</span>
                                <span class="badge" style="background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); font-size: 0.62rem; font-family: 'JetBrains Mono', monospace; font-weight: 600;">BARU</span>
                            </div>
                        </a>

                        <!-- 2. Riwayat Test Drive -->
                        <a href="javascript:void(0)" class="sidebar-luxury-link py-2.5" onclick="navigateToSidebarPage('testdrive')">
                            <span class="sidebar-link-title">Riwayat Test Drive</span>
                        </a>

                        <!-- 3. Riwayat Servis -->
                        <a href="javascript:void(0)" class="sidebar-luxury-link py-2.5" onclick="navigateToSidebarPage('service')">
                            <span class="sidebar-link-title">Riwayat Servis &amp; Perawatan</span>
                        </a>

                        <!-- 4. Garasi & Favorit -->
                        <a href="javascript:void(0)" class="sidebar-luxury-link py-2.5" onclick="navigateToSidebarPage('garage')">
                            <span class="sidebar-link-title">Garasi &amp; Mobil Favorit</span>
                        </a>

                        <!-- 5. Setting Akun -->
                        <a href="javascript:void(0)" class="sidebar-luxury-link py-2.5" onclick="navigateToSidebarPage('settings')">
                            <span class="sidebar-link-title">Setting Akun &amp; Profil</span>
                        </a>
                    </div>
                </div>

                <!-- Footer / Logout Button -->
                <div class="pt-3 mt-auto border-top border-white border-opacity-10">
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 font-monospace text-uppercase" style="font-size: 0.84rem; border-radius: 8px; border-color: rgba(239, 68, 68, 0.35); background: rgba(239, 68, 68, 0.06); color: #fca5a5;">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            <span>Keluar (Logout)</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>


        <!-- ======================================================= -->
        <!-- VIEW 2: NOTIFIKASI & PEMBARUAN (PINDAH HALAMAN LANGSUNG) -->
        <!-- ======================================================= -->
        <div id="sidebar-panel-notifications" class="sidebar-page-panel">
            <!-- Sub-Page Header -->
            <div class="px-4 py-3 border-bottom border-white border-opacity-10 d-flex align-items-center justify-content-between flex-shrink-0" style="background: rgba(12, 13, 18, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);">
                <button type="button" class="sidebar-back-btn" onclick="navigateToSidebarPage('main')">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>KEMBALI</span>
                </button>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <!-- Sub-Page Content -->
            <div class="p-4 flex-grow-1 d-flex flex-column" style="overflow-y: auto;">
                <div class="mb-3">
                    <span class="badge px-2.5 py-1 text-uppercase mb-1" style="background: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.15); letter-spacing: 1.5px; font-size: 0.65rem; font-weight: 700;">
                        <i class="fa-solid fa-bell me-1"></i> NOTIFIKASI VIP
                    </span>
                    <h5 class="text-white fw-bold font-outfit mb-1 text-uppercase" style="letter-spacing: 0.5px;">Pemberitahuan &amp; Pesan</h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.78rem;">Pembaruan resmi concierge, status jadwal, dan privilese VIP Anda.</p>
                </div>

                <div class="d-flex flex-column gap-2.5">
                    <!-- Notification Item 1 -->
                    <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);">
                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                            <span class="badge" style="background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.3); font-size: 0.62rem; font-family: 'JetBrains Mono', monospace;">
                                STATUS VIP AKTIF
                            </span>
                            <span class="text-white-50 font-monospace small" style="font-size: 0.7rem;">Hari ini</span>
                        </div>
                        <h6 class="text-white fw-bold mb-1 font-outfit" style="font-size: 0.9rem;">Selamat Datang di Climax VIP Concierge</h6>
                        <p class="mb-0 text-white-50" style="font-size: 0.78rem; line-height: 1.45;">
                            Akun Anda aktif sebagai VIP Member resmi. Akses prioritas untuk sirkuit privat dan booking teknisi spesialis siap digunakan.
                        </p>
                    </div>

                    <!-- Notification Item 2 -->
                    <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.06);">
                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                            <span class="badge" style="background: rgba(59, 130, 246, 0.15); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.3); font-size: 0.62rem; font-family: 'JetBrains Mono', monospace;">
                                SHOWROOM UPDATE
                            </span>
                            <span class="text-white-50 font-monospace small" style="font-size: 0.7rem;">Baru</span>
                        </div>
                        <h6 class="text-white fw-bold mb-1 font-outfit" style="font-size: 0.9rem;">Slot VIP Test Drive Sirkuit Dibuka</h6>
                        <p class="mb-0 text-white-50" style="font-size: 0.78rem; line-height: 1.45;">
                            Pengujian performa supercar di sirkuit tertutup dibuka setiap pekan. Pilih unit favorit Anda di showroom dan jadwalkan langsung.
                        </p>
                    </div>

                    <!-- Notification Item 3 -->
                    <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.06);">
                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                            <span class="badge" style="background: rgba(245, 158, 11, 0.15); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.3); font-size: 0.62rem; font-family: 'JetBrains Mono', monospace;">
                                SERVIS KLINIK
                            </span>
                            <span class="text-white-50 font-monospace small" style="font-size: 0.7rem;">Info</span>
                        </div>
                        <h6 class="text-white fw-bold mb-1 font-outfit" style="font-size: 0.9rem;">Inspeksi &amp; Perawatan Berkala Supercar</h6>
                        <p class="mb-0 text-white-50" style="font-size: 0.78rem; line-height: 1.45;">
                            Klinik servis Climax siap menangani diagnosa computerized, dyno check, tuning ECU, dan peremajaan aero package original CBU.
                        </p>
                    </div>
                </div>
            </div>
        </div>


        <!-- ======================================================== -->
        <!-- VIEW 3: RIWAYAT TEST DRIVE (PINDAH HALAMAN LANGSUNG)     -->
        <!-- ======================================================== -->
        <div id="sidebar-panel-testdrive" class="sidebar-page-panel">
            <!-- Sub-Page Header -->
            <div class="px-4 py-3 border-bottom border-white border-opacity-10 d-flex align-items-center justify-content-between flex-shrink-0" style="background: rgba(12, 13, 18, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);">
                <button type="button" class="sidebar-back-btn" onclick="navigateToSidebarPage('main')">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>KEMBALI</span>
                </button>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <!-- Sub-Page Content -->
            <div class="p-4 flex-grow-1 d-flex flex-column" style="overflow-y: auto;">
                <div class="mb-3">
                    <span class="badge px-2.5 py-1 text-uppercase mb-1" style="background: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.15); letter-spacing: 1.5px; font-size: 0.65rem; font-weight: 700;">
                        <i class="fa-solid fa-flag-checkered me-1"></i> RESERVASI SIRKUIT
                    </span>
                    <h5 class="text-white fw-bold font-outfit mb-1 text-uppercase" style="letter-spacing: 0.5px;">Riwayat VIP Test Drive</h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.78rem;">Status reservasi jadwal pengujian performa supercar Anda.</p>
                </div>

                @if($myTestDrives->count() > 0)
                    <div class="d-flex flex-column gap-2.5">
                        @foreach($myTestDrives as $td)
                            <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);">
                                <div class="d-flex align-items-center justify-content-between mb-1.5">
                                    <h6 class="text-white fw-bold mb-0 font-outfit text-truncate" style="font-size: 0.92rem;">
                                        {{ $td->kendaraan ? ($td->kendaraan->brand . ' ' . $td->kendaraan->name) : 'Supercar Unit' }}
                                    </h6>
                                    @php $st = strtolower($td->status ?? 'pending'); @endphp
                                    @if(in_array($st, ['approved', 'disetujui', 'confirmed']))
                                        <span class="badge bg-success bg-opacity-25 text-success font-monospace" style="font-size: 0.62rem;">DISETUJUI</span>
                                    @elseif(in_array($st, ['completed', 'selesai']))
                                        <span class="badge bg-info bg-opacity-25 text-info font-monospace" style="font-size: 0.62rem;">SELESAI</span>
                                    @elseif(in_array($st, ['rejected', 'dibatalkan', 'cancelled']))
                                        <span class="badge bg-danger bg-opacity-25 text-danger font-monospace" style="font-size: 0.62rem;">BATAL</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-25 text-warning font-monospace" style="font-size: 0.62rem;">MENUNGGU</span>
                                    @endif
                                </div>
                                <div class="text-white-50 font-monospace small mb-1" style="font-size: 0.72rem;">
                                    <i class="fa-regular fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($td->schedule_date)->translatedFormat('d M Y') }} 
                                    @if($td->schedule_time) &bull; {{ $td->schedule_time }} @endif
                                </div>
                                @if($td->notes)
                                    <div class="p-2 rounded bg-black bg-opacity-30 text-white-50 small mt-1" style="font-size: 0.72rem;">
                                        Catatan: {{ $td->notes }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 my-auto">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2.5" style="width: 56px; height: 56px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);">
                            <i class="fa-solid fa-flag-checkered text-white-50" style="font-size: 1.4rem;"></i>
                        </div>
                        <h6 class="text-white fw-bold mb-1 font-outfit">Belum Ada Jadwal</h6>
                        <p class="text-white-50 small mx-auto mb-3" style="max-width: 280px; font-size: 0.78rem;">
                            Belum ada reservasi test drive aktif. Rasakan sensasi performa supercar impian di sirkuit tertutup.
                        </p>
                        <a href="{{ route('test-drive.index') }}" class="btn btn-outline-light px-3 py-1.5 font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px; border-radius: 6px;">
                            <i class="fa-solid fa-calendar-plus me-1.5"></i>Jadwalkan Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>


        <!-- ======================================================= -->
        <!-- VIEW 4: RIWAYAT SERVIS SUPERCAR (PINDAH HALAMAN LANGSUNG) -->
        <!-- ======================================================= -->
        <div id="sidebar-panel-service" class="sidebar-page-panel">
            <!-- Sub-Page Header -->
            <div class="px-4 py-3 border-bottom border-white border-opacity-10 d-flex align-items-center justify-content-between flex-shrink-0" style="background: rgba(12, 13, 18, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);">
                <button type="button" class="sidebar-back-btn" onclick="navigateToSidebarPage('main')">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>KEMBALI</span>
                </button>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <!-- Sub-Page Content -->
            <div class="p-4 flex-grow-1 d-flex flex-column" style="overflow-y: auto;">
                <div class="mb-3">
                    <span class="badge px-2.5 py-1 text-uppercase mb-1" style="background: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.15); letter-spacing: 1.5px; font-size: 0.65rem; font-weight: 700;">
                        <i class="fa-solid fa-screwdriver-wrench me-1"></i> SERVIS RESMI
                    </span>
                    <h5 class="text-white fw-bold font-outfit mb-1 text-uppercase" style="letter-spacing: 0.5px;">Riwayat Servis &amp; Perawatan</h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.78rem;">Daftar riwayat booking perawatan dan diagnostik supercar Anda.</p>
                </div>

                @if($myBookings->count() > 0)
                    <div class="d-flex flex-column gap-2.5">
                        @foreach($myBookings as $bk)
                            <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <h6 class="text-white fw-bold mb-0 font-outfit text-truncate" style="font-size: 0.92rem;">
                                        {{ $bk->vehicle_display_name }}
                                    </h6>
                                    <span class="badge bg-secondary bg-opacity-30 text-white font-monospace text-uppercase" style="font-size: 0.62rem;">
                                        {{ $bk->status ?? 'Menunggu' }}
                                    </span>
                                </div>
                                <div class="text-white-50 small mb-1" style="font-size: 0.75rem;">
                                    {{ $bk->jenisService ? $bk->jenisService->nama_service : 'Perawatan Supercar' }}
                                </div>
                                <div class="text-white-50 font-monospace small" style="font-size: 0.72rem;">
                                    <i class="fa-regular fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($bk->schedule_date)->translatedFormat('d M Y') }}
                                    @if($bk->service_location) &bull; {{ $bk->service_location }} @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 my-auto">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2.5" style="width: 56px; height: 56px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);">
                            <i class="fa-solid fa-screwdriver-wrench text-white-50" style="font-size: 1.4rem;"></i>
                        </div>
                        <h6 class="text-white fw-bold mb-1 font-outfit">Belum Ada Riwayat</h6>
                        <p class="text-white-50 small mx-auto mb-3" style="max-width: 280px; font-size: 0.78rem;">
                            Belum ada riwayat booking klinik servis. Percayakan perawatan pada tim teknisi spesialis kami.
                        </p>
                        <a href="{{ route('service.index') }}" class="btn btn-outline-light px-3 py-1.5 font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px; border-radius: 6px;">
                            <i class="fa-solid fa-calendar-check me-1.5"></i>Booking Servis
                        </a>
                    </div>
                @endif
            </div>
        </div>


        <!-- ===================================================== -->
        <!-- VIEW 5: GARASI & MOBIL FAVORIT (PINDAH HALAMAN LANGSUNG) -->
        <!-- ===================================================== -->
        <div id="sidebar-panel-garage" class="sidebar-page-panel">
            <!-- Sub-Page Header -->
            <div class="px-4 py-3 border-bottom border-white border-opacity-10 d-flex align-items-center justify-content-between flex-shrink-0" style="background: rgba(12, 13, 18, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);">
                <button type="button" class="sidebar-back-btn" onclick="navigateToSidebarPage('main')">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>KEMBALI</span>
                </button>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <!-- Sub-Page Content -->
            <div class="p-4 flex-grow-1 d-flex flex-column" style="overflow-y: auto;">
                <div class="mb-3">
                    <span class="badge px-2.5 py-1 text-uppercase mb-1" style="background: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.15); letter-spacing: 1.5px; font-size: 0.65rem; font-weight: 700;">
                        <i class="fa-solid fa-warehouse me-1"></i> GARASI SAYA
                    </span>
                    <h5 class="text-white fw-bold font-outfit mb-1 text-uppercase" style="letter-spacing: 0.5px;">Garasi &amp; Favorit</h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.78rem;">Unit rekomendasi VIP dan koleksi armada impian Anda.</p>
                </div>

                <div class="d-flex flex-column gap-2.5 mb-3">
                    @foreach($featuredSupercars as $car)
                        <div class="p-2.5 rounded-3 d-flex align-items-center gap-3" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);">
                            @if($car->image)
                                <div class="rounded-2 overflow-hidden flex-shrink-0" style="width: 72px; height: 50px; background: #000;">
                                    <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                            @endif
                            <div class="min-w-0 flex-grow-1">
                                <div class="text-white-50 font-monospace text-uppercase" style="font-size: 0.65rem;">{{ $car->brand }}</div>
                                <h6 class="text-white fw-bold mb-0 text-truncate font-outfit" style="font-size: 0.88rem;">{{ $car->name }}</h6>
                                <div class="text-white-50 small font-monospace" style="font-size: 0.68rem;">{{ $car->power ?? 'V8 Twin-Turbo' }}</div>
                            </div>
                            <a href="{{ route('car.show', $car->id) }}" class="btn btn-sm btn-outline-light px-2 py-1 font-monospace" style="font-size: 0.68rem; border-radius: 5px;">
                                Lihat
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-auto pt-2">
                    <a href="{{ route('home') }}#collection" class="btn btn-outline-light w-100 py-2 font-monospace text-uppercase" data-bs-dismiss="offcanvas" style="font-size: 0.78rem; letter-spacing: 0.5px; border-radius: 7px;">
                        <i class="fa-solid fa-shapes me-2"></i>Buka Katalog Lengkap
                    </a>
                </div>
            </div>
        </div>


        <!-- ======================================================== -->
        <!-- VIEW 6: SETTING AKUN & PROFIL (PINDAH HALAMAN LANGSUNG) -->
        <!-- ======================================================== -->
        <div id="sidebar-panel-settings" class="sidebar-page-panel">
            <!-- Sub-Page Header -->
            <div class="px-4 py-3 border-bottom border-white border-opacity-10 d-flex align-items-center justify-content-between flex-shrink-0" style="background: rgba(12, 13, 18, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);">
                <button type="button" class="sidebar-back-btn" onclick="navigateToSidebarPage('main')">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>KEMBALI</span>
                </button>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <!-- Sub-Page Content -->
            <div class="p-4 flex-grow-1 d-flex flex-column" style="overflow-y: auto;">
                <div class="mb-3">
                    <span class="badge px-2.5 py-1 text-uppercase mb-1" style="background: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.15); letter-spacing: 1.5px; font-size: 0.65rem; font-weight: 700;">
                        <i class="fa-solid fa-gear me-1"></i> PENGATURAN AKUN
                    </span>
                    <h5 class="text-white fw-bold font-outfit mb-1 text-uppercase" style="letter-spacing: 0.5px;">Setting Profil &amp; Sandi</h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.78rem;">Perbarui data diri, kontak aktif, dan keamanan akun Anda.</p>
                </div>

                <form action="{{ route('customer.profile.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label font-monospace text-uppercase small text-white-50 mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">Nama Lengkap *</label>
                        <input type="text" name="name" class="form-control custom-modal-input" required value="{{ old('name', Auth::guard('customer')->user()->name) }}" placeholder="Nama lengkap">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-monospace text-uppercase small text-white-50 mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">Alamat Email (Terkunci)</label>
                        <input type="email" class="form-control custom-modal-input" value="{{ Auth::guard('customer')->user()->email }}" disabled readonly style="opacity: 0.55; cursor: not-allowed; background: rgba(255,255,255,0.02);">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-monospace text-uppercase small text-white-50 mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">Nomor WhatsApp / HP</label>
                        <input type="tel" name="phone" class="form-control custom-modal-input" value="{{ old('phone', Auth::guard('customer')->user()->phone) }}" placeholder="{{ config('services.whatsapp.local_number') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-monospace text-uppercase small text-white-50 mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">Alamat Domisili</label>
                        <textarea name="address" rows="2" class="form-control custom-modal-input" placeholder="Kota / Domisili">{{ old('address', Auth::guard('customer')->user()->address) }}</textarea>
                    </div>

                    <div class="mb-3 pt-2 border-top border-white border-opacity-10">
                        <label class="form-label font-monospace text-uppercase small text-white-50 mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">Password Baru (Opsional)</label>
                        <input type="password" name="password" class="form-control custom-modal-input" placeholder="Kosongkan jika tidak diubah">
                    </div>

                    <div class="mb-4">
                        <label class="form-label font-monospace text-uppercase small text-white-50 mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">Ulangi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control custom-modal-input" placeholder="Konfirmasi password baru">
                    </div>

                    <button type="submit" class="btn btn-outline-light w-100 py-2.5 font-monospace text-uppercase" style="font-size: 0.82rem; letter-spacing: 1px; border-radius: 8px;">
                        <i class="fa-solid fa-check me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
    let currentSidebarPage = 'main';

    function navigateToSidebarPage(targetPage) {
        const pages = ['main', 'notifications', 'testdrive', 'service', 'garage', 'settings'];
        const mainEl = document.getElementById('sidebar-panel-main');
        const targetEl = document.getElementById('sidebar-panel-' + targetPage);

        if (!targetEl || !mainEl) return;

        if (targetPage === 'main') {
            // Kembali ke main menu
            pages.forEach(p => {
                if (p !== 'main') {
                    const el = document.getElementById('sidebar-panel-' + p);
                    if (el) {
                        el.classList.remove('is-active');
                    }
                }
            });
            mainEl.classList.remove('is-behind');
            mainEl.classList.add('is-active');
            currentSidebarPage = 'main';
        } else {
            // Pindah halaman baru: geser main menu ke kiri, tampilkan halaman target
            mainEl.classList.remove('is-active');
            mainEl.classList.add('is-behind');

            pages.forEach(p => {
                if (p !== 'main' && p !== targetPage) {
                    const el = document.getElementById('sidebar-panel-' + p);
                    if (el) {
                        el.classList.remove('is-active');
                    }
                }
            });

            targetEl.classList.add('is-active');
            currentSidebarPage = targetPage;
        }
    }

    // Reset ke main menu jika slidebar ditutup
    document.addEventListener('DOMContentLoaded', function () {
        const userSidebar = document.getElementById('userProfileSidebar');
        if (userSidebar) {
            userSidebar.addEventListener('hidden.bs.offcanvas', function () {
                navigateToSidebarPage('main');
            });
        }
    });
</script>

<style>
    .sidebar-panels-container {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: transparent !important;
    }

    .sidebar-page-panel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        background: rgba(10, 11, 16, 0.85);
        backdrop-filter: blur(28px) saturate(180%);
        -webkit-backdrop-filter: blur(28px) saturate(180%);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.24s ease, visibility 0.3s;
        will-change: transform, opacity;
        visibility: hidden;
        pointer-events: none;
        transform: translateX(100%);
        opacity: 0;
        z-index: 1;
    }

    .sidebar-page-panel.is-active {
        visibility: visible;
        pointer-events: auto;
        transform: translateX(0);
        opacity: 1;
        z-index: 10;
    }

    .sidebar-page-panel.is-behind {
        visibility: visible;
        pointer-events: none;
        transform: translateX(-22%);
        opacity: 0.3;
        z-index: 1;
    }

    .sidebar-back-btn {
        background: transparent;
        border: none;
        color: #cbd5e1;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.78rem;
        letter-spacing: 1.2px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: color 0.15s ease, transform 0.15s ease;
    }

    .sidebar-back-btn:hover {
        color: #ffffff;
        transform: translateX(-3px);
    }
</style>
@endauth
