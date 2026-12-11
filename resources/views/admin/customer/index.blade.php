@extends('admin.layout')

@section('title', 'Data Customer')

@section('content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom">
        <div>
            <h5 class="mb-0 fw-bold"><i class="bi bi-people-fill me-2 text-danger"></i> Data Pelanggan / Customer</h5>
            <small class="text-muted">Kelola data pelanggan dan kontrol eksklusivitas status VIP Client secara manual.</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2 font-monospace" style="background: #fef3c7; color: #92400e; border: 1px solid #fcd34d;">
                <i class="bi bi-star-fill me-1"></i>VIP Client: {{ $vipCount ?? 0 }}
            </span>
            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 font-monospace">
                Total: {{ $totalCount ?? $customers->total() }}
            </span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr style="font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em;">
                        <th style="width: 55px;" class="ps-4">#</th>
                        <th>Nama Pelanggan</th>
                        <th>Tier Membership</th>
                        <th>Kontak (Email &amp; WA)</th>
                        <th>Alamat Domisili</th>
                        <th>Terdaftar</th>
                        <th style="width: 220px;" class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $item)
                        @php $isVip = $item->isVip(); @endphp
                        <tr>
                            <td class="ps-4 text-muted font-monospace small">{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $item->name }}</span>
                            </td>
                            <td>
                                @if($isVip)
                                    <span class="badge rounded-pill px-3 py-1.5 font-monospace fw-bold" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #78350f; border: 1px solid #f59e0b; font-size: 0.72rem;">
                                        <i class="bi bi-star-fill text-warning me-1"></i>VIP CLIENT
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-1.5 font-monospace bg-light text-secondary border" style="font-size: 0.72rem;">
                                        REGULAR
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="small text-dark"><i class="bi bi-envelope me-1 text-muted"></i>{{ $item->email }}</div>
                                <div class="small text-muted"><i class="bi bi-telephone me-1 text-muted"></i>{{ $item->phone ?? '-' }}</div>
                            </td>
                            <td class="text-muted small">{{ Str::limit($item->address ?? '-', 36) }}</td>
                            <td><small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</small></td>
                            <td class="text-center pe-4">
                                <div class="d-inline-flex align-items-center gap-1.5">
                                    <form action="{{ route('admin.customer.toggle-vip', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        @if($isVip)
                                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold" title="Turunkan ke Regular">
                                                <i class="bi bi-person-dash me-1"></i>Set Regular
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-dark rounded-3 fw-semibold" style="background: #0f172a;" title="Angkat menjadi VIP Client">
                                                <i class="bi bi-star-fill text-warning me-1"></i>Set VIP
                                            </button>
                                        @endif
                                    </form>

                                    <form action="{{ route('admin.customer.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data customer ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Customer">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data customer terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection
