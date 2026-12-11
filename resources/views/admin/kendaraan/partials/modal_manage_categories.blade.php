<!-- ======================================================== -->
<!-- MODAL KELOLA & HAPUS KATEGORI KOLEKSI (MODULAR PARTIAL) -->
<!-- ======================================================== -->
<div class="modal fade" id="modalManageCategories" tabindex="-1" aria-labelledby="modalManageCategoriesLabel" aria-hidden="true" style="z-index: 1070 !important;">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden font-jakarta" style="border: 1px solid #e2e8f0 !important;">
            <div class="modal-header border-bottom py-3 px-4 bg-white">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="badge p-2 rounded-circle" style="background: #fee2e2 !important; color: #ef4444;">
                        <i class="bi bi-trash3-fill fs-6"></i>
                    </span>
                    <div>
                        <h6 class="modal-title fw-bold text-dark mb-0 font-jakarta" id="modalManageCategoriesLabel" style="font-size: 0.95rem;">
                            Kelola & Hapus Kategori Koleksi
                        </h6>
                        <small class="text-muted text-xs">
                            Hapus kategori dari katalog atau pindahkan unit mobil ke kategori lain
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
            </div>

            <div class="modal-body p-4" style="background: #f8fafc; max-height: 65vh; overflow-y: auto;">
                <!-- Alert Info / Feedback -->
                <div id="categoryManagerAlert" class="alert d-none py-2 px-3 mb-3 rounded-3" style="font-size: 0.82rem;"></div>

                <!-- Section Pemindahan Mobil (Muncul jika kategori yang dihapus memiliki mobil aktif) -->
                <div id="categoryReassignSection" class="p-3.5 rounded-3 border bg-white mb-3 d-none shadow-xs" style="border-color: #fecaca !important; background: #fffbfb !important;">
                    <div class="d-flex align-items-center gap-2 mb-2 text-danger">
                        <i class="bi bi-shield-exclamation fs-5"></i>
                        <h6 class="fw-bold mb-0 text-dark font-jakarta" style="font-size: 0.88rem;">Pindahkan Unit Mobil Sebelum Menghapus</h6>
                    </div>
                    <p class="text-muted small mb-2.5" id="reassignNoticeText" style="font-size: 0.8rem; line-height: 1.4;">
                        Kategori ini memiliki unit mobil aktif. Agar data spesifikasi mobil tetap aman, silakan pilih kategori tujuan untuk memindahkan mobil:
                    </p>
                    <input type="hidden" id="reassignSourceCategoryId" value="">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 0.8rem;">Pindahkan Semua Mobil ke Kategori:</label>
                        <select class="form-select text-dark fw-medium px-3" id="reassignTargetSelect" style="font-size: 0.85rem; height: 42px; border-radius: 8px; border-color: #cbd5e1;">
                            <!-- Populated dynamically via JS -->
                        </select>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <button type="button" class="btn btn-sm btn-white border px-3 fw-semibold text-secondary" onclick="cancelReassignMode()" style="border-radius: 8px; font-size: 0.8rem;">Batal</button>
                        <button type="button" class="btn btn-sm btn-danger px-3.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" onclick="executeReassignAndDelete()" id="btnConfirmReassign" style="border-radius: 8px; font-size: 0.8rem; background: #dc2626;">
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
                    <span class="badge bg-white text-dark border font-monospace px-2 py-0.5" id="categoryManagerBadgeTotal" style="font-size: 0.7rem; border-color: #e2e8f0 !important;">
                        0 Kategori
                    </span>
                </div>

                <!-- Container Baris Kategori -->
                <div id="categoryManagerListContainer" class="d-flex flex-column gap-2 font-jakarta">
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
    #modalManageCategories {
        z-index: 1070 !important;
    }
    .modal-backdrop + .modal-backdrop {
        z-index: 1065 !important;
    }
</style>

