@extends('customer.layout')

@section('title', 'Platform Profil & VIP Concierge | Climax Sport')

@section('content')
<div class="profile-platform-wrapper">
    <div class="container position-relative pb-5" style="z-index: 10; padding-top: 148px;">

        <!-- Success & Error Flash Messages -->
        @if(session('success'))
            <div class="alert alert-dismissible fade show luxury-profile-alert mb-4 d-flex align-items-center gap-3" role="alert">
                <div class="alert-icon-circle bg-success text-white">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="flex-grow-1">
                    <strong class="d-block text-white">Sukses!</strong>
                    <span class="text-white-50 small">{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-dismissible fade show luxury-profile-alert alert-danger mb-4 d-flex align-items-center gap-3" role="alert">
                <div class="alert-icon-circle bg-danger text-white">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div class="flex-grow-1">
                    <strong class="d-block text-white">Pemberitahuan:</strong>
                    <ul class="mb-0 text-white-50 small ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- 1. VIP CONCIERGE MASTHEAD & MEMBER IDENTIFICATION CARD        -->
        <!-- ============================================================== -->
        <div class="profile-masthead-card mb-4">
            <div class="row align-items-center gy-4">
                <!-- Left: Avatar & Identity -->
                <div class="col-12 col-lg-8">
                    <div class="d-flex align-items-center flex-wrap flex-md-nowrap gap-4">
                        <!-- Avatar Circle -->
                        <div class="position-relative flex-shrink-0">
                            <div class="profile-avatar-circle">
                                <span>{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                            </div>
                            @if($customer->isVip())
                                <span class="profile-avatar-badge" title="VIP Client Active">
                                    <i class="fa-solid fa-crown" style="color: #C8A96E;"></i>
                                </span>
                            @endif
                        </div>

                        <!-- User Info Details -->
                        <div class="min-w-0">
                            <!-- Name -->
                            <h1 class="profile-client-name mb-2" style="line-height: 1.25; overflow: visible; padding-top: 2px;">
                                {{ $customer->name }}
                            </h1>

                            <!-- Contact Meta -->
                            <div class="d-flex align-items-center gap-4 text-white-50 flex-wrap profile-contact-meta">
                                <span class="d-inline-flex align-items-center gap-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                    <span>{{ $customer->email }}</span>
                                </span>
                                @if($customer->phone)
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                        <span>{{ $customer->phone }}</span>
                                    </span>
                                @endif
                                @if($customer->address)
                                    <span class="d-inline-flex align-items-center gap-2 text-truncate" style="max-width: 280px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        <span class="text-truncate">{{ $customer->address }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 2. FOUR VIP KPI STATS CARDS                                   -->
        <!-- ============================================================== -->
        <div class="row g-3 mb-4">
            <!-- Stat 1: Liked Cars -->
            <div class="col-6 col-lg-3">
                <div class="profile-stat-box">
                    <div class="stat-icon-wrap">
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <div class="stat-info-wrap">
                        <div class="stat-count" id="statLikedCarsCount">0</div>
                        <div class="stat-label">Mobil Disukai</div>
                    </div>
                </div>
            </div>

            <!-- Stat 2: Supercar Service -->
            <div class="col-6 col-lg-3">
                <div class="profile-stat-box">
                    <div class="stat-icon-wrap">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <div class="stat-info-wrap">
                        <div class="stat-count">{{ $stats['total_services'] }}</div>
                        <div class="stat-label">Riwayat Perawatan</div>
                    </div>
                </div>
            </div>

            <!-- Stat 3: Active Schedule -->
            <div class="col-6 col-lg-3">
                <div class="profile-stat-box">
                    <div class="stat-icon-wrap">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="stat-info-wrap">
                        <div class="stat-count">{{ $stats['active_bookings'] }}</div>
                        <div class="stat-label">Jadwal Aktif / Proses</div>
                    </div>
                </div>
            </div>

            <!-- Stat 4: Membership Tier -->
            <div class="col-6 col-lg-3">
                <div class="profile-stat-box">
                    <div class="stat-icon-wrap">
                        <i class="fa-solid {{ $stats['is_vip'] ? 'fa-crown' : 'fa-shield-halved' }}" style="color: #e4e4e7;"></i>
                    </div>
                    <div class="stat-info-wrap">
                        <div class="stat-count stat-vip-title">{{ $stats['is_vip'] ? 'VIP CLIENT' : 'REGULAR' }}</div>
                        <div class="stat-label">{{ $stats['total_car_orders'] }} Transaksi Unit</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 3. QUICK ACTIONS & SERVICES GRID (INSPIRED BY SS 1 DESIGN)    -->
        <!-- ============================================================== -->
        <div class="profile-actions-grid-card mb-4">
            <div class="profile-actions-grid">
                <!-- 1. Ringkasan (Switches to Overview Tab) -->
                <button type="button" class="action-grid-item" onclick="switchToProfileTab('tab-overview')">
                    <div class="action-grid-icon-box">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <span class="action-grid-label">Ringkasan</span>
                </button>

                <!-- 2. Transaksi & Invoice Unit (Switches to Transactions Tab) -->
                <button type="button" class="action-grid-item" onclick="switchToProfileTab('tab-transactions')">
                    <div class="action-grid-icon-box">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        @if($carTransactions->count() > 0)
                            <span class="action-grid-badge bg-red-500 text-white" id="badgeTransactionsGrid">{{ $carTransactions->count() }}</span>
                        @endif
                    </div>
                    <span class="action-grid-label">Transaksi &amp; Invoice</span>
                </button>

                <!-- 2b. Test Drive & Viewing (Switches to Test Drive & Viewing Tab) -->
                <button type="button" class="action-grid-item" onclick="switchToProfileTab('tab-testdrive')">
                    <div class="action-grid-icon-box">
                        <i class="fa-solid {{ $customer->isVip() ? 'fa-crown' : 'fa-calendar-check' }}"></i>
                        @if(($stats['active_test_drives'] ?? 0) > 0)
                            <span class="action-grid-badge bg-red-500 text-white" id="badgeTestDriveGrid">{{ $stats['active_test_drives'] }}</span>
                        @endif
                    </div>
                    <span class="action-grid-label">Test Drive &amp; Viewing</span>
                </button>

                <!-- 3. Mobil Disukai (Switches to Liked Cars Tab) -->
                <button type="button" class="action-grid-item" onclick="switchToProfileTab('tab-liked')">
                    <div class="action-grid-icon-box">
                        <i class="fa-solid fa-heart"></i>
                        <span class="action-grid-badge bg-red-500 text-white d-none" id="badgeLikedCarsCount">0</span>
                    </div>
                    <span class="action-grid-label">Mobil Disukai</span>
                </button>

                <!-- 4. Riwayat Servis (Switches to Service Tab) -->
                <button type="button" class="action-grid-item" onclick="switchToProfileTab('tab-service')">
                    <div class="action-grid-icon-box">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        @if($myBookings->count() > 0)
                            <span class="action-grid-badge bg-red-500 text-white" id="badgeServiceGrid">{{ $myBookings->count() }}</span>
                        @endif
                    </div>
                    <span class="action-grid-label">Riwayat Servis</span>
                </button>

                <!-- 5. Booking Servis (Navigates to Service Page /servis) -->
                <a href="{{ route('service.index') }}" class="action-grid-item">
                    <div class="action-grid-icon-box">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <span class="action-grid-label">Booking Servis</span>
                </a>

                <!-- 6. Katalog Sparepart (Navigates to Sparepart Page) -->
                <a href="{{ route('sparepart.index') }}" class="action-grid-item">
                    <div class="action-grid-icon-box">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <span class="action-grid-label">Sparepart CBU</span>
                </a>

                <!-- 8. Setting Akun (Switches to Settings Tab) -->
                <button type="button" class="action-grid-item" onclick="switchToProfileTab('tab-settings')">
                    <div class="action-grid-icon-box">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <span class="action-grid-label">Setting Akun</span>
                </button>
            </div>
        </div>

        <!-- 4. NAVIGATION PILLS / TABS (Hidden from visual UI) -->
        <div class="profile-tabs-wrapper mb-4 d-none">
            <ul class="nav nav-pills profile-nav-pills" id="profilePlatformTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-overview" data-bs-toggle="pill" data-bs-target="#panel-overview" type="button" role="tab" aria-controls="panel-overview" aria-selected="true">
                        <i class="fa-solid fa-gauge-high me-2"></i>Overview
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-transactions" data-bs-toggle="pill" data-bs-target="#panel-transactions" type="button" role="tab" aria-controls="panel-transactions" aria-selected="false">
                        <i class="fa-solid fa-file-invoice-dollar me-2"></i>Riwayat Transaksi &amp; Invoice Unit
                        @if($carTransactions->count() > 0)
                            <span class="badge ms-1.5 count-pill">{{ $carTransactions->count() }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-testdrive" data-bs-toggle="pill" data-bs-target="#panel-testdrive" type="button" role="tab" aria-controls="panel-testdrive" aria-selected="false">
                        <i class="fa-solid fa-crown me-2"></i>Test Drive &amp; Viewing
                        @if($myTestDrives->count() > 0)
                            <span class="badge ms-1.5 count-pill">{{ $myTestDrives->count() }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-liked" data-bs-toggle="pill" data-bs-target="#panel-liked" type="button" role="tab" aria-controls="panel-liked" aria-selected="false">
                        <i class="fa-solid fa-heart me-2"></i>Mobil Disukai
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-service" data-bs-toggle="pill" data-bs-target="#panel-service" type="button" role="tab" aria-controls="panel-service" aria-selected="false">
                        <i class="fa-solid fa-screwdriver-wrench me-2"></i>Riwayat Servis
                        @if($myBookings->count() > 0)
                            <span class="badge ms-1.5 count-pill">{{ $myBookings->count() }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-garage" data-bs-toggle="pill" data-bs-target="#panel-garage" type="button" role="tab" aria-controls="panel-garage" aria-selected="false">
                        <i class="fa-solid fa-car-rear me-2"></i>Garasi &amp; Supercar
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-notifications" data-bs-toggle="pill" data-bs-target="#panel-notifications" type="button" role="tab" aria-controls="panel-notifications" aria-selected="false">
                        <i class="fa-solid fa-bell me-2"></i>Notifikasi VIP
                        <span class="badge bg-danger ms-1.5 count-pill" id="badgeNotifTab">BARU</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-settings" data-bs-toggle="pill" data-bs-target="#panel-settings" type="button" role="tab" aria-controls="panel-settings" aria-selected="false">
                        <i class="fa-solid fa-gear me-2"></i>Setting Akun
                    </button>
                </li>
            </ul>
        </div>

        <!-- ============================================================== -->
        <!-- 4. TAB PANELS CONTENT AREA                                    -->
        <!-- ============================================================== -->
        <div class="tab-content" id="profilePlatformTabContent">

            <!-- ========================================================== -->
            <!-- TAB 1: OVERVIEW & RINGKASAN                                -->
            <!-- ========================================================== -->
            <div class="tab-pane fade show active" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview">
                <div class="row g-4">
                    <!-- Left: Upcoming Appointments & Active Track -->
                    <div class="col-12">
                        <!-- Upcoming Highlight Card (Maksimal 2 Jadwal Terdekat yang Belum Lewat) -->
                        @php
                            $todayStart = \Carbon\Carbon::today();
                            $upcomingConciergeItems = collect();

                            foreach ($myTestDrives as $tdItem) {
                                $tdSt = strtolower(trim((string) ($tdItem->status ?? 'pending')));
                                $tdActive = in_array($tdSt, ['pending', 'menunggu', 'approved', 'disetujui', 'confirmed', 'dikonfirmasi'], true);
                                $tdDate = $tdItem->schedule_date ? \Carbon\Carbon::parse($tdItem->schedule_date) : null;
                                if ($tdActive && $tdDate && $tdDate->greaterThanOrEqualTo($todayStart)) {
                                    $tdLocLower = strtolower((string) ($tdItem->test_drive_location ?? ''));
                                    $isPrivateDeliv = str_contains($tdLocLower, 'private delivery') || str_contains($tdLocLower, 'alamat klien');
                                    $isVipSess = $isPrivateDeliv || ($customer->isVip() && !str_contains($tdLocLower, 'regular'));
                                    $upcomingConciergeItems->push((object) [
                                        'kind'      => 'testdrive',
                                        'is_vip'    => $isVipSess,
                                        'title'     => ($isVipSess ? 'VIP Test Drive' : 'Showroom Viewing') . ': ' . ($tdItem->kendaraan ? \App\Models\Transaksi::formatVehicleName($tdItem->kendaraan) : 'Supercar Unit'),
                                        'date'      => $tdDate,
                                        'time'      => $tdItem->schedule_time ?: '',
                                        'location'  => $tdItem->test_drive_location ?: 'Showroom PIK',
                                        'status'    => $tdSt,
                                        'raw_status'=> $tdItem->status ?? 'Menunggu',
                                    ]);
                                }
                            }

                            foreach ($myBookings as $bkItem) {
                                $bkSt = strtolower(trim((string) ($bkItem->status ?? 'menunggu')));
                                $bkActive = in_array($bkSt, ['pending', 'menunggu', 'dikonfirmasi', 'confirmed', 'proses', 'diproses', 'in_progress', 'pengerjaan'], true);
                                $bkDate = $bkItem->schedule_date ? \Carbon\Carbon::parse($bkItem->schedule_date) : null;
                                if ($bkActive && $bkDate && $bkDate->greaterThanOrEqualTo($todayStart)) {
                                    $upcomingConciergeItems->push((object) [
                                        'kind'      => 'service',
                                        'is_vip'    => false,
                                        'title'     => ($bkItem->jenisService->name ?? 'Service Clinic') . ': ' . $bkItem->vehicle_display_name,
                                        'date'      => $bkDate,
                                        'time'      => $bkItem->schedule_time ? (\Illuminate\Support\Str::limit($bkItem->schedule_time, 5, '') . ' WIB') : '',
                                        'location'  => $bkItem->service_location ?: 'Showroom Clinic',
                                        'status'    => $bkSt,
                                        'raw_status'=> $bkItem->status ?? 'Menunggu',
                                    ]);
                                }
                            }

                            $upcomingConciergeTop2 = $upcomingConciergeItems->sortBy('date')->take(2)->values();
                        @endphp

                        @if($upcomingConciergeTop2->isNotEmpty())
                            <div class="profile-card p-4 mb-4">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 border-bottom border-white border-opacity-10 pb-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="pulsing-status-dot"></span>
                                        <h5 class="text-white fw-bold mb-0 font-outfit text-uppercase" style="letter-spacing: 0.5px;">Jadwal Concierge Terdekat</h5>
                                    </div>
                                    <a href="javascript:void(0)" class="profile-see-all-link font-monospace" style="font-size: 0.76rem;" onclick="switchToProfileTab('tab-testdrive')">
                                        Lihat Semua Jadwal &rarr;
                                    </a>
                                </div>

                                @foreach($upcomingConciergeTop2 as $upItem)
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 p-3 rounded-3 mb-2" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.14); color: #e4e4e7;">
                                                <i class="fa-solid {{ $upItem->kind === 'service' ? 'fa-screwdriver-wrench' : ($upItem->is_vip ? 'fa-crown' : 'fa-calendar-check') }}"></i>
                                            </div>
                                            <div>
                                                <div class="text-white fw-bold font-outfit" style="font-size: 1.02rem;">
                                                    {{ $upItem->title }}
                                                </div>
                                                <div class="text-white-50 font-monospace small d-flex align-items-center flex-wrap gap-2 mt-0.5">
                                                    <span class="d-inline-flex align-items-center gap-1.5">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                        {{ $upItem->date->translatedFormat('d F Y') }}@if($upItem->time) &bull; {{ $upItem->time }} @endif
                                                    </span>
                                                    @if($upItem->location)
                                                        <span class="d-inline-flex align-items-center gap-1">
                                                            &bull;
                                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                                            {{ $upItem->location }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            @if(in_array($upItem->status, ['approved', 'disetujui', 'confirmed', 'dikonfirmasi']))
                                                <span class="mono-pill px-3 py-1.5"><span class="mono-dot-active"></span>DISETUJUI</span>
                                            @elseif(in_array($upItem->status, ['proses', 'diproses', 'in_progress', 'pengerjaan']))
                                                <span class="mono-pill px-3 py-1.5"><span class="mono-dot-silver"></span>DIPROSES</span>
                                            @else
                                                <span class="mono-pill px-3 py-1.5"><span class="mono-dot-silver"></span>MENUNGGU KONFIRMASI</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Riwayat Transaksi & Invoice Unit (Ringkasan Langsung di Dashboard) -->
                        <div class="profile-card p-4 mb-4">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-3 border-bottom border-white border-opacity-10">
                                <div>
                                    <span class="mono-pill text-uppercase mb-1.5" style="letter-spacing: 0.08em;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                        OFFICIAL VEHICLE INVOICES
                                    </span>
                                    <h5 class="text-white fw-bold mb-0 font-outfit">Riwayat Transaksi &amp; Invoice Unit</h5>
                                </div>
                                <a href="javascript:void(0)" class="profile-see-all-link" onclick="if(typeof switchToProfileTab==='function'){switchToProfileTab('tab-transactions');}">
                                    Lihat Semua ({{ $carTransactions->count() }}) &rarr;
                                </a>
                            </div>

                            @if($carTransactions->count() > 0)
                                <div class="d-flex flex-column gap-3">
                                    @foreach($carTransactions->take(3) as $item)
                                        @php
                                            $tx = $item->transaksi;
                                            $car = $item->kendaraan;
                                            $statusLower = strtolower(trim((string) $tx->status));
                                            $otrFormatted = 'Rp ' . number_format($item->otr_price, 0, ',', '.');
                                            $paidFormatted = 'Rp ' . number_format($tx->total_amount ?? 0, 0, ',', '.');
                                            $rem90Formatted = 'Rp ' . number_format($item->remaining_90_amount, 0, ',', '.');
                                        @endphp
                                        <div class="p-3 rounded-3 overflow-hidden" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.09);">
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                                <div class="d-flex align-items-center gap-3 min-w-0">
                                                    @if($car)
                                                        <a href="{{ route('car.show', $car->id) }}" class="rounded-2 overflow-hidden flex-shrink-0 d-block" style="width: 78px; height: 54px; background: #000; border: 1px solid rgba(255,255,255,0.12);">
                                                            <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="w-100 h-100" style="object-fit: cover;">
                                                        </a>
                                                    @else
                                                        <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 78px; height: 54px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12);">
                                                            <i class="fa-solid fa-car text-white-50"></i>
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                                            <span class="font-monospace fw-bold text-white" style="font-size: 0.78rem;">#{{ $tx->invoice_number }}</span>
                                                            @if($item->purchase_type === 'booking_fee')
                                                                <span class="mono-pill">Booking Fee 10%</span>
                                                            @elseif($item->purchase_type === 'settlement_90')
                                                                <span class="mono-pill">Pelunasan Sisa 90%</span>
                                                            @else
                                                                <span class="mono-pill">Full Payment 100%</span>
                                                            @endif
                                                            @if($item->is_paid)
                                                                <span class="mono-pill"><span class="mono-dot-active"></span>LUNAS</span>
                                                            @elseif($statusLower === 'dibatalkan')
                                                                <span class="mono-pill"><span class="mono-dot-silver"></span>DIBATALKAN</span>
                                                            @else
                                                                <span class="mono-pill"><span class="mono-dot-silver"></span>PENDING</span>
                                                            @endif
                                                        </div>
                                                        <div class="text-white fw-bold font-outfit text-truncate" style="font-size: 0.98rem;">
                                                            {{ $car ? \App\Models\Transaksi::formatVehicleName($car) : \Illuminate\Support\Str::limit($tx->notes, 60) }}
                                                        </div>
                                                        <div class="font-monospace small text-white-50" style="font-size: 0.76rem;">
                                                            {{ $item->is_paid ? 'Terbayar' : 'Tagihan' }}: <strong class="text-white">Rp {{ number_format($tx->total_amount ?? 0, 0, ',', '.') }}</strong>
                                                            &bull; {{ \Carbon\Carbon::parse($tx->created_at)->translatedFormat('d M Y') }}
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <a href="{{ route('car.invoice', $tx->invoice_number) }}" class="btn btn-sm mono-btn-secondary font-monospace px-3 py-1.5 d-inline-flex align-items-center gap-1.5" style="font-size: 0.72rem;">
                                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                                        <span>Lihat / Cetak Invoice</span>
                                                    </a>
                                                    @if($item->needs_settlement_90 && $car)
                                                        @if($item->pending_settlement_tx)
                                                            <a href="{{ route('car.invoice', $item->pending_settlement_tx->invoice_number) }}" class="btn btn-sm mono-btn-primary font-monospace px-3 py-1.5 d-inline-flex align-items-center gap-1.5" style="font-size: 0.72rem;">
                                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                                                <span>Bayar Sisa 90%</span>
                                                            </a>
                                                        @else
                                                            <button type="button"
                                                                    class="btn btn-sm mono-btn-primary font-monospace px-3 py-1.5 d-inline-flex align-items-center gap-1.5"
                                                                    style="font-size: 0.72rem;"
                                                                    data-car-id="{{ $car->id }}"
                                                                    data-car-name="{{ \App\Models\Transaksi::formatVehicleName($car) }}"
                                                                    data-car-year="{{ $car->year ?? '' }}"
                                                                    data-car-image="{{ $car->image_url }}"
                                                                    data-otr="{{ $otrFormatted }}"
                                                                    data-booking-fee="{{ $paidFormatted }}"
                                                                    data-remaining="{{ $rem90Formatted }}"
                                                                    data-ref-invoice="{{ $tx->invoice_number }}"
                                                                    onclick="openDashboardSettlementModal(this)">
                                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                                                <span>Lunasi Sisa 90%</span>
                                                            </button>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>

                                            @if($item->needs_settlement_90 && $car)
                                                <div class="mono-info-bar d-flex flex-wrap align-items-center justify-content-between gap-2 small">
                                                    <span class="d-inline-flex align-items-center gap-1.5">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                                        <span>Booking Fee 10% telah lunas. Sisa tagihan pelunasan 90%: <strong class="font-monospace text-white fw-semibold">Rp {{ number_format($item->remaining_90_amount, 0, ',', '.') }}</strong></span>
                                                    </span>
                                                    <a href="{{ route('car.show', $car->id) }}" class="profile-see-all-link font-monospace" style="font-size: 0.72rem;">
                                                        Buka Detail Unit &rarr;
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4 text-white-50 small">
                                    Belum ada transaksi pembelian atau reservasi unit kendaraan.
                                    <a href="{{ route('home') }}#collection" class="profile-see-all-link ms-1">
                                        Jelajahi Koleksi Supercar &rarr;
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Recent Service Bookings Grid -->
                        <div class="profile-card p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="text-white fw-bold mb-0 font-outfit">Riwayat Servis Terbaru</h5>
                                <a href="javascript:void(0)" class="profile-see-all-link" onclick="if(typeof switchToProfileTab==='function'){switchToProfileTab('tab-service');}">
                                    Lihat Semua ({{ $myBookings->count() }}) &rarr;
                                </a>
                            </div>

                            @if($myBookings->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-dark table-borderless table-luxury align-middle mb-0">
                                        <thead>
                                            <tr class="text-white-50 text-uppercase font-monospace" style="font-size: 0.72rem; letter-spacing: 1px;">
                                                <th>Mobil Supercar</th>
                                                <th>Paket Servis</th>
                                                <th>Tanggal</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($myBookings->take(3) as $bk)
                                                <tr>
                                                    <td class="text-white fw-semibold font-outfit" style="font-size: 0.92rem;">
                                                        {{ $bk->vehicle_display_name }}
                                                        @if($bk->police_number)
                                                            <span class="d-block text-white-50 font-monospace small" style="font-size: 0.72rem;">{{ $bk->police_number }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-white-50 small">
                                                        {{ $bk->jenisService->name ?? 'Perawatan Umum' }}
                                                    </td>
                                                    <td class="text-white-50 font-monospace small">
                                                        {{ \Carbon\Carbon::parse($bk->schedule_date)->translatedFormat('d M Y') }}
                                                    </td>
                                                    <td>
                                                        <span class="mono-pill text-uppercase">
                                                            <span class="{{ in_array(strtolower((string)($bk->status ?? '')), ['selesai', 'dikonfirmasi', 'confirmed', 'completed']) ? 'mono-dot-active' : 'mono-dot-silver' }}"></span>
                                                            {{ $bk->status ?? 'Menunggu' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4 text-white-50 small">
                                    Belum ada booking perawatan supercar.
                                    <a href="{{ route('service.index') }}" class="profile-see-all-link ms-1">
                                        Reservasi Servis &rarr;
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================== -->
            <!-- TAB 1B: RIWAYAT TRANSAKSI & INVOICE UNIT KENDARAAN         -->
            <!-- ========================================================== -->
            <div class="tab-pane fade" id="panel-transactions" role="tabpanel" aria-labelledby="tab-transactions">
                <div class="profile-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3 border-bottom border-white border-opacity-10 pb-3">
                        <div>
                            <span class="mono-pill text-uppercase mb-1.5" style="letter-spacing: 0.08em;">
                                PERMANENT DIGITAL INVOICE ARCHIVE
                            </span>
                            <h4 class="text-white fw-bold font-outfit mb-0">Riwayat Transaksi &amp; Invoice Unit</h4>
                            <p class="text-white-50 small mb-0 mt-1">Semua bukti reservasi Booking Fee 10%, Pelunasan Sisa 90%, dan pembelian penuh unit tersimpan permanen di akun Anda.</p>
                        </div>
                        <a href="{{ route('home') }}#collection" class="btn btn-sm mono-btn-secondary font-monospace text-uppercase px-3 py-2">
                            Eksplorasi Unit &rarr;
                        </a>
                    </div>

                    @if($carTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-dark table-borderless table-luxury align-middle mb-0">
                                <thead>
                                    <tr class="text-white-50 text-uppercase font-monospace" style="font-size: 0.7rem; letter-spacing: 0.9px;">
                                        <th>Nomor Invoice</th>
                                        <th>Unit Kendaraan</th>
                                        <th>Skema Pembayaran</th>
                                        <th>Nominal</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($carTransactions as $item)
                                        @php
                                            $tx = $item->transaksi;
                                            $car = $item->kendaraan;
                                            $statusLower = strtolower(trim((string) $tx->status));
                                            $otrFormatted = 'Rp ' . number_format($item->otr_price, 0, ',', '.');
                                            $paidFormatted = 'Rp ' . number_format($tx->total_amount ?? 0, 0, ',', '.');
                                            $rem90Formatted = 'Rp ' . number_format($item->remaining_90_amount, 0, ',', '.');
                                        @endphp
                                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                                            <td>
                                                <div class="font-monospace fw-bold text-white" style="font-size: 0.84rem;">
                                                    #{{ $tx->invoice_number }}
                                                </div>
                                                <div class="text-white-50 font-monospace" style="font-size: 0.7rem;">
                                                    {{ \Carbon\Carbon::parse($tx->created_at)->translatedFormat('d M Y, H:i') }}
                                                </div>
                                                <div class="text-white-50" style="font-size: 0.7rem;">
                                                    {{ $tx->payment_method ?: '-' }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    @if($car)
                                                        <a href="{{ route('car.show', $car->id) }}" class="rounded-2 overflow-hidden flex-shrink-0 d-block" style="width: 72px; height: 48px; background: #000; border: 1px solid rgba(255,255,255,0.12);">
                                                            <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="w-100 h-100" style="object-fit: cover;">
                                                        </a>
                                                        <div>
                                                            <a href="{{ route('car.show', $car->id) }}" class="text-white fw-bold font-outfit text-decoration-none d-block" style="font-size: 0.94rem;">
                                                                {{ \App\Models\Transaksi::formatVehicleName($car) }}
                                                            </a>
                                                            <div class="text-white-50 font-monospace" style="font-size: 0.7rem;">
                                                                {{ $car->year }} &bull; OTR Rp {{ number_format($item->otr_price, 0, ',', '.') }}
                                                            </div>
                                                            @if($item->is_unit_fully_paid)
                                                                <span class="mono-pill mt-1" style="font-size: 0.6rem;">
                                                                    <span class="mono-dot-active"></span>UNIT LUNAS 100%
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <div class="text-white fw-semibold small" style="max-width: 240px;">
                                                            {{ \Illuminate\Support\Str::limit($tx->notes ?: 'Pembelian Unit Climax Sport', 75) }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($item->purchase_type === 'booking_fee')
                                                    <span class="mono-pill">Booking Fee 10%</span>
                                                @elseif($item->purchase_type === 'settlement_90')
                                                    <span class="mono-pill">Pelunasan Sisa 90%</span>
                                                @else
                                                    <span class="mono-pill">Full Payment 100%</span>
                                                @endif

                                                @if($item->needs_settlement_90 && $car)
                                                    <div class="mt-1.5 font-monospace" style="font-size: 0.7rem; color: #a1a1aa;">
                                                        Sisa 90%: <strong class="text-white">Rp {{ number_format($item->remaining_90_amount, 0, ',', '.') }}</strong>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="font-monospace fw-bold text-white" style="font-size: 0.9rem;">
                                                    Rp {{ number_format($tx->total_amount ?? 0, 0, ',', '.') }}
                                                </div>
                                                <div class="text-white-50" style="font-size: 0.68rem;">
                                                    {{ $item->is_paid ? 'Nominal Terbayar' : 'Menunggu Pembayaran' }}
                                                </div>
                                            </td>
                                            <td>
                                                @if($item->is_paid)
                                                    <span class="mono-pill"><span class="mono-dot-active"></span>LUNAS</span>
                                                @elseif($statusLower === 'dibatalkan')
                                                    <span class="mono-pill"><span class="mono-dot-silver"></span>DIBATALKAN</span>
                                                @else
                                                    <span class="mono-pill"><span class="mono-dot-silver"></span>PENDING</span>
                                                @endif
                                            </td>
                                            <td class="text-end svc-rc-val" style="color:#F5F5F7 !important;">
                                                <div class="d-inline-flex flex-column flex-sm-row align-items-end justify-content-end gap-2">
                                                    <a href="{{ route('car.invoice', $tx->invoice_number) }}" class="btn btn-sm mono-btn-secondary font-monospace px-2.5 py-1.5 d-inline-flex align-items-center gap-1.5" style="font-size: 0.7rem;">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                                        <span>Lihat / Cetak Invoice</span>
                                                    </a>
                                                    @if($item->needs_settlement_90 && $car)
                                                        @if($item->pending_settlement_tx)
                                                            <a href="{{ route('car.invoice', $item->pending_settlement_tx->invoice_number) }}" class="btn btn-sm mono-btn-primary font-monospace px-2.5 py-1.5 d-inline-flex align-items-center gap-1.5" style="font-size: 0.7rem;">
                                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                                                <span>Bayar Sisa 90%</span>
                                                            </a>
                                                        @else
                                                            <button type="button"
                                                                    class="btn btn-sm mono-btn-primary font-monospace px-2.5 py-1.5 d-inline-flex align-items-center gap-1.5"
                                                                    style="font-size: 0.7rem;"
                                                                    data-car-id="{{ $car->id }}"
                                                                    data-car-name="{{ \App\Models\Transaksi::formatVehicleName($car) }}"
                                                                    data-car-year="{{ $car->year ?? '' }}"
                                                                    data-car-image="{{ $car->image_url }}"
                                                                    data-otr="{{ $otrFormatted }}"
                                                                    data-booking-fee="{{ $paidFormatted }}"
                                                                    data-remaining="{{ $rem90Formatted }}"
                                                                    data-ref-invoice="{{ $tx->invoice_number }}"
                                                                    onclick="openDashboardSettlementModal(this)">
                                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                                                <span>Lunasi Sisa 90%</span>
                                                            </button>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); color: #a1a1aa;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                            <h5 class="text-white fw-bold font-outfit">Belum Ada Riwayat Transaksi Unit</h5>
                            <p class="text-white-50 small mx-auto mb-4" style="max-width: 390px;">
                                Anda belum melakukan reservasi Booking Fee 10% maupun pembelian unit supercar. Pilih unit impian Anda untuk membuat invoice digital resmi.
                            </p>
                            <a href="{{ route('home') }}#collection" class="btn mono-btn-primary px-4 py-2 font-monospace text-uppercase" style="font-size: 0.78rem;">
                                Jelajahi Koleksi Supercar
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ========================================================== -->
            <!-- TAB 2: TEST DRIVE & VIEWING (DEDICATED CONCIERGE TAB)      -->
            <!-- ========================================================== -->
            <div class="tab-pane fade" id="panel-testdrive" role="tabpanel" aria-labelledby="tab-testdrive">
                <div class="profile-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3 border-bottom border-white border-opacity-10 pb-3">
                        <div>
                            <span class="mono-pill text-uppercase mb-1.5" style="letter-spacing: 0.08em;">
                                CONCIERGE APPOINTMENT PASS
                            </span>
                            <h4 class="text-white fw-bold font-outfit mb-0">Jadwal Test Drive &amp; Showroom Viewing</h4>
                        </div>
                        <button type="button"
                                class="btn btn-sm mono-btn-primary font-monospace text-uppercase px-3.5 py-2"
                                style="font-size: 0.74rem;"
                                data-bs-toggle="modal"
                                data-bs-target="#testdrive-modal">
                            + Jadwalkan Test Drive / Viewing
                        </button>
                    </div>

                    @if($myTestDrives->count() > 0)
                        <!-- Filter Jenis Layanan & Status -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                            <div class="d-flex flex-wrap align-items-center gap-1.5" id="tdTypeFilters">
                                <button type="button" class="btn btn-sm font-monospace td-filter-type active" data-type="all" onclick="setTdTypeFilter(this)" style="background: #F5F5F7; color: #09090b; border-radius: 999px; font-size: 0.72rem;">Semua</button>
                                <button type="button" class="btn btn-sm font-monospace td-filter-type" data-type="vip" onclick="setTdTypeFilter(this)" style="background: rgba(255,255,255,0.05); color: #e4e4e7; border: 1px solid rgba(255,255,255,0.14); border-radius: 999px; font-size: 0.72rem;">VIP Test Drive</button>
                                <button type="button" class="btn btn-sm font-monospace td-filter-type" data-type="viewing" onclick="setTdTypeFilter(this)" style="background: rgba(255,255,255,0.05); color: #e4e4e7; border: 1px solid rgba(255,255,255,0.14); border-radius: 999px; font-size: 0.72rem;">Showroom Viewing</button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <select id="tdStatusFilter" class="form-select form-select-sm font-monospace" onchange="filterTestDriveCards()" style="background: #121216; color: #F5F5F7; border: 1px solid rgba(255,255,255,0.14); font-size: 0.74rem; border-radius: 8px;">
                                    <option value="all">Semua Status</option>
                                    <option value="pending">Menunggu Konfirmasi</option>
                                    <option value="approved">Disetujui</option>
                                    <option value="completed">Selesai</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3" id="tdCardsGrid">
                            @foreach($myTestDrives as $td)
                                @php
                                    $tdLocLower = strtolower((string) ($td->test_drive_location ?? ''));
                                    $tdIsPrivate = str_contains($tdLocLower, 'private delivery') || str_contains($tdLocLower, 'alamat klien');
                                    $tdIsVip = $tdIsPrivate || ($customer->isVip() && !str_contains($tdLocLower, 'regular'));
                                    $tdTypeKey = $tdIsVip ? 'vip' : 'viewing';
                                    $tdCarTitle = $td->kendaraan ? \App\Models\Transaksi::formatVehicleName($td->kendaraan) : 'Supercar Unit';
                                    $tdThumb = $td->kendaraan ? $td->kendaraan->image_url : 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=800';

                                    $st = strtolower(trim((string) ($td->status ?? 'pending')));
                                    if (in_array($st, ['approved', 'disetujui', 'confirmed', 'dikonfirmasi'])) {
                                        $tdStatusKey = 'approved';
                                    } elseif (in_array($st, ['completed', 'selesai'])) {
                                        $tdStatusKey = 'completed';
                                    } elseif (in_array($st, ['rejected', 'dibatalkan', 'batal', 'cancelled'])) {
                                        $tdStatusKey = 'cancelled';
                                    } else {
                                        $tdStatusKey = 'pending';
                                    }
                                @endphp
                                <div class="col-12 col-md-6 col-xl-4 td-card-col" data-td-type="{{ $tdTypeKey }}" data-td-status="{{ $tdStatusKey }}">
                                    <div class="rounded-3 h-100 d-flex flex-column justify-content-between overflow-hidden" style="background: #0D0D0F; border: 1px solid rgba(255,255,255,0.1);">
                                        <div>
                                            <!-- Car Thumbnail + Type Badge -->
                                            <div class="position-relative" style="height: 155px; background: #050507;">
                                                <img src="{{ $tdThumb }}" alt="{{ $tdCarTitle }}" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=800';">
                                                <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between" style="background: linear-gradient(180deg, rgba(0,0,0,0.78) 0%, transparent 100%);">
                                                    <span class="mono-pill" style="background: rgba(9, 9, 11, 0.85);">
                                                        {{ $tdIsVip ? 'VIP TEST DRIVE' : 'SHOWROOM VIEWING' }}
                                                    </span>

                                                    @if($tdStatusKey === 'approved')
                                                        <span class="mono-pill" style="background: rgba(9, 9, 11, 0.85);"><span class="mono-dot-active"></span>DISETUJUI</span>
                                                    @elseif($tdStatusKey === 'completed')
                                                        <span class="mono-pill" style="background: rgba(9, 9, 11, 0.85);"><span class="mono-dot-active"></span>SELESAI</span>
                                                    @elseif($tdStatusKey === 'cancelled')
                                                        <span class="mono-pill" style="background: rgba(9, 9, 11, 0.85);"><span class="mono-dot-silver"></span>DIBATALKAN</span>
                                                    @else
                                                        <span class="mono-pill" style="background: rgba(9, 9, 11, 0.85);"><span class="mono-dot-silver"></span>MENUNGGU</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Card Content -->
                                            <div class="p-3">
                                                <h6 class="text-white fw-bold font-outfit mb-2 text-truncate" style="font-size: 1.04rem;" title="{{ $tdCarTitle }}">
                                                    {{ $tdCarTitle }}
                                                </h6>

                                                <div class="d-flex flex-column gap-1 text-white-50 font-monospace" style="font-size: 0.74rem;">
                                                    <div class="d-flex align-items-center gap-1.5">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                        <span>{{ \Carbon\Carbon::parse($td->schedule_date)->translatedFormat('d F Y') }}@if($td->schedule_time) &bull; {{ $td->schedule_time }} @endif</span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-1.5 text-truncate" title="{{ $td->test_drive_location ?: 'Showroom PIK' }}">
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                                        <span class="text-truncate">{{ $td->test_drive_location ?: 'Showroom PIK' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="px-3 pb-3 pt-2 border-top border-white border-opacity-10 d-flex gap-2">
                                            <button type="button"
                                                    class="btn btn-sm mono-btn-secondary font-monospace flex-grow-1"
                                                    style="font-size: 0.72rem;"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#tdPassModal{{ $td->id }}">
                                                Detail Pass
                                            </button>
                                            @if($tdStatusKey === 'pending')
                                                <form method="POST" action="{{ route('customer.test-drive.cancel', $td->id) }}" onsubmit="return confirm('Batalkan jadwal ini?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm mono-btn-secondary font-monospace" style="font-size: 0.72rem; color: #a1a1aa;" title="Batalkan Jadwal">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div id="tdEmptyFilterMsg" class="text-center py-4 text-white-50 small d-none">
                            Tidak ada jadwal yang cocok dengan filter yang dipilih.
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12); color: #e4e4e7;">
                                <i class="fa-solid {{ $customer->isVip() ? 'fa-crown' : 'fa-calendar-check' }}" style="font-size: 1.5rem;"></i>
                            </div>
                            <h5 class="text-white fw-bold font-outfit">Belum Ada Jadwal Test Drive &amp; Viewing</h5>
                            <p class="text-white-50 small mx-auto mb-4" style="max-width: 380px;">
                                Jadwalkan sesi {{ $customer->isVip() ? 'VIP Test Drive privat atau Private Delivery' : 'Showroom Viewing eksklusif di Showroom PIK' }} bersama Sales Executive kami.
                            </p>
                            <button type="button" class="btn mono-btn-primary px-4 py-2 font-monospace text-uppercase" style="font-size: 0.78rem;" data-bs-toggle="modal" data-bs-target="#testdrive-modal">
                                + Jadwalkan Sekarang
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ========================================================== -->
            <!-- TAB 2B: MOBIL DISUKAI (DEDICATED TAB)                      -->
            <!-- ========================================================== -->
            <div class="tab-pane fade" id="panel-liked" role="tabpanel" aria-labelledby="tab-liked"></div>

            <!-- ========================================================== -->
            <!-- TAB 3: RIWAYAT SERVIS & PERAWATAN                          -->
            <!-- ========================================================== -->
            <div class="tab-pane fade" id="panel-service" role="tabpanel" aria-labelledby="tab-service">
                <div class="profile-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3 border-bottom border-white border-opacity-10 pb-3">
                        <div>
                            <span class="mono-pill text-uppercase mb-1.5" style="letter-spacing: 0.08em;">
                                SUPERCAR CLINIC &amp; BESPOKE DETAILING
                            </span>
                            <h4 class="text-white fw-bold font-outfit mb-0">Riwayat Servis &amp; Perawatan Berkala</h4>
                        </div>
                        <a href="{{ route('service.index') }}" class="btn btn-sm mono-btn-primary font-monospace text-uppercase px-3 py-2" style="font-size: 0.74rem;">
                            + Reservasi Servis Baru
                        </a>
                    </div>

                    @if($myBookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-dark table-borderless table-luxury align-middle mb-0">
                                <thead>
                                    <tr class="text-white-50 text-uppercase font-monospace" style="font-size: 0.72rem; letter-spacing: 1px;">
                                        <th>Kendaraan</th>
                                        <th>Paket Perawatan</th>
                                        <th>Lokasi &amp; Tanggal</th>
                                        <th>Keluhan / Catatan</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myBookings as $bk)
                                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                                            <td>
                                                <div class="fw-bold text-white font-outfit" style="font-size: 0.96rem;">
                                                    {{ $bk->vehicle_display_name }}
                                                </div>
                                                @if($bk->police_number)
                                                    <span class="text-white-50 font-monospace small" style="font-size: 0.75rem;">Plat: {{ $bk->police_number }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-bold text-white font-outfit" style="font-size: 0.9rem;">{{ $bk->jenisService->name ?? 'Konsultasi / Custom Service' }}</div>
                                                @if($bk->effective_cost)
                                                    <div class="font-monospace small" style="color: #e4e4e7; font-size: 0.74rem;">{{ $bk->estimated_cost > 0 ? 'Biaya' : 'Est.' }} Rp {{ number_format($bk->effective_cost, 0, ',', '.') }}</div>
                                                @else
                                                    <div class="font-monospace small text-white-50" style="font-size: 0.72rem;">Menunggu Diagnosa Bengkel</div>
                                                @endif
                                                @if($bk->technician_notes)
                                                    <div class="small text-white-50 mt-1" style="font-size: 0.72rem;">{{ \Illuminate\Support\Str::limit($bk->technician_notes, 80) }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="text-white font-monospace small d-flex align-items-center gap-1.5">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                    <span>{{ \Carbon\Carbon::parse($bk->schedule_date)->translatedFormat('d M Y') }}</span>
                                                </div>
                                                <div class="text-white-50 small d-flex align-items-center gap-1.5 mt-0.5" style="font-size: 0.72rem;">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                                    <span>{{ $bk->service_location ?: 'Showroom Clinic' }}</span>
                                                </div>
                                            </td>
                                            <td class="text-white-50 small" style="max-width: 200px;">
                                                {{ $bk->complaint ?: 'Pemeriksaan rutin & diagnosa standar.' }}
                                            </td>
                                            <td>
                                                @php $bkStatus = strtolower(trim((string) ($bk->status ?: 'menunggu'))); @endphp
                                                @if(in_array($bkStatus, ['selesai', 'completed', 'done']))
                                                    <span class="mono-pill"><span class="mono-dot-active"></span>SELESAI</span>
                                                @elseif(in_array($bkStatus, ['diproses', 'proses', 'processed', 'processing', 'in_progress', 'pengerjaan']))
                                                    <span class="mono-pill"><span class="mono-dot-silver"></span>DIPROSES</span>
                                                @elseif(in_array($bkStatus, ['dikonfirmasi', 'confirmed']))
                                                    <span class="mono-pill"><span class="mono-dot-active"></span>DIKONFIRMASI</span>
                                                @elseif(in_array($bkStatus, ['dibatalkan', 'batal', 'cancelled', 'canceled', 'rejected']))
                                                    <span class="mono-pill"><span class="mono-dot-silver"></span>DIBATALKAN</span>
                                                @else
                                                    <span class="mono-pill"><span class="mono-dot-silver"></span>MENUNGGU</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1.5">
                                                    <button type="button" class="btn btn-sm mono-btn-secondary font-monospace" style="font-size: 0.7rem;" data-bs-toggle="modal" data-bs-target="#svcReceiptModal{{ $bk->id }}">
                                                        Bukti / Nota
                                                    </button>
                                                    @if($bk->transaksi && $bk->transaksi->invoice_number)
                                                        <a href="{{ route('service.invoice', $bk->transaksi->invoice_number) }}" class="btn btn-sm mono-btn-secondary font-monospace" style="font-size: 0.7rem;">
                                                            Invoice
                                                        </a>
                                                    @endif
                                                    @if(in_array($bkStatus, ['pending', 'menunggu']))
                                                        <form method="POST" action="{{ route('service.booking.cancel', $bk->id) }}" onsubmit="return confirm('Batalkan reservasi servis ini?');">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm mono-btn-secondary font-monospace" style="font-size: 0.7rem; color: #a1a1aa;">
                                                                Batalkan
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); color: #a1a1aa;">
                                <i class="fa-solid fa-screwdriver-wrench" style="font-size: 1.5rem;"></i>
                            </div>
                            <h5 class="text-white fw-bold font-outfit">Belum Ada Riwayat Servis</h5>
                            <p class="text-white-50 small mx-auto mb-4" style="max-width: 360px;">
                                Jaga performa dan kondisi prima supercar Anda dengan layanan perawatan bersertifikasi pabrikan Climax Sport.
                            </p>
                            <a href="{{ route('service.index') }}" class="btn mono-btn-primary px-4 py-2 font-monospace text-uppercase" style="font-size: 0.78rem;">
                                + Reservasi Servis Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ========================================================== -->
            <!-- TAB 4: GARASI & SUPERCAR KOLEKSI                          -->
            <!-- ========================================================== -->
            <div class="tab-pane fade" id="panel-garage" role="tabpanel" aria-labelledby="tab-garage">
                <div class="profile-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3 border-bottom border-white border-opacity-10 pb-3">
                        <div>
                            <span class="mono-pill text-uppercase mb-1.5" style="letter-spacing: 0.08em;">
                                CLIMAX SHOWROOM INVENTORY
                            </span>
                            <h4 class="text-white fw-bold font-outfit mb-0">Garasi &amp; Supercar Unggulan</h4>
                        </div>
                        <a href="{{ route('home') }}#collection" class="btn btn-sm mono-btn-secondary font-monospace text-uppercase px-3 py-2">
                            Lihat Semua Koleksi &rarr;
                        </a>
                    </div>

                    <div class="row g-4">
                        @foreach($featuredSupercars as $car)
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="garage-car-card">
                                    <div class="garage-car-thumb">
                                        @if($car->foto)
                                            <img src="{{ asset('storage/' . $car->foto) }}" alt="{{ $car->name }}" class="w-100 h-100 object-fit-cover">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark">
                                                <i class="fa-solid fa-car text-white-50 fs-2"></i>
                                            </div>
                                        @endif
                                        <span class="garage-brand-tag">{{ $car->brand }}</span>
                                    </div>
                                    <div class="p-3">
                                        <h6 class="text-white fw-bold font-outfit mb-1 text-truncate" style="font-size: 1.05rem;">
                                            {{ $car->name }}
                                        </h6>
                                        <div class="text-white-50 small font-monospace mb-3">
                                            Tahun: {{ $car->tahun ?: '2024' }} &bull; Transmisi: {{ $car->transmisi ?: 'Automatic' }}
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between pt-2 border-top border-white border-opacity-10">
                                            <span class="text-white fw-bold font-outfit" style="font-size: 1rem;">
                                                Rp {{ number_format($car->harga, 0, ',', '.') }}
                                            </span>
                                            <a href="{{ route('car.show', $car->id) }}" class="btn btn-sm mono-btn-secondary font-monospace" style="font-size: 0.72rem;">
                                                Detail &rarr;
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- ========================================================== -->
            <!-- TAB 5: PUSAT NOTIFIKASI LENGKAP                            -->
            <!-- ========================================================== -->
            <div class="tab-pane fade" id="panel-notifications" role="tabpanel" aria-labelledby="tab-notifications">
                @php
                    $notifCollection = $myNotifications ?? collect();
                    $notifUnreadTotal = $notifCollection->where('is_read', false)->count();
                @endphp
                <div class="profile-card p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4 border-bottom border-white border-opacity-10 pb-3">
                        <div>
                            <span class="mono-pill text-uppercase mb-1.5" style="letter-spacing: 0.08em;">
                                ACTIVITY &amp; ACCOUNT ALERTS
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <h4 class="text-white fw-bold font-outfit mb-0">Pusat Notifikasi</h4>
                                <span id="fullNotifUnreadPill" class="mono-pill {{ $notifUnreadTotal > 0 ? '' : 'd-none' }}">
                                    <span class="mono-dot-active"></span>{{ $notifUnreadTotal }} Belum Dibaca
                                </span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button type="button"
                                    class="btn btn-sm mono-btn-secondary font-monospace px-3 py-1.5"
                                    style="font-size: 0.72rem;"
                                    onclick="markAllNotificationsFromCenter()">
                                Tandai Semua Dibaca
                            </button>
                            <button type="button"
                                    class="btn btn-sm mono-btn-secondary font-monospace px-3 py-1.5"
                                    style="font-size: 0.72rem; color: #a1a1aa;"
                                    onclick="clearAllNotificationsFromCenter()">
                                Hapus Semua
                            </button>
                        </div>
                    </div>

                    <!-- Filter Tab Kategori Notifikasi -->
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-4" id="fullNotifCategoryFilters">
                        <button type="button" class="btn btn-sm font-monospace full-notif-cat-btn active" data-cat="all" onclick="filterFullNotifications(this)" style="background: #F5F5F7; color: #09090b; border-radius: 999px; font-size: 0.74rem;">
                            Semua ({{ $notifCollection->count() }})
                        </button>
                        <button type="button" class="btn btn-sm font-monospace full-notif-cat-btn" data-cat="transaction" onclick="filterFullNotifications(this)" style="background: rgba(255,255,255,0.05); color: #e4e4e7; border: 1px solid rgba(255,255,255,0.14); border-radius: 999px; font-size: 0.74rem;">
                            Transaksi
                        </button>
                        <button type="button" class="btn btn-sm font-monospace full-notif-cat-btn" data-cat="test_drive" onclick="filterFullNotifications(this)" style="background: rgba(255,255,255,0.05); color: #e4e4e7; border: 1px solid rgba(255,255,255,0.14); border-radius: 999px; font-size: 0.74rem;">
                            Test Drive &amp; Viewing
                        </button>
                        <button type="button" class="btn btn-sm font-monospace full-notif-cat-btn" data-cat="service" onclick="filterFullNotifications(this)" style="background: rgba(255,255,255,0.05); color: #e4e4e7; border: 1px solid rgba(255,255,255,0.14); border-radius: 999px; font-size: 0.74rem;">
                            Servis
                        </button>
                    </div>

                    <div id="fullNotifListContainer" class="d-flex flex-column gap-2.5">
                        @forelse($notifCollection as $nf)
                            @php
                                $nfCat = $nf->category ?: 'general';
                                $nfCatLabel = match ($nfCat) {
                                    'transaction' => 'Transaksi',
                                    'test_drive'  => 'Test Drive & Viewing',
                                    'service'     => 'Servis',
                                    default       => 'Umum',
                                };
                                $nfIcon = match ($nfCat) {
                                    'transaction' => 'fa-file-invoice-dollar',
                                    'test_drive'  => 'fa-crown',
                                    'service'     => 'fa-screwdriver-wrench',
                                    default       => 'fa-bell',
                                };
                                $nfUrl = $nf->url ?: route('customer.profile');
                            @endphp
                            <a href="{{ $nfUrl }}"
                               data-notif-cat="{{ $nfCat }}"
                               onclick="handleFullNotifClick(event, '{{ $nfUrl }}')"
                               class="d-flex align-items-start gap-3 p-3.5 rounded-3 text-decoration-none full-notif-item"
                               style="background: {{ !$nf->is_read ? 'rgba(255, 255, 255, 0.055)' : 'rgba(255, 255, 255, 0.025)' }}; border: 1px solid {{ !$nf->is_read ? 'rgba(255, 255, 255, 0.22)' : 'rgba(255, 255, 255, 0.08)' }}; transition: background 0.2s ease;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width: 42px; height: 42px; background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.14); color: #e4e4e7;">
                                    <i class="fa-solid {{ $nfIcon }}"></i>
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge font-monospace text-uppercase" style="background: rgba(255,255,255,0.06); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.12); font-size: 0.62rem;">
                                                {{ $nfCatLabel }}
                                            </span>
                                            <span class="full-notif-status-badge badge font-monospace {{ !$nf->is_read ? '' : 'd-none' }}" style="background: #ef4444; color: #ffffff; font-size: 0.6rem;">
                                                BELUM DIBACA
                                            </span>
                                            <span class="full-notif-read-label font-monospace {{ $nf->is_read ? '' : 'd-none' }}" style="color: #71717a; font-size: 0.64rem;">
                                                <i class="fa-solid fa-check-double me-1"></i>Dibaca
                                            </span>
                                        </div>
                                        <span class="text-white-50 font-monospace" style="font-size: 0.7rem;">
                                            {{ \Carbon\Carbon::parse($nf->created_at)->translatedFormat('d M Y, H:i') }} &bull; {{ \Carbon\Carbon::parse($nf->created_at)->diffForHumans() }}
                                        </span>
                                    </div>
                                    <h6 class="text-white fw-bold font-outfit mb-1" style="font-size: 0.98rem;">{{ $nf->title }}</h6>
                                    <p class="text-white-50 small mb-0" style="line-height: 1.55;">{{ $nf->message }}</p>
                                </div>
                                <div class="align-self-center text-white-50 ps-2 d-none d-sm-block">
                                    <i class="fa-solid fa-chevron-right small"></i>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-5 text-white-50">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);">
                                    <i class="fa-regular fa-bell-slash fs-4" style="color: #71717a;"></i>
                                </div>
                                <h6 class="text-white fw-bold font-outfit mb-1">Belum Ada Notifikasi</h6>
                                <p class="small mb-0">Notifikasi transaksi, verifikasi pembayaran, test drive, dan servis Anda akan tampil di sini.</p>
                            </div>
                        @endforelse
                    </div>
                    <div id="fullNotifEmptyFilterMsg" class="text-center py-4 text-white-50 small d-none">
                        Tidak ada notifikasi pada kategori ini.
                    </div>
                </div>
            </div>

            <script>
                function filterFullNotifications(btn) {
                    const cat = btn.getAttribute('data-cat') || 'all';
                    document.querySelectorAll('#fullNotifCategoryFilters .full-notif-cat-btn').forEach(b => {
                        const active = (b === btn);
                        b.classList.toggle('active', active);
                        if (active) {
                            b.style.background = '#F5F5F7';
                            b.style.color = '#09090b';
                        } else {
                            b.style.background = 'rgba(255,255,255,0.05)';
                            b.style.color = '#e2e8f0';
                        }
                    });
                    const items = document.querySelectorAll('#fullNotifListContainer .full-notif-item');
                    let visible = 0;
                    items.forEach(item => {
                        const match = (cat === 'all') || (item.getAttribute('data-notif-cat') === cat);
                        item.classList.toggle('d-none', !match);
                        if (match) visible++;
                    });
                    const emptyEl = document.getElementById('fullNotifEmptyFilterMsg');
                    if (emptyEl) emptyEl.classList.toggle('d-none', items.length === 0 || visible > 0);
                }

                function markAllNotificationsFromCenter() {
                    if (typeof window.markHeaderUserNotificationsRead === 'function') {
                        window.markHeaderUserNotificationsRead();
                    }
                    document.getElementById('fullNotifUnreadPill')?.classList.add('d-none');
                    document.querySelectorAll('#fullNotifListContainer .full-notif-item').forEach(item => {
                        item.style.background = 'rgba(255, 255, 255, 0.025)';
                        item.style.borderColor = 'rgba(255, 255, 255, 0.08)';
                        item.querySelector('.full-notif-status-badge')?.classList.add('d-none');
                        item.querySelector('.full-notif-read-label')?.classList.remove('d-none');
                    });
                }

                function clearAllNotificationsFromCenter() {
                    if (!confirm('Hapus seluruh riwayat notifikasi Anda?')) return;
                    if (typeof window.clearHeaderUserNotifications === 'function') {
                        window.clearHeaderUserNotifications();
                    }
                    document.getElementById('fullNotifUnreadPill')?.classList.add('d-none');
                    const list = document.getElementById('fullNotifListContainer');
                    if (list) {
                        list.innerHTML = '<div class="text-center py-5 text-white-50"><div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);"><i class="fa-regular fa-bell-slash fs-4" style="color: #71717a;"></i></div><h6 class="text-white fw-bold font-outfit mb-1">Belum Ada Notifikasi</h6><p class="small mb-0">Seluruh riwayat notifikasi telah dibersihkan.</p></div>';
                    }
                    document.getElementById('fullNotifEmptyFilterMsg')?.classList.add('d-none');
                }

                function handleFullNotifClick(e, url) {
                    markAllNotificationsFromCenter();
                    if (!url) return;
                    if (url.endsWith('#testdrive') && typeof switchToProfileTab === 'function') {
                        e.preventDefault();
                        switchToProfileTab('tab-testdrive');
                    } else if (url.endsWith('#service') && typeof switchToProfileTab === 'function') {
                        e.preventDefault();
                        switchToProfileTab('tab-service');
                    }
                }
            </script>

            <!-- ========================================================== -->
            <!-- TAB 6: PENGATURAN AKUN & KEAMANAN                          -->
            <!-- ========================================================== -->
            <div class="tab-pane fade" id="panel-settings" role="tabpanel" aria-labelledby="tab-settings">
                <div class="profile-card p-4">
                    <div class="mb-4 border-bottom border-white border-opacity-10 pb-3">
                        <span class="badge bg-secondary bg-opacity-25 text-white-50 font-monospace text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">
                            SECURITY &amp; PERSONAL DATA
                        </span>
                        <h4 class="text-white fw-bold font-outfit mb-0">Pengaturan Akun &amp; Profil</h4>
                    </div>

                    <form action="{{ route('customer.profile.update') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <!-- Left: Personal Data -->
                            <div class="col-12 col-lg-6">
                                <h6 class="text-white fw-bold font-outfit mb-3 text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
                                    Informasi Pribadi
                                </h6>

                                <div class="mb-3">
                                    <label class="form-label text-white-50 small font-monospace">Nama Lengkap <span class="text-white">*</span></label>
                                    <input type="text" name="name" class="form-control luxury-profile-input" value="{{ old('name', $customer->name) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50 small font-monospace">Alamat Email</label>
                                    <div class="input-group">
                                        <input type="email" class="form-control luxury-profile-input" value="{{ $customer->email }}" disabled readonly>
                                        <span class="input-group-text bg-dark border-secondary text-white-50 font-monospace small" style="border-color: rgba(255,255,255,0.12) !important;">
                                            <span class="mono-dot-active me-1.5"></span>Terverifikasi
                                        </span>
                                    </div>
                                    <div class="form-text text-white-50" style="font-size: 0.72rem;">Email terdaftar sebagai identitas unik akun Anda.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50 small font-monospace">Nomor Telepon / WhatsApp</label>
                                    <input type="text" name="phone" class="form-control luxury-profile-input" value="{{ old('phone', $customer->phone) }}" placeholder="Contoh: {{ config('services.whatsapp.local_number') }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50 small font-monospace">Alamat Domisili</label>
                                    <textarea name="address" rows="3" class="form-control luxury-profile-input" placeholder="Alamat lengkap tempat tinggal atau pengiriman dokumen">{{ old('address', $customer->address) }}</textarea>
                                </div>
                            </div>

                            <!-- Right: Security & Password -->
                            <div class="col-12 col-lg-6">
                                <h6 class="text-white fw-bold font-outfit mb-3 text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
                                    Keamanan &amp; Kata Sandi
                                </h6>

                                <div class="p-3.5 rounded-3 mb-3" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06);">
                                    <p class="text-white-50 small mb-0" style="font-size: 0.78rem; line-height: 1.5;">
                                        Kosongkan kolom kata sandi di bawah jika Anda tidak berniat mengubah kata sandi akun saat ini.
                                    </p>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50 small font-monospace">Kata Sandi Baru</label>
                                    <input type="password" name="password" class="form-control luxury-profile-input" placeholder="Minimal 8 karakter" autocomplete="new-password">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label text-white-50 small font-monospace">Konfirmasi Kata Sandi Baru</label>
                                    <input type="password" name="password_confirmation" class="form-control luxury-profile-input" placeholder="Ulangi kata sandi baru" autocomplete="new-password">
                                </div>

                                <div class="pt-2">
                                    <button type="submit" class="btn mono-btn-primary px-4 py-2.5 font-monospace text-uppercase w-100" style="font-size: 0.8rem;">
                                        Simpan Perubahan Akun
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <!-- ============================================================== -->
        <!-- FLOATING BOTTOM SHORTCUT DOCK (INSPIRED BY SS 4 DESIGN)        -->
        <!-- ============================================================== -->
        <div class="cs-floating-dock-container">
            <nav class="cs-floating-dock" aria-label="Shortcut Navigasi">
                <!-- 1. Beranda Shortcut (Home) -->
                <a href="{{ route('home') }}" class="cs-dock-item" title="Kembali ke Beranda">
                    <i class="fa-solid fa-house"></i>
                    <span>Beranda</span>
                </a>

                <!-- 2. Koleksi Supercar (Search/Collection) -->
                <a href="{{ route('home') }}#collection" class="cs-dock-item" title="Lihat Koleksi Supercar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Koleksi</span>
                </a>

                <!-- 3. Profil / Portal (Active Green Pill) -->
                <a href="{{ route('customer.profile') }}" class="cs-dock-item active" title="Platform Profil">
                    <i class="fa-regular fa-user"></i>
                    <span>Profil</span>
                </a>
            </nav>
        </div>

    </div>
</div>

<!-- ============================================================== -->
<!-- DEDICATED PROFILE PLATFORM STYLES                              -->
<!-- ============================================================== -->
<style>
.profile-platform-wrapper {
    position: relative;
    min-height: 100vh;
    background-color: var(--porsche-black, #0a0a0a);
    color: #ffffff;
    overflow-x: hidden;
    padding-bottom: 160px;
}

.profile-bg-ambient {
    display: none !important;
}

/* Center Climax Brand Logo in Navbar on Profile Platform */
.navbar-profile-mode {
    background: transparent !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    border-bottom: 1px solid transparent !important;
    box-shadow: none !important;
    transition: background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease, backdrop-filter 0.35s ease !important;
}

.navbar-profile-mode.scrolled {
    background: rgba(10, 10, 12, 0.75) !important;
    backdrop-filter: blur(24px) saturate(180%) !important;
    -webkit-backdrop-filter: blur(24px) saturate(180%) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35) !important;
}

.navbar-profile-mode .porsche-top-navbar-inner {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    padding: 0 clamp(16px, 4vw, 40px) !important;
}

.navbar-profile-mode .cs-nav-brand {
    margin: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    text-align: left !important;
}

/* ============================================================== */
/* SS 2 & SS 3: PROFILE PLATFORM TOP NAVBAR ACTIONS (DARK LUXURY) */
/* ============================================================== */
.cs-profile-header-actions {
    position: relative;
    z-index: 1045;
}

/* 1. Notification Bell Button */
.cs-profile-bell-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.14);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #f1f5f9;
    font-size: 1rem;
    position: relative;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
}
.cs-profile-bell-btn:hover {
    background: rgba(255, 255, 255, 0.14);
    border-color: rgba(255, 255, 255, 0.3);
    color: #ffffff;
    transform: translateY(-1.5px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.6);
}
.cs-profile-bell-badge {
    position: absolute;
    top: -2px;
    right: -2px;
    background: #e11d48;
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 700;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #0a0a0a;
    font-family: 'Plus Jakarta Sans', sans-serif;
    line-height: 1;
}

/* 2. User Profile Pill Button */
.cs-profile-user-pill {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 9999px;
    padding: 3px 14px 3px 4px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4);
    text-decoration: none;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
}
.cs-profile-user-pill::after {
    display: none !important;
}
.cs-profile-user-pill:hover,
.cs-profile-user-pill[aria-expanded="true"] {
    background: rgba(255, 255, 255, 0.14);
    border-color: rgba(255, 255, 255, 0.3);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.6);
    transform: translateY(-1px);
}
.cs-profile-pill-avatar {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, #27272a 0%, #18181b 100%);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
    font-family: 'Outfit', sans-serif;
}
.cs-profile-pill-name {
    color: #f1f5f9;
    font-weight: 600;
    font-size: 0.88rem;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.cs-profile-pill-chevron {
    color: #a1a1aa;
    font-size: 0.72rem;
    transition: transform 0.2s ease;
}
.cs-profile-user-pill[aria-expanded="true"] .cs-profile-pill-chevron {
    transform: rotate(180deg);
}

/* 3. Dropdown Menu Card (Dark Luxury Glass) */
.cs-profile-dropdown-card {
    background: rgba(18, 18, 22, 0.96) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    border-radius: 16px !important;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.85) !important;
    padding: 14px 10px !important;
    min-width: 250px !important;
    margin-top: 10px !important;
    backdrop-filter: blur(28px) !important;
    -webkit-backdrop-filter: blur(28px) !important;
    animation: dropdownFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes dropdownFadeIn {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}
.cs-profile-dropdown-header {
    padding: 6px 12px 10px 12px;
}
.cs-profile-dropdown-fullname {
    color: #ffffff;
    font-weight: 700;
    font-size: 0.95rem;
    font-family: 'Outfit', sans-serif;
    line-height: 1.3;
}
.cs-profile-dropdown-email {
    color: #94a3b8;
    font-size: 0.8rem;
    margin-top: 3px;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.cs-profile-dropdown-divider {
    border-color: rgba(255, 255, 255, 0.08);
    opacity: 1;
    margin: 8px 6px;
}
.cs-profile-dropdown-item {
    color: #e2e8f0 !important;
    font-weight: 600 !important;
    font-size: 0.88rem !important;
    padding: 9px 12px !important;
    border-radius: 10px !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px;
    border: none !important;
    background: transparent !important;
    width: 100% !important;
    text-align: left !important;
    transition: all 0.15s ease !important;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.cs-profile-dropdown-item:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #ffffff !important;
}
.cs-profile-dropdown-item.text-danger:hover {
    background: rgba(239, 68, 68, 0.12) !important;
    color: #f87171 !important;
}

/* 4. Top Beranda Button */
.cs-profile-top-home-btn {
    background: rgba(255, 255, 255, 0.06);
    color: #f1f5f9;
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 10px;
    padding: 8px 16px;
    font-weight: 600;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4);
    font-family: 'Plus Jakarta Sans', sans-serif;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
}
.cs-profile-top-home-btn:hover {
    background: rgba(255, 255, 255, 0.14);
    border-color: rgba(255, 255, 255, 0.3);
    color: #ffffff;
    transform: translateY(-1.5px);
}

/* ============================================================== */
/* SS 4: FLOATING BOTTOM NAVIGATION DOCK / BAR (DARK LUXURY)      */
/* ============================================================== */
.cs-floating-dock-container {
    position: fixed;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1045;
    pointer-events: auto;
}
.cs-floating-dock {
    background: rgba(18, 18, 22, 0.88);
    backdrop-filter: blur(28px);
    -webkit-backdrop-filter: blur(28px);
    border-radius: 9999px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(255, 255, 255, 0.12);
    padding: 6px 8px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    animation: dockSlideUp 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes dockSlideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.cs-dock-item {
    color: #94a3b8;
    font-weight: 600;
    font-size: 0.88rem;
    padding: 8px 18px;
    border-radius: 9999px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.cs-dock-item:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
}
.cs-dock-item.active {
    background: #ffffff;
    color: #0a0a0a !important;
    font-weight: 700;
    padding: 8px 22px;
    box-shadow: 0 4px 18px rgba(255, 255, 255, 0.25);
}
.cs-dock-item.active:hover {
    background: #f1f5f9;
    color: #000000 !important;
}

.navbar-profile-mode .cs-nav-logo-img {
    height: 36px;
    width: auto;
    object-fit: contain;
}

/* Masthead Card (Direct / Borderless Layout) */
.profile-masthead-card {
    background: transparent;
    border: none;
    border-radius: 0;
    padding: 12px 4px 28px 4px;
    backdrop-filter: none;
    -webkit-backdrop-filter: none;
    box-shadow: none;
}

.profile-avatar-circle {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border: 2px solid rgba(226, 232, 240, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Outfit', sans-serif;
    font-size: 2.2rem;
    font-weight: 800;
    color: #ffffff;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), 0 0 20px rgba(226, 232, 240, 0.1);
}

.profile-avatar-badge {
    position: absolute;
    bottom: -2px;
    right: -2px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #0f111a;
    border: 1.5px solid rgba(226, 232, 240, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
}

.profile-client-name {
    font-family: 'Outfit', sans-serif;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #ffffff;
}

.profile-vip-pill {
    background: rgba(245, 158, 11, 0.15);
    color: #fcd34d;
    border: 1px solid rgba(245, 158, 11, 0.35);
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    letter-spacing: 0.5px;
}

.profile-id-pill {
    background: rgba(255, 255, 255, 0.06);
    color: #cbd5e1;
    border: 1px solid rgba(255, 255, 255, 0.12);
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    padding: 4px 10px;
    border-radius: 20px;
}

.profile-date-pill {
    background: rgba(255, 255, 255, 0.03);
    color: #94a3b8;
    font-family: 'Outfit', sans-serif;
    font-size: 0.72rem;
    padding: 4px 10px;
    border-radius: 20px;
}

.profile-action-btn {
    border-color: rgba(255, 255, 255, 0.18);
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.78rem;
    padding: 9px 18px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.04);
    transition: all 0.25s ease;
}

.profile-action-btn:hover {
    background: #ffffff;
    color: #000000;
    border-color: #ffffff;
    transform: translateY(-2px);
}

.profile-logout-btn {
    border-color: rgba(239, 68, 68, 0.35);
    background: rgba(239, 68, 68, 0.08);
    color: #fca5a5;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.78rem;
    padding: 9px 16px;
    border-radius: 8px;
    transition: all 0.25s ease;
}

.profile-logout-btn:hover {
    background: #dc2626;
    color: #ffffff;
    border-color: #dc2626;
    transform: translateY(-2px);
}

/* ============================================================== */
/* Quick Actions Grid Card (Exact SS 1 Inspiration)              */
/* ============================================================== */
.profile-actions-grid-card {
    background-color: #121216;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    padding: 26px 22px 24px;
    box-shadow: 0 18px 45px rgba(0, 0, 0, 0.5);
}

.profile-actions-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    row-gap: 24px;
    column-gap: 16px;
}

.action-grid-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    text-decoration: none;
    background: transparent;
    border: none;
    padding: 8px 6px;
    cursor: pointer;
    transition: transform 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.action-grid-item:hover {
    transform: translateY(-4px);
}

.action-grid-icon-box {
    width: 60px;
    height: 60px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    margin-bottom: 10px;
    position: relative;
    transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
    background: rgba(241, 245, 249, 0.08);
    border: 1px solid rgba(241, 245, 249, 0.18);
    color: #cbd5e1;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.4), 0 0 16px rgba(255, 255, 255, 0.03);
}

.action-grid-item:hover .action-grid-icon-box {
    transform: scale(1.08) translateY(-2px);
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.45);
    color: #ffffff;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.6), 0 0 20px rgba(255, 255, 255, 0.15);
}

/* Unified VIP Gold Theme applied to all action icons */
.action-grid-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #ef4444;
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 800;
    min-width: 18px;
    height: 18px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
    font-family: 'JetBrains Mono', monospace;
}

.action-grid-label {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    color: #cbd5e1;
    line-height: 1.45;
    transition: color 0.2s ease;
    text-align: center;
    letter-spacing: 0.2px;
}

.action-grid-item:hover .action-grid-label {
    color: #ffffff;
}

@media (max-width: 576px) {
    .profile-actions-grid-card {
        padding: 20px 10px 18px;
        border-radius: 16px;
    }
    .profile-actions-grid {
        row-gap: 18px;
        column-gap: 6px;
    }
    .action-grid-icon-box {
        width: 48px;
        height: 48px;
        font-size: 1.3rem;
        border-radius: 14px;
        margin-bottom: 7px;
    }
    .action-grid-label {
        font-size: 0.72rem;
        letter-spacing: -0.2px;
    }
}

/* Stat Box */
.profile-stat-box {
    background-color: #121216;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 18px;
    padding: 22px 22px;
    display: flex;
    align-items: center;
    gap: 18px;
    height: 100%;
    transition: all 0.3s ease;
}

.profile-stat-box:hover {
    border-color: rgba(255, 255, 255, 0.16);
    transform: translateY(-3px);
    box-shadow: 0 14px 35px rgba(0, 0, 0, 0.55);
}

.stat-icon-wrap {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
    background: rgba(241, 245, 249, 0.08);
    color: #cbd5e1;
    border: 1px solid rgba(241, 245, 249, 0.18);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
    transition: all 0.25s ease;
}

.profile-stat-box:hover .stat-icon-wrap {
    background: rgba(255, 255, 255, 0.16);
    border-color: rgba(255, 255, 255, 0.4);
    color: #ffffff;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.6), 0 0 16px rgba(255, 255, 255, 0.12);
}

.stat-info-wrap {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
}

.stat-count {
    font-family: 'Outfit', sans-serif;
    font-size: 1.65rem;
    font-weight: 800;
    line-height: 1.15;
    color: #ffffff;
    margin-bottom: 5px;
    letter-spacing: -0.01em;
}

.stat-vip-title {
    font-size: 1.25rem !important;
    font-weight: 800 !important;
    letter-spacing: 0.5px !important;
    color: #ffffff !important;
}

.stat-label {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.84rem;
    color: #94a3b8;
    line-height: 1.4;
    font-weight: 500;
    margin: 0;
}

.profile-contact-meta {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.92rem;
    font-weight: 500;
    color: #94a3b8 !important;
    line-height: 1.5;
}

.profile-see-all-link {
    color: #a1a1aa;
    text-decoration: none;
    font-size: 0.84rem;
    font-weight: 600;
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.profile-see-all-link:hover {
    color: #ffffff;
    transform: translateX(3px);
}

/* Monochrome Luxury Dark Tokens */
.mono-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.06);
    color: #e4e4e7;
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 6px;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.64rem;
    font-weight: 600;
    padding: 0.28rem 0.62rem;
    letter-spacing: 0.04em;
    line-height: 1.25;
}
.mono-dot-active {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #34d399;
    display: inline-block;
    flex-shrink: 0;
}
.mono-dot-silver {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #a1a1aa;
    display: inline-block;
    flex-shrink: 0;
}
.mono-btn-primary {
    background: #ffffff !important;
    color: #09090b !important;
    border: 1px solid #ffffff !important;
    font-weight: 700 !important;
    border-radius: 8px !important;
    transition: all 0.2s ease;
}
.mono-btn-primary:hover {
    background: #e4e4e7 !important;
    border-color: #e4e4e7 !important;
    color: #09090b !important;
}
.mono-btn-secondary {
    background: rgba(255, 255, 255, 0.04) !important;
    color: #e4e4e7 !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    border-radius: 8px !important;
    transition: all 0.2s ease;
}
.mono-btn-secondary:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    color: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.28) !important;
}
.mono-info-bar {
    background: rgba(255, 255, 255, 0.03);
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    color: #a1a1aa;
    padding: 10px 16px;
    margin: 12px -16px -16px;
}

.text-gradient-gold {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-size: 1.15rem;
    letter-spacing: 0.5px;
}

/* Nav Pills */
.profile-tabs-wrapper {
    background: rgba(14, 15, 20, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
    padding: 8px;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
}

.profile-nav-pills {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    gap: 6px;
}

.profile-nav-pills .nav-link {
    font-family: 'Outfit', sans-serif;
    font-size: 0.86rem;
    font-weight: 600;
    color: #94a3b8;
    padding: 10px 18px;
    border-radius: 10px;
    white-space: nowrap;
    transition: all 0.25s ease;
    border: 1px solid transparent;
}

.profile-nav-pills .nav-link:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.05);
}

.profile-nav-pills .nav-link.active {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
}

.count-pill {
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.65rem;
    padding: 3px 6px;
    border-radius: 12px;
}

/* Content Cards */
.profile-card {
    background-color: #121216;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 18px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
}

/* Table luxury */
.table-luxury {
    --bs-table-bg: transparent;
}
.table-luxury th {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    padding-bottom: 12px;
}
.table-luxury td {
    padding: 14px 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.04);
}

/* Pulsing dot */
.pulsing-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #e4e4e7;
    box-shadow: 0 0 8px rgba(255, 255, 255, 0.45);
    animation: pulseDot 2s infinite ease-in-out;
}
@keyframes pulseDot {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.4); opacity: 0.6; }
}

