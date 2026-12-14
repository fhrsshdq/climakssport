@extends('customer.layout')

@section('title', $sparepart->name . ' - Detail Sparepart CLIMAX SPORT')

@section('content')
@php
    $catTitle = strtoupper($sparepart->kategori->name ?? 'SPAREPART');
    $imgUrl = $sparepart->image ? asset('storage/' . $sparepart->image) : '';
    $stockQty = (int) ($sparepart->stock ?? 0);
    $buyPayload = [
        'id'       => $sparepart->id,
        'name'     => $sparepart->name,
        'category' => $catTitle,
        'sku'      => $sparepart->sku ?? '-',
        'price'    => (int) ($sparepart->price ?? 0),
        'stock'    => $stockQty,
    ];
    $waText = "Halo Climax Sport, saya ingin menanyakan detail produk sparepart {$sparepart->name} (SKU: " . ($sparepart->sku ?? '-') . ", Rp " . number_format($sparepart->price ?? 0, 0, ',', '.') . ').';
@endphp

<style>
    .navbar, header {
        background: #09090b !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .sp-detail-page {
        background: #f8fafc;
        min-height: 90vh;
        padding-top: 120px;
        padding-bottom: 64px;
    }
    .sp-detail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
        padding: 32px;
    }
    .sp-detail-img-stage {
        background: #f8fafc;
        border: 1px solid #edf2f7;
        border-radius: 14px;
        height: 360px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        padding: 24px;
    }
    .sp-detail-thumb-box {
        width: 68px;
        height: 68px;
        border-radius: 10px;
        border: 2px solid #eab308;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
    }
    .sp-spec-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
    }
    .sp-spec-table tr:nth-child(odd) {
        background: #f8fafc;
    }
    .sp-spec-table tr:nth-child(even) {
        background: #ffffff;
    }
    .sp-spec-table td {
        padding: 11px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .sp-spec-table td:first-child {
        color: #64748b;
        width: 40%;
        font-weight: 500;
    }
    .sp-spec-table td:last-child {
        color: #0f172a;
        font-weight: 700;
    }
    @media (max-width: 767.98px) {
        .sp-detail-card {
            padding: 20px;
        }
        .sp-detail-img-stage {
            height: 260px;
        }
    }
</style>

<div class="sp-detail-page">
    <div class="container" style="max-width: 1120px;">

        <!-- Breadcrumb / Back -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <a href="javascript:history.back()" class="text-decoration-none text-secondary small fw-semibold d-inline-flex align-items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog Sparepart
            </a>
            <span class="text-muted small font-monospace">SKU: {{ $sparepart->sku ?? '-' }}</span>
        </div>

        <!-- Main 2-Column White Product Card -->
        <div class="sp-detail-card mb-5">
            <div class="row g-4 g-lg-5 align-items-start">

                <!-- LEFT: Product Photo & Thumbnail -->
                <div class="col-12 col-lg-5">
                    <div class="sp-detail-img-stage mb-3">
                        <span class="badge position-absolute top-0 start-0 m-3 fw-bold px-2.5 py-1.5"
                              style="background: #eab308; color: #09090b; font-size: 0.72rem; border-radius: 6px;">
                            {{ $catTitle }}
                        </span>

                        @if($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $sparepart->name }}" style="max-height: 310px; max-width: 100%; object-fit: contain;">
                        @else
                            <div class="text-muted small text-center">
                                <i class="fa-solid fa-box-open fs-1 opacity-25 d-block mb-2"></i>
                                Belum ada foto produk
                            </div>
                        @endif
                    </div>

                    @if($imgUrl)
                        <div class="text-center">
                            <div class="sp-detail-thumb-box">
                                <img src="{{ $imgUrl }}" alt="{{ $sparepart->name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                            </div>
                        </div>
                    @endif
                </div>

                <!-- RIGHT: Brand Badge, Title, Price, Concise Spec Table & CTA -->
                <div class="col-12 col-lg-7">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="badge bg-dark text-white px-3 py-1.5 rounded-pill font-monospace" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                            {{ $catTitle }} &bull; CLIMAX SPORT
                        </span>
                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode($waText) }}"
                           target="_blank"
                           rel="noopener"
                           class="text-danger text-decoration-none small fw-semibold d-inline-flex align-items-center gap-1">
                            <i class="fa-brands fa-whatsapp"></i> Hubungi Kami
                        </a>
                    </div>

                    <h1 class="fw-bold text-dark mb-2" style="font-size: clamp(1.45rem, 2.4vw, 1.95rem); line-height: 1.25; letter-spacing: -0.02em;">
                        {{ $sparepart->name }}
                    </h1>

                    <!-- Key Highlights Chips -->
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-light text-dark border fw-normal px-2.5 py-1.5" style="font-size: 0.74rem;">
                            <i class="fa-solid fa-shield-halved text-warning me-1"></i>Original OEM
                        </span>
                        <span class="badge bg-light text-dark border fw-normal px-2.5 py-1.5" style="font-size: 0.74rem;">
                            <i class="fa-solid fa-screwdriver-wrench text-secondary me-1"></i>Bisa Pasang di Bengkel
                        </span>
                        <span class="badge bg-light text-dark border fw-normal px-2.5 py-1.5" style="font-size: 0.74rem;">
                            <i class="fa-solid fa-truck-fast text-secondary me-1"></i>Kirim Seluruh Indonesia
                        </span>
                    </div>

                    <!-- Price -->
                    <div class="mb-3 pb-3 border-bottom" style="border-color: #f1f5f9 !important;">
                        <div class="fw-bold font-monospace" style="font-size: clamp(1.6rem, 2.8vw, 2.1rem); color: #ca8a04;">
                            Rp {{ number_format($sparepart->price ?? 0, 0, ',', '.') }}
                            <span class="fs-6 fw-semibold text-muted">/ pcs</span>
                        </div>
                        <small class="{{ $stockQty > 0 ? 'text-success' : 'text-danger' }} fw-semibold">
                            <i class="fa-solid {{ $stockQty > 0 ? 'fa-circle-check' : 'fa-circle-xmark' }} me-1"></i>
                            {{ $stockQty > 0 ? "Tersedia {$stockQty} pcs siap pasang / kirim" : 'Stok sedang habis' }}
                        </small>
                    </div>

                    <!-- Concise Specification Table -->
                    <div class="rounded-3 overflow-hidden border mb-4" style="border-color: #e2e8f0 !important;">
                        <table class="sp-spec-table">
                            <tbody>
                                @foreach($specs as $row)
                                    <tr>
                                        <td>{{ $row['label'] }}</td>
                                        <td>{{ $row['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Short Description (if present) -->
                    @if(!empty($sparepart->description))
                        <div class="p-3 rounded-3 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="small fw-bold text-dark text-uppercase font-monospace mb-1" style="font-size: 0.7rem; letter-spacing: 0.08em;">Deskripsi Produk</div>
                            <p class="small text-secondary mb-0" style="line-height: 1.65; white-space: pre-line;">{{ $sparepart->description }}</p>
                        </div>
                    @endif

                    <!-- CTA Buttons -->
                    <div class="d-flex flex-wrap gap-2">
                        @auth('customer')
                            @if($stockQty > 0)
                                <button type="button"
                                        class="btn btn-dark fw-bold px-4 py-2.5 flex-grow-1"
                                        style="border-radius: 10px; font-size: 0.92rem; background: #0f172a; border: none;"
                                        onclick='openBuyModal(@json($buyPayload))'>
                                    <i class="fa-solid fa-bag-shopping me-2"></i>Buy Sekarang
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary fw-bold px-4 py-2.5 flex-grow-1" style="border-radius: 10px;" disabled>
                                    Stok Habis
                                </button>
                            @endif
                        @else
                            <button type="button"
                                    class="btn btn-dark fw-bold px-4 py-2.5 flex-grow-1"
                                    style="border-radius: 10px; font-size: 0.92rem; background: #0f172a; border: none;"
                                    onclick="requireCustomerAuth('membeli & checkout Sparepart')">
                                <i class="fa-solid fa-lock me-2"></i>Buy Sekarang
                            </button>
                        @endauth

                        <a href="https://wa.me/{{ config('services.whatsapp.number') }}?text={{ urlencode($waText) }}"
                           target="_blank"
                           rel="noopener"
                           class="btn btn-outline-dark fw-semibold px-4 py-2.5 d-inline-flex align-items-center justify-content-center gap-2"
                           style="border-radius: 10px; font-size: 0.9rem;">
                            <i class="fa-brands fa-whatsapp text-success"></i>Tanya Teknisi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedSpareparts->isNotEmpty())
            <div>
                <h5 class="fw-bold text-dark mb-3">Produk {{ $catTitle }} Lainnya</h5>
                <div class="row g-3">
                    @foreach($relatedSpareparts as $rel)
                        <div class="col-6 col-md-3">
                            <a href="{{ route('sparepart.show', $rel->id) }}" class="card h-100 border rounded-3 bg-white text-decoration-none p-3 shadow-sm">
                                <div class="text-center mb-2" style="height: 120px; display: flex; align-items: center; justify-content: center;">
                                    @if($rel->image)
                                        <img src="{{ asset('storage/' . $rel->image) }}" alt="{{ $rel->name }}" style="max-height: 110px; max-width: 100%; object-fit: contain;">
                                    @else
                                        <i class="fa-solid fa-box-open fs-2 text-muted opacity-25"></i>
                                    @endif
                                </div>
                                <div class="fw-semibold text-dark small text-truncate mb-1">{{ $rel->name }}</div>
                                <div class="fw-bold font-monospace small" style="color: #ca8a04;">Rp {{ number_format($rel->price ?? 0, 0, ',', '.') }}</div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

@include('customer.partials.sparepart_checkout_modal')
@endsection
