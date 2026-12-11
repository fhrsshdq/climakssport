@extends('admin.layout')

@section('title', 'Detail Transaksi')

@section('content')
<div class="card col-lg-9 mx-auto">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt me-2 text-danger"></i> Detail Transaksi #{{ $transaksi->invoice_number ?? 'INV-'.$transaksi->id }}</h5>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6 class="text-muted text-uppercase font-monospace">Informasi Customer</h6>
                <div class="p-3 bg-light rounded border">
                    <span class="fw-bold d-block fs-6 text-dark">{{ $transaksi->customer->name ?? 'Guest' }}</span>
                    <small class="text-muted d-block"><i class="bi bi-envelope me-1"></i> {{ $transaksi->customer->email ?? '-' }}</small>
                    <small class="text-muted d-block"><i class="bi bi-telephone me-1"></i> {{ $transaksi->customer->phone ?? '-' }}</small>
                </div>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <h6 class="text-muted text-uppercase font-monospace">Informasi Pembayaran</h6>
                <div class="p-3 bg-light rounded border">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Tanggal:</span>
                        <span class="fw-semibold">{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Metode:</span>
                        <span class="fw-semibold">{{ $transaksi->payment_method ?? 'Transfer Bank' }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Status:</span>
                        @if($transaksi->status === 'Lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($transaksi->status === 'DP 10% (Reserved)')
                            <span class="badge bg-warning text-dark">DP 10% (Reserved)</span>
                        @elseif(in_array($transaksi->status, ['Menunggu Verifikasi', 'Menunggu Verifikasi Admin'], true))
                            <span class="badge" style="background-color: rgba(245, 158, 11, 0.16); color: #b45309; border: 1px solid rgba(245, 158, 11, 0.4);">{{ $transaksi->status }}</span>
                        @elseif($transaksi->status === 'Dibatalkan')
                            <span class="badge bg-danger">Dibatalkan</span>
                        @else
                            <span class="badge bg-secondary">{{ $transaksi->status ?: 'Pending' }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @php
            $showCar = $transaksi->isCarTransaction() ? $transaksi->resolveKendaraan() : null;
            $showPurchaseType = $transaksi->isCarTransaction() ? $transaksi->resolvePurchaseType() : null;
            $showOtr = $showCar ? (float) ($showCar->price ?? 0) : 0;
            $showRemaining90 = ($showPurchaseType === 'booking_fee' && $showOtr > 0)
                ? max(0, round($showOtr - (float) ($transaksi->total_amount ?? 0)))
                : 0;
            $refDpInvoice = null;
            if ($showPurchaseType === 'settlement_90' && preg_match('/#?(INV-CAR-[A-Z0-9-]+)/i', (string) ($transaksi->notes ?? ''), $refMatch)) {
                $refDpInvoice = \App\Models\Transaksi::where('invoice_number', $refMatch[1])->first();
            }
        @endphp

        @if($transaksi->isCarTransaction() && $showCar)
            <div class="mb-4 p-3 rounded border" style="background: {{ $showPurchaseType === 'booking_fee' ? '#fffbeb' : '#f0fdf4' }}; border-color: {{ $showPurchaseType === 'booking_fee' ? '#fde68a' : '#bbf7d0' }} !important;">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <small class="text-uppercase font-monospace fw-bold d-block" style="font-size: 0.7rem; color: {{ $showPurchaseType === 'booking_fee' ? '#b45309' : '#15803d' }};">
                            {{ $transaksi->purchase_scheme_label }} &bull; Status Unit: {{ $showCar->status ?? 'Ready Stock' }}
                        </small>
                        <div class="fw-bold text-dark fs-6">{{ \App\Models\Transaksi::formatVehicleName($showCar) }} {{ $showCar->year ? '(' . $showCar->year . ')' : '' }}</div>
                        @if($showPurchaseType === 'booking_fee' && $showOtr > 0)
                            <div class="small text-muted mt-1">
                                Harga OTR: <strong class="text-dark">Rp {{ number_format($showOtr, 0, ',', '.') }}</strong>
                                &bull; DP 10%: <strong class="text-dark">Rp {{ number_format($transaksi->total_amount ?? 0, 0, ',', '.') }}</strong>
                                &bull; Sisa Tagihan 90%: <strong class="text-danger">Rp {{ number_format($showRemaining90, 0, ',', '.') }}</strong>
                            </div>
                        @elseif($showPurchaseType === 'settlement_90' && $refDpInvoice)
                            <div class="small text-muted mt-1">
                                Referensi Invoice DP 10% sebelumnya:
                                <a href="{{ route('admin.transaksi.show', $refDpInvoice->id) }}" class="fw-bold text-decoration-none font-monospace">#{{ $refDpInvoice->invoice_number }}</a>
                                (Rp {{ number_format($refDpInvoice->total_amount ?? 0, 0, ',', '.') }})
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Sales Executive Pendamping (untuk Transaksi Unit / Showroom) -->
        @if($transaksi->sales || $transaksi->isCarTransaction())
            <div class="mb-4 p-3 rounded border d-flex flex-wrap align-items-center justify-content-between gap-3" style="background: #f8fafc;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-dark text-warning flex-shrink-0" style="width: 42px; height: 42px;">
                        <i class="bi bi-person-badge-fill fs-5"></i>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase font-monospace d-block" style="font-size: 0.7rem; letter-spacing: 0.08em;">Sales Executive Pendamping</small>
                        @if($transaksi->sales)
                            <span class="fw-bold text-dark fs-6">{{ $transaksi->sales->name }}</span>
                            @if($transaksi->sales->is_active)
                                <span class="badge bg-success-subtle text-success ms-1" style="font-size: 0.66rem;">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary ms-1" style="font-size: 0.66rem;">Nonaktif</span>
                            @endif
                            <div class="small text-muted font-monospace mt-0.5">
                                <i class="bi bi-whatsapp text-success me-1"></i>{{ $transaksi->sales->whatsapp ?: ($transaksi->sales->phone ?: '-') }}
                                @if($transaksi->sales->phone && $transaksi->sales->whatsapp && $transaksi->sales->phone !== $transaksi->sales->whatsapp)
                                    &bull; <i class="bi bi-telephone me-1"></i>{{ $transaksi->sales->phone }}
                                @endif
                            </div>
                        @else
                            <span class="text-muted fst-italic small">Belum ada Sales Executive ditugaskan</span>
                        @endif
                    </div>
                </div>
                @if($transaksi->sales && $transaksi->sales->whatsapp_number)
                    <a href="https://wa.me/{{ $transaksi->sales->whatsapp_number }}" target="_blank" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-whatsapp me-1"></i> Chat Sales
                    </a>
                @endif
            </div>
        @endif

        <!-- Bukti Pembayaran Customer & Tombol Verifikasi Cepat -->
        @php
            $proofUrl = $transaksi->payment_proof_url;
            $proofIsPdf = $proofUrl && str_ends_with(strtolower(parse_url($proofUrl, PHP_URL_PATH) ?? ''), '.pdf');
            $isAwaitingVerification = in_array($transaksi->status, ['Menunggu Verifikasi Admin', 'Menunggu Verifikasi', 'Pending'], true);
            $approveTargetStatus = ($showPurchaseType === 'booking_fee') ? 'DP 10% (Reserved)' : 'Lunas';
        @endphp

        @if($proofUrl || $isAwaitingVerification)
            <div id="bukti-pembayaran" class="mb-4 p-3.5 rounded border" style="background: #ffffff; border-color: #e2e8f0 !important;">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                    <div>
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-check-fill text-primary me-1.5"></i>Bukti Pembayaran Customer</h6>
                        <small class="text-muted">Periksa bukti transfer sebelum menyetujui transaksi ini.</small>
                    </div>
                    @if($isAwaitingVerification)
                        <form action="{{ route('admin.transaksi.update', $transaksi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Verifikasi & setujui pembayaran ini menjadi {{ $approveTargetStatus }}?');">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ $approveTargetStatus }}">
                            <button type="submit" class="btn btn-success btn-sm fw-bold px-3 py-2 shadow-sm">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Verifikasi &amp; Setujui Pembayaran ({{ $approveTargetStatus }})
                            </button>
                        </form>
                    @endif
                </div>

                @if($proofUrl)
                    @if($proofIsPdf)
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 rounded bg-light border">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-3"></i>
                                <div>
                                    <div class="fw-semibold text-dark small">Dokumen Bukti Transfer (PDF)</div>
                                    <div class="text-muted font-monospace" style="font-size: 0.72rem;">{{ basename($transaksi->payment_proof) }}</div>
                                </div>
                            </div>
                            <a href="{{ $proofUrl }}" target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm fw-semibold">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Buka / Unduh PDF
                            </a>
                        </div>
                    @else
                        <div class="text-center p-2 rounded bg-light border">
                            <a href="{{ $proofUrl }}" target="_blank" rel="noopener" title="Klik untuk melihat gambar ukuran penuh">
                                <img src="{{ $proofUrl }}" alt="Bukti Pembayaran #{{ $transaksi->invoice_number }}" class="img-fluid rounded shadow-sm" style="max-height: 360px; object-fit: contain;">
                            </a>
                            <div class="mt-2">
                                <a href="{{ $proofUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-arrows-fullscreen me-1"></i>Lihat Ukuran Penuh
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="text-muted small fst-italic py-2">
                        <i class="bi bi-info-circle me-1"></i>Belum ada file bukti pembayaran terlampir pada transaksi ini.
                    </div>
                @endif
            </div>
        @endif

        <!-- Form Update Status -->
        <form action="{{ route('admin.transaksi.update', $transaksi->id) }}" method="POST" class="row g-2 mb-4 align-items-center bg-light p-3 rounded border">
            @csrf
            @method('PUT')
            <div class="col-md-4">
                <label class="form-label fw-bold mb-0">Ubah Status Transaksi:</label>
            </div>
            <div class="col-md-5">
                <select name="status" class="form-select">
                    <option value="Menunggu Verifikasi Admin" {{ in_array($transaksi->status, ['Menunggu Verifikasi Admin', 'Menunggu Verifikasi', 'Pending']) ? 'selected' : '' }}>Menunggu Verifikasi Admin</option>
                    @if($showPurchaseType === 'booking_fee')
                        <option value="DP 10% (Reserved)" {{ $transaksi->status === 'DP 10% (Reserved)' ? 'selected' : '' }}>DP 10% (Reserved) — Verifikasi DP &amp; Tandai Unit Reserved</option>
                    @else
                        <option value="Lunas" {{ $transaksi->status === 'Lunas' ? 'selected' : '' }}>Lunas{{ $transaksi->isCarTransaction() ? ' — Verifikasi & Tandai Unit Sold' : '' }}</option>
                    @endif
                    <option value="Dibatalkan" {{ $transaksi->status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary-red w-100">Update Status</button>
            </div>
        </form>

        @if($transaksi->bookingService)
            <div class="alert alert-dark bg-dark text-white border-secondary mb-4 p-3 rounded">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <span class="badge bg-danger text-uppercase mb-1">Terkait Booking Service Clinic</span>
                        <h6 class="fw-bold mb-0 text-white">
                            <i class="bi bi-car-front-fill text-danger me-2"></i>{{ $transaksi->bookingService->vehicle_display_name }} 
                            <span class="badge bg-secondary ms-2">{{ $transaksi->bookingService->police_number }}</span>
                        </h6>
                    </div>
                    <div class="text-end">
                        <small class="text-white-50 d-block">Jadwal Masuk Bengkel:</small>
                        <span class="fw-bold text-light">
                            <i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($transaksi->bookingService->schedule_date)->format('d M Y') }} &bull; {{ $transaksi->bookingService->schedule_time }} WIB
                        </span>
                    </div>
                </div>
                @if($transaksi->bookingService->complaint)
                    <div class="mt-2 pt-2 border-top border-secondary small text-light">
                        <span class="text-white-50">Keluhan:</span> "{{ $transaksi->bookingService->complaint }}"
                    </div>
                @endif
            </div>
        @endif

        <h6 class="text-muted text-uppercase font-monospace mb-2">Item Pembelian / Layanan</h6>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Item / Layanan</th>
                        <th style="width: 120px;" class="text-center">Jumlah</th>
                        <th style="width: 160px;" class="text-end">Harga Satuan</th>
                        <th style="width: 180px;" class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi->details ?? [] as $detail)
                        <tr>
                            <td>
                                @if($detail->jenisService || $detail->item_name)
                                    <span class="fw-bold d-block text-dark"><i class="bi bi-tools text-danger me-1"></i> {{ $detail->item_display_name }}</span>
                                    <small class="text-muted">Layanan Perawatan &amp; Servis Supercar</small>
                                @elseif($detail->sparepart)
                                    <span class="fw-bold d-block text-dark"><i class="bi bi-gear text-primary me-1"></i> {{ $detail->sparepart->name }}</span>
                                    <small class="text-muted">SKU: {{ $detail->sparepart->sku }}</small>
                                @else
                                    <span class="fw-bold d-block text-dark">{{ $detail->item_display_name }}</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $detail->quantity ?? $detail->qty ?? 1 }}</td>
                            <td class="text-end">Rp {{ number_format($detail->unit_price ?? $detail->price ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($detail->subtotal ?? (($detail->unit_price ?? $detail->price ?? 0) * ($detail->quantity ?? $detail->qty ?? 1)), 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        @if(!empty($transaksi->notes))
                            <tr>
                                <td>
                                    <span class="fw-bold d-block text-dark"><i class="bi bi-car-front-fill text-danger me-1"></i> {{ $transaksi->notes }}</span>
                                    <small class="text-muted">Transaksi Resmi Climax Sport Showroom</small>
                                </td>
                                <td class="text-center">1</td>
                                <td class="text-end">Rp {{ number_format($transaksi->total_amount ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($transaksi->total_amount ?? 0, 0, ',', '.') }}</td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="4" class="text-center text-muted">Detail item tidak ditemukan.</td>
                            </tr>
                        @endif
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end text-uppercase">Total Pembayaran:</th>
                        <th class="text-end text-danger fs-5">Rp {{ number_format($transaksi->total_amount ?? $transaksi->total_price ?? 0, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