/* Garage Supercar Card */
.garage-car-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
    overflow: hidden;
    transition: transform 0.3s ease, border-color 0.3s ease;
}
.garage-car-card:hover {
    transform: translateY(-4px);
    border-color: rgba(255, 255, 255, 0.2);
}
.garage-car-thumb {
    position: relative;
    height: 180px;
}
.garage-brand-tag {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    font-family: 'Outfit', sans-serif;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    padding: 3px 8px;
    border-radius: 6px;
    letter-spacing: 0.5px;
}

/* Forms */
.luxury-profile-input {
    background: rgba(0, 0, 0, 0.45) !important;
    border: 1px solid rgba(255, 255, 255, 0.12) !important;
    color: #ffffff !important;
    border-radius: 8px !important;
    padding: 11px 16px !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-size: 0.9rem !important;
    transition: border-color 0.25s ease, box-shadow 0.25s ease !important;
}
.luxury-profile-input:focus {
    border-color: rgba(255, 255, 255, 0.35) !important;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.08) !important;
}
.luxury-profile-alert {
    background: rgba(17, 18, 24, 0.9) !important;
    border: 1px solid rgba(34, 197, 94, 0.3) !important;
    border-radius: 14px !important;
    backdrop-filter: blur(20px) !important;
}
.luxury-profile-alert.alert-danger {
    border-color: rgba(239, 68, 68, 0.4) !important;
}
.alert-icon-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
</style>

