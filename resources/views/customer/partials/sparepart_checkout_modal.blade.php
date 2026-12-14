@auth('customer')
@php
    $spLoggedCustomer = auth('customer')->user();
    $spIsVip = $spLoggedCustomer && $spLoggedCustomer->isVip();
@endphp
@push('modals')
<!-- MODAL CHECKOUT SPAREPART 2 LANGKAH (Selaras dengan Checkout Mobil — Unified Quiet-Luxury Style) -->
<div class="modal fade cs-lux-modal" id="buySparepartModal" tabindex="-1" aria-labelledby="buySparepartModalLabel" aria-hidden="true" style="z-index: 99999; overflow-y: auto;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="z-index: 100000; position: relative;">
        <div class="modal-content position-relative">
            <div class="cs-lux-modal-accent"></div>

            <div class="modal-header">
                <div>
                    <span class="cs-lux-pill is-gold">CLIMAX SPORT &bull; SPAREPART ORDER</span>
                    <h4 class="cs-lux-title" id="buySparepartModalLabel">CHECKOUT SPAREPART</h4>
                    <p class="cs-lux-subtitle">Pilih metode pemasangan/pengiriman dan selesaikan transfer untuk menerbitkan invoice digital resmi.</p>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none mt-1" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                @if ($errors->any() && old('form_source') === 'sparepart_checkout')
                    <div class="cs-lux-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Product & Member Summary -->
                <div class="cs-lux-card mb-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span id="buyProductCategoryBadge" class="badge font-monospace text-uppercase" style="background: rgba(200,169,110,0.16); color: #C8A96E; border: 1px solid rgba(200,169,110,0.4); font-size: 0.62rem;">SPAREPART</span>
                            <span class="font-monospace" id="buyProductSku" style="font-size: 0.7rem; color: #8E8E93;">SKU: -</span>
                            <span class="font-monospace" id="buyProductStockLabel" style="font-size: 0.7rem; color: #4ade80;">Stok: -</span>
                        </div>
                        <div class="fw-semibold text-truncate" id="buyProductName" style="color: #F5F5F7; font-size: 1rem;">-</div>
                        <div class="font-monospace mt-0.5" id="buyProductPrice" style="color: #C8A96E; font-size: 0.84rem;">Rp 0 / pcs</div>
                    </div>
                    <div class="text-md-end flex-shrink-0">
                        <span class="cs-lux-pill {{ $spIsVip ? 'is-gold' : '' }} mb-1">
                            {{ $spIsVip ? 'VIP CLIENT' : 'REGULAR MEMBER' }}
                        </span>
                        <div style="color: #F5F5F7; font-size: 0.8rem; font-weight: 600;">{{ $spLoggedCustomer->name }}</div>
                        <div class="font-monospace" style="color: #8E8E93; font-size: 0.72rem;">{{ $spLoggedCustomer->phone ?? '-' }} &middot; {{ $spLoggedCustomer->email }}</div>
                    </div>
                </div>

                <form action="{{ route('sparepart.buy') }}" method="POST" enctype="multipart/form-data" id="sparepartCheckoutForm">
                    @csrf
                    <input type="hidden" name="form_source" value="sparepart_checkout">
                    <input type="hidden" name="sparepart_id" id="buySparepartId" value="{{ old('sparepart_id') }}">

                    <!-- STEP INDICATOR -->
                    <div class="d-flex align-items-center gap-2 mb-3 font-monospace" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                        <span id="spStepPill1" class="px-2.5 py-1 rounded-pill" style="background: rgba(200,169,110,0.18); color: #C8A96E; border: 1px solid rgba(200,169,110,0.45);">1. DETAIL &amp; PEMENUHAN</span>
                        <span style="color: #52525b;">&rarr;</span>
                        <span id="spStepPill2" class="px-2.5 py-1 rounded-pill" style="background: rgba(255,255,255,0.04); color: #8E8E93; border: 1px solid rgba(255,255,255,0.1);">2. TRANSFER &amp; BUKTI BAYAR</span>
                    </div>

                    <!-- ==================== STEP 1: DETAIL, PEMENUHAN & METODE ==================== -->
                    <div id="spStep1">
                        <!-- Jumlah & Kalkulasi Real-Time -->
                        <div class="row g-3 mb-3">
                            <div class="col-4 col-sm-3">
                                <label class="cs-lux-label" for="buyQty">JUMLAH <span class="req">*</span></label>
                                <input type="number" name="qty" id="buyQty" class="form-control cs-lux-input font-monospace" value="{{ old('qty', 1) }}" min="1" required oninput="updateBuyTotal()">
                            </div>
                            <div class="col-8 col-sm-9">
                                <label class="cs-lux-label">RINCIAN &amp; TOTAL PEMBAYARAN</label>
                                <div class="form-control cs-lux-input d-flex align-items-center justify-content-between gap-2 font-monospace">
                                    <span id="buyFormulaDisplay" style="color: #8E8E93; font-size: 0.76rem;">1 &times; Rp 0</span>
                                    <span id="buyTotalDisplay" class="fw-bold" style="color: #C8A96E; font-size: 0.92rem;">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Metode Pengambilan / Pemasangan -->
                        <div class="mb-3">
                            <label class="cs-lux-label">METODE PENGAMBILAN / PEMASANGAN <span class="req">*</span></label>
                            <div class="row g-2.5">
                                <div class="col-md-6">
                                    <label for="spFulfillWorkshop" id="spCardWorkshop" class="cs-lux-option-card is-active">
                                        <input class="cs-lux-radio-input" type="radio" name="fulfillment_method" id="spFulfillWorkshop" value="workshop_install" checked onchange="toggleSpFulfillment('workshop_install')">
                                        <div class="cs-lux-option-title"><i class="fa-solid fa-screwdriver-wrench me-1.5" style="color: #C8A96E;"></i>Pasang di Bengkel CLIMAX SPORT</div>
                                        <div class="cs-lux-option-meta">Pemasangan presisi oleh teknisi resmi di Showroom Clinic</div>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label for="spFulfillDelivery" id="spCardDelivery" class="cs-lux-option-card">
                                        <input class="cs-lux-radio-input" type="radio" name="fulfillment_method" id="spFulfillDelivery" value="delivery" onchange="toggleSpFulfillment('delivery')">
                                        <div class="cs-lux-option-title"><i class="fa-solid fa-truck-fast me-1.5" style="color: #C8A96E;"></i>Kirim ke Alamat Customer</div>
                                        <div class="cs-lux-option-meta">Pengiriman aman terasuransi langsung ke lokasi Anda</div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Conditional: Jadwal Bengkel OR Alamat Pengiriman -->
                        <div id="spWorkshopScheduleWrap" class="mb-3">
                            <label class="cs-lux-label" for="spScheduleDate">TANGGAL KEDATANGAN BENGKEL <span class="req">*</span></label>
                            <input type="date" name="schedule_date" id="spScheduleDate" class="form-control cs-lux-input font-monospace" min="{{ date('Y-m-d') }}" value="{{ old('schedule_date', date('Y-m-d', strtotime('+1 day'))) }}" required>
                        </div>

                        <div id="spDeliveryAddressWrap" class="mb-3 d-none">
                            <label class="cs-lux-label" for="spShippingAddress">ALAMAT PENGIRIMAN LENGKAP <span class="req">*</span></label>
                            <textarea name="shipping_address" id="spShippingAddress" rows="2" class="form-control cs-lux-input" placeholder="Masukkan alamat lengkap, kecamatan, kota, dan kode pos">{{ old('shipping_address', $spLoggedCustomer->address ?? '') }}</textarea>
                        </div>

                        <!-- Metode Pembayaran & Catatan -->
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="cs-lux-label" for="buyPaymentMethod">METODE PEMBAYARAN <span class="req">*</span></label>
                                <select name="payment_method" id="buyPaymentMethod" class="form-select cs-lux-input" required>
                                    <option value="Transfer Bank BCA Priority">Transfer Bank BCA Priority</option>
                                    <option value="Mandiri Private Banking VA">Mandiri Private Banking VA</option>
                                    <option value="Escrow Climax Sport Showroom">Escrow Climax Sport Showroom</option>
                                    <option value="QRIS Climax Sport">QRIS Climax Sport</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="cs-lux-label" for="spNotes">CATATAN TAMBAHAN</label>
                                <textarea name="notes" id="spNotes" rows="2" class="form-control cs-lux-input" placeholder="Catatan khusus ukuran, jadwal pemasangan, atau instruksi pengiriman (opsional)">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <button type="button" class="cs-lux-btn-primary" onclick="goToSpStep2()">
                            LANJUT KE PEMBAYARAN
                        </button>
                    </div> <!-- /#spStep1 -->

                    <!-- ==================== STEP 2: TRANSFER & UPLOAD BUKTI ==================== -->
                    <div id="spStep2" class="d-none">
                        <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 mb-3 font-monospace" style="color: #C8A96E; font-size: 0.76rem;" onclick="goToSpStep1()">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Langkah 1
                        </button>

                        <!-- Ringkasan Tagihan -->
                        <div class="cs-lux-card mb-3">
                            <div class="font-monospace text-uppercase mb-2" style="font-size: 0.66rem; letter-spacing: 0.14em; color: #8E8E93;">RINGKASAN PESANAN SPAREPART</div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span style="color: #8E8E93;">Produk &amp; SKU</span>
                                <span class="fw-semibold text-end" id="spStep2ItemLabel" style="color: #F5F5F7;">-</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span style="color: #8E8E93;">Rincian Harga</span>
                                <span class="font-monospace text-end" id="spStep2FormulaLabel" style="color: #F5F5F7;">-</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span style="color: #8E8E93;">Pemenuhan</span>
                                <span class="text-end" id="spStep2FulfillLabel" style="color: #F5F5F7;">-</span>
                            </div>
                            <div class="d-flex justify-content-between pt-2 mt-2" style="border-top: 1px solid rgba(255,255,255,0.08);">
                                <span class="fw-semibold small" style="color: #F5F5F7;">Nominal Transfer</span>
                                <span class="font-monospace fw-bold fs-6" id="spStep2TotalLabel" style="color: #C8A96E;">Rp 0</span>
                            </div>
                        </div>

                        <!-- Rekening Escrow / Virtual Account Dinamis -->
                        <div class="cs-lux-card is-gold-subtle mb-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div>
                                    <div class="font-monospace text-uppercase" style="font-size: 0.64rem; letter-spacing: 0.14em; color: #C8A96E;">REKENING ESCROW / VIRTUAL ACCOUNT</div>
                                    <div class="fw-semibold" id="spStep2BankTitle" style="color: #F5F5F7; font-size: 0.92rem;">BCA Priority Escrow Account</div>
                                </div>
                                <button type="button" class="btn btn-sm font-monospace" id="btnCopySpEscrowAcc" onclick="copySpEscrowNumber()" style="background: rgba(200,169,110,0.16); color: #C8A96E; border: 1px solid rgba(200,169,110,0.4); font-size: 0.7rem;">
                                    <i class="fa-regular fa-copy me-1"></i>Salin No. Rek
                                </button>
                            </div>
                            <div class="font-monospace fw-bold fs-5 mb-1" id="spStep2AccountNumber" style="color: #FFFFFF; letter-spacing: 0.08em;">8800-1234-5678</div>
                            <div class="small" id="spStep2AccountHolder" style="color: #a1a1aa;">a.n. PT Climax Sport Indonesia &bull; KCU Sudirman Jakarta</div>
                        </div>

                        <!-- Upload Bukti Pembayaran Wajib + Preview -->
                        <div class="mb-4">
                            <label class="cs-lux-label" for="spPaymentProofInput">UPLOAD BUKTI PEMBAYARAN (JPG / PNG / WebP / PDF) <span class="req">*</span></label>
                            <input type="file" name="payment_proof" id="spPaymentProofInput" class="form-control cs-lux-input" accept="image/*,.pdf" required onchange="previewSpPaymentProof(this)">
                            <div class="small mt-1" style="color: #8E8E93; font-size: 0.72rem;">
                                Unggah struk transfer / bukti bayar (maks. 10 MB). Invoice digital akan terbit dengan status <strong>Menunggu Verifikasi Admin</strong>.
                            </div>

                            <div id="spProofPreviewWrap" class="d-none mt-3 p-2.5 rounded-3" style="background: #0a0a0c; border: 1px solid rgba(200,169,110,0.35);">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-monospace small" style="color: #C8A96E; font-size: 0.72rem;"><i class="fa-solid fa-eye me-1"></i>Pratinjau Bukti Pembayaran</span>
                                    <span class="font-monospace small text-truncate" id="spProofFileName" style="color: #a1a1aa; font-size: 0.7rem; max-width: 220px;"></span>
                                </div>
                                <img id="spProofImgPreview" src="" alt="Preview Bukti Pembayaran" class="img-fluid rounded-2 d-none mx-auto" style="max-height: 220px; object-fit: contain; display: block;">
                                <div id="spProofPdfPreview" class="d-none text-center py-3">
                                    <i class="fa-solid fa-file-pdf text-danger fs-2 mb-1 d-block"></i>
                                    <span class="small" style="color: #F5F5F7;">File PDF siap dikirim ke Admin</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="cs-lux-btn-primary">
                            <i class="fa-solid fa-paper-plane me-2"></i>KIRIM BUKTI &amp; TERBITKAN INVOICE
                        </button>
                    </div> <!-- /#spStep2 -->
                </form>
            </div>
        </div>
    </div>
