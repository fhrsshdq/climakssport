@extends('admin.layout')

@section('title', 'Kelola VIP Test Drive')

@section('content')
<div class="container-fluid px-0">

    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">
                <i class="bi bi-calendar2-check-fill text-danger me-2"></i>Kelola VIP Test Drive
            </h3>
            <p class="text-muted small mb-0">Pantau dan konfirmasi seluruh pengajuan jadwal test drive dari halaman showroom supercar.</p>
        </div>
    </div>

    <!-- Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.06em;">Total Pengajuan</div>
                        <div class="fs-3 fw-bold text-dark font-monospace">{{ $stats['total'] ?? 0 }}</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #f1f5f9; color: #0f172a;">
                        <i class="bi bi-calendar2-week fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.06em;">Pending</div>
                        <div class="fs-3 fw-bold text-warning font-monospace">{{ $stats['pending'] ?? 0 }}</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #fef3c7; color: #b45309;">
                        <i class="bi bi-hourglass-split fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.06em;">Approved / Dijadwalkan</div>
                        <div class="fs-3 fw-bold text-success font-monospace">{{ $stats['approved'] ?? 0 }}</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #dcfce7; color: #15803d;">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.06em;">Selesai</div>
                        <div class="fs-3 fw-bold text-primary font-monospace">{{ $stats['selesai'] ?? 0 }}</div>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #e0f2fe; color: #0369a1;">
                        <i class="bi bi-flag-fill fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex flex-wrap align-items-center gap-1.5">
                @php $curStatus = $statusFilter ?? 'all'; @endphp
                <a href="{{ route('admin.test-drive.index') }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ !$curStatus || $curStatus === 'all' ? 'btn-dark' : 'btn-light border text-secondary' }}">
                    Semua ({{ $stats['total'] ?? 0 }})
                </a>
                <a href="{{ route('admin.test-drive.index', ['status' => 'pending']) }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $curStatus === 'pending' ? 'btn-warning text-dark' : 'btn-light border text-secondary' }}">
                    Pending ({{ $stats['pending'] ?? 0 }})
                </a>
                <a href="{{ route('admin.test-drive.index', ['status' => 'approved']) }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $curStatus === 'approved' ? 'btn-success' : 'btn-light border text-secondary' }}">
                    Approved / Dijadwalkan ({{ $stats['approved'] ?? 0 }})
                </a>
                <a href="{{ route('admin.test-drive.index', ['status' => 'selesai']) }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $curStatus === 'selesai' ? 'btn-info text-dark' : 'btn-light border text-secondary' }}">
                    Selesai ({{ $stats['selesai'] ?? 0 }})
                </a>
                <a href="{{ route('admin.test-drive.index', ['status' => 'dibatalkan']) }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $curStatus === 'dibatalkan' ? 'btn-danger' : 'btn-light border text-secondary' }}">
                    Dibatalkan ({{ $stats['dibatalkan'] ?? 0 }})
                </a>
            </div>

            <form action="{{ route('admin.test-drive.index') }}" method="GET" class="d-flex align-items-center gap-2" style="min-width: 260px;">
                @if($curStatus && $curStatus !== 'all')
                    <input type="hidden" name="status" value="{{ $curStatus }}">
                @endif
                <input type="text" name="search" class="form-control form-control-sm rounded-3" value="{{ request('search') }}" placeholder="Cari nama, WA, unit mobil...">
                <button type="submit" class="btn btn-sm btn-dark rounded-3 px-3">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Data Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between border-bottom">
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-list-check me-2 text-danger"></i>Daftar Pengajuan VIP Test Drive</h6>
            <span class="badge bg-light text-dark border font-monospace">{{ $testDrives->total() }} Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em;">
                            <th style="width: 50px;" class="ps-4">#</th>
                            <th>Customer &amp; WhatsApp</th>
                            <th>Unit Supercar</th>
                            <th>Jadwal Test Drive</th>
                            <th style="max-width: 230px;">Catatan</th>
                            <th>Status</th>
                            <th style="width: 170px;" class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testDrives as $item)
                            @php
                                $custName = $item->customer->name ?? $item->name ?? 'Guest';
                                $custPhone = $item->customer->phone ?? $item->phone ?? '';
                                $waDigits = preg_replace('/\D+/', '', $custPhone);
                                if (str_starts_with($waDigits, '0')) {
                                    $waDigits = '62' . substr($waDigits, 1);
                                }
                                $carName = $item->kendaraan->name ?? $item->car_model ?? '-';
                                $carBrand = $item->kendaraan->brand ?? 'Supercar';
                                $carImg = $item->kendaraan?->image_url;

                                $rawStatus = $item->status ?? 'Pending';
                                $isApproved = in_array($rawStatus, ['Approved', 'Dijadwalkan', 'Dikonfirmasi'], true);
                                $isPending = in_array($rawStatus, ['Pending', 'Menunggu'], true);
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted font-monospace small">{{ $loop->iteration + ($testDrives->currentPage() - 1) * $testDrives->perPage() }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                        <span class="fw-bold text-dark">{{ $custName }}</span>
                                        @if($item->is_vip_priority || $item->customer?->isVip())
                                            <span class="badge rounded-pill font-monospace" style="background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; font-size: 0.62rem;">
                                                <i class="bi bi-star-fill me-0.5"></i>VIP PRIORITY
                                            </span>
                                        @endif
                                    </div>
                                    @if($custPhone)
                                        <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Halo ' . $custName . ', kami dari Climax Sport ingin mengonfirmasi jadwal VIP Test Drive untuk unit ' . $carBrand . ' ' . $carName . ' pada ' . \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') . ' pukul ' . ($item->schedule_time ?? '-') . ' WIB.') }}"
                                           target="_blank"
                                           class="text-success text-decoration-none small fw-semibold d-inline-flex align-items-center gap-1"
                                           title="Hubungi via WhatsApp">
                                            <i class="bi bi-whatsapp"></i> {{ $custPhone }}
                                        </a>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2.5">
                                        @if($carImg)
                                            <img src="{{ $carImg }}" alt="{{ $carName }}" class="rounded-2 border flex-shrink-0" style="width: 54px; height: 38px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">{{ $carName }}</span>
                                            <small class="text-muted">{{ $carBrand }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') }}</div>
                                    <small class="text-muted font-monospace"><i class="bi bi-clock me-1"></i>{{ $item->schedule_time ?? '-' }} WIB</small>
                                    @if($item->test_drive_location)
                                        <div class="mt-1">
                                            <span class="badge {{ str_contains($item->test_drive_location, 'Private Delivery') ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-light text-dark border' }}" style="font-size: 0.66rem;">
                                                <i class="bi bi-geo-alt-fill me-1"></i>{{ $item->test_drive_location }}
                                            </span>
                                        </div>
                                    @endif
                                    @if($item->sales)
                                        <div class="mt-1">
                                            <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;">
                                                <i class="bi bi-person-badge me-1"></i>{{ $item->sales->name }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td style="max-width: 230px;">
                                    @if($item->notes)
                                        <div class="small text-secondary text-truncate" style="max-width: 220px;" title="{{ $item->notes }}">
                                            {{ $item->notes }}
                                        </div>
                                    @else
                                        <span class="text-muted small fst-italic">Tidak ada catatan</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- Quick Inline Status Update Dropdown -->
                                    <form action="{{ route('admin.test-drive.update', $item->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('PUT')
                                        <select name="status"
                                                onchange="this.form.submit()"
                                                class="form-select form-select-sm fw-semibold rounded-pill px-3"
                                                style="min-width: 175px; font-size: 0.76rem;
                                                    @if($isApproved) background-color: #dcfce7; color: #166534; border-color: #86efac;
                                                    @elseif($rawStatus === 'Selesai') background-color: #e0f2fe; color: #075985; border-color: #7dd3fc;
                                                    @elseif($rawStatus === 'Dibatalkan') background-color: #fee2e2; color: #991b1b; border-color: #fca5a5;
                                                    @else background-color: #fef3c7; color: #92400e; border-color: #fcd34d;
                                                    @endif">
                                            <option value="Pending" {{ $isPending ? 'selected' : '' }}>Pending</option>
                                            <option value="Approved" {{ $isApproved ? 'selected' : '' }}>Approved / Dijadwalkan</option>
                                            <option value="Selesai" {{ $rawStatus === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="Dibatalkan" {{ $rawStatus === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-center pe-4">
                                    <button type="button" class="btn btn-sm btn-outline-dark rounded-3 me-1" data-bs-toggle="modal" data-bs-target="#editStatusModal{{ $item->id }}" title="Detail &amp; Tugaskan Sales">
                                        <i class="bi bi-sliders"></i> Detail
                                    </button>
                                    <form action="{{ route('admin.test-drive.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengajuan VIP Test Drive ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Detail & Update Status / Sales -->
                            <div class="modal fade" id="editStatusModal{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <form action="{{ route('admin.test-drive.update', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header border-bottom">
                                                <h6 class="modal-title fw-bold"><i class="bi bi-calendar2-check-fill text-danger me-2"></i>Kelola Pengajuan VIP Test Drive</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="p-3 bg-light rounded-3 mb-3 border">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="text-muted small">Customer:</span>
                                                        <span class="fw-bold text-dark">{{ $custName }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="text-muted small">Nomor WhatsApp:</span>
                                                        <span class="fw-semibold text-success">{{ $custPhone ?: '-' }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="text-muted small">Unit Supercar:</span>
                                                        <span class="fw-bold text-danger">{{ $carBrand }} {{ $carName }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-muted small">Jadwal Sesi:</span>
                                                        <span class="fw-bold">{{ \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') }} &bull; {{ $item->schedule_time ?? '-' }} WIB</span>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small">Status Pengajuan</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="Pending" {{ $isPending ? 'selected' : '' }}>Pending</option>
                                                        <option value="Approved" {{ $isApproved ? 'selected' : '' }}>Approved / Dijadwalkan</option>
                                                        <option value="Selesai" {{ $rawStatus === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                        <option value="Dibatalkan" {{ $rawStatus === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small">Tugaskan Sales Pendamping</label>
                                                    <select name="sales_id" class="form-select">
                                                        <option value="">-- Pilih Sales Executive --</option>
                                                        @foreach($salesList as $sales)
                                                            <option value="{{ $sales->id }}" {{ $item->sales_id == $sales->id ? 'selected' : '' }}>{{ $sales->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label fw-semibold small">Catatan</label>
                                                    <textarea name="notes" class="form-control" rows="3" placeholder="Catatan customer atau catatan internal showroom...">{{ $item->notes }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top">
                                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-dark fw-semibold px-4">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar2-x fs-2 d-block mb-2 opacity-50"></i>
                                    Belum ada pengajuan VIP Test Drive yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($testDrives->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $testDrives->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
