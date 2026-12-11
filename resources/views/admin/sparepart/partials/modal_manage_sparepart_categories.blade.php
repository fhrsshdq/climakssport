<!-- ======================================================== -->
<!-- MODAL KELOLA & HAPUS KATEGORI SPAREPART (MODULAR PARTIAL) -->
<!-- ======================================================== -->
<div class="modal fade" id="modalManageSparepartCategories" tabindex="-1" aria-labelledby="modalManageSparepartCategoriesLabel" aria-hidden="true" style="z-index: 1070 !important;">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden font-jakarta" style="border: 1px solid #e2e8f0 !important;">
            <div class="modal-header border-bottom py-3 px-4 bg-white">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="badge p-2 rounded-circle" style="background: #fee2e2 !important; color: #ef4444;">
                        <i class="bi bi-trash3-fill fs-6"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0 font-jakarta" id="modalManageSparepartCategoriesLabel" style="font-size: 0.95rem;">
                            Kelola & Hapus Kategori Sparepart
                        </h6>
                        <small class="text-muted text-xs">
                            Hapus kategori dari katalog atau pindahkan produk sparepart ke kategori lain
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
            </div>

            <div class="modal-body p-4" style="background: #f8fafc; max-height: 65vh; overflow-y: auto;">
                <!-- Alert Info / Feedback -->
                <div id="spCategoryManagerAlert" class="alert d-none py-2 px-3 mb-3 rounded-3" style="font-size: 0.82rem;"></div>

                <!-- Section Pemindahan Produk (Muncul jika kategori yang dihapus memiliki produk aktif) -->
                <div id="spCategoryReassignSection" class="p-3.5 rounded-3 border bg-white mb-3 d-none shadow-xs" style="border-color: #fecaca !important; background: #fffbfb !important;">
                    <div class="d-flex align-items-center gap-2 mb-2 text-danger">
                        <i class="bi bi-shield-exclamation fs-5"></i>
                        <h6 class="fw-bold mb-0 text-dark font-jakarta" style="font-size: 0.88rem;">Pindahkan Produk Sebelum Menghapus</h6>
                    </div>
                    <p class="text-muted small mb-2.5" id="spReassignNoticeText" style="font-size: 0.8rem; line-height: 1.4;">
                        Kategori ini memiliki produk aktif. Agar data sparepart tetap aman, silakan pilih kategori tujuan:
                    </p>
                    <input type="hidden" id="spReassignSourceCategoryId" value="">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 0.8rem;">Pindahkan Semua Produk ke Kategori:</label>
                        <select class="form-select text-dark fw-medium px-3" id="spReassignTargetSelect" style="font-size: 0.85rem; height: 42px; border-radius: 8px; border-color: #cbd5e1;">
                            <!-- Populated dynamically via JS -->
                        </select>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <button type="button" class="btn btn-sm btn-white border px-3 fw-semibold text-secondary" onclick="cancelSpReassignMode()" style="border-radius: 8px; font-size: 0.8rem;">Batal</button>
                        <button type="button" class="btn btn-sm btn-danger px-3.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" onclick="executeSpReassignAndDelete()" id="btnSpConfirmReassign" style="border-radius: 8px; font-size: 0.8rem; background: #dc2626;">
                            <i class="bi bi-arrow-right-circle"></i>
                            <span>Pindahkan & Hapus</span>
                        </button>
                    </div>
                </div>

                <!-- Header List Kategori -->
                <div class="d-flex align-items-center justify-content-between mb-2.5 px-1 font-jakarta">
                    <span class="text-xs fw-bold text-uppercase text-muted" style="letter-spacing: 0.05em; font-size: 0.72rem;">
                        Daftar Kategori Tersedia
                    </span>
                    <span class="badge bg-white text-dark border font-monospace px-2 py-0.5" id="spCategoryManagerBadgeTotal" style="font-size: 0.7rem; border-color: #e2e8f0 !important;">
                        0 Kategori
                    </span>
                </div>

                <!-- Container Baris Kategori -->
                <div id="spCategoryManagerListContainer" class="d-flex flex-column gap-2 font-jakarta">
                    <div class="text-center py-4 text-muted small">
                        <div class="spinner-border spinner-border-sm text-secondary me-2"></div> Memuat daftar kategori...
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top bg-white py-2.5 px-4 d-flex align-items-center justify-content-between font-jakarta">
                <span class="text-muted text-xs">Perubahan kategori langsung disinkronkan ke form.</span>
                <button type="button" class="btn btn-dark btn-sm rounded-pill px-4 fw-semibold shadow-xs" data-bs-dismiss="modal" style="background: #0f172a; font-size: 0.82rem;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Multi-modal backdrop layering */
    #modalManageSparepartCategories {
        z-index: 1070 !important;
    }
    .modal-backdrop + .modal-backdrop {
        z-index: 1065 !important;
    }