<script>
    function renderLikedCars() {
        const liked = JSON.parse(localStorage.getItem('climax_liked_cars') || '[]');
        const statEl = document.getElementById('statLikedCarsCount');
        const badgeEl = document.getElementById('badgeLikedCarsCount');
        if (statEl) statEl.textContent = liked.length;
        if (badgeEl) {
            const likedSig = liked.map(c => c.id || c.url || c.name).join(',');
            const seenLikedSig = localStorage.getItem('climax_seen_u{{ $customer->id }}_liked');
            if (liked.length > 0 && seenLikedSig !== likedSig) {
                badgeEl.textContent = liked.length;
                badgeEl.classList.remove('d-none');
            } else {
                badgeEl.classList.add('d-none');
            }
        }

        const panel = document.getElementById('panel-liked');
        if (panel) {
            if (liked.length === 0) {
                panel.innerHTML = `
                    <div class="profile-card p-5 text-center">
                        <i class="fa-regular fa-heart fs-1 text-white-50 mb-3 d-block"></i>
                        <h4 class="text-white fw-bold font-outfit mb-2">Belum Ada Mobil Disukai</h4>
                        <p class="text-white-50 small mb-4">Klik ikon hati (Love) pada halaman detail supercar untuk menyimpannya di sini.</p>
                        <a href="{{ route('home') }}#collection" class="btn btn-outline-light btn-sm px-4 py-2 rounded-3">Jelajahi Koleksi Mobil</a>
                    </div>`;
            } else {
                panel.innerHTML = `
                    <div class="profile-card p-4">
                        <div class="d-flex align-items-center justify-content-between mb-4 border-bottom border-white border-opacity-10 pb-3">
                            <div>
                                <h4 class="text-white fw-bold font-outfit mb-0">Mobil yang Anda Sukai (${liked.length})</h4>
                            </div>
                            <a href="{{ route('home') }}#collection" class="btn btn-outline-light btn-sm px-3 py-1.5 rounded-3">Lihat Koleksi</a>
                        </div>
                        <div class="row g-3">
                            ${liked.map(car => `
                                <div class="col-12 col-md-6 col-xl-4">
                                    <div class="p-3 rounded-3 h-100 d-flex flex-column justify-content-between" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                                        <div>
                                            <div class="mb-2.5 rounded overflow-hidden" style="height: 150px;">
                                                <img src="${car.image}" alt="${car.name}" class="w-100 h-100 object-fit-cover">
                                            </div>
                                            <h6 class="text-white fw-bold font-outfit mb-1">${car.name}</h6>
                                            <div class="text-white-50 font-monospace small mb-3">${car.price}</div>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="${car.url}" class="btn btn-light btn-sm flex-grow-1 fw-semibold">Lihat Unit</a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeLikedCar(${car.id})" title="Hapus dari daftar suka">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>`;
            }
        }
    }

    function removeLikedCar(id) {
        let liked = JSON.parse(localStorage.getItem('climax_liked_cars') || '[]');
        liked = liked.filter(c => Number(c.id) !== Number(id));
        localStorage.setItem('climax_liked_cars', JSON.stringify(liked));
        renderLikedCars();
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderLikedCars();
        const urlParams = new URLSearchParams(window.location.search);
        const requestedTab = urlParams.get('tab');
        if (requestedTab) {
            const tabIdMap = {
                'transactions': 'tab-transactions',
                'service': 'tab-service',
                'testdrive': 'tab-testdrive',
                'notifications': 'tab-notifications',
                'settings': 'tab-settings',
                'overview': 'tab-overview'
            };
            if (tabIdMap[requestedTab]) {
                switchToProfileTab(tabIdMap[requestedTab]);
            }
        }
    });

    function openDashboardSettlementModal(btn) {
        if (!btn) return;
        const carId = btn.dataset.carId || '';
        const carName = btn.dataset.carName || 'Unit Supercar';
        const carYear = btn.dataset.carYear || '';
        const carImage = btn.dataset.carImage || '';
        const otrText = btn.dataset.otr || '-';
        const bookingFeeText = btn.dataset.bookingFee || '-';
        const remainingText = btn.dataset.remaining || '-';
        const refInvoice = btn.dataset.refInvoice || '';

        const form = document.getElementById('dashboardSettlementForm');
        if (form) {
            form.action = '/car/' + carId + '/reserve';
        }
        const imgEl = document.getElementById('settleModalCarImg');
        if (imgEl) imgEl.src = carImage;
        const nameEl = document.getElementById('settleModalCarName');
        if (nameEl) nameEl.textContent = carName;
        const step2UnitEl = document.getElementById('settleStep2UnitLabel');
        if (step2UnitEl) step2UnitEl.textContent = carYear ? (carName + ' (' + carYear + ')') : carName;
        const otrEl = document.getElementById('settleModalOtr');
        if (otrEl) otrEl.textContent = otrText;
        const bfEl = document.getElementById('settleModalBookingFee');
        if (bfEl) bfEl.textContent = '- ' + bookingFeeText + (refInvoice ? ' (#' + refInvoice + ')' : '');
        const remEl = document.getElementById('settleModalRemaining');
        if (remEl) remEl.textContent = remainingText;
        const totalEl = document.getElementById('settleModalTotalBox');
        if (totalEl) totalEl.textContent = remainingText;
        const step2NomEl = document.getElementById('settleStep2NominalLabel');
        if (step2NomEl) step2NomEl.textContent = remainingText;

        // Reset ke Langkah 1 & bersihkan preview bukti lama
        const proofInput = document.getElementById('settlePaymentProofInput');
        if (proofInput) proofInput.value = '';
        const previewWrap = document.getElementById('settleProofPreviewWrap');
        if (previewWrap) previewWrap.classList.add('d-none');
        if (typeof goToSettleStep1 === 'function') goToSettleStep1();

        const modalEl = document.getElementById('dashboardSettlementModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    }

    function switchToProfileTab(tabId) {
        const triggerEl = document.getElementById(tabId);
        if (triggerEl) {
            const tab = bootstrap.Tab.getOrCreateInstance(triggerEl);
            tab.show();
            const targetSelector = triggerEl.getAttribute('data-bs-target');
            if (targetSelector) {
                const targetPane = document.querySelector(targetSelector);
                if (targetPane) {
                    targetPane.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }
    }
</script>
@endsection

@push('modals')
@foreach($myTestDrives as $td)
    @php
        $passLocLower = strtolower((string) ($td->test_drive_location ?? ''));
        $passIsPrivate = str_contains($passLocLower, 'private delivery') || str_contains($passLocLower, 'alamat klien');
        $passIsVip = $passIsPrivate || ($customer->isVip() && !str_contains($passLocLower, 'regular'));
        $passCarTitle = $td->kendaraan ? \App\Models\Transaksi::formatVehicleName($td->kendaraan) : 'Supercar Unit';
        $passCode = 'PASS-' . ($passIsVip ? 'VIP-' : 'SHW-') . str_pad($td->id, 5, '0', STR_PAD_LEFT);
        $passWaText = "Halo Climax Sport, saya {$customer->name} ingin konfirmasi jadwal " . ($passIsVip ? 'VIP Test Drive' : 'Showroom Viewing') . " ({$passCode} - {$passCarTitle}) pada " . \Carbon\Carbon::parse($td->schedule_date)->translatedFormat('d F Y') . '.';
    @endphp
    <div class="modal fade svc-receipt-modal" id="tdPassModal{{ $td->id }}" tabindex="-1" aria-hidden="true" style="z-index: 100001 !important; overflow-y: auto;">
        <div class="modal-dialog modal-dialog-centered" style="position:relative; z-index:100002;">
            <div class="modal-content" style="background-color: #0D0D0F !important; border: 1px solid rgba(255,255,255,0.14); border-radius: 14px; color: #F5F5F7; opacity: 1;">
                <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.08);">
                    <div>
                        <div class="font-monospace text-uppercase" style="font-size:0.65rem; letter-spacing:2px; color:#C8A96E;">
                            Climax Sport &bull; {{ $passIsVip ? 'VIP Concierge Pass' : 'Showroom Viewing Pass' }}
                        </div>
                        <h5 class="modal-title text-white font-outfit fw-bold mb-0">Detail Pass Jadwal</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3 pb-3" style="border-bottom:1px dashed rgba(200,169,110,0.4);">
                        <div class="text-white-50 font-monospace small text-uppercase">Kode Pass</div>
                        <div class="font-monospace fw-bold" style="font-size:1.25rem; color:#C8A96E; letter-spacing:2px;">{{ $passCode }}</div>
                    </div>
                    <table class="table table-borderless table-sm mb-0" style="color:#F5F5F7; --bs-table-bg: transparent;">
                        <tr><td class="text-white-50">Tipe Layanan</td><td class="text-end fw-semibold" style="color:#C8A96E !important;">{{ $passIsVip ? 'VIP Test Drive' : 'Showroom Viewing' }}</td></tr>
                        <tr><td class="text-white-50">Unit Supercar</td><td class="text-end fw-semibold" style="color:#F5F5F7 !important;">{{ $passCarTitle }}</td></tr>
                        <tr><td class="text-white-50">Tanggal &amp; Jam</td><td class="text-end" style="color:#F5F5F7 !important;">{{ \Carbon\Carbon::parse($td->schedule_date)->translatedFormat('d F Y') }}{{ $td->schedule_time ? ', ' . $td->schedule_time : '' }}</td></tr>
                        <tr><td class="text-white-50">Lokasi</td><td class="text-end" style="color:#F5F5F7 !important;">{{ $td->test_drive_location ?: 'Showroom PIK' }}</td></tr>
                        @if($td->sales)
                            <tr><td class="text-white-50">Sales Executive</td><td class="text-end" style="color:#F5F5F7 !important;">{{ $td->sales->name }}</td></tr>
                        @endif
                        <tr><td class="text-white-50">Catatan</td><td class="text-end small" style="color:#F5F5F7 !important;">{{ $td->notes ?: '-' }}</td></tr>
                        <tr><td class="text-white-50">Status</td><td class="text-end"><span class="badge font-monospace text-uppercase" style="background:rgba(200,169,110,0.12); color:#C8A96E; border:1px solid rgba(200,169,110,0.35);">{{ $td->status ?? 'Menunggu' }}</span></td></tr>
                    </table>
                </div>
                <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.08);">
                    @if($td->kendaraan)
                        <a href="{{ route('car.show', $td->kendaraan->id) }}" class="btn btn-sm font-monospace" style="color:#F5F5F7 !important; border:1px solid rgba(255,255,255,0.3) !important;">Lihat Unit</a>
                    @endif
                    <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode($passWaText) }}" target="_blank" rel="noopener" class="btn btn-sm font-monospace fw-bold" style="background:#FFFFFF !important; color:#0A0A0C !important;">
                        <i class="fa-brands fa-whatsapp me-1"></i>Hubungi Concierge
                    </a>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
