@extends('customer.layout')

@section('title', 'Invoice Supercar #' . $transaksi->invoice_number . ' - CLIMAX SPORT')

@section('content')
<style>
    .navbar, header {
        background: #09090b !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .car-inv-page {
        background: #070709;
        min-height: 92vh;
        padding-top: 126px;
        padding-bottom: 72px;
        color: #f8fafc;
    }
    .car-inv-card {
        background: #101014;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65);
    }
    .car-inv-header {
        background: linear-gradient(135deg, #16161c 0%, #0b0b0f 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 28px 32px;
    }
    .car-inv-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        padding: 18px 20px;
    }
    .car-inv-pay-btn {
        background: #ffffff;
        color: #08080a;
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 0.85rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        border: none;
        border-radius: 999px;
        padding: 14px 26px;
        transition: all 0.25s ease;
    }
    .car-inv-pay-btn:hover {
        background: #e2e8f0;
        color: #08080a;
        transform: translateY(-2px);
    }
    @media print {
        .navbar, header, footer, .no-print {
            display: none !important;
        }
        body, .car-inv-page {
            background: #ffffff !important;
            color: #0f172a !important;
            padding-top: 0 !important;
        }
        .car-inv-card, .car-inv-header, .car-inv-box {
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

<div class="car-inv-page">
    <div class="container" style="max-width: 820px;">
        <div class="car-inv-card">

            <!-- Header -->
            <div class="car-inv-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="font-monospace text-uppercase mb-1" style="font-size: 0.68rem; letter-spacing: 0.2em; color: #94a3b8;">
                        CLIMAX SPORT &bull; OFFICIAL VEHICLE RESERVATION INVOICE
                    </div>
                    <h3 class="mb-0 fw-bold font-monospace text-white">#{{ $transaksi->invoice_number }}</h3>
                </div>
                <div>
                    @if($transaksi->status === 'Lunas')
                        <span class="badge rounded-pill px-3 py-2 font-monospace" style="background: rgba(16, 185, 129, 0.16); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.45); font-size: 0.78rem;">
                            <i class="fa-solid fa-circle-check me-1"></i> LUNAS / VERIFIED
                        </span>
                    @elseif($transaksi->status === 'DP 10% (Reserved)')
                        <span class="badge rounded-pill px-3 py-2 font-monospace" style="background: rgba(245, 158, 11, 0.18); color: #facc15; border: 1px solid rgba(245, 158, 11, 0.48); font-size: 0.78rem;">
                            <i class="fa-solid fa-bookmark me-1"></i> DP 10% (RESERVED)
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
                        <div class="car-inv-box h-100">
                            <div class="font-monospace text-uppercase text-white-50 mb-2" style="font-size: 0.66rem; letter-spacing: 0.14em;">DITAGIHKAN KEPADA</div>
                            <div class="fw-bold text-white fs-6">{{ $transaksi->customer->name ?? 'VIP Client' }}</div>
                            <div class="small text-white-50 mt-1"><i class="fa-brands fa-whatsapp text-success me-1"></i> {{ $transaksi->customer->phone ?? '-' }}</div>
                            <div class="small text-white-50"><i class="fa-regular fa-envelope me-1"></i> {{ $transaksi->customer->email ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="car-inv-box h-100">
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
                                <span class="text-white font-monospace">BCA 8800-1234-5678</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sales Executive Pendamping -->
                <div class="car-inv-box mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(250, 204, 21, 0.14); border: 1px solid rgba(250, 204, 21, 0.35);">
                            <i class="fa-solid fa-user-tie text-warning"></i>
                        </div>
                        <div>
                            <div class="font-monospace text-uppercase text-white-50" style="font-size: 0.64rem; letter-spacing: 0.14em;">SALES EXECUTIVE PENDAMPING</div>
                            <div class="fw-bold text-white">{{ $salesExecutiveName ?? 'Sales Executive Climax Sport' }}</div>
                            <div class="small text-white-50 font-monospace">
                                <i class="fa-brands fa-whatsapp text-success me-1"></i>{{ $salesWhatsappDisplay ?? config('services.whatsapp.local_number') }}
                            </div>
                        </div>
                    </div>
                    <a href="https://wa.me/{{ $salesWhatsappNumber ?? config('services.whatsapp.number') }}?text={{ urlencode('Halo ' . ($salesExecutiveName ?? 'Sales Executive Climax Sport') . ', saya ingin menanyakan progres Invoice #' . $transaksi->invoice_number . '.') }}"
                       target="_blank"
                       class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5 font-monospace no-print"
                       style="font-size: 0.74rem;">
                        <i class="fa-brands fa-whatsapp me-1"></i> Hubungi Sales
                    </a>
                </div>

                <!-- Order Details -->
                <div class="car-inv-box mb-4">
                    <div class="font-monospace text-uppercase text-white-50 mb-2" style="font-size: 0.66rem; letter-spacing: 0.14em;">RINCIAN RESERVASI / PEMBELIAN UNIT</div>
                    <div class="fw-semibold text-white" style="line-height: 1.6;">
                        {{ $transaksi->notes ?: 'Pembelian / Reservasi Unit Supercar CLIMAX SPORT' }}
                    </div>
                </div>

                <!-- Total Amount -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-4 rounded-4 mb-4" style="background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0.03) 100%); border: 1px solid rgba(255,255,255,0.16);">
                    <div>
                        <div class="font-monospace text-uppercase text-white-50" style="font-size: 0.68rem; letter-spacing: 0.14em;">TOTAL TAGIHAN PEMBAYARAN</div>
                        <small class="text-white-50">Tercatat otomatis pada sistem Data Transaksi Climax Sport</small>
                    </div>
                    <div class="fs-3 fw-bold font-monospace text-white">
                        Rp {{ number_format($transaksi->total_amount ?? 0, 0, ',', '.') }}
                    </div>
                </div>

                <!-- Payment Simulation Box -->
                @if($transaksi->status === 'Pending')
                    <div class="p-4 rounded-4 mb-4 no-print" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.3);">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <div class="fw-bold text-white mb-1">
                                    <i class="fa-solid fa-shield-halved text-success me-2"></i>Simulasi Pembayaran Instan
                                </div>
                                <div class="small text-white-50">
                                    Klik tombol di samping untuk mensimulasikan transfer/pembayaran berhasil. Status invoice akan langsung berubah menjadi <strong class="text-white">LUNAS</strong> di halaman ini maupun di Data Transaksi Admin.
                                </div>
                            </div>
                            <form action="{{ route('car.invoice.pay', $transaksi->invoice_number) }}" method="POST" class="flex-shrink-0">
                                @csrf
                                <button type="submit" class="car-inv-pay-btn d-inline-flex align-items-center gap-2">
                                    <i class="fa-solid fa-bolt"></i>
                                    <span>Simulasi Bayar Sekarang</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Status Pelunasan Sisa 90% jika Invoice ini adalah Booking Fee 10% yang sudah Terverifikasi -->
                @if(isset($kendaraan) && $kendaraan && ($purchaseType ?? null) === 'booking_fee' && in_array($transaksi->status, ['DP 10% (Reserved)', 'Lunas'], true) && !($carPaymentState['is_fully_paid'] ?? false))
                    <div class="p-4 rounded-4 mb-4 no-print" style="background: rgba(250, 204, 21, 0.08); border: 1px solid rgba(250, 204, 21, 0.35);">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <div class="fw-bold text-warning mb-1">
                                    <i class="fa-solid fa-crown me-2"></i>DP 10% (Reserved) Terverifikasi — Siap Pelunasan Sisa 90%
                                </div>
                                <div class="small text-white-50">
                                    Sisa tagihan unit setelah potongan Booking Fee 10%:
                                    <strong class="text-white font-monospace">Rp {{ number_format($carPaymentState['remaining_amount'] ?? 0, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <a href="{{ route('car.show', $kendaraan->id) }}?open_reserve=1" class="btn rounded-pill px-4 py-2 small fw-bold" style="background: linear-gradient(135deg, #facc15, #eab308); color: #09090b;">
                                <i class="fa-solid fa-circle-check me-1"></i> Lunasi Sisa 90%
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Footer Actions -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top no-print" style="border-color: rgba(255,255,255,0.08) !important;">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('home') }}" class="btn btn-outline-light rounded-pill px-3 py-2 small fw-semibold" style="border-color: rgba(255,255,255,0.2);">
                            <i class="fa-solid fa-arrow-left me-1"></i> Showroom
                        </a>
                        @auth('customer')
                            <a href="{{ route('customer.profile', ['tab' => 'transactions']) }}" class="btn btn-outline-warning rounded-pill px-3 py-2 small fw-semibold">
                                <i class="fa-solid fa-file-invoice-dollar me-1"></i> Riwayat Transaksi
                            </a>
                        @endauth
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://wa.me/{{ $salesWhatsappNumber ?? config('services.whatsapp.number') }}?text={{ urlencode('Halo ' . ($salesExecutiveName ?? 'Climax Sport') . ', saya ingin mengonfirmasi Invoice #' . $transaksi->invoice_number . ' (' . $transaksi->notes . ') sebesar Rp ' . number_format($transaksi->total_amount ?? 0, 0, ',', '.')) }}"
                           target="_blank"
                           class="btn btn-success rounded-pill px-4 py-2 small fw-semibold">
                            <i class="fa-brands fa-whatsapp me-1"></i> Konfirmasi via WhatsApp
                        </a>
                        <button type="button" onclick="window.print()" class="btn btn-light rounded-pill px-4 py-2 small fw-bold text-dark">
                            <i class="fa-solid fa-print me-1"></i> Cetak / PDF
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