</style>

<script>
    let globalSpCategoriesData = [];

    // Buka modal kelola kategori
    function openSparepartCategoryManagerModal(preselectedId = null) {
        const modalEl = document.getElementById('modalManageSparepartCategories');
        if (!modalEl) return;
        const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        bsModal.show();
        loadSpCategoryManagerList(preselectedId);
    }

    // Ambil data kategori via AJAX JSON
    function loadSpCategoryManagerList(preselectedId = null) {
        const container = document.getElementById('spCategoryManagerListContainer');
        if (!container) return;

        fetch('{{ route("admin.kategori-sparepart.index") }}', {
            headers: { 
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && Array.isArray(data.categories)) {
                globalSpCategoriesData = data.categories;
                renderSpCategoryListRows(data.categories, preselectedId);
                syncFormSparepartCategoryDropdowns(data.categories);
            } else {
                container.innerHTML = `<div class="text-danger small text-center py-3">Gagal memuat kategori.</div>`;
            }
        })
        .catch(err => {
            console.error('Error fetching sparepart categories:', err);
            container.innerHTML = `<div class="text-danger small text-center py-3">Terjadi gangguan jaringan saat memuat kategori.</div>`;
        });
    }

    // Render baris tiap kategori dalam modal
    function renderSpCategoryListRows(categories, highlightId = null) {
        const container = document.getElementById('spCategoryManagerListContainer');
        const badgeTotal = document.getElementById('spCategoryManagerBadgeTotal');
        if (!container) return;

        if (badgeTotal) badgeTotal.textContent = `${categories.length} Kategori`;

        if (!categories || categories.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4 text-muted small bg-white rounded-3 border">
                    <i class="bi bi-inbox fs-3 d-block text-secondary mb-1"></i>
                    Belum ada kategori suku cadang.
                </div>
            `;
            return;
        }

        let html = '';
        categories.forEach(cat => {
            const isHighlighted = highlightId && cat.id == highlightId;
            const itemsCount = cat.spareparts_count || 0;
            const safeCatName = escapeHtml(cat.name);

            html += `
                <div class="d-flex align-items-center justify-content-between p-2.5 rounded-3 bg-white border ${isHighlighted ? 'border-primary shadow-xs' : 'border-slate-200'}" id="sp-cat-row-${cat.id}" style="transition: all 0.15s ease;">
                    <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                        <div class="rounded-2 d-flex align-items-center justify-content-center bg-light border text-secondary" style="width: 32px; height: 32px; flex-shrink: 0;">
                            <i class="bi bi-box-seam" style="font-size: 0.85rem;"></i>
                        </div>
                        <div class="text-truncate">
                            <span class="fw-bold text-dark d-block text-truncate" style="font-size: 0.88rem;" title="${safeCatName}">${safeCatName}</span>
                            <span class="text-muted" style="font-size: 0.72rem;">
                                <i class="bi bi-boxes me-0.5"></i> ${itemsCount} produk terdaftar
                            </span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-1.5 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-white border d-flex align-items-center justify-content-center text-danger hover-danger" 
                                onclick="handleSpCategoryDeleteClick(${cat.id}, '${escapeQuote(cat.name)}', ${itemsCount})"
                                title="Hapus Kategori '${safeCatName}'" 
                                style="width: 30px; height: 30px; border-radius: 6px; border-color: #fee2e2 !important; background: #fffdfd;">
                            <i class="bi bi-trash3" style="font-size: 0.75rem;"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
    }

    // Handler ketika tombol hapus pada baris diklik
    function handleSpCategoryDeleteClick(catId, catName, itemsCount) {
        hideSpCategoryAlert();

        if (itemsCount > 0) {
            // Mode reassign: tawarkan memindahkan produk
            showSpReassignMode(catId, catName, itemsCount);
        } else {
            // Langsung konfirmasi hapus
            if (confirm(`Yakin ingin menghapus kategori "${catName}"?`)) {
                sendDeleteSpCategoryRequest(catId);
            }
        }
    }

    // Buka tampilan reassign
    function showSpReassignMode(catId, catName, itemsCount) {
        const reassignSection = document.getElementById('spCategoryReassignSection');
        const sourceIdInput = document.getElementById('spReassignSourceCategoryId');
        const noticeText = document.getElementById('spReassignNoticeText');
        const targetSelect = document.getElementById('spReassignTargetSelect');

        if (!reassignSection || !targetSelect) return;

        sourceIdInput.value = catId;
        noticeText.innerHTML = `Kategori <strong>${escapeHtml(catName)}</strong> memiliki <strong>${itemsCount} produk sparepart aktif</strong>. Silakan pilih kategori tujuan sebelum menghapus:`;

        let optHtml = '<option value="">-- Pilih Kategori Tujuan --</option>';
        globalSpCategoriesData.forEach(c => {
            if (c.id != catId) {
                optHtml += `<option value="${c.id}">${escapeHtml(c.name)} (${c.spareparts_count || 0} produk)</option>`;
            }
        });
        targetSelect.innerHTML = optHtml;

        reassignSection.classList.remove('d-none');
        reassignSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function cancelSpReassignMode() {
        const reassignSection = document.getElementById('spCategoryReassignSection');
        if (reassignSection) reassignSection.classList.add('d-none');
        const sourceIdInput = document.getElementById('spReassignSourceCategoryId');
        if (sourceIdInput) sourceIdInput.value = '';
    }

    function executeSpReassignAndDelete() {
        const sourceId = document.getElementById('spReassignSourceCategoryId')?.value;
        const targetSelect = document.getElementById('spReassignTargetSelect');
        const targetId = targetSelect?.value;

        if (!sourceId) return;

        if (!targetId) {
            alert('Silakan pilih kategori tujuan pemindahan produk!');
            targetSelect?.focus();
            return;
        }

        const targetName = targetSelect.options[targetSelect.selectedIndex].text;
        if (!confirm(`Pindahkan semua produk ke kategori "${targetName}" dan hapus kategori sumber?`)) {
            return;
        }

        sendDeleteSpCategoryRequest(sourceId, targetId);
    }

    // Kirim request DELETE via AJAX
    function sendDeleteSpCategoryRequest(catId, targetId = null) {
        const alertBox = document.getElementById('spCategoryManagerAlert');
        const csrfToken = document.querySelector('meta[name="csrf-token"]') 
            ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
            : '{{ csrf_token() }}';

        const payload = {
            _token: csrfToken,
            _method: 'DELETE'
        };
        if (targetId) {
            payload.target_category_id = targetId;
        } else {
            payload.force_delete = true;
        }

        fetch(`/admin/kategori-sparepart/${catId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                cancelSpReassignMode();
                showSpCategoryAlert(data.message || 'Kategori berhasil dihapus.', 'success');
                if (typeof window.showAdminToast === 'function') {
                    window.showAdminToast(data.message || 'Kategori berhasil dihapus.', 'success');
                }
                loadSpCategoryManagerList();
            } else {
                showSpCategoryAlert(data.message || 'Gagal menghapus kategori.', 'danger');
            }
        })
        .catch(err => {
            console.error('Error deleting sparepart category:', err);
            showSpCategoryAlert('Terjadi kesalahan jaringan saat menghapus kategori.', 'danger');
        });
    }

    function showSpCategoryAlert(msg, type = 'info') {
        const alertBox = document.getElementById('spCategoryManagerAlert');
        if (!alertBox) return;
        alertBox.className = `alert alert-${type} py-2 px-3 mb-3 rounded-3 font-jakarta d-block`;
        alertBox.textContent = msg;
    }

    function hideSpCategoryAlert() {
        const alertBox = document.getElementById('spCategoryManagerAlert');
        if (!alertBox) return;
        alertBox.className = 'alert d-none';
        alertBox.textContent = '';
    }

    // Sinkronkan daftar kategori ke select form di halaman induk
    function syncFormSparepartCategoryDropdowns(categories) {
        const selects = [
            document.getElementById('selectKatSpCreate'),
            document.getElementById('selectKatSpEdit')
        ].filter(el => el !== null);

        selects.forEach(sel => {
            const currentVal = sel.value;
            let html = '<option value="">-- Pilih Kategori --</option>';
            categories.forEach(c => {
                const selected = (c.id == currentVal) ? 'selected' : '';
                html += `<option value="${c.id}" ${selected}>${escapeHtml(c.name)}</option>`;
            });
            html += '<option value="__NEW__" class="fw-bold text-dark">+ Ketik Kategori Baru...</option>';
            sel.innerHTML = html;
        });

        // Sinkronkan datalist jika ada
        const datalists = [
            document.getElementById('listKatSpDatalistCreate'),
            document.getElementById('listKatSpDatalistEdit')
        ].filter(el => el !== null);

        datalists.forEach(dl => {
            let dlHtml = '';
            categories.forEach(c => {
                dlHtml += `<option value="${escapeHtml(c.name)}">`;
            });
            dl.innerHTML = dlHtml;
        });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function escapeQuote(str) {
        if (!str) return '';
        return String(str).replace(/'/g, "\\'").replace(/"/g, '\\"');
    }
</script>
