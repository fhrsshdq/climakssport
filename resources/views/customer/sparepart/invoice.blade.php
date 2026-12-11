@extends('customer.layout')

@section('title', 'Invoice Pembayaran #' . $transaksi->invoice_number . ' - CLIMAX SPORT')

@section('content')
<style>
    .navbar, header {
        background: #09090b !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    @media print {
        .navbar, header, footer, .no-print {
            display: none !important;
        }
        body {
            background: #ffffff !important;
        }
    }
</style>

<div style="background: #f8fafc; min-height: 85vh; padding-top: 132px; padding-bottom: 64px;">
    <div class="container" style="max-width: 780px;">
        <div class="card border rounded-4 bg-white shadow-sm overflow-hidden" style="border-color: #e2e8f0 !important;">
            <!-- Header -->
            <div class="p-4 bg-dark text-white d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="text-uppercase small text-white-50 fw-bold" style="letter-spacing: 0.08em;">Invoice Pembayaran Sparepart</div>
                    <h4 class="mb-0 fw-bold font-monospace">#{{ $transaksi->invoice_number }}</h4>
                </div>
                <div class="text-end">
                    @if($transaksi->status === 'Lunas')
                        <span class="badge bg-success px-3 py-2 fs-6">LUNAS</span>
                    @elseif($transaksi->status === 'Dibatalkan')
                        <span class="badge bg-danger px-3 py-2 fs-6">DIBATALKAN</span>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2 fs-6">MENUNGGU PEMBAYARAN</span>
                    @endif
                </div>
            </div>

            <!-- Body -->
            <div class="p-4">
                <div class="row g-3 mb-4 pb-3 border-bottom" style="border-color: #f1f5f9 !important;">
                    <div class="col-sm-6">
                        <div class="small text-muted mb-1">Ditagihkan Kepada:</div>
                        <div class="fw-bold text-dark">{{ $transaksi->customer->name ?? '-' }}</div>
                        <div class="small text-muted">{{ $transaksi->customer->phone ?? '-' }}</div>
                        <div class="small text-muted">{{ $transaksi->customer->email ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <div class="small text-muted mb-1">Tanggal Invoice:</div>
                        <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d M Y, H:i') }} WIB</div>
                        <div class="small text-muted mt-1">Metode: <strong>{{ $transaksi->payment_method }}</strong></div>
                    </div>
                </div>

                <!-- Item Detail -->
                <div class="p-3 rounded-3 bg-light border mb-4" style="border-color: #e2e8f0 !important;">
                    <div class="small text-muted fw-semibold mb-1">Rincian Pesanan:</div>
                    <div class="fw-bold text-dark fs-6">{{ $transaksi->notes ?: 'Pembelian Sparepart CLIMAX SPORT' }}</div>
                </div>

                <!-- Total -->
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-4" style="background: #0f172a; color: #ffffff;">
                    <span class="fw-semibold">Total Pembayaran</span>
                    <span class="fw-bold fs-4 font-monospace">Rp {{ number_format($transaksi->total_amount ?? 0, 0, ',', '.') }}</span>
                </div>

                <!-- Payment Instructions -->
                <div class="alert alert-light border small text-secondary mb-4" style="border-color: #e2e8f0 !important;">
                    <strong class="text-dark d-block mb-1"><i class="fa-solid fa-circle-info me-1"></i> Instruksi Pembayaran:</strong>
                    Silakan selesaikan pembayaran sesuai metode <strong>{{ $transaksi->payment_method }}</strong> (Rekening BCA Showroom: <strong>8800-1234-5678</strong> a.n. <strong>PT Climax Sport Indonesia</strong>) dan tunjukkan nomor invoice <strong>#{{ $transaksi->invoice_number }}</strong> kepada admin kami.
                </div>

                <!-- Actions -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 no-print">
                    <a href="{{ route('sparepart.index') }}" class="btn btn-outline-secondary fw-semibold px-4">
                        &larr; Kembali ke Sparepart
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-dark fw-semibold px-4">
                        <i class="fa-solid fa-print me-2"></i> Cetak / Simpan PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
