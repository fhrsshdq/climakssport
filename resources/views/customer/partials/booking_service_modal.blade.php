@auth('customer')
<!-- Modal Booking Service Clinic Universal (Unified Quiet-Luxury Style) -->
<div class="modal fade cs-lux-modal" id="booking-service-modal" tabindex="-1" aria-labelledby="bookingServiceModalLabel" aria-hidden="true" style="z-index: 99999; overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="z-index: 100000; position: relative;">
        <div class="modal-content position-relative">
            <div class="cs-lux-modal-accent"></div>

            <div class="modal-header">
                <div>
                    <span class="cs-lux-pill">CLIMAX MASTER CLINIC &amp; CARE</span>
                    <h4 class="cs-lux-title" id="bookingServiceModalLabel">BOOKING SERVICE SUPERCAR</h4>
                    <p class="cs-lux-subtitle">Jadwalkan perawatan presisi dengan peralatan diagnosis pabrikan dan teknisi bersertifikasi.</p>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('customer.booking-service.store') }}" method="POST" id="universalBookingServiceForm">
                    @csrf

                    <!-- Member Identity Summary -->
                    <div class="cs-lux-card mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <div class="fw-semibold" style="color: #F5F5F7; font-size: 0.92rem;">{{ Auth::guard('customer')->user()->name }}</div>
                            <div class="font-monospace" style="color: #8E8E93; font-size: 0.78rem;">
                                {{ Auth::guard('customer')->user()->phone ?? '-' }} &middot; {{ Auth::guard('customer')->user()->email }}
                            </div>
                        </div>
                        <span class="cs-lux-pill {{ Auth::guard('customer')->user()->isVip() ? 'is-gold' : '' }} mb-0">
                            {{ Auth::guard('customer')->user()->isVip() ? 'VIP CLIENT' : 'REGULAR MEMBER' }}
                        </span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="cs-lux-label" for="bookingServiceCarSelect">MODEL SUPERCAR <span class="req">*</span></label>
                            <select name="kendaraan_id" id="bookingServiceCarSelect" class="form-select cs-lux-input" required>
                                <option value="">Pilih model supercar</option>
                                @if(isset($menuCars) && count($menuCars) > 0)
                                    @php $groupedCars = $menuCars->groupBy('brand'); @endphp
                                    @foreach($groupedCars as $brandName => $carsInBrand)
                                        <optgroup label="{{ strtoupper($brandName) }}">
                                            @foreach($carsInBrand as $cItem)
                                                <option value="{{ $cItem->id }}" {{ old('kendaraan_id') == $cItem->id ? 'selected' : '' }}>
                                                    {{ $cItem->brand }} {{ $cItem->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label class="cs-lux-label" for="bookingServicePlate">NOMOR PLAT POLISI <span class="req">*</span></label>
                            <input type="text" name="police_number" id="bookingServicePlate" class="form-control cs-lux-input text-uppercase" required placeholder="B 1234 RFS" value="{{ old('police_number') }}">
                        </div>

                        <div class="col-12">
                            <label class="cs-lux-label" for="bookingServiceJenisSelect">PAKET SERVIS / PERAWATAN <span class="req">*</span></label>
                            <select name="jenis_service_id" id="bookingServiceJenisSelect" class="form-select cs-lux-input" required>
                                <option value="">Pilih layanan servis</option>
                                @if(isset($globalJenisServices) && count($globalJenisServices) > 0)
                                    @foreach($globalJenisServices as $js)
                                        <option value="{{ $js->id }}" {{ old('jenis_service_id') == $js->id ? 'selected' : '' }}>
                                            {{ $js->name }} @if(!empty($js->category)) · {{ $js->category }} @endif @if($js->estimated_cost > 0) — Est. Rp {{ number_format($js->estimated_cost, 0, ',', '.') }} @endif
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label" for="bookingServiceDate">TANGGAL KEDATANGAN <span class="req">*</span></label>
                            <input type="date" name="schedule_date" id="bookingServiceDate" class="form-control cs-lux-input" required min="{{ date('Y-m-d') }}" value="{{ old('schedule_date', date('Y-m-d', strtotime('+1 day'))) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="cs-lux-label" for="bookingServiceTime">JAM KEDATANGAN <span class="req">*</span></label>
                            <select name="schedule_time" id="bookingServiceTime" class="form-select cs-lux-input" required>
                                <option value="">Pilih jam slot</option>
                                <option value="09:00" {{ old('schedule_time', '09:00') == '09:00' ? 'selected' : '' }}>09:00 WIB</option>
                                <option value="11:00" {{ old('schedule_time') == '11:00' ? 'selected' : '' }}>11:00 WIB</option>
                                <option value="14:00" {{ old('schedule_time') == '14:00' ? 'selected' : '' }}>14:00 WIB</option>
                                <option value="16:00" {{ old('schedule_time') == '16:00' ? 'selected' : '' }}>16:00 WIB</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="cs-lux-label" for="bookingServiceComplaint">KELUHAN / CATATAN UNIT (OPSIONAL)</label>
                            <textarea name="complaint" id="bookingServiceComplaint" class="form-control cs-lux-input" rows="2" placeholder="Contoh: Pemeriksaan rutin, bunyi kaki-kaki, atau kebutuhan khusus lainnya">{{ old('complaint') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-1">
                        <button type="submit" class="cs-lux-btn-primary">
                            KONFIRMASI BOOKING SERVIS
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endauth
