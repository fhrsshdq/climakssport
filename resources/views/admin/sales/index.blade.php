@extends('admin.layout')

@section('title', 'Data Tim Sales')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge-fill me-2 text-danger"></i> Daftar Tim Sales Senior</h5>
        <a href="{{ route('admin.sales.create') }}" class="btn btn-primary-red">
            <i class="bi bi-plus-circle me-1"></i> Tambah Sales
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Nama Sales Executive</th>
                        <th>No. HP / Telepon</th>
                        <th>WhatsApp</th>
                        <th>Status</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salesList as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($salesList->currentPage() - 1) * $salesList->perPage() }}</td>
                            <td><span class="fw-bold text-dark">{{ $item->name }}</span></td>
                            <td><i class="bi bi-telephone text-muted me-1"></i> {{ $item->phone }}</td>
                            <td>
                                @if($item->whatsapp)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->whatsapp) }}" target="_blank" class="text-success text-decoration-none fw-semibold">
                                        <i class="bi bi-whatsapp me-1"></i> {{ $item->whatsapp }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.sales.edit', $item->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.sales.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data sales ini?')">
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
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data sales. Klik tombol "Tambah Sales" untuk membuat data baru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($salesList->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $salesList->links() }}
        </div>
    @endif
</div>
@endsection
