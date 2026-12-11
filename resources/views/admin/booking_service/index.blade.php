@extends('admin.layout')

@section('title', 'Booking Service')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0 fw-bold"><i class="bi bi-tools me-2 text-danger"></i> Daftar Booking Service Clinic</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Customer</th>
                        <th>Jenis Service</th>
                        <th>Kendaraan</th>
                        <th>Jadwal Service</th>
                        <th>Status</th>
                        <th style="width: 140px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($bookings->currentPage() - 1) * $bookings->perPage() }}</td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $item->customer->name ?? '-' }}</span>
                                <small class="text-muted">{{ $item->customer->phone ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 fw-semibold d-inline-block text-wrap text-start">
                                    {{ $item->jenisService->name ?? 'Konsultasi / Custom Service' }}
                                </span>
                                @if($item->effective_cost)
                                    <small class="text-muted d-block mt-1">Biaya: Rp {{ number_format($item->effective_cost, 0, ',', '.') }}</small>
                                @else
                                    <small class="text-warning d-block mt-1"><i class="bi bi-hourglass-split me-1"></i>Menunggu diagnosa</small>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $item->vehicle_display_name }}</span>
                                <span class="badge bg-dark font-monospace" style="font-size: 0.75rem;">{{ $item->police_number ?? '-' }}</span>
                                @if(!$item->kendaraan && $item->custom_vehicle_name)
                                    <span class="badge bg-secondary bg-opacity-25 text-dark ms-1" style="font-size: 0.65rem;">Unit Luar</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><i class="bi bi-calendar3 me-1 text-danger"></i>{{ $item->schedule_date ? \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') : '-' }}</div>
                                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $item->schedule_time ?? '-' }} WIB</small>
                                <small class="text-muted d-block"><i class="bi bi-geo-alt-fill me-1 text-danger"></i>{{ $item->service_location ?: 'Climax Flagship BSD' }}</small>
                                @if($item->complaint)
                                    <div class="small text-muted mt-1 fst-italic text-truncate" style="max-width: 220px;" title="{{ $item->complaint }}">
                                        <i class="bi bi-chat-left-text me-1 text-secondary"></i>"{{ $item->complaint }}"
                                    </div>
                                @endif
                            </td>
                            <td>
                                @php $statusLower = strtolower(trim((string) ($item->status ?? 'menunggu'))); @endphp
                                @if(in_array($statusLower, ['dikonfirmasi', 'confirmed']))
                                    <span class="badge bg-info text-dark">Dikonfirmasi</span>
                                @elseif(in_array($statusLower, ['diproses', 'proses', 'processed', 'processing', 'in_progress', 'pengerjaan']))
                                    <span class="badge bg-primary">Diproses</span>
                                @elseif(in_array($statusLower, ['selesai', 'completed', 'done']))
                                    <span class="badge bg-success">Selesai</span>
                                @elseif(in_array($statusLower, ['dibatalkan', 'batal', 'cancelled', 'canceled', 'rejected']))
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editBookingModal{{ $item->id }}">
                                    <i class="bi bi-pencil"></i> Status
                                </button>
                                <form action="{{ route('admin.booking-service.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data booking service ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Update Status -->
                        <div class="modal fade" id="editBookingModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.booking-service.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Update Status Service</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="p-3 bg-light rounded mb-3 border">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="text-muted small">Customer:</span>
                                                    <span class="fw-bold text-dark">{{ $item->customer->name ?? '-' }} ({{ $item->customer->phone ?? '-' }})</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="text-muted small">Unit Kendaraan:</span>
                                                    <span class="fw-bold text-dark">{{ $item->vehicle_display_name }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="text-muted small">Plat Nomor:</span>
                                                    <span class="badge bg-dark font-monospace">{{ $item->police_number ?? '-' }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="text-muted small">Paket Servis:</span>
                                                    <span class="fw-semibold text-danger">{{ $item->jenisService->name ?? 'Konsultasi / Custom Service' }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="text-muted small">Jadwal Kedatangan:</span>
                                                    <span class="fw-bold">{{ $item->schedule_date ? \Carbon\Carbon::parse($item->schedule_date)->format('d M Y') : '-' }} &bull; {{ $item->schedule_time ?? '-' }} WIB</span>
                                                </div>
                                                @if($item->complaint)
                                                    <div class="mt-2 pt-2 border-top">
                                                        <span class="text-muted small d-block mb-1">Keluhan / Catatan:</span>
                                                        <div class="small p-2 bg-white rounded border">{{ $item->complaint }}</div>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Update Status Layanan</label>
                                                <select name="status" class="form-select" required>
                                                    <option value="Menunggu" {{ in_array($statusLower, ['menunggu', 'pending']) ? 'selected' : '' }}>Menunggu</option>
                                                    <option value="Dikonfirmasi" {{ in_array($statusLower, ['dikonfirmasi', 'confirmed']) ? 'selected' : '' }}>Dikonfirmasi</option>
                                                    <option value="Diproses" {{ in_array($statusLower, ['diproses', 'proses', 'processed', 'processing', 'in_progress', 'pengerjaan']) ? 'selected' : '' }}>Diproses (Di Bengkel)</option>
                                                    <option value="Selesai" {{ in_array($statusLower, ['selesai', 'completed', 'done']) ? 'selected' : '' }}>Selesai</option>
                                                    <option value="Dibatalkan" {{ in_array($statusLower, ['dibatalkan', 'batal', 'cancelled', 'canceled', 'rejected']) ? 'selected' : '' }}>Dibatalkan</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Estimasi / Total Biaya (Rp) <span class="text-muted fw-normal small">(opsional)</span></label>
                                                <input type="number" name="estimated_cost" class="form-control" min="0" step="1000" value="{{ old('estimated_cost', $item->estimated_cost ? (int) $item->estimated_cost : '') }}" placeholder="Isi biaya hasil inspeksi, mis. 750000">
                                                <div class="form-text">Kosongkan bila belum ada diagnosa; customer akan melihat "Menunggu Diagnosa Bengkel".</div>
                                            </div>
                                            <div class="mb-1">
                                                <label class="form-label fw-bold">Catatan Teknisi / Diagnosa <span class="text-muted fw-normal small">(opsional)</span></label>
                                                <textarea name="technician_notes" class="form-control" rows="3" maxlength="2000" placeholder="Hasil inspeksi, pekerjaan yang diperlukan, dsb.">{{ old('technician_notes', $item->technician_notes) }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary-red">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada booking service masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($bookings->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
