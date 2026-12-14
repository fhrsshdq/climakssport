@extends('admin.layout')

@section('title', 'Kelola Admin & Hak Akses')

@section('content')
<div class="container-fluid px-0 font-jakarta">

    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4" style="margin-top: 8px;">
        <div>
            <h1 class="mb-1 text-dark fw-bold" style="font-size: 1.55rem; letter-spacing: -0.02em;">
                Kelola Admin &amp; Role Divisi
            </h1>
            <p class="text-secondary mb-0" style="font-size: 0.875rem;">
                Atur akun staf admin beserta pembatasan hak akses (RBAC) per divisi CLIMAX SPORT.
            </p>
        </div>
        <span class="badge bg-dark text-white px-3 py-2 font-monospace" style="font-size: 0.75rem;">
            <i class="bi bi-shield-lock-fill text-warning me-1"></i>Login sebagai: {{ strtoupper($currentRole) }}
        </span>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <ul class="mb-0 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- Form Tambah Akun Admin Baru -->
        <div class="col-12 col-lg-4">
            <div class="card border rounded-3 bg-white shadow-sm" style="border-color: #e2e8f0 !important;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-person-plus-fill text-danger me-2"></i>Tambah Akun Admin Baru</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.kelola-admin.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Budi Showroom" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Email Login <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@climaxsport.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-dark">Role Divisi <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                @foreach($availableRoles as $rKey => $rLabel)
                                    <option value="{{ $rKey }}" {{ old('role') === $rKey ? 'selected' : '' }}>{{ $rLabel }}</option>
                                @endforeach
                            </select>
                            <div class="form-text small">
                                Akses sidebar dan URL akan otomatis dibatasi sesuai role divisi ini.
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 fw-semibold py-2" style="background: #0f172a; border-radius: 8px;">
                            <i class="bi bi-plus-lg me-1"></i>Buat Akun Admin
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Akun Admin -->
        <div class="col-12 col-lg-8">
            <div class="card border rounded-3 bg-white shadow-sm" style="border-color: #e2e8f0 !important;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-people-fill text-dark me-2"></i>Daftar Akun Admin Terdaftar</h6>
                    <span class="badge bg-light text-dark border font-monospace">{{ $admins->count() }} Akun</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-muted">
                                    <th class="ps-3">Admin</th>
                                    <th>Role Saat Ini</th>
                                    <th style="width: 240px;">Ubah Role Divisi</th>
                                    <th style="width: 90px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($admins as $adm)
                                    @php
                                        $admRole = $adm->admin_role;
                                        $isSelf = $currentUser && (int) $currentUser->id === (int) $adm->id;
                                        $isProtectedOwner = ($admRole === 'owner' && $currentRole !== 'owner');
                                        $roleBadgeClass = match ($admRole) {
                                            'owner'        => 'bg-warning text-dark',
                                            'superadmin'   => 'bg-dark text-white',
                                            'showroom'     => 'bg-danger text-white',
                                            'suku_cadang'  => 'bg-primary text-white',
                                            'administrasi' => 'bg-success text-white',
                                            default        => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold text-dark small">
                                                {{ $adm->name }}
                                                @if($isSelf)
                                                    <span class="badge bg-info-subtle text-info-emphasis ms-1" style="font-size: 0.65rem;">Anda</span>
                                                @endif
                                            </div>
                                            <div class="text-muted font-monospace" style="font-size: 0.74rem;">{{ $adm->email }}</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $roleBadgeClass }} font-monospace" style="font-size: 0.68rem;">
                                                {{ strtoupper($admRole) }}
                                            </span>
                                            <div class="text-muted" style="font-size: 0.7rem;">{{ $adm->admin_role_label }}</div>
                                        </td>
                                        <td>
                                            @if($isSelf || $isProtectedOwner)
                                                <span class="text-muted small fst-italic">
                                                    <i class="bi bi-lock-fill me-1"></i>{{ $isSelf ? 'Akun aktif Anda' : 'Terlindungi (Owner)' }}
                                                </span>
                                            @else
                                                <form action="{{ route('admin.kelola-admin.update-role', $adm->id) }}" method="POST" class="d-flex gap-1.5 align-items-center">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="role" class="form-select form-select-sm" style="font-size: 0.78rem;">
                                                        @foreach($availableRoles as $rKey => $rLabel)
                                                            <option value="{{ $rKey }}" {{ $admRole === $rKey ? 'selected' : '' }}>{{ strtoupper($rKey) }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-outline-dark px-2.5 flex-shrink-0" style="font-size: 0.75rem;">
                                                        Simpan
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($isSelf || $isProtectedOwner)
                                                <button type="button" class="btn btn-sm btn-light text-muted border" disabled title="Tidak dapat dihapus">
                                                    <i class="bi bi-shield-lock"></i>
                                                </button>
                                            @else
                                                <form action="{{ route('admin.kelola-admin.destroy', $adm->id) }}" method="POST" onsubmit="return confirm('Hapus akun admin {{ $adm->name }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Akun">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