let activeTdTypeFilter = 'all';
function setTdTypeFilter(btn) {
    activeTdTypeFilter = btn.getAttribute('data-type') || 'all';
    document.querySelectorAll('#tdTypeFilters .td-filter-type').forEach(b => {
        const isActive = (b === btn);
        b.classList.toggle('active', isActive);
        if (isActive) {
            b.style.background = '#F5F5F7';
            b.style.color = '#09090b';
        } else {
            b.style.background = 'rgba(255,255,255,0.05)';
            b.style.color = b.getAttribute('data-type') === 'vip' ? '#C8A96E' : '#e2e8f0';
        }
    });
    filterTestDriveCards();
}
function filterTestDriveCards() {
    const statusVal = document.getElementById('tdStatusFilter')?.value || 'all';
    const cards = document.querySelectorAll('#tdCardsGrid .td-card-col');
    let visibleCount = 0;
    cards.forEach(c => {
        const typeMatch = activeTdTypeFilter === 'all' || c.getAttribute('data-td-type') === activeTdTypeFilter;
        const statusMatch = statusVal === 'all' || c.getAttribute('data-td-status') === statusVal;
        const show = typeMatch && statusMatch;
        c.classList.toggle('d-none', !show);
        if (show) visibleCount++;
    });
    const emptyMsg = document.getElementById('tdEmptyFilterMsg');
    if (emptyMsg) emptyMsg.classList.toggle('d-none', visibleCount > 0);
}
</script>