</div>
@endpush

<script>
    const SP_ESCROW_ACCOUNTS = {
        'Transfer Bank BCA Priority': {
            title: 'BCA Priority Escrow Account',
            number: '8800-1234-5678',
            holder: 'a.n. PT Climax Sport Indonesia • KCU Sudirman Jakarta'
        },
        'Mandiri Private Banking VA': {
            title: 'Mandiri Private Banking Virtual Account',
            number: '8890-8100-9900-1234',
            holder: 'a.n. PT Climax Sport Indonesia • Mandiri Private VA'
        },
        'Escrow Climax Sport Showroom': {
            title: 'Escrow Climax Sport Official (Danamon Private)',
            number: '0221-8899-7766',
            holder: 'a.n. Climax Sport Escrow Indonesia • PIK Showroom'
        },
        'QRIS Climax Sport': {
            title: 'QRIS Resmi PT Climax Sport Indonesia',
            number: 'NMID: ID10260088991234',
            holder: 'Scan QRIS Climax Sport Official • Verifikasi Instan'
        }
    };

    let currentBuyProduct = { id: 0, name: '-', category: 'SPAREPART', sku: '-', price: 0, stock: 1 };

    function openBuyModal(idOrObj, name, price, maxStock, category, sku) {
        if (typeof idOrObj === 'object' && idOrObj !== null) {
            currentBuyProduct = {
                id: idOrObj.id,
                name: idOrObj.name || '-',
                category: (idOrObj.category || 'SPAREPART').toUpperCase(),
                sku: idOrObj.sku || '-',
                price: Number(idOrObj.price || 0),
                stock: Math.max(1, Number(idOrObj.stock || 1))
            };
        } else {
            currentBuyProduct = {
                id: idOrObj,
                name: name || '-',
                category: (category || 'SPAREPART').toUpperCase(),
                sku: sku || '-',
                price: Number(price || 0),
                stock: Math.max(1, Number(maxStock || 1))
            };
        }

        document.getElementById('buySparepartId').value = currentBuyProduct.id;
        document.getElementById('buyProductCategoryBadge').textContent = currentBuyProduct.category;
        document.getElementById('buyProductSku').textContent = 'SKU: ' + currentBuyProduct.sku;
        document.getElementById('buyProductStockLabel').textContent = 'Stok: ' + currentBuyProduct.stock + ' pcs';
        document.getElementById('buyProductName').textContent = currentBuyProduct.name;
        document.getElementById('buyProductPrice').textContent = 'Rp ' + currentBuyProduct.price.toLocaleString('id-ID') + ' / pcs';

        const qtyEl = document.getElementById('buyQty');
        qtyEl.value = 1;
        qtyEl.max = currentBuyProduct.stock;
        updateBuyTotal();

        // Reset ke Step 1 & bersihkan bukti lama
        const proofInput = document.getElementById('spPaymentProofInput');
        if (proofInput) proofInput.value = '';
        document.getElementById('spProofPreviewWrap')?.classList.add('d-none');
        goToSpStep1();

        bootstrap.Modal.getOrCreateInstance(document.getElementById('buySparepartModal')).show();
    }

    function updateBuyTotal() {
        const qtyEl = document.getElementById('buyQty');
        let qty = Math.max(1, parseInt(qtyEl?.value || '1', 10));
        if (currentBuyProduct.stock > 0 && qty > currentBuyProduct.stock) {
            qty = currentBuyProduct.stock;
            if (qtyEl) qtyEl.value = qty;
        }
        const total = currentBuyProduct.price * qty;
        const unitStr = 'Rp ' + currentBuyProduct.price.toLocaleString('id-ID');
        const totalStr = 'Rp ' + total.toLocaleString('id-ID');
        const formulaEl = document.getElementById('buyFormulaDisplay');
        const totalEl = document.getElementById('buyTotalDisplay');
        if (formulaEl) formulaEl.textContent = qty + ' × ' + unitStr;
        if (totalEl) totalEl.textContent = totalStr;
    }

    function toggleSpFulfillment(mode) {
        const wCard = document.getElementById('spCardWorkshop');
        const dCard = document.getElementById('spCardDelivery');
        const wWrap = document.getElementById('spWorkshopScheduleWrap');
        const dWrap = document.getElementById('spDeliveryAddressWrap');
        const dateInp = document.getElementById('spScheduleDate');
        const addrInp = document.getElementById('spShippingAddress');

        if (mode === 'delivery') {
            wCard?.classList.remove('is-active');
            dCard?.classList.add('is-active');
            wWrap?.classList.add('d-none');
            dWrap?.classList.remove('d-none');
            if (dateInp) dateInp.required = false;
            if (addrInp) addrInp.required = true;
        } else {
            dCard?.classList.remove('is-active');
            wCard?.classList.add('is-active');
            dWrap?.classList.add('d-none');
            wWrap?.classList.remove('d-none');
            if (addrInp) addrInp.required = false;
            if (dateInp) dateInp.required = true;
        }
    }

    function goToSpStep2() {
        const isDelivery = document.getElementById('spFulfillDelivery')?.checked;
        if (isDelivery) {
            const addr = (document.getElementById('spShippingAddress')?.value || '').trim();
            if (!addr) {
                alert('Silakan isi alamat pengiriman lengkap terlebih dahulu.');
                document.getElementById('spShippingAddress')?.focus();
                return;
            }
        } else {
            const dt = (document.getElementById('spScheduleDate')?.value || '').trim();
            if (!dt) {
                alert('Silakan pilih tanggal kedatangan bengkel terlebih dahulu.');
                document.getElementById('spScheduleDate')?.focus();
                return;
            }
        }

        const method = document.getElementById('buyPaymentMethod')?.value || 'Transfer Bank BCA Priority';
        const acc = SP_ESCROW_ACCOUNTS[method] || SP_ESCROW_ACCOUNTS['Transfer Bank BCA Priority'];
        const qty = Math.max(1, parseInt(document.getElementById('buyQty')?.value || '1', 10));
        const totalStr = document.getElementById('buyTotalDisplay')?.textContent?.trim() || 'Rp 0';
        const formulaStr = document.getElementById('buyFormulaDisplay')?.textContent?.trim() || '';

        document.getElementById('spStep2ItemLabel').textContent = `[${currentBuyProduct.category}] ${currentBuyProduct.name} (${currentBuyProduct.sku})`;
        document.getElementById('spStep2FormulaLabel').textContent = formulaStr;
        document.getElementById('spStep2FulfillLabel').textContent = isDelivery
            ? 'Kirim ke Alamat Customer'
            : 'Pasang di Bengkel (' + (document.getElementById('spScheduleDate')?.value || '-') + ')';
        document.getElementById('spStep2TotalLabel').textContent = totalStr;
        document.getElementById('spStep2BankTitle').textContent = acc.title;
        document.getElementById('spStep2AccountNumber').textContent = acc.number;
        document.getElementById('spStep2AccountHolder').textContent = acc.holder;

        document.getElementById('spStep1').classList.add('d-none');
        document.getElementById('spStep2').classList.remove('d-none');

        const p1 = document.getElementById('spStepPill1');
        const p2 = document.getElementById('spStepPill2');
        if (p1 && p2) {
            p1.style.background = 'rgba(255,255,255,0.04)';
            p1.style.color = '#8E8E93';
            p1.style.borderColor = 'rgba(255,255,255,0.1)';
            p2.style.background = 'rgba(200,169,110,0.18)';
            p2.style.color = '#C8A96E';
            p2.style.borderColor = 'rgba(200,169,110,0.45)';
        }
    }

    function goToSpStep1() {
        document.getElementById('spStep2')?.classList.add('d-none');
        document.getElementById('spStep1')?.classList.remove('d-none');

        const p1 = document.getElementById('spStepPill1');
        const p2 = document.getElementById('spStepPill2');
        if (p1 && p2) {
            p1.style.background = 'rgba(200,169,110,0.18)';
            p1.style.color = '#C8A96E';
            p1.style.borderColor = 'rgba(200,169,110,0.45)';
            p2.style.background = 'rgba(255,255,255,0.04)';
            p2.style.color = '#8E8E93';
            p2.style.borderColor = 'rgba(255,255,255,0.1)';
        }
    }

    function copySpEscrowNumber() {
        const num = document.getElementById('spStep2AccountNumber')?.textContent?.trim() || '';
        const btn = document.getElementById('btnCopySpEscrowAcc');
        if (!num) return;
        navigator.clipboard?.writeText(num.replace(/[^0-9A-Za-z]/g, '')).then(() => {
            if (btn) {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check me-1"></i>Tersalin';
                setTimeout(() => { btn.innerHTML = orig; }, 1800);
            }
        });
    }

    function previewSpPaymentProof(input) {
        const wrap = document.getElementById('spProofPreviewWrap');
        const imgEl = document.getElementById('spProofImgPreview');
        const pdfEl = document.getElementById('spProofPdfPreview');
        const nameEl = document.getElementById('spProofFileName');

        if (!input.files || !input.files[0]) {
            wrap.classList.add('d-none');
            return;
        }
        const file = input.files[0];
        nameEl.textContent = file.name;
        wrap.classList.remove('d-none');

        if (file.type && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                imgEl.src = e.target.result;
                imgEl.classList.remove('d-none');
                pdfEl.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            imgEl.classList.add('d-none');
            imgEl.src = '';
            pdfEl.classList.remove('d-none');
        }
    }
</script>
@endauth