<script>
    let globalCategoriesData = [];

    // Buka modal kelola kategori (opsional dengan target yang langsung difokuskan)
    function openCategoryManagerModal(preselectedId = null) {
        const modalEl = document.getElementById('modalManageCategories');
        if (!modalEl) return;
        const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        bsModal.show();
        loadCategoryManagerList(preselectedId);
    }

    // Ambil data kategori via AJAX JSON
    function loadCategoryManagerList(preselectedId = null) {
        const container = document.getElementById('categoryManagerListContainer');
        if (!container) return;
        container.innerHTML = '<div class="text-center py-4 text-muted small"><div class="spinner-border spinner-border-sm text-secondary me-2"></div> Memuat daftar kategori...</div>';

        fetch('{{ route("admin.kategori-kendaraan.index") }}', {
            headers: { 
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.categories) {
                globalCategoriesData = data.categories;
                renderCategoryManagerRows(data.categories);
                if (preselectedId) {
                    const targetCat = data.categories.find(c => c.id == preselectedId);
                    if (targetCat) {
                        confirmDeleteCategory(targetCat.id, targetCat.name, targetCat.kendaraans_count);
                    }
                }
            }
        })
        .catch(err => {
            console.error(err);
            container.innerHTML = '<div class="text-danger small p-3 text-center">Gagal memuat kategori. Pastikan koneksi server aktif.</div>';
        });
    }

    // Render baris list kategori
    function renderCategoryManagerRows(categories) {
        const container = document.getElementById('categoryManagerListContainer');
        const badgeTotal = document.getElementById('categoryManagerBadgeTotal');
        if (badgeTotal) badgeTotal.textContent = categories.length + ' Kategori';

        if (!container) return;
        if (categories.length === 0) {
            container.innerHTML = '<div class="text-center py-4 text-muted small">Belum ada kategori kendaraan.</div>';
            return;
        }

        container.innerHTML = '';
        categories.forEach(cat => {
            const row = document.createElement('div');
            row.className = 'p-3 rounded-3 bg-white border d-flex align-items-center justify-content-between gap-3 shadow-xs';
            row.id = `cat-manager-item-${cat.id}`;
            row.style.borderColor = '#e2e8f0';

            const hasCars = cat.kendaraans_count > 0;
            const countBadge = hasCars 
                ? `<span class="badge px-2 py-1 rounded-pill fw-medium" style="background: #e2e8f0; color: #1e293b; font-size: 0.72rem;"><i class="bi bi-car-front-fill me-1"></i> ${cat.kendaraans_count} Unit Mobil</span>`
                : `<span class="badge px-2 py-1 rounded-pill fw-normal" style="background: #f1f5f9; color: #64748b; font-size: 0.72rem;">0 Unit (Kosong)</span>`;

            row.innerHTML = `
                <div class="d-flex align-items-center gap-2.5">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px; background: #f8fafc; border: 1px solid #e2e8f0;">
                        <i class="bi bi-tag-fill text-dark" style="font-size: 0.88rem;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0 font-jakarta" style="font-size: 0.88rem;">${cat.name}</h6>
                        <div class="mt-0.5">${countBadge}</div>
                    </div>
                </div>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1.5 px-3 py-1 fw-semibold shadow-xs" 
                            style="border-radius: 8px; font-size: 0.78rem; transition: all 0.2s ease;" 
                            onclick="confirmDeleteCategory(${cat.id}, '${cat.name.replace(/'/g, "\\'")}', ${cat.kendaraans_count})" 
                            title="Hapus Kategori ${cat.name}">
                        <i class="bi bi-trash3"></i>
                        <span>Hapus</span>
                    </button>
                </div>
            `;
            container.appendChild(row);
        });
    }

    // Konfirmasi proses hapus
    function confirmDeleteCategory(catId, catName, carsCount) {
        const alertBox = document.getElementById('categoryManagerAlert');
        const reassignSection = document.getElementById('categoryReassignSection');

        if (alertBox) alertBox.classList.add('d-none');

        // Jika ada mobil yang terdaftar di kategori ini:
        if (carsCount > 0) {
            if (reassignSection) {
                document.getElementById('reassignSourceCategoryId').value = catId;
                document.getElementById('reassignNoticeText').innerHTML = `
                    Kategori <strong>"${catName}"</strong> saat ini digunakan oleh <strong>${carsCount} unit mobil</strong>. 
                    Agar data mobil tidak terhapus, pilih kategori tujuan pemindahan:
                `;

                const targetSelect = document.getElementById('reassignTargetSelect');
                targetSelect.innerHTML = '';
                const otherCats = globalCategoriesData.filter(c => c.id != catId);
                
                if (otherCats.length === 0) {
                    alert(`Kategori "${catName}" memiliki ${carsCount} mobil dan tidak ada kategori lain sebagai tujuan pemindahan. Buat kategori baru terlebih dahulu.`);
                    return;
                }

                otherCats.forEach(other => {
                    const opt = document.createElement('option');
                    opt.value = other.id;
                    opt.textContent = `${other.name} (${other.kendaraans_count} unit saat ini)`;
                    targetSelect.appendChild(opt);
                });

                reassignSection.classList.remove('d-none');
                reassignSection.scrollIntoView({ behavior: 'smooth' });
            }
        } else {
            // Jika 0 mobil (kosong): langsung konfirmasi
            if (confirm(`Apakah Anda yakin ingin menghapus kategori "${catName}" dari katalog?`)) {
                sendDeleteCategoryRequest(catId, null);
            }
        }
    }

    function cancelReassignMode() {
        const reassignSection = document.getElementById('categoryReassignSection');
        if (reassignSection) reassignSection.classList.add('d-none');
    }

    function executeReassignAndDelete() {
        const sourceId = document.getElementById('reassignSourceCategoryId').value;
        const targetId = document.getElementById('reassignTargetSelect').value;
        if (!sourceId || !targetId) return;

        const targetOption = document.querySelector(`#reassignTargetSelect option[value="${targetId}"]`);
        const targetName = targetOption ? targetOption.textContent : 'kategori baru';

        if (confirm(`Unit mobil akan dipindahkan ke ${targetName}, lalu kategori ini akan dihapus. Lanjutkan?`)) {
            sendDeleteCategoryRequest(sourceId, targetId);
        }
    }

    // Kirim request DELETE via AJAX
    function sendDeleteCategoryRequest(catId, targetId = null) {
        const alertBox = document.getElementById('categoryManagerAlert');
        const csrfToken = document.querySelector('meta[name="csrf-token"]') 
            ? document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            : '{{ csrf_token() }}';

        let bodyData = { 
            _token: csrfToken, 
            _method: 'DELETE' 
        };
        if (targetId) {
            bodyData.target_category_id = targetId;
        }

        fetch(`/admin/kategori-kendaraan/${catId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(bodyData)
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal menghapus kategori');
            return data;
        })
        .then(data => {
            if (alertBox) {
                alertBox.className = 'alert alert-success py-2.5 px-3 mb-3 rounded-3 shadow-xs';
                alertBox.innerHTML = `<i class="bi bi-check-circle-fill me-1.5"></i> ${data.message}`;
                alertBox.classList.remove('d-none');
            }
            if (window.showAdminToast) {
                window.showAdminToast(data.message, 'success');
            }

            cancelReassignMode();

            // Hapus dari dropdown di seluruh tampilan
            removeCategoryFromAllDropdowns(catId, targetId);

            // Muat ulang list kategori
            loadCategoryManagerList();
        })
        .catch(err => {
            if (alertBox) {
                alertBox.className = 'alert alert-danger py-2.5 px-3 mb-3 rounded-3 shadow-xs';
                alertBox.innerHTML = `<i class="bi bi-exclamation-octagon-fill me-1.5"></i> ${err.message}`;
                alertBox.classList.remove('d-none');
            } else {
                alert(err.message);
            }
        });
    }

    // Helper sinkronisasi dropdown form setelah kategori dihapus
    function removeCategoryFromAllDropdowns(deletedId, targetId = null) {
        const selectIds = ['selectKatQuick', 'selectKatEdit', 'selectKatCreate'];
        selectIds.forEach(id => {
            const sel = document.getElementById(id);
            if (sel) {
                const opt = sel.querySelector(`option[value="${deletedId}"]`);
                if (opt) opt.remove();

                if (sel.value == deletedId) {
                    sel.value = targetId ? targetId : '';
                    if (id === 'selectKatQuick' && typeof checkSelectKatQuick === 'function') checkSelectKatQuick(sel);
                    if (id === 'selectKatEdit' && typeof checkSelectKatEdit === 'function') checkSelectKatEdit(sel);
                    if (id === 'selectKatCreate' && typeof checkSelectKatCreate === 'function') checkSelectKatCreate(sel);
                }
            }
        });

        // Sinkronkan ke filter index jika ada
        const filterSelect = document.querySelector('select[name="category"]');
        if (filterSelect) {
            const fOpt = filterSelect.querySelector(`option[value="${deletedId}"]`);
            if (fOpt) fOpt.remove();
        }
    }

    // Trigger hapus langsung dari tombol trash di samping dropdown
    function deleteCurrentSelectedCategory(selectId) {
        const sel = document.getElementById(selectId);
        if (!sel || !sel.value || sel.value === '__NEW__') {
            alert('Pilih kategori yang ingin dihapus terlebih dahulu.');
            return;
        }
        openCategoryManagerModal(sel.value);
    }
</script>