@foreach($myBookings as $bk)
    @php
        $rcStatus = strtolower(trim((string) $bk->status));
        $rcPkg = $bk->jenisService;
        $rcCode = $bk->transaksi->invoice_number ?? ('BKG-SVC-' . str_pad($bk->id, 5, '0', STR_PAD_LEFT));
        $rcWaText = "Halo Climax Sport, saya {$customer->name} ingin menanyakan reservasi servis {$rcCode} ("
            . ($rcPkg->name ?? 'Perawatan') . ' - ' . $bk->vehicle_display_name . ') pada '
            . \Carbon\Carbon::parse($bk->schedule_date)->translatedFormat('d F Y') . '.';
    @endphp
    <div class="modal fade svc-receipt-modal" id="svcReceiptModal{{ $bk->id }}" tabindex="-1" aria-hidden="true" style="z-index: 100001 !important; overflow-y: auto;">
        <div class="modal-dialog modal-dialog-centered" style="position:relative; z-index:100002;">
            <div class="modal-content" style="background-color: #0D0D0F !important; border: 1px solid rgba(255,255,255,0.14); border-radius:14px; color: #F5F5F7; opacity:1;">
                <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.08);">
                    <div>
                        <div class="font-monospace text-uppercase" style="font-size:0.65rem; letter-spacing:2px; color:#C8A96E;">Climax Sport &bull; Service Clinic</div>
                        <h5 class="modal-title text-white font-outfit fw-bold mb-0">Bukti Reservasi / Nota Servis</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body receipt-printable" id="svcReceiptBody{{ $bk->id }}">
                    <div class="text-center mb-3 pb-3" style="border-bottom:1px dashed rgba(200,169,110,0.4);">
                        <div class="text-white-50 font-monospace small text-uppercase">Kode Booking</div>
                        <div class="font-monospace fw-bold" style="font-size:1.25rem; color:#C8A96E; letter-spacing:2px;">{{ $rcCode }}</div>
                    </div>
                    <table class="table table-borderless table-sm mb-0" style="color:#F5F5F7; --bs-table-bg: transparent;">
                        <tr><td class="text-white-50">Pemilik</td><td class="text-end svc-rc-val" style="color:#F5F5F7 !important;">{{ $customer->name }}<br><small style="color:#F5F5F7 !important; opacity:.75;">{{ $customer->email }}{{ $customer->phone ? ' • ' . $customer->phone : '' }}</small></td></tr>
                        <tr><td class="text-white-50">Unit</td><td class="text-end svc-rc-val" style="color:#F5F5F7 !important;">{{ $bk->vehicle_display_name }}<br><small style="color:#F5F5F7 !important; opacity:.75;">Plat: {{ $bk->police_number ?: '-' }}</small></td></tr>
                        <tr><td class="text-white-50">Paket Servis</td><td class="text-end fw-semibold svc-rc-val" style="color:#F5F5F7 !important;">{{ $rcPkg->name ?? 'Konsultasi / Custom Service' }}</td></tr>
                        <tr><td class="text-white-50">Estimasi Biaya</td><td class="text-end" style="color:#F5F5F7 !important;">{!! $bk->effective_cost ? 'Rp ' . number_format($bk->effective_cost, 0, ',', '.') : '<span style="color:#C8A96E;">Menunggu Diagnosa Bengkel</span>' !!}</td></tr>
                        <tr><td class="text-white-50">Jadwal</td><td class="text-end svc-rc-val" style="color:#F5F5F7 !important;">{{ \Carbon\Carbon::parse($bk->schedule_date)->translatedFormat('d F Y') }}{{ $bk->schedule_time ? ', ' . \Illuminate\Support\Str::limit($bk->schedule_time, 5, '') . ' WIB' : '' }}</td></tr>
                        <tr><td class="text-white-50">Lokasi Bengkel</td><td class="text-end svc-rc-val" style="color:#F5F5F7 !important;">{{ $bk->service_location ?: 'Showroom Clinic' }}</td></tr>
                        <tr><td class="text-white-50">Keluhan</td><td class="text-end small svc-rc-val" style="color:#F5F5F7 !important;">{{ $bk->complaint ?: 'Pemeriksaan rutin & diagnosa standar.' }}</td></tr>
                        <tr><td class="text-white-50">Diagnosa / Catatan Teknisi</td><td class="text-end small svc-rc-val" style="color:#F5F5F7 !important;">{{ $bk->technician_notes ?: 'Belum ada catatan dari teknisi.' }}</td></tr>
                        <tr><td class="text-white-50">Status</td><td class="text-end svc-rc-val" style="color:#F5F5F7 !important;"><span class="badge font-monospace text-uppercase" style="background:rgba(200,169,110,0.12); color:#C8A96E; border:1px solid rgba(200,169,110,0.35);">{{ $bk->status ?? 'Menunggu' }}</span></td></tr>
                    </table>
                </div>
                <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.08);">
                    <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode($rcWaText) }}" target="_blank" rel="noopener" class="btn btn-sm font-monospace svc-rc-wa" style="color:#F5F5F7 !important; border:1px solid rgba(255,255,255,0.35) !important; background:transparent;"><i class="fa-brands fa-whatsapp me-1"></i>Hubungi Bengkel</a>
                    <button type="button" class="btn btn-sm font-monospace fw-bold svc-rc-print" style="background:#FFFFFF !important; color:#0A0A0C !important; border:1px solid #FFFFFF !important;" onclick="printServiceReceipt({{ $bk->id }})"><i class="fa-solid fa-print me-1"></i>Print / Cetak</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
