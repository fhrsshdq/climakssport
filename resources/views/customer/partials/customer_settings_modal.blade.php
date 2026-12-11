@auth('customer')
<!-- Modal Setting / Pengaturan Akun Customer VIP -->
<div class="modal fade" id="customerSettingsModal" tabindex="-1" aria-labelledby="customerSettingsModalLabel" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content text-white border-0 shadow-2xl position-relative" style="background: rgba(13, 14, 20, 0.98); backdrop-filter: blur(28px); border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.14) !important;">
            
            <!-- Top Subtle Luxury White Highlight Line -->
            <div class="position-absolute top-0 start-0 w-100" style="height: 2px; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent); border-radius: 20px 20px 0 0;"></div>

            <div class="modal-header border-0 py-4 px-4 px-md-5 pb-2" style="background: transparent;">
                <div>
                    <span class="badge px-3 py-1 text-uppercase mb-1" style="background: rgba(255, 255, 255, 0.08); color: #e2e8f0; border: 1px solid rgba(255, 255, 255, 0.15); letter-spacing: 2px; font-size: 0.7rem; font-weight: 700;">
                        <i class="fa-solid fa-gear me-1"></i> PENGATURAN AKUN VIP
                    </span>
                    <h4 class="modal-title font-monospace text-uppercase text-white fw-bold mb-1" id="customerSettingsModalLabel" style="letter-spacing: 1px; font-size: 1.35rem;">
                        SETTING PROFIL &amp; KEAMANAN
                    </h4>
                    <p class="mb-0" style="color: #94a3b8; font-size: 0.85rem;">Kelola data pribadi, nomor kontak aktif, serta kata sandi akun Climax Sport Anda.</p>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 px-md-5 py-3">
                <form action="{{ route('customer.profile.update') }}" method="POST" id="customerSettingsForm">
                    @csrf

                    <!-- Customer Profile Summary Card -->
                    <div class="p-3 rounded-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.1);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 46px; height: 46px; background: linear-gradient(135deg, #2b2c34 0%, #16171d 100%); border: 1px solid rgba(255, 255, 255, 0.2); font-size: 1.15rem; font-family: 'Outfit', sans-serif;">
                                {{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-white fw-bold" style="font-size: 1rem; font-family: 'Outfit', sans-serif;">{{ Auth::guard('customer')->user()->name }}</div>
                                <div style="color: #94a3b8; font-size: 0.8rem; font-family: 'Inter', sans-serif;">
                                    {{ Auth::guard('customer')->user()->email }}
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge" style="background: rgba(255, 255, 255, 0.08); color: #cbd5e1; border: 1px solid rgba(255, 255, 255, 0.15); font-size: 0.72rem; letter-spacing: 0.5px;">
                                <i class="fa-solid fa-crown text-warning me-1"></i>VIP CLIENT
                            </span>
                            @if(Auth::guard('customer')->user()->created_at)
                                <span class="badge d-none d-sm-inline-block" style="background: rgba(255, 255, 255, 0.04); color: #94a3b8; border: 1px solid rgba(255, 255, 255, 0.08); font-size: 0.72rem;">
                                    Member sejak {{ Auth::guard('customer')->user()->created_at->format('M Y') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Personal Information Section -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-1 border-bottom border-secondary border-opacity-25">
                            <i class="fa-solid fa-user-pen text-white-50 fs-7"></i>
                            <span class="text-white-50 font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Informasi Identitas Diri</span>
                        </div>

                        <div class="row g-3">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label class="form-label d-flex align-items-center gap-2 mb-1" style="color: #f1f5f9; font-weight: 700; font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase;">
                                    Nama Lengkap <span style="color: #ef4444;">*</span>
                                </label>
                                <input type="text" name="name" class="form-control custom-modal-input" required placeholder="Nama lengkap Anda" value="{{ old('name', Auth::guard('customer')->user()->name) }}">
                            </div>

                            <!-- Email (Read Only) -->
                            <div class="col-md-6">
                                <label class="form-label d-flex align-items-center justify-content-between mb-1" style="color: #f1f5f9; font-weight: 700; font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase;">
                                    <span>Alamat Email</span>
                                    <span class="text-white-50 fw-normal font-monospace" style="font-size: 0.68rem; text-transform: none;"><i class="fa-solid fa-lock me-1"></i>Terkunci</span>
                                </label>
                                <input type="email" class="form-control custom-modal-input" value="{{ Auth::guard('customer')->user()->email }}" disabled readonly style="opacity: 0.65; cursor: not-allowed; background: rgba(255,255,255,0.02);">
                            </div>

                            <!-- Phone / WhatsApp -->
                            <div class="col-md-6">
                                <label class="form-label d-flex align-items-center gap-2 mb-1" style="color: #f1f5f9; font-weight: 700; font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase;">
                                    Nomor WhatsApp / HP
                                </label>
                                <input type="tel" name="phone" class="form-control custom-modal-input" placeholder="Contoh: {{ config('services.whatsapp.local_number') }}" value="{{ old('phone', Auth::guard('customer')->user()->phone) }}">
                            </div>

                            <!-- Address -->
                            <div class="col-md-6">
                                <label class="form-label d-flex align-items-center gap-2 mb-1" style="color: #f1f5f9; font-weight: 700; font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase;">
                                    Alamat Domisili
                                </label>
                                <textarea name="address" rows="1" class="form-control custom-modal-input" placeholder="Alamat domisili / kota">{{ old('address', Auth::guard('customer')->user()->address) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Password Security Section -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-1 border-bottom border-secondary border-opacity-25">
                            <i class="fa-solid fa-shield-halved text-white-50 fs-7"></i>
                            <span class="text-white-50 font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Keamanan Kata Sandi (Opsional)</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label mb-1" style="color: #f1f5f9; font-weight: 700; font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase;">
                                    Kata Sandi Baru
                                </label>
                                <input type="password" name="password" class="form-control custom-modal-input" placeholder="Minimal 8 karakter (kosongkan jika tidak diubah)">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label mb-1" style="color: #f1f5f9; font-weight: 700; font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase;">
                                    Konfirmasi Kata Sandi Baru
                                </label>
                                <input type="password" name="password_confirmation" class="form-control custom-modal-input" placeholder="Ulangi kata sandi baru">
                            </div>
                        </div>
                    </div>

                    <!-- Modal Actions Footer -->
                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top border-secondary border-opacity-25">
                        <button type="button" class="btn btn-outline-secondary px-4 py-2 font-monospace text-uppercase" style="font-size: 0.8rem; border-radius: 8px;" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-light px-4 py-2 font-monospace text-uppercase fw-bold" style="font-size: 0.8rem; border-radius: 8px;">
                            <i class="fa-solid fa-check me-2"></i>Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endauth
