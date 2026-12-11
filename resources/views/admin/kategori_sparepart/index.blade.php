@extends('admin.layout')

@section('title', 'Kategori Sparepart')

@section('content')
<div class="container-fluid px-0">

    <!-- 1. TOP HEADER BANNER -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" style="margin-top: 14px;">
        <div>
            <h1 class="font-jakarta mb-0 text-dark d-flex align-items-center" style="font-weight: 750; letter-spacing: -0.035em; font-size: clamp(1.85rem, 3.5vw, 2.75rem); line-height: 1.1; color: #334155;">
                <i class="bi bi-tags-fill me-3 text-danger" style="font-size: 0.88em;"></i>
                <span>Kategori Suku Cadang &amp; Servis</span>
            </h1>
            <p class="text-muted small mb-0 mt-1 font-jakarta">
                Kelola kategori suku cadang untuk kebutuhan servis berkala, oli fluida, pendingin, dan paket pemeliharaan kendaraan.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.sparepart.index') }}" 
               class="btn btn-outline-secondary font-jakarta fw-semibold px-3 py-2 d-inline-flex align-items-center gap-2" 
               style="border-radius: 10px; height: 42px; background: #ffffff; border-color: #e2e8f0;">
                <i class="bi bi-box-seam text-dark"></i>
                <span>Lihat Inventaris Sparepart</span>
            </a>
            <a href="{{ route('admin.kategori-sparepart.create') }}" 
               class="btn btn-dark btn-sm px-3.5 py-2 fw-bold font-jakarta d-inline-flex align-items-center gap-2 shadow-sm" 
               style="background: #0f172a; border: none; border-radius: 10px; height: 42px;">
                <i class="bi bi-plus-lg text-danger"></i>
                <span>Tambah Kategori Baru</span>
            </a>
        </div>
    </div>

    <!-- 2. TABLE CARD -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="background: #ffffff; border: 1px solid #edf2f7 !important;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8fafc; border-bottom: 1px solid #edf2f7;">
                    <tr>
                        <th class="ps-4 py-3 text-secondary text-uppercase font-outfit small fw-bold" style="width: 70px;">#</th>
                        <th class="py-3 text-secondary text-uppercase font-outfit small fw-bold">Nama Kategori</th>
                        <th class="py-3 text-secondary text-uppercase font-outfit small fw-bold">Jumlah Sparepart Terdaftar</th>
                        <th class="pe-4 py-3 text-secondary text-uppercase font-outfit small fw-bold text-end" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $item)
                        @php
                            $kName = strtolower($item->name);
                            $kIcon = 'bi-box-seam';
                            if (str_contains($kName, 'oli') || str_contains($kName, 'pelumas') || str_contains($kName, 'fluida')) $kIcon = 'bi-droplet-half';
                            elseif (str_contains($kName, 'chemical') || str_contains($kName, 'additive') || str_contains($kName, 'cleaner')) $kIcon = 'bi-flask';
                            elseif (str_contains($kName, 'ac') || str_contains($kName, 'kabin') || str_contains($kName, 'radiator') || str_contains($kName, 'pendingin') || str_contains($kName, 'coolant')) $kIcon = 'bi-wind';
                            elseif (str_contains($kName, 'detail') || str_contains($kName, 'proteksi') || str_contains($kName, 'care') || str_contains($kName, 'bodi') || str_contains($kName, 'body')) $kIcon = 'bi-shield-check';
                            elseif (str_contains($kName, 'fast') || str_contains($kName, 'consumable') || str_contains($kName, 'rutin')) $kIcon = 'bi-arrow-repeat';
                            elseif (str_contains($kName, 'filter') || str_contains($kName, 'filtrasi')) $kIcon = 'bi-funnel';
                            elseif (str_contains($kName, 'rem') || str_contains($kName, 'brake')) $kIcon = 'bi-disc';
                            elseif (str_contains($kName, 'busi') || str_contains($kName, 'pengapian') || str_contains($kName, 'ignition')) $kIcon = 'bi-fire';
                            elseif (str_contains($kName, 'transmisi') || str_contains($kName, 'gear') || str_contains($kName, 'drivetrain')) $kIcon = 'bi-gear-wide-connected';
                            elseif (str_contains($kName, 'aki') || str_contains($kName, 'battery')) $kIcon = 'bi-battery-charging';
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted font-monospace small">
                                {{ $loop->iteration + ($kategori->currentPage() - 1) * $kategori->perPage() }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-light border" style="width: 36px; height: 36px; flex-shrink: 0;">
                                        <i class="bi {{ $kIcon }} text-dark" style="font-size: 1.1rem;"></i>
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.sparepart.index', ['category' => $item->id]) }}" class="fw-bold font-jakarta text-dark text-decoration-none" style="font-size: 0.95rem;">
                                            {{ $item->name }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.sparepart.index', ['category' => $item->id]) }}" class="badge bg-light text-dark border font-jakarta fw-semibold px-2.5 py-1.5 rounded-pill text-decoration-none" style="font-size: 0.8rem;">
                                    <i class="bi bi-box-seam me-1 text-danger"></i> {{ $item->spareparts_count }} Item
                                </a>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-inline-flex align-items-center gap-1.5">
                                    <a href="{{ route('admin.sparepart.index', ['category' => $item->id]) }}" 
                                       class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center" 
                                       style="width: 34px; height: 34px; border-radius: 8px; border-color: #e2e8f0;" 
                                       title="Lihat Produk di Kategori Ini">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.kategori-sparepart.edit', $item->id) }}" 
                                       class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center" 
                                       style="width: 34px; height: 34px; border-radius: 8px; border-color: #e2e8f0;" 
                                       title="Edit Kategori">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.kategori-sparepart.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori {{ $item->name }}? Semua sparepart di kategori ini juga akan terhapus!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center" 
                                                style="width: 34px; height: 34px; border-radius: 8px; border-color: #fee2e2;" 
                                                title="Hapus Kategori">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                Belum ada data kategori sparepart.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kategori->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $kategori->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