<script>
document.querySelectorAll('.svc-receipt-modal').forEach(function (m) { document.body.appendChild(m); });
</script>
<script>
function printServiceReceipt(id) {
    const body = document.getElementById('svcReceiptBody' + id);
    if (!body) return;
    const w = window.open('', '_blank', 'width=640,height=720');
    w.document.write('<html><head><title>Nota Servis</title><style>body{font-family:Arial,sans-serif;color:#111;padding:24px}table{width:100%;border-collapse:collapse}td{padding:6px 0;border-bottom:1px solid #eee}td:last-child{text-align:right}.text-white-50,small{color:#666!important}.badge{border:1px solid #999;padding:2px 8px}</style></head><body><h2>Climax Sport - Bukti Reservasi Servis</h2>' + body.innerHTML + '</body></html>');
    w.document.close();
    w.focus();
    w.print();
}
</script>
<!-- MODAL PELUNASAN SISA 90% DARI DASHBOARD CUSTOMER (Unified Quiet-Luxury Style) -->
<div class="modal fade cs-lux-modal" id="dashboardSettlementModal" tabindex="-1" aria-labelledby="dashboardSettlementModalLabel" aria-hidden="true" style="z-index: 99999; overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="z-index: 100000; position: relative;">
        <div class="modal-content position-relative">
            <div class="cs-lux-modal-accent"></div>

            <div class="modal-header">
                <div>
                    <span class="cs-lux-pill is-gold">FINAL SETTLEMENT · 90%</span>
                    <h4 class="cs-lux-title" id="dashboardSettlementModalLabel">KONFIRMASI PELUNASAN SISA 90%</h4>
                    <p class="cs-lux-subtitle">Potongan otomatis Booking Fee 10% telah diterapkan pada tagihan pelunasan Anda.</p>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="cs-lux-card mb-3 d-flex align-items-center gap-3">
                    <img id="settleModalCarImg" src="" alt="Supercar" class="rounded-2 flex-shrink-0" style="width: 84px; height: 56px; object-fit: cover; border: 1px solid rgba(255,255,255,0.08);">
                    <div class="min-w-0 flex-grow-1">
                        <div class="fw-semibold text-truncate" id="settleModalCarName" style="color: #F5F5F7; font-size: 0.96rem;">Unit Supercar</div>
                        <div class="font-monospace mt-1" style="font-size: 0.76rem; color: #8E8E93;">Harga OTR: <span id="settleModalOtr" style="color: #F5F5F7;">-</span></div>
                        <div class="font-monospace" style="font-size: 0.76rem; color: #C8A96E;">Booking Fee 10%: <span id="settleModalBookingFee">-</span></div>
                    </div>
                </div>

                <div class="cs-lux-card is-gold-subtle mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <span class="cs-lux-label mb-0" style="color: #F5F5F7;">SISA PELUNASAN UNIT (90%)</span>
                    <span class="fs-5 fw-semibold font-monospace" id="settleModalRemaining" style="color: #C8A96E;">-</span>
                </div>

                <form id="dashboardSettlementForm" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="purchase_type" value="settlement_90">

                    <!-- STEP INDICATOR (Identik dengan halaman Detail Mobil) -->
                    <div class="d-flex align-items-center gap-2 mb-3 font-monospace" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                        <span id="settleStepPill1" class="px-2.5 py-1 rounded-pill" style="background: rgba(200,169,110,0.18); color: #C8A96E; border: 1px solid rgba(200,169,110,0.45);">1. SKEMA &amp; METODE</span>
                        <span style="color: #52525b;">&rarr;</span>
                        <span id="settleStepPill2" class="px-2.5 py-1 rounded-pill" style="background: rgba(255,255,255,0.04); color: #8E8E93; border: 1px solid rgba(255,255,255,0.1);">2. TRANSFER &amp; BUKTI BAYAR</span>
                    </div>

                    <!-- ==================== STEP 1: SKEMA & METODE ==================== -->
                    <div id="settleStep1">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="cs-lux-label" for="settlePaymentMethod">METODE PEMBAYARAN <span class="req">*</span></label>
                                <select name="payment_method" id="settlePaymentMethod" class="form-select cs-lux-input" required>
                                    <option value="Transfer Bank BCA Priority">Transfer Bank BCA Priority</option>
                                    <option value="Mandiri Private Banking VA">Mandiri Private Banking VA</option>
                                    <option value="Escrow Climax Sport Showroom">Escrow Climax Sport Showroom</option>
                                    <option value="Leasing / Pembiayaan VIP">Leasing / Pembiayaan VIP</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="cs-lux-label">TOTAL TAGIHAN PELUNASAN (90%)</label>
                                <div class="form-control cs-lux-input font-monospace fw-semibold d-flex align-items-center" id="settleModalTotalBox" style="color: #C8A96E !important;">
                                    -
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="cs-lux-label" for="settleNotes">CATATAN PENGIRIMAN / BPKB</label>
                                <textarea name="notes" id="settleNotes" rows="2" class="form-control cs-lux-input" placeholder="Pengiriman towing tertutup atau permintaan faktur khusus (opsional)"></textarea>
                            </div>
                        </div>

                        <button type="button" class="cs-lux-btn-primary" onclick="goToSettleStep2()">
                            LANJUT KE PEMBAYARAN
                        </button>
                    </div> <!-- /#settleStep1 -->

                    <!-- ==================== STEP 2: TRANSFER & BUKTI BAYAR ==================== -->
                    <div id="settleStep2" class="d-none">
                        <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 mb-3 font-monospace" style="color: #C8A96E; font-size: 0.76rem;" onclick="goToSettleStep1()">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Langkah 1
                        </button>

                        <!-- Ringkasan Tagihan -->
                        <div class="cs-lux-card mb-3">
                            <div class="font-monospace text-uppercase mb-2" style="font-size: 0.66rem; letter-spacing: 0.14em; color: #8E8E93;">RINGKASAN TAGIHAN</div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span style="color: #8E8E93;">Unit Kendaraan</span>
                                <span class="fw-semibold text-end" id="settleStep2UnitLabel" style="color: #F5F5F7;">Unit Supercar</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span style="color: #8E8E93;">Skema Pembayaran</span>
                                <span class="fw-semibold text-end" style="color: #F5F5F7;">Pelunasan Sisa Unit (90%)</span>
                            </div>
                            <div class="d-flex justify-content-between pt-2 mt-2" style="border-top: 1px solid rgba(255,255,255,0.08);">
                                <span class="fw-semibold small" style="color: #F5F5F7;">Nominal Transfer</span>
                                <span class="font-monospace fw-bold fs-6" id="settleStep2NominalLabel" style="color: #C8A96E;">-</span>
                            </div>
                        </div>

                        <!-- Rekening Escrow / Virtual Account Dinamis -->
                        <div class="cs-lux-card is-gold-subtle mb-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div>
                                    <div class="font-monospace text-uppercase" style="font-size: 0.64rem; letter-spacing: 0.14em; color: #C8A96E;">REKENING ESCROW / VIRTUAL ACCOUNT</div>
                                    <div class="fw-semibold" id="settleStep2BankTitle" style="color: #F5F5F7; font-size: 0.92rem;">BCA Priority Escrow Account</div>
                                </div>
                                <button type="button" class="btn btn-sm font-monospace" id="btnCopySettleAcc" onclick="copySettleAccountNumber()" style="background: rgba(200,169,110,0.16); color: #C8A96E; border: 1px solid rgba(200,169,110,0.4); font-size: 0.7rem;">
                                    <i class="fa-regular fa-copy me-1"></i>Salin No. Rek
                                </button>
                            </div>
                            <div class="font-monospace fw-bold fs-5 mb-1" id="settleStep2AccountNumber" style="color: #FFFFFF; letter-spacing: 0.08em;">8800-1234-5678</div>
                            <div class="small" id="settleStep2AccountHolder" style="color: #a1a1aa;">a.n. PT Climax Sport Indonesia &bull; KCU Sudirman Jakarta</div>
                        </div>

                        <!-- Upload Bukti Pembayaran Wajib + Preview -->
                        <div class="mb-4">
                            <label class="cs-lux-label" for="settlePaymentProofInput">UPLOAD BUKTI PEMBAYARAN (JPG / PNG / WebP / PDF) <span class="req">*</span></label>
                            <input type="file" name="payment_proof" id="settlePaymentProofInput" class="form-control cs-lux-input" accept="image/*,.pdf" required onchange="previewSettlePaymentProof(this)">
                            <div class="small mt-1" style="color: #8E8E93; font-size: 0.72rem;">
                                Unggah struk transfer / mutasi m-Banking (maks. 10 MB). Invoice digital pelunasan langsung terbit dengan status <strong>Menunggu Verifikasi Admin</strong>.
                            </div>

                            <!-- Live Preview Container -->
                            <div id="settleProofPreviewWrap" class="d-none mt-3 p-2.5 rounded-3" style="background: #0a0a0c; border: 1px solid rgba(200,169,110,0.35);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-monospace small" style="color: #C8A96E; font-size: 0.72rem;"><i class="fa-solid fa-eye me-1"></i>Pratinjau Bukti Pembayaran</span>
                                    <span class="font-monospace small text-truncate" id="settleProofFileName" style="color: #a1a1aa; font-size: 0.7rem; max-width: 220px;"></span>
                                </div>
                                <img id="settleProofImgPreview" src="" alt="Preview Bukti Transfer" class="img-fluid rounded-2 d-none mx-auto" style="max-height: 220px; object-fit: contain; display: block;">
                                <div id="settleProofPdfPreview" class="d-none text-center py-3">
                                    <i class="fa-solid fa-file-pdf text-danger fs-2 mb-1 d-block"></i>
                                    <span class="small" style="color: #F5F5F7;">File PDF siap dikirim ke Admin</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="cs-lux-btn-primary">
                            <i class="fa-solid fa-paper-plane me-2"></i>KIRIM BUKTI &amp; TERBITKAN INVOICE
                        </button>
                    </div> <!-- /#settleStep2 -->
                </form>

                <script>
                    const SETTLE_ESCROW_ACCOUNTS = {
                        'Transfer Bank BCA Priority': {
                            title: 'BCA Priority Escrow Account',
                            number: '8800-1234-5678',
                            holder: 'a.n. PT Climax Sport Indonesia • KCU Sudirman Jakarta'
                        },
                        'Mandiri Private Banking VA': {
                            title: 'Mandiri Private Banking Virtual Account',
                            number: '8890-8100-9900-1234',
                            holder: 'a.n. PT Climax Sport Indonesia • Mandiri Private VA'
                        },
                        'Escrow Climax Sport Showroom': {
                            title: 'Escrow Climax Sport Official (Danamon Private)',
                            number: '0221-8899-7766',
                            holder: 'a.n. Climax Sport Escrow Indonesia • PIK Showroom'
                        },
                        'Leasing / Pembiayaan VIP': {
                            title: 'BCA Corporate Escrow (Pembiayaan VIP)',
                            number: '8800-9988-7766',
                            holder: 'a.n. PT Climax Sport Indonesia • Divisi Pembiayaan VIP'
                        }
                    };

                    function goToSettleStep2() {
                        const sel = document.getElementById('settlePaymentMethod');
                        const method = sel ? sel.value : 'Transfer Bank BCA Priority';
                        const acc = SETTLE_ESCROW_ACCOUNTS[method] || SETTLE_ESCROW_ACCOUNTS['Transfer Bank BCA Priority'];

                        const totalText = document.getElementById('settleModalTotalBox')?.textContent?.trim() || '-';
                        document.getElementById('settleStep2NominalLabel').textContent = totalText;
                        document.getElementById('settleStep2BankTitle').textContent = acc.title;
                        document.getElementById('settleStep2AccountNumber').textContent = acc.number;
                        document.getElementById('settleStep2AccountHolder').textContent = acc.holder;

                        document.getElementById('settleStep1').classList.add('d-none');
                        document.getElementById('settleStep2').classList.remove('d-none');

                        const p1 = document.getElementById('settleStepPill1');
                        const p2 = document.getElementById('settleStepPill2');
                        if (p1 && p2) {
                            p1.style.background = 'rgba(255,255,255,0.04)';
                            p1.style.color = '#8E8E93';
                            p1.style.borderColor = 'rgba(255,255,255,0.1)';
                            p2.style.background = 'rgba(200,169,110,0.18)';
                            p2.style.color = '#C8A96E';
                            p2.style.borderColor = 'rgba(200,169,110,0.45)';
                        }
                    }

                    function goToSettleStep1() {
                        document.getElementById('settleStep2')?.classList.add('d-none');
                        document.getElementById('settleStep1')?.classList.remove('d-none');

                        const p1 = document.getElementById('settleStepPill1');
                        const p2 = document.getElementById('settleStepPill2');
                        if (p1 && p2) {
                            p1.style.background = 'rgba(200,169,110,0.18)';
                            p1.style.color = '#C8A96E';
                            p1.style.borderColor = 'rgba(200,169,110,0.45)';
                            p2.style.background = 'rgba(255,255,255,0.04)';
                            p2.style.color = '#8E8E93';
                            p2.style.borderColor = 'rgba(255,255,255,0.1)';
                        }
                    }

                    function copySettleAccountNumber() {
                        const num = document.getElementById('settleStep2AccountNumber')?.textContent?.trim() || '';
                        const btn = document.getElementById('btnCopySettleAcc');
                        if (!num) return;
                        navigator.clipboard?.writeText(num.replace(/-/g, '')).then(() => {
                            if (btn) {
                                const orig = btn.innerHTML;
                                btn.innerHTML = '<i class="fa-solid fa-check me-1"></i>Tersalin';
                                setTimeout(() => { btn.innerHTML = orig; }, 1800);
                            }
                        });
                    }

                    function previewSettlePaymentProof(input) {
                        const wrap = document.getElementById('settleProofPreviewWrap');
                        const imgEl = document.getElementById('settleProofImgPreview');
                        const pdfEl = document.getElementById('settleProofPdfPreview');
                        const nameEl = document.getElementById('settleProofFileName');

                        if (!input.files || !input.files[0]) {
                            wrap.classList.add('d-none');
                            return;
                        }

                        const file = input.files[0];
                        nameEl.textContent = file.name;
                        wrap.classList.remove('d-none');

                        if (file.type && file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function (e) {
                                imgEl.src = e.target.result;
                                imgEl.classList.remove('d-none');
                                pdfEl.classList.add('d-none');
                            };
                            reader.readAsDataURL(file);
                        } else {
                            imgEl.classList.add('d-none');
                            imgEl.src = '';
                            pdfEl.classList.remove('d-none');
                        }
                    }
                </script>
            </div>
        </div>
    </div>
