@extends('admin.layout')

@section('title', 'Data Transaksi')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt me-2 text-danger"></i> Data Transaksi Penjualan</h5>
        <button type="button" class="btn btn-dark btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#addTransaksiModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
        </button>
    </div>

    <!-- Filter Tab Kategori Transaksi -->
    <div class="px-3 pt-3 pb-2 border-bottom bg-light bg-opacity-50">
        <ul class="nav nav-pills gap-2" role="tablist">
            <li class="nav-item">
                <a href="{{ route('admin.transaksi.index') }}"
                   class="nav-link btn-sm py-1 px-3 fw-semibold {{ ($category ?? 'all') === 'all' ? 'active bg-dark text-white' : 'text-dark bg-white border' }}"
                   style="font-size: 0.82rem;">
                    Semua
                    <span class="badge rounded-pill ms-1 {{ ($category ?? 'all') === 'all' ? 'bg-light text-dark' : 'bg-secondary bg-opacity-10 text-dark' }}">{{ $categoryCounts['all'] ?? $transaksis->total() }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.transaksi.index', ['category' => 'car']) }}"
                   class="nav-link btn-sm py-1 px-3 fw-semibold {{ ($category ?? 'all') === 'car' ? 'active bg-dark text-white' : 'text-dark bg-white border' }}"
                   style="font-size: 0.82rem;">
                    <i class="bi bi-car-front-fill me-1"></i>Supercar Unit
                    <span class="badge rounded-pill ms-1 {{ ($category ?? 'all') === 'car' ? 'bg-light text-dark' : 'bg-secondary bg-opacity-10 text-dark' }}">{{ $categoryCounts['car'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.transaksi.index', ['category' => 'service']) }}"
                   class="nav-link btn-sm py-1 px-3 fw-semibold {{ ($category ?? 'all') === 'service' ? 'active bg-primary text-white' : 'text-dark bg-white border' }}"
                   style="font-size: 0.82rem;">
                    <i class="bi bi-tools me-1"></i>Service Clinic
                    <span class="badge rounded-pill ms-1 {{ ($category ?? 'all') === 'service' ? 'bg-light text-primary' : 'bg-primary bg-opacity-10 text-primary' }}">{{ $categoryCounts['service'] ?? 0 }}</span>
                </a>
            </li>
            @if(($categoryCounts['sparepart'] ?? 0) > 0 || ($category ?? 'all') === 'sparepart')
                <li class="nav-item">
                    <a href="{{ route('admin.transaksi.index', ['category' => 'sparepart']) }}"
                       class="nav-link btn-sm py-1 px-3 fw-semibold {{ ($category ?? 'all') === 'sparepart' ? 'active text-dark' : 'text-dark bg-white border' }}"
                       style="font-size: 0.82rem; {{ ($category ?? 'all') === 'sparepart' ? 'background-color: #C8A96E;' : '' }}">
                        <i class="bi bi-box-seam-fill me-1"></i>Sparepart CBU
                        <span class="badge rounded-pill ms-1 bg-dark text-white">{{ $categoryCounts['sparepart'] ?? 0 }}</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 55px;">#</th>
                        <th>Kode Invoice</th>
                        <th>Customer</th>
                        <th>Item / Keterangan Transaksi</th>
                        <th>Tanggal &amp; Metode</th>
                        <th>Total Pembayaran</th>
                        <th>Status</th>
                        <th style="width: 140px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $item)
                        @php
                            $invStr = (string) ($item->invoice_number ?? '');
                            $notesStr = (string) ($item->notes ?? '');
                            $notesLower = strtolower($notesStr);

                            $isCarTx = $item->isCarTransaction();
                            $isSparepartTx = !$isCarTx && (
                                str_starts_with($invStr, 'INV-SP-')
                                || ($item->relationLoaded('details') && $item->details->whereNotNull('sparepart_id')->isNotEmpty())
                            );
                            $isServiceTx = !$isCarTx && !$isSparepartTx && (
                                !is_null($item->booking_service_id)
                                || str_starts_with($invStr, 'INV-SRV-')
                                || str_contains($notesLower, 'booking service')
                                || str_contains($notesLower, 'booking servis')
                                || str_contains($notesLower, 'servis')
                            );

                            $itemTitle = '';
                            $itemSubtext = '';

                            if ($isCarTx) {
                                $carObj = $item->kendaraan ?: $item->resolveKendaraan();
                                if ($carObj) {
                                    $itemTitle = \App\Models\Transaksi::formatVehicleName($carObj)
                                        . ($carObj->year ? ' (' . $carObj->year . ')' : '');
                                } elseif (str_contains($notesStr, '—')) {
                                    $afterDash = trim(explode('—', $notesStr, 2)[1]);
                                    $rawTitle = trim(explode('|', $afterDash, 2)[0]);
                                    $itemTitle = preg_replace('/\b([A-Za-z0-9-]+)\s+\1\b/i', '$1', $rawTitle);
                                } else {
                                    $rawTitle = $notesStr !== '' ? trim(explode('|', $notesStr, 2)[0]) : 'Unit Supercar CLIMAX SPORT';
                                    $itemTitle = preg_replace('/\b([A-Za-z0-9-]+)\s+\1\b/i', '$1', $rawTitle);
                                }
                                $pType = $item->resolvePurchaseType();
                                $itemSubtext = $item->purchase_scheme_label;
                                if ($pType === 'booking_fee' && $carObj && (float) ($carObj->price ?? 0) > 0) {
                                    $rem90 = max(0, round((float) $carObj->price - (float) ($item->total_amount ?? 0)));
                                    $itemSubtext .= ' • Sisa 90%: Rp ' . number_format($rem90, 0, ',', '.');
                                } elseif ($pType === 'settlement_90' && preg_match('/#?(INV-CAR-[A-Z0-9-]+)/i', $notesStr, $refM)) {
                                    $itemSubtext .= ' • Ref DP: #' . $refM[1];
                                }
                            } elseif ($isServiceTx) {
                                if ($item->bookingService) {
                                    $pkgName = $item->bookingService->jenisService->name ?? 'Konsultasi / Custom Service';
                                    $vehName = $item->bookingService->vehicle_display_name;
                                    $itemTitle = $pkgName . ' - ' . $vehName;
                                    $platePart = $item->bookingService->police_number ? ' (' . $item->bookingService->police_number . ')' : '';
                                    $itemSubtext = 'Otomatis dari Booking Service #' . $item->booking_service_id . $platePart;
                                } else {
                                    $itemTitle = $notesStr !== '' ? $notesStr : 'Layanan Service Clinic';
                                    $itemSubtext = $item->booking_service_id ? 'Booking Service #' . $item->booking_service_id : 'Service Clinic CLIMAX SPORT';
                                }
                            } elseif ($isSparepartTx) {
                                $partNames = $item->relationLoaded('details')
                                    ? $item->details->map(fn ($d) => $d->item_name ?: ($d->sparepart->name ?? null))->filter()->values()
                                    : collect();
                                if ($partNames->isNotEmpty()) {
                                    $itemTitle = $partNames->implode(', ');
                                    $itemSubtext = $notesStr !== '' ? \Illuminate\Support\Str::limit($notesStr, 90) : 'Pembelian Sparepart CBU';
                                } else {
                                    $itemTitle = $notesStr !== '' ? $notesStr : 'Sparepart CBU CLIMAX SPORT';
                                    $itemSubtext = 'Pembelian Sparepart CBU';
                                }
                            } else {
                                $itemTitle = $notesStr !== '' ? $notesStr : 'Transaksi CLIMAX SPORT';
                            }
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration + ($transaksis->currentPage() - 1) * $transaksis->perPage() }}</td>
                            <td class="text-nowrap">
                                <span class="font-monospace fw-bold text-dark d-block">#{{ $item->invoice_number ?? 'INV-'.$item->id }}</span>
                                @if($isCarTx)
                                    <span class="badge bg-dark text-white mt-1" style="font-size: 0.65rem;">
                                        <i class="bi bi-car-front-fill me-1"></i>Supercar Unit
                                    </span>
                                @elseif($isServiceTx)
                                    <span class="badge mt-1" style="font-size: 0.65rem; background-color: rgba(13, 110, 253, 0.12); color: #0a58ca; border: 1px solid rgba(13, 110, 253, 0.28);">
                                        <i class="bi bi-tools me-1"></i>Service Clinic
                                    </span>
                                @elseif($isSparepartTx)
                                    <span class="badge mt-1" style="font-size: 0.65rem; background-color: rgba(200, 169, 110, 0.18); color: #8a6d3b; border: 1px solid rgba(200, 169, 110, 0.45);">
                                        <i class="bi bi-box-seam-fill me-1"></i>Sparepart CBU
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 mt-1" style="font-size: 0.65rem;">
                                        Transaksi Umum
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $item->customer->name ?? '-' }}</span>
                                <small class="text-muted">{{ $item->customer->phone ?? $item->customer->email ?? '-' }}</small>
                            </td>
                            <td style="min-width: 240px; max-width: 380px;">
                                <div class="fw-semibold text-dark" style="font-size: 0.88rem; line-height: 1.35;">
                                    {{ $itemTitle }}
                                </div>
                                @if($itemSubtext)
                                    <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                        {{ $itemSubtext }}
                                    </div>
                                @endif
                                @if($item->sales)
                                    <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                        <i class="bi bi-person-badge text-dark me-1"></i>Sales: <strong class="text-dark">{{ $item->sales->name }}</strong>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="small text-dark"><i class="bi bi-calendar-event me-1 text-muted"></i>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, H:i') }}</div>
                                <small class="text-muted">{{ $item->payment_method ?? 'Transfer Bank' }}</small>
                            </td>
                            <td class="fw-bold text-danger font-monospace">Rp {{ number_format($item->total_price ?? $item->total_amount ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @php $txStatus = trim((string) $item->status); @endphp
                                @if($txStatus === 'Lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($txStatus === 'DP 10% (Reserved)')
                                    <span class="badge bg-warning text-dark">DP 10% (Reserved)</span>
                                @elseif(in_array($txStatus, ['Menunggu Verifikasi', 'Menunggu Verifikasi Admin'], true))
                                    <span class="badge" style="background-color: rgba(245, 158, 11, 0.16); color: #b45309; border: 1px solid rgba(245, 158, 11, 0.4);">{{ $txStatus }}</span>
                                @elseif($txStatus === 'Dibatalkan')
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @else
                                    <span class="badge bg-secondary">{{ $txStatus ?: 'Pending' }}</span>
                                @endif
                                @if(!empty($item->payment_proof))
                                    <a href="{{ route('admin.transaksi.show', $item->id) }}#bukti-pembayaran" class="d-block small text-decoration-none mt-1 fw-semibold" style="font-size: 0.7rem; color: #0a58ca;">
                                        <i class="bi bi-paperclip me-0.5"></i>Bukti Terlampir
                                    </a>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.transaksi.show', $item->id) }}" class="btn btn-sm btn-outline-info me-1">
                                    <i class="bi bi-eye-fill"></i> Detail
                                </a>
                                <form action="{{ route('admin.transaksi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transaksis->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $transaksis->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah Transaksi -->
<div class="modal fade" id="addTransaksiModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.transaksi.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-receipt me-2 text-danger"></i> Tambah Transaksi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Customer</label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->phone ?? $cust->email ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tautkan Booking Service (Opsional)</label>
                    <select name="booking_service_id" class="form-select">
                        <option value="">-- Tidak ditautkan --</option>
                        @foreach($bookings as $bk)
                            <option value="{{ $bk->id }}">#{{ $bk->id }} - {{ $bk->customer->name ?? '-' }} ({{ $bk->jenisService->name ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Total Pembayaran (Rp)</label>
                    <input type="number" name="total_amount" class="form-control" min="0" placeholder="Contoh: 5500000" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="BCA Virtual Account">BCA Virtual Account</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Tunai">Tunai</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Pending">Pending</option>
                            <option value="Lunas" selected>Lunas</option>
                            <option value="Dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Catatan (Opsional)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Catatan transaksi..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-dark fw-semibold">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>
@endsection
