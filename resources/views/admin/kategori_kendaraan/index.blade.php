@extends('admin.layout')

@section('title', 'Kategori Kendaraan')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold"><i class="bi bi-tags-fill me-2 text-danger"></i> Daftar Kategori Kendaraan</h5>
        <a href="{{ route('admin.kategori-kendaraan.create') }}" class="btn btn-primary-red">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">#</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Unit</th>
                        <th style="width: 160px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($kategori->currentPage() - 1) * $kategori->perPage() }}</td>
                            <td class="fw-bold text-dark">{{ $item->name }}</td>
                            <td>{{ $item->description ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ $item->kendaraans_count }} Unit</span></td>
                            <td class="text-center">
                                <a href="{{ route('admin.kategori-kendaraan.edit', $item->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.kategori-kendaraan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data kategori kendaraan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($kategori->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $kategori->links() }}
        </div>
    @endif
</div>
@endsection