</div>
@endpush

@php
    $txLatestStamp = $carTransactions->map(fn ($it) => (string) ($it->transaksi->updated_at ?? '') . ':' . ($it->transaksi->status ?? ''))->implode(',');
    $tdLatestStamp = $myTestDrives->map(fn ($t) => (string) ($t->updated_at ?? '') . ':' . ($t->status ?? ''))->implode(',');
    $svcLatestStamp = $myBookings->map(fn ($b) => (string) ($b->updated_at ?? '') . ':' . ($b->status ?? ''))->implode(',');
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const uid = '{{ $customer->id }}';
    const badgeConfigs = {
        'tab-transactions': {
            key: `climax_seen_u${uid}_transactions`,
            sig: @json($carTransactions->count() . '|' . md5($txLatestStamp)),
            ids: ['badgeTransactionsGrid']
        },
        'tab-testdrive': {
            key: `climax_seen_u${uid}_testdrive`,
            sig: @json(($stats['active_test_drives'] ?? 0) . '|' . $myTestDrives->count() . '|' . md5($tdLatestStamp)),
            ids: ['badgeTestDriveGrid']
        },
        'tab-service': {
            key: `climax_seen_u${uid}_service`,
            sig: @json($myBookings->count() . '|' . md5($svcLatestStamp)),
            ids: ['badgeServiceGrid']
        },
        'tab-notifications': {
            key: `climax_seen_u${uid}_notif`,
            sig: 'seen-v1',
            ids: ['badgeNotifGrid', 'badgeNotifTab']
        },
        'tab-liked': {
            key: `climax_seen_u${uid}_liked`,
            getSig: () => {
                const liked = JSON.parse(localStorage.getItem('climax_liked_cars') || '[]');
                return liked.map(c => c.id || c.url || c.name).join(',');
            },
            ids: ['badgeLikedCarsCount']
        }
    };

    const getSigFor = (cfg) => (typeof cfg.getSig === 'function' ? cfg.getSig() : cfg.sig);

    const hideBadges = (ids) => {
        ids.forEach(id => document.getElementById(id)?.classList.add('d-none'));
    };

    const markTabSeen = (tabId) => {
        const cfg = badgeConfigs[tabId];
        if (!cfg) return;
        localStorage.setItem(cfg.key, getSigFor(cfg));
        hideBadges(cfg.ids);
    };

    // Sinkronisasi awal saat halaman dimuat: sembunyikan badge jika data belum berubah sejak terakhir dilihat
    Object.keys(badgeConfigs).forEach(tabId => {
        const cfg = badgeConfigs[tabId];
        if (localStorage.getItem(cfg.key) === getSigFor(cfg)) {
            hideBadges(cfg.ids);
        }
        document.getElementById(tabId)?.addEventListener('click', () => markTabSeen(tabId));
    });

    // Sembunyikan badge langsung saat kartu menu grid diklik
    const origSwitch = window.switchToProfileTab;
    if (typeof origSwitch === 'function') {
        window.switchToProfileTab = function (tabId) {
            markTabSeen(tabId);
            return origSwitch(tabId);
        };
    }
});
</script>
