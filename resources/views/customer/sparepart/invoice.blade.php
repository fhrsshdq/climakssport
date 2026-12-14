@extends('customer.layout')

@section('title', 'Invoice Sparepart #' . $transaksi->invoice_number . ' - CLIMAX SPORT')

@section('content')
@php
    $escrowMap = [
        'Transfer Bank BCA Priority'    => 'BCA Priority 8800-1234-5678',
        'Mandiri Private Banking VA'    => 'Mandiri VA 8890-8100-9900-1234',
        'Escrow Climax Sport Showroom'  => 'Danamon Escrow 0221-8899-7766',
        'QRIS Climax Sport'             => 'QRIS NMID: ID10260088991234',
    ];
    $escrowLabel = $escrowMap[$transaksi->payment_method] ?? 'BCA 8800-1234-5678';
    $proofUrl = $transaksi->payment_proof_url;
    $proofIsPdf = $proofUrl && str_ends_with(strtolower(parse_url($proofUrl, PHP_URL_PATH) ?? ''), '.pdf');
    $canUploadProof = !in_array($transaksi->status, ['Lunas', 'Dibatalkan'], true);
    $notesParts = array_values(array_filter(array_map('trim', explode('|', (string) ($transaksi->notes ?? '')))));
@endphp

<style>
    .navbar, header {
        background: #09090b !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .sp-inv-page {
        background: #070709;
        min-height: 92vh;
        padding-top: 126px;
        padding-bottom: 72px;
        color: #f8fafc;
    }
    .sp-inv-card {
        background: #101014;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65);
    }
    .sp-inv-header {
        background: linear-gradient(135deg, #16161c 0%, #0b0b0f 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 28px 32px;
    }
    .sp-inv-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        padding: 18px 20px;
    }
    @media print {
        .navbar, header, footer, .no-print {
            display: none !important;
        }
        body, .sp-inv-page {
            background: #ffffff !important;
            color: #0f172a !important;
            padding-top: 0 !important;
        }
        .sp-inv-card, .sp-inv-header, .sp-inv-box {
            background: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
            box-shadow: none !important;
        }
        .text-white, .text-white-50 {
            color: #0f172a !important;
        }
    }
</style>

