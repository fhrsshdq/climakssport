@auth('customer')
@php
    $modalCustomer = Auth::guard('customer')->user();
    $modalIsVip = strtolower((string) ($modalCustomer->membership_tier ?? 'regular')) === 'vip';
    $modalActiveSales = isset($activeSalesList)
        ? $activeSalesList
        : \App\Models\Sales::active()->orderBy('id')->get();
@endphp

<!-- Modal Booking Test Drive / Showroom Viewing (Khusus User Login) -->
<div class="modal fade cs-lux-modal" id="testdrive-modal" tabindex="-1" aria-labelledby="testdriveModalLabel" aria-hidden="true" style="z-index: 99999; overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="z-index: 100000; position: relative;">
        <div class="modal-content position-relative">
            <div class="cs-lux-modal-accent"></div>

            <div class="modal-header">
                <div>
                    @if($modalIsVip)
                        <span class="cs-lux-pill is-gold">VIP CLIENT &bull; PRIORITY ACCESS</span>
                        <h4 class="cs-lux-title" id="testdriveModalLabel">BOOK VIP PRIVATE TEST DRIVE</h4>
                        <p class="cs-lux-subtitle">Jadwalkan sesi uji performa privat dengan pilihan Showroom PIK atau Private Delivery.</p>
                    @else
                        <span class="cs-lux-pill">CLIMAX SPORT &bull; SHOWROOM VIEWING</span>
                        <h4 class="cs-lux-title" id="testdriveModalLabel">REQUEST SHOWROOM VIEWING</h4>
                        <p class="cs-lux-subtitle">Jadwalkan kunjungan eksklusif ke Showroom PIK bersama Sales Executive kami.</p>
                    @endif
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                @if ($errors->any() && old('form_source') !== 'reserve_unit' && $errors->hasAny(['kendaraan_id', 'schedule_date', 'schedule_time', 'name', 'phone', 'email', 'password']))
                    <div class="cs-lux-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('customer.test-drive.store') }}" method="POST" id="universalTestDriveForm">
                    @csrf
                    <input type="hidden" name="form_source" value="test_drive">

                    <!-- Member Identity Summary -->
                    <div class="cs-lux-card mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <div class="fw-semibold" style="color: #F5F5F7; font-size: 0.92rem;">{{ $modalCustomer->name }}</div>
                            <div style="color: #8E8E93; font-size: 0.78rem; font-family: 'JetBrains Mono', monospace;">
                                {{ $modalCustomer->phone ?? '-' }} &middot; {{ $modalCustomer->email }}
                            </div>
                        </div>
                        <span class="cs-lux-pill {{ $modalIsVip ? 'is-gold' : '' }} mb-0">
                            {{ $modalIsVip ? 'VIP CLIENT' : 'REGULAR MEMBER' }}
                        </span>
                    </div>

                    <div class="row g-3">
                        <!-- Pilih Model Supercar -->
                        <div class="col-12">
                            <label class="cs-lux-label" for="testDriveCarSelect">PILIH MODEL SUPERCAR <span class="req">*</span></label>
                            <select name="kendaraan_id" id="testDriveCarSelect" class="form-select cs-lux-input" required>
                                <option value="">Pilih model supercar</option>
                                @if(isset($menuCars) && count($menuCars) > 0)
                                    @php $groupedCars = $menuCars->groupBy('brand'); @endphp
                                    @foreach($groupedCars as $brandName => $carsInBrand)
                                        <optgroup label="{{ strtoupper($brandName) }}">
                                            @foreach($carsInBrand as $cItem)
                                                <option value="{{ $cItem->id }}" {{ old('kendaraan_id') == $cItem->id ? 'selected' : '' }}>
                                                    {{ $cItem->brand }} {{ $cItem->name }} — Rp {{ number_format($cItem->price, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <!-- Lokasi Sesi (Minimalist Option Cards without native blue radio) -->
                        <div class="col-12">
                            <label class="cs-lux-label">LOKASI SESI <span class="req">*</span></label>

                            @if($modalIsVip)
                                <div class="row g-2.5">
                                    <div class="col-md-6">
                                        <label for="tdLocShowroom" id="tdCardShowroom" class="cs-lux-option-card is-active">
                                            <input class="cs-lux-radio-input" id="tdLocShowroom" type="radio" name="test_drive_location" value="Showroom PIK" checked onchange="selectTestDriveLocation('showroom')">
                                            <div class="cs-lux-option-title">Showroom PIK</div>
                                            <div class="cs-lux-option-meta">Private VIP Lounge &amp; Coastal Route</div>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tdLocDelivery" id="tdCardDelivery" class="cs-lux-option-card">
                                            <input class="cs-lux-radio-input" id="tdLocDelivery" type="radio" name="test_drive_location" value="Private Delivery ke Alamat Klien" onchange="selectTestDriveLocation('delivery')">
                                            <div class="cs-lux-option-title">Private Delivery ke Alamat Klien</div>
                                            <div class="cs-lux-option-meta">Pengiriman unit tertutup ke lokasi Anda</div>
                                        </label>
                                    </div>
                                </div>

                                <div id="vipDeliveryAddressBox" class="mt-2.5 d-none">
                                    <input type="text" name="delivery_address" class="form-control cs-lux-input" placeholder="Alamat lengkap pengiriman unit (mis. PIK 2, Pondok Indah, SCBD)" value="{{ old('delivery_address', $modalCustomer->address ?? '') }}">
                                </div>
                            @else
                                <input type="hidden" name="test_drive_location" value="Showroom PIK (Regular Viewing)">
                                <div class="row g-2.5">
                                    <div class="col-md-6">
                                        <div class="cs-lux-option-card is-active" style="cursor: default;">
                                            <div class="cs-lux-option-title">Showroom PIK</div>
                                            <div class="cs-lux-option-meta">Kunjungan Showroom Reguler</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="cs-lux-option-card is-disabled">
                                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                <div class="cs-lux-option-title mb-0 pe-0">Private Delivery</div>
                                                <span class="cs-lux-pill is-gold mb-0" style="padding: 2px 8px; font-size: 0.58rem;">VIP ONLY</span>
                                            </div>
                                            <div class="cs-lux-option-meta">Tersedia setelah upgrade ke VIP Client</div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Tanggal & Jam Sesi -->
                        <div class="col-md-6">
                            <label class="cs-lux-label" for="testDriveDate">TANGGAL RESERVASI <span class="req">*</span></label>
                            <input type="date" name="schedule_date" id="testDriveDate" class="form-control cs-lux-input" required min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d', strtotime('+3 months')) }}" value="{{ old('schedule_date', date('Y-m-d', strtotime('+1 day'))) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label" for="testDriveTime">JAM SESI <span class="req">*</span></label>
                            <select name="schedule_time" id="testDriveTime" class="form-select cs-lux-input" required>
                                <option value="">Pilih jam slot</option>
                                <option value="09:00" {{ old('schedule_time') == '09:00' ? 'selected' : '' }}>09:00 WIB</option>
                                <option value="10:00" {{ old('schedule_time') == '10:00' ? 'selected' : '' }}>10:00 WIB</option>
                                <option value="11:00" {{ old('schedule_time') == '11:00' ? 'selected' : '' }}>11:00 WIB</option>
                                <option value="13:00" {{ old('schedule_time', '13:00') == '13:00' ? 'selected' : '' }}>13:00 WIB</option>
                                <option value="14:00" {{ old('schedule_time') == '14:00' ? 'selected' : '' }}>14:00 WIB</option>
                                <option value="15:00" {{ old('schedule_time') == '15:00' ? 'selected' : '' }}>15:00 WIB</option>
                                <option value="16:00" {{ old('schedule_time') == '16:00' ? 'selected' : '' }}>16:00 WIB</option>
                                @if($modalIsVip)
                                    <option value="19:00" {{ old('schedule_time') == '19:00' ? 'selected' : '' }}>19:00 WIB — VIP Private Evening</option>
                                @endif
                            </select>
                        </div>

                        <!-- Sales Executive Pendamping -->
                        <div class="col-12">
                            <label class="cs-lux-label" for="testDriveSalesSelect">SALES EXECUTIVE PENDAMPING</label>
                            @if($modalActiveSales->isNotEmpty())
                                <select name="sales_id" id="testDriveSalesSelect" class="form-select cs-lux-input">
                                    <option value="">Penugasan Otomatis oleh Sistem</option>
                                    @foreach($modalActiveSales as $salesItem)
                                        <option value="{{ $salesItem->id }}" {{ (string) old('sales_id') === (string) $salesItem->id ? 'selected' : '' }}>
                                            {{ $salesItem->name }}{{ ($salesItem->whatsapp || $salesItem->phone) ? ' — ' . ($salesItem->whatsapp ?: $salesItem->phone) : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <div class="cs-lux-card" style="color: #8E8E93; font-size: 0.82rem;">
                                    Penugasan Sales Executive akan diatur otomatis oleh Concierge Climax Sport.
                                </div>
                            @endif
                        </div>

                        <!-- Catatan Khusus -->
                        <div class="col-12">
                            <label class="cs-lux-label" for="testDriveNotes">CATATAN KHUSUS</label>
                            <textarea name="notes" id="testDriveNotes" class="form-control cs-lux-input" rows="2" placeholder="{{ $modalIsVip ? 'Preferensi rute, opsi bespoke, atau trade-in (opsional)' : 'Catatan kunjungan atau pertanyaan unit (opsional)' }}">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4 pt-1">
                        <button type="submit" class="cs-lux-btn-primary">
                            {{ $modalIsVip ? 'KONFIRMASI BOOK VIP TEST DRIVE' : 'KIRIM PERMOHONAN SHOWROOM VIEWING' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function selectTestDriveLocation(mode) {
        const cardShowroom = document.getElementById('tdCardShowroom');
        const cardDelivery = document.getElementById('tdCardDelivery');
        const addrBox = document.getElementById('vipDeliveryAddressBox');
        const isDelivery = mode === 'delivery';

        if (cardShowroom) cardShowroom.classList.toggle('is-active', !isDelivery);
        if (cardDelivery) cardDelivery.classList.toggle('is-active', isDelivery);

        if (addrBox) {
            addrBox.classList.toggle('d-none', !isDelivery);
            if (isDelivery) {
                const inp = addrBox.querySelector('input');
                if (inp) inp.focus();
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        @if ($errors->any() && old('form_source') === 'test_drive')
            const tdErrModal = document.getElementById('testdrive-modal');
            if (tdErrModal && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(tdErrModal).show();
            }
        @endif
    });
</script>
@else
<script>
    window.openTestDriveModal = function () {
        if (typeof window.requireCustomerAuth === 'function') {
            window.requireCustomerAuth('mengajukan Showroom Viewing / VIP Test Drive');
        } else {
            window.location.href = @json(route('login')) + '?redirect=' + encodeURIComponent(window.location.href);
        }
    };
</script>
@endauth