<div class="sp-inv-page">
    <div class="container" style="max-width: 840px;">

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 mb-4 no-print" style="background: rgba(16,185,129,0.14); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.35) !important;">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-4 no-print" style="background: rgba(239,68,68,0.14); color: #fca5a5; border: 1px solid rgba(239,68,68,0.35) !important;">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <div class="sp-inv-card">

            <!-- Header -->
            <div class="sp-inv-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="font-monospace text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.2em; color: #C8A96E;">
                        CLIMAX SPORT &bull; OFFICIAL SPAREPART ORDER INVOICE
                    </div>
                    <h3 class="mb-0 fw-bold font-monospace text-white">#{{ $transaksi->invoice_number }}</h3>
                </div>
                <div>
                    @if($transaksi->status === 'Lunas')
                        <span class="badge rounded-pill px-3 py-2 font-monospace" style="background: rgba(16, 185, 129, 0.16); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.45); font-size: 0.78rem;">
                            <i class="fa-solid fa-circle-check me-1"></i> LUNAS / VERIFIED
                        </span>
                    @elseif(in_array($transaksi->status, ['Menunggu Verifikasi', 'Menunggu Verifikasi Admin'], true))
                        <span class="badge rounded-pill px-3 py-2 font-monospace" style="background: rgba(245, 158, 11, 0.15); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.42); font-size: 0.78rem;">
                            <i class="fa-solid fa-hourglass-half me-1"></i> MENUNGGU VERIFIKASI ADMIN
                        </span>
                    @elseif($transaksi->status === 'Dibatalkan')
                        <span class="badge rounded-pill px-3 py-2 font-monospace" style="background: rgba(239, 68, 68, 0.16); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.45); font-size: 0.78rem;">
                            <i class="fa-solid fa-circle-xmark me-1"></i> DIBATALKAN
                        </span>
                    @else
                        <span class="badge rounded-pill px-3 py-2 font-monospace" style="background: rgba(245, 158, 11, 0.15); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.42); font-size: 0.78rem;">
                            <i class="fa-solid fa-clock me-1"></i> MENUNGGU PEMBAYARAN
                        </span>
                    @endif
                </div>
            </div>

            <!-- Body -->
            <div class="p-4 p-md-5">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="sp-inv-box h-100">
                            <div class="font-monospace text-uppercase text-white-50 mb-2" style="font-size: 0.66rem; letter-spacing: 0.14em;">DITAGIHKAN KEPADA</div>
                            <div class="fw-bold text-white fs-6">{{ $transaksi->customer->name ?? 'Customer' }}</div>
                            <div class="small text-white-50 mt-1"><i class="fa-brands fa-whatsapp text-success me-1"></i> {{ $transaksi->customer->phone ?? '-' }}</div>
                            <div class="small text-white-50"><i class="fa-regular fa-envelope me-1"></i> {{ $transaksi->customer->email ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sp-inv-box h-100">
                            <div class="font-monospace text-uppercase text-white-50 mb-2" style="font-size: 0.66rem; letter-spacing: 0.14em;">INFORMASI TRANSAKSI</div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-white-50">Tanggal Invoice</span>
                                <span class="text-white fw-semibold">{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-white-50">Metode Pembayaran</span>
                                <span class="text-white fw-semibold">{{ $transaksi->payment_method }}</span>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-white-50">Rekening Escrow</span>
                                <span class="font-monospace" style="color: #C8A96E;">{{ $escrowLabel }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Itemized Sparepart Table -->
                @if($transaksi->details && $transaksi->details->isNotEmpty())
                    <div class="sp-inv-box mb-4">
                        <div class="font-monospace text-uppercase text-white-50 mb-3" style="font-size: 0.66rem; letter-spacing: 0.14em;">ITEM SPAREPART DIPESAN</div>
                        <div class="table-responsive">
                            <table class="table table-dark table-borderless align-middle mb-0" style="--bs-table-bg: transparent;">
                                <thead>
                                    <tr class="text-white-50 font-monospace text-uppercase" style="font-size: 0.68rem; border-bottom: 1px solid rgba(255,255,255,0.08);">
                                        <th>Produk</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksi->details as $dt)
                                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                            <td>
                                                @if($dt->sparepart && $dt->sparepart->kategori)
                                                    <span class="badge font-monospace text-uppercase mb-1" style="background: rgba(200,169,110,0.14); color: #C8A96E; border: 1px solid rgba(200,169,110,0.35); font-size: 0.6rem;">
                                                        {{ $dt->sparepart->kategori->name }}
                                                    </span>
                                                @endif
                                                <div class="fw-semibold text-white">{{ $dt->item_display_name }}</div>
                                                @if($dt->sparepart && $dt->sparepart->sku)
                                                    <div class="font-monospace text-white-50" style="font-size: 0.72rem;">SKU: {{ $dt->sparepart->sku }}</div>
                                                @endif
                                            </td>
                                            <td class="text-center font-monospace text-white">{{ $dt->quantity ?? 1 }}</td>
                                            <td class="text-end font-monospace text-white-50">Rp {{ number_format($dt->unit_price ?? 0, 0, ',', '.') }}</td>
                                            <td class="text-end font-monospace fw-bold" style="color: #C8A96E;">Rp {{ number_format($dt->subtotal ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Rincian Pemenuhan & Catatan Pesanan -->
                <div class="sp-inv-box mb-4">
                    <div class="font-monospace text-uppercase text-white-50 mb-2" style="font-size: 0.66rem; letter-spacing: 0.14em;">DETAIL PEMENUHAN, KENDARAAN &amp; CATATAN</div>
                    @if(!empty($notesParts))
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-1.5 small text-white">
                            @foreach($notesParts as $part)
                                <li><i class="fa-solid fa-chevron-right me-2" style="font-size: 0.62rem; color: #C8A96E;"></i>{{ $part }}</li>
                            @endforeach
                        </ul>
                    @else
                        <div class="fw-semibold text-white">Pembelian Sparepart Resmi CLIMAX SPORT</div>
                    @endif
                </div>

                <!-- Total Amount Banner -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-4 rounded-4 mb-4" style="background: linear-gradient(135deg, rgba(200,169,110,0.14) 0%, rgba(255,255,255,0.03) 100%); border: 1px solid rgba(200,169,110,0.35);">
                    <div>
                        <div class="font-monospace text-uppercase text-white-50" style="font-size: 0.68rem; letter-spacing: 0.14em;">TOTAL TAGIHAN PEMBAYARAN</div>
                        <div class="small text-white-50">a.n. PT Climax Sport Indonesia</div>
                    </div>
                    <div class="fw-bold font-monospace fs-3" style="color: #C8A96E;">
                        Rp {{ number_format($transaksi->total_amount ?? 0, 0, ',', '.') }}
                    </div>
                </div>

                <!-- Bukti Pembayaran & Upload Form -->
                <div class="sp-inv-box mb-4 no-print">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div class="font-monospace text-uppercase text-white-50" style="font-size: 0.66rem; letter-spacing: 0.14em;">
                            <i class="fa-solid fa-receipt me-1" style="color: #C8A96E;"></i>BUKTI PEMBAYARAN
                        </div>
                        @if($proofUrl)
                            <span class="badge font-monospace" style="background: rgba(16,185,129,0.14); color: #34d399; border: 1px solid rgba(16,185,129,0.35); font-size: 0.65rem;">
                                <i class="fa-solid fa-check me-1"></i>TERLAMPIR
                            </span>
                        @endif
                    </div>

                    @if($proofUrl)
                        @if($proofIsPdf)
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 rounded-3 mb-3" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-file-pdf text-danger fs-4"></i>
                                    <span class="small text-white font-monospace">{{ basename($transaksi->payment_proof) }}</span>
                                </div>
                                <a href="{{ $proofUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light font-monospace" style="font-size: 0.72rem;">Buka PDF</a>
                            </div>
                        @else
                            <div class="text-center p-2 rounded-3 mb-3" style="background: #070709; border: 1px solid rgba(255,255,255,0.08);">
                                <a href="{{ $proofUrl }}" target="_blank" rel="noopener">
                                    <img src="{{ $proofUrl }}" alt="Bukti Pembayaran #{{ $transaksi->invoice_number }}" class="img-fluid rounded-2" style="max-height: 260px; object-fit: contain;">
                                </a>
                            </div>
                        @endif
                    @endif

                    @if($canUploadProof)
                        <form action="{{ route('sparepart.invoice.upload-proof', $transaksi->invoice_number) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label class="small text-white-50 mb-1.5 d-block">
                                {{ $proofUrl ? 'Perbarui Bukti Pembayaran (jika diperlukan):' : 'Unggah Bukti Pembayaran (JPG / PNG / WebP / PDF):' }}
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="file" name="payment_proof" class="form-control bg-dark text-white border-secondary" accept="image/*,.pdf" required>
                                <button type="submit" class="btn font-monospace fw-bold px-3" style="background: #C8A96E; color: #09090b;">
                                    <i class="fa-solid fa-upload me-1"></i>Kirim Bukti
                                </button>
                            </div>
                        </form>
                    @endif
                </div>

                <!-- Actions -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 no-print">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('sparepart.index') }}" class="btn btn-outline-light btn-sm font-monospace px-3 py-2" style="border-radius: 8px;">
                            &larr; Kembali ke Sparepart
                        </a>
                        <a href="{{ route('customer.profile') }}" class="btn btn-outline-secondary btn-sm font-monospace px-3 py-2 text-white" style="border-radius: 8px;">
                            Profil Saya
                        </a>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode('Halo Climax Sport, saya ingin konfirmasi Invoice Sparepart #' . $transaksi->invoice_number . ' (Rp ' . number_format($transaksi->total_amount ?? 0, 0, ',', '.') . ').') }}"
                           target="_blank"
                           rel="noopener"
                           class="btn btn-outline-success btn-sm font-monospace px-3 py-2" style="border-radius: 8px;">
                            <i class="fa-brands fa-whatsapp me-1"></i>Hubungi Admin
                        </a>
                        <button type="button" onclick="window.print()" class="btn btn-light btn-sm font-monospace fw-bold px-3 py-2" style="border-radius: 8px; color: #09090b;">
                            <i class="fa-solid fa-print me-1"></i>Cetak / PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
