// petro-inventory/assets/js/purchasing.js (Lengkap & Diperbarui)

document.addEventListener('DOMContentLoaded', () => {

    // --- State & Variabel Global ---
    // Menyimpan data yang diambil dari server untuk digunakan di berbagai fungsi
    let allRawMaterials = [];
    let currentPurchasePlans = [];
    // Variabel untuk menyimpan data sementara saat proses pemesanan
    let activePurchasePlan = {};
    let activeSupplier = {};
    let activePurchaseOrderForReport = null; // Menyimpan ID Purchase Order untuk laporan

    // Menyimpan referensi ke elemen DOM yang sering digunakan
    const pages = document.querySelectorAll('.page');
    const navItems = document.querySelectorAll('.nav-item');

    // Melacak halaman yang sedang aktif dan riwayat navigasi
    let currentPageId = 'page-order-to-supplier';
    let navigationHistory = [];

    
    // --- Fungsi Helper (Bantuan) ---

    /**
     * Mengubah angka menjadi format mata uang Rupiah (IDR).
     * @param {number} number - Angka yang akan diformat.
     * @returns {string} - String dalam format mata uang, contoh: "Rp 1.500.000".
     */
    const formatCurrency = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    
    /**
     * Fungsi umum untuk mengambil data dari API backend.
     * @param {string} url - URL endpoint API.
     * @param {object} options - Opsi tambahan untuk fetch (misal: method, body).
     * @returns {Promise<object|null>} - Data JSON dari server atau null jika terjadi error.
     */
    async function fetchData(url, options = {}) {
        try {
            const response = await fetch(url, options);
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({ message: `HTTP error! status: ${response.status}` }));
                throw new Error(errorData.message);
            }
            return await response.json();
        } catch (error) {
            console.error("Fetch/Process error:", error);
            alert("Terjadi kesalahan: " + error.message);
            return null;
        }
    }

    // --- Fungsi Navigasi ---

    /**
     * Menampilkan halaman yang dipilih dan menyembunyikan yang lain.
     * @param {string} pageId - ID dari elemen halaman yang akan ditampilkan.
     * @param {boolean} isBack - Menandakan apakah navigasi ini adalah hasil dari tombol "kembali".
     */
    const showPage = (pageId, isBack = false) => {
        if (!isBack && currentPageId !== pageId) {
            navigationHistory.push(currentPageId);
        }
        pages.forEach(page => page.classList.add('hidden'));
        const newPage = document.getElementById(pageId);
        if (newPage) {
            newPage.classList.remove('hidden');
            currentPageId = pageId;
        } else {
            console.error(`Page with id "${pageId}" not found.`);
            // Jika halaman tidak ditemukan, kembali ke halaman default
            document.getElementById('page-order-to-supplier').classList.remove('hidden');
            currentPageId = 'page-order-to-supplier';
        }
    };

    /**
     * Mengupdate item menu yang aktif di sidebar.
     * @param {string} navId - ID dari elemen navigasi yang akan diaktifkan.
     */
    const updateActiveNav = (navId) => {
        navItems.forEach(item => item.classList.remove('active'));
        const activeItem = document.getElementById(navId);
        if(activeItem) activeItem.classList.add('active');
    };

    // --- Fungsi Render Tampilan ---

    /**
     * Merender kartu-kartu notifikasi stok.
     */
    const renderNotificationStock = () => {
        const grid = document.getElementById('notification-stock-grid');
        if (!grid) return;
        grid.innerHTML = '';
        allRawMaterials.forEach(rm => {
            let stockStatusLabel = (rm.stock == 0) ? '<div class="stock-status out-of-stock">Stok Habis</div>' : '';
            grid.innerHTML += `
                <div class="card">
                    ${stockStatusLabel}
                    <img src="${rm.img}" alt="${rm.name}" onerror="this.onerror=null;this.src='https://placehold.co/400x400?text=Gambar+Tidak+Tersedia';">
                    <h3>${rm.name}</h3>
                    <p>${rm.stock} ${rm.unit}</p>
                </div>`;
        });
    };
    
    /**
     * Merender daftar item di halaman "Pesan ke Supplier".
     * @param {Array} plans - Array data rencana pembelian.
     */
    const renderOrderList = (plans) => {
        const container = document.getElementById('order-to-supplier-list-container');
        if (!container) return;
        
        container.innerHTML = '';
        if (!plans || plans.length === 0) {
            container.innerHTML = '<p style="text-align:center; color: #6c757d; padding: 2rem;">Tidak ada rencana pembelian.</p>';
            return;
        }

        plans.forEach(plan => {
            const subtotal = parseFloat(plan.price_per_unit) * parseFloat(plan.quantity);
            let supplierHTML = (plan.status === 'Telah Dipesan') 
                ? `<div class="supplier-info">${plan.nama_supplier || 'N/A'}</div>`
                : `<div class="supplier-info"><span>Pilih Supplier &nbsp; ▼</span></div>`;
            let statusHTML = (plan.status === 'Telah Dipesan')
                ? `<span class="status-badge status-telah-dipesan">Telah Dipesan</span>`
                : `Status: ${plan.status}`;

            container.innerHTML += `
                <div class="order-item" data-plan-id="${plan.id}" data-status="${plan.status}">
                    <img src="${plan.img}" alt="${plan.name}" onerror="this.onerror=null;this.src='https://placehold.co/60x60/e1e1e1/909090?text=...';">
                    <div class="product-info"><h4>${plan.name}</h4><p>${statusHTML}</p></div>
                    <div class="quantity-display">${plan.quantity} ${plan.unit}</div>
                    <div class="price-info">${formatCurrency(plan.price_per_unit)} / ${plan.unit}</div>
                    <div class="subtotal-info">${formatCurrency(subtotal)}</div>
                    ${supplierHTML}
                </div>`;
        });
    };

    /**
     * Merender tabel daftar supplier.
     * @param {Array} suppliers - Array data supplier.
     * @param {string} materialName - Nama bahan baku untuk judul.
     */
    const renderSupplierList = (suppliers, materialName) => {
        const container = document.getElementById('supplier-list-container');
        const subtitle = document.getElementById('supplier-list-subtitle');
        if (!container || !subtitle) return;
        subtitle.textContent = `Supplier untuk ${materialName}`;
        container.innerHTML = '';

        if (!suppliers || suppliers.length === 0) {
            container.innerHTML = '<p style="text-align:center; color: #6c757d;">Tidak ada supplier untuk bahan baku ini.</p>';
            return;
        }

        let tableHTML = `<table class="supplier-table"><thead><tr><th>Supplier</th><th>Alamat</th><th>Email</th><th>Biaya Kirim</th></tr></thead><tbody>`;
        suppliers.forEach(s => {
            tableHTML += `
                <tr data-supplier-id="${s.IDsupplier}" data-supplier-name="${s.nama_supplier}" data-shipping-cost="${s.biaya_kirim}">
                    <td><strong>${s.nama_supplier}</strong><br><small>#${s.IDsupplier}</small></td>
                    <td>${s.alamat}</td>
                    <td><a href="mailto:${s.email}">${s.email}</a></td>
                    <td>${formatCurrency(s.biaya_kirim)}</td>
                </tr>`;
        });
        tableHTML += '</tbody></table>';
        container.innerHTML = tableHTML;
    };
    
    /**
     * Merender daftar rencana pembelian di halamannya sendiri.
     * @param {Array} plans - Array data rencana pembelian.
     */
    const renderPurchasePlans = (plans) => {
        const container = document.getElementById('purchase-plan-list-container');
        if (!container) return;
        container.innerHTML = '';
        if (!plans || plans.length === 0) {
            container.innerHTML = '<p style="text-align:center; color: #6c757d;">Belum ada rencana pembelian yang dibuat.</p>';
            return;
        }

        plans.forEach(plan => {
            const subtotal = parseFloat(plan.price_per_unit) * parseFloat(plan.quantity);
            const statusText = plan.status === 'Telah Dipesan' 
                ? `<span class="status-badge status-telah-dipesan">${plan.status}</span>`
                : `Status: ${plan.status}`;

            container.innerHTML += `
                <div class="plan-list-item">
                    <img src="${plan.img}" alt="${plan.name}" onerror="this.onerror=null;this.src='https://placehold.co/60x60/e1e1e1/909090?text=...';">
                    <div class="plan-info"><h4>${plan.name}</h4><p>${statusText}</p></div>
                    <div class="plan-details">
                        <div><span class="label">Quantity</span><span class="value">${plan.quantity} ${plan.unit}</span></div>
                        <div><span class="label">Price</span><span class="value">${formatCurrency(plan.price_per_unit)} / ${plan.unit}</span></div>
                        <div><span class="label">Subtotal</span><span class="value">${formatCurrency(subtotal)}</span></div>
                    </div>
                </div>`;
        });
    };

    /**
     * Merender daftar pesanan yang bisa dilaporkan di halaman "Laporan Ketidaksesuaian".
     */
    const renderDiscrepancyList = async () => {
        const container = document.getElementById('discrepancy-report-container');
        if (!container) return;

        container.innerHTML = '<p style="text-align:center; padding: 2rem;">Memuat daftar laporan...</p>';
        const listData = await fetchData('api/handler_purchasing.php?action=get_discrepancy_list');

        if (!listData || listData.length === 0) {
            container.innerHTML = '<p style="text-align:center; color: #6c757d; padding: 2rem;">Tidak ada pesanan yang bisa dilaporkan.</p>';
            return;
        }

        container.innerHTML = '';
        listData.forEach(item => {
            let statusText = 'Status: Belum Dibuat';
            let buttonHTML = `<button class="action-btn" data-po-id="${item.purchase_order_id}">Buat Laporan</button>`;

            if (item.report_status) {
                statusText = `Status: ${item.report_status}`;
                buttonHTML = `<button class="action-btn disabled" disabled>Lihat Laporan</button>`;
            }

            container.innerHTML += `
                <div class="discrepancy-item">
                    <div class="discrepancy-product-info">
                        <img src="${item.material_image}" alt="${item.material_name}" onerror="this.onerror=null;this.src='https://placehold.co/60x60/e1e1e1/909090?text=...';">
                        <div><h4>${item.material_name}</h4><p>${statusText}</p></div>
                    </div>
                    <div class="discrepancy-supplier-name">${item.supplier_name}</div>
                    <div class="discrepancy-action">${buttonHTML}</div>
                </div>`;
        });
    };

    /**
     * Merender halaman konfirmasi pesanan sebelum dikirim.
     */
    const renderOrderConfirmation = () => {
        if (!activePurchasePlan.id || !activeSupplier.id) {
            alert("Terjadi kesalahan. Data pesanan tidak lengkap.");
            return;
        }

        const shippingCost = parseFloat(activeSupplier.shippingCost);
        const subtotal = parseFloat(activePurchasePlan.price_per_unit) * parseFloat(activePurchasePlan.quantity);
        const total = subtotal + shippingCost;

        document.getElementById('confirm-material-name').textContent = activePurchasePlan.name;
        document.getElementById('confirm-quantity').textContent = `${activePurchasePlan.quantity} ${activePurchasePlan.unit}`;
        document.getElementById('confirm-price').textContent = formatCurrency(activePurchasePlan.price_per_unit);
        document.getElementById('confirm-shipping-cost').textContent = formatCurrency(shippingCost);
        document.getElementById('confirm-total-price').textContent = formatCurrency(total);
        document.getElementById('confirm-material-image').src = activePurchasePlan.img;

        showPage('page-order-confirmation');
    };

    // --- Fungsi Form ---

    /**
     * Mengisi dropdown bahan baku di form rencana pembelian.
     */
    const populateMaterialDropdown = () => {
        const select = document.getElementById('material-name');
        if (!select) return;
        select.innerHTML = '<option value="" disabled selected>Pilih bahan baku...</option>';
        allRawMaterials.forEach(rm => {
            select.innerHTML += `<option value="${rm.id}">${rm.name}</option>`;
        });
    };

    /**
     * Mengupdate field form berdasarkan bahan baku yang dipilih.
     * @param {string} materialId - ID bahan baku yang dipilih.
     */
    const updatePlanForm = (materialId) => {
        const material = allRawMaterials.find(rm => rm.id == materialId);
        if (material) {
            document.getElementById('material-unit').value = material.unit;
            document.getElementById('material-price').value = formatCurrency(material.price);
            document.getElementById('material-image-preview').src = material.img;
        }
    };


    // --- Event Listeners ---

    // Listener untuk semua item menu di sidebar
    navItems.forEach(nav => {
        nav.addEventListener('click', async () => {
            const navId = nav.id;
            updateActiveNav(navId);
            if(navId !== 'nav-dashboard') navigationHistory = []; 

            switch (navId) {
                case 'nav-notification-stock':
                    if (allRawMaterials.length === 0) allRawMaterials = await fetchData('api/handler_purchasing.php?action=get_raw_materials');
                    renderNotificationStock();
                    showPage('page-notification-list');
                    break;
                case 'nav-purchase-plan':
                    const plans = await fetchData('api/handler_purchasing.php?action=get_purchase_plans');
                    renderPurchasePlans(plans);
                    showPage('page-purchase-plan-list');
                    break;
                case 'nav-order-to-supplier':
                    currentPurchasePlans = await fetchData('api/handler_purchasing.php?action=get_purchase_plans');
                    renderOrderList(currentPurchasePlans);
                    showPage('page-order-to-supplier');
                    break;
                case 'nav-discrepancy-report':
                    renderDiscrepancyList();
                    showPage('page-discrepancy-report');
                    break;
                case 'nav-financial-report':
                    showPage('page-financial-report-form');
                    break;
                case 'nav-dashboard':
                    window.location.href = 'dashboard.php';
                    break;
            }
        });
    });

    // Listener untuk tombol kembali
    document.getElementById('back-btn')?.addEventListener('click', () => {
        if (navigationHistory.length > 0) {
            const lastPageId = navigationHistory.pop();
            showPage(lastPageId, true);
            
            if (lastPageId === 'page-notification-list') updateActiveNav('nav-notification-stock');
            else if (['page-purchase-plan-form', 'page-purchase-plan-list'].includes(lastPageId)) updateActiveNav('nav-purchase-plan');
            else if (['page-order-to-supplier', 'page-supplier-list', 'page-order-confirmation'].includes(lastPageId)) updateActiveNav('nav-order-to-supplier');
            else if (['page-discrepancy-report', 'page-create-discrepancy-report'].includes(lastPageId)) updateActiveNav('nav-discrepancy-report');
            else if (lastPageId === 'page-financial-report-form') updateActiveNav('nav-financial-report');
        } else {
            document.getElementById('nav-order-to-supplier').click();
        }
    });
    
    // Listener untuk item di halaman "Pesan ke Supplier"
    document.getElementById('order-to-supplier-list-container')?.addEventListener('click', async (e) => {
        const orderItem = e.target.closest('.order-item');
        if (orderItem && orderItem.dataset.status !== 'Telah Dipesan') {
            const planId = orderItem.dataset.planId;
            activePurchasePlan = currentPurchasePlans.find(p => p.id == planId);
            
            if (activePurchasePlan) {
                const materialName = activePurchasePlan.name;
                const suppliers = await fetchData(`api/handler_purchasing.php?action=get_suppliers_by_material&material_name=${encodeURIComponent(materialName)}`);
                renderSupplierList(suppliers, materialName);
                showPage('page-supplier-list');
            }
        }
    });

    // Listener untuk baris di tabel "Daftar Supplier"
    document.getElementById('supplier-list-container')?.addEventListener('click', (e) => {
        const supplierRow = e.target.closest('tr');
        if (supplierRow && supplierRow.dataset.supplierId) {
            activeSupplier = {
                id: supplierRow.dataset.supplierId,
                name: supplierRow.dataset.supplierName,
                shippingCost: supplierRow.dataset.shippingCost
            };
            renderOrderConfirmation();
        }
    });

    // Listener untuk tombol "Pesan Sekarang" di halaman konfirmasi
    document.getElementById('confirm-order-btn')?.addEventListener('click', async () => {
        const btn = document.getElementById('confirm-order-btn');
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        const orderData = { plan_id: activePurchasePlan.id, supplier_id: activeSupplier.id };

        const result = await fetchData('api/handler_purchasing.php?action=create_purchase_order', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(orderData)
        });

        if (result && result.success) {
            alert(result.message);
            document.getElementById('nav-order-to-supplier').click();
        }

        btn.disabled = false;
        btn.textContent = 'Pesan Sekarang';
    });

    // Listener untuk tombol "Buat Laporan" di halaman laporan ketidaksesuaian
    document.getElementById('discrepancy-report-container')?.addEventListener('click', (e) => {
        if (e.target.matches('.action-btn') && !e.target.disabled) {
            const poId = e.target.dataset.poId;
            activePurchaseOrderForReport = poId;
            const form = document.getElementById('discrepancy-form');
            form.reset();
            document.getElementById('file-name-display').value = '';
            document.getElementById('report-po-id').value = activePurchaseOrderForReport;
            showPage('page-create-discrepancy-report');
        }
    });

    // Listener untuk form laporan ketidaksesuaian
    const discrepancyForm = document.getElementById('discrepancy-form');
    if (discrepancyForm) {
        document.getElementById('evidence-file').addEventListener('change', function() {
            document.getElementById('file-name-display').value = this.files[0] ? this.files[0].name : '';
        });

        discrepancyForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Mengirim...';

            const formData = new FormData(e.target);

            console.log("Isi field 'division' yang dikirim:", formData.get('division'));
            
            const result = await fetchData('api/handler_purchasing.php?action=save_discrepancy_report', {
                method: 'POST',
                body: formData
            });

            if (result && result.success) {
                alert(result.message);
                document.getElementById('nav-discrepancy-report').click();
            }

            btn.disabled = false;
            btn.textContent = 'Kirim Komplain';
        });
    }

    // Listener untuk form laporan keuangan
    const financialReportForm = document.getElementById('financial-report-form');
    if (financialReportForm) {
        const dropArea = document.getElementById('drop-area');
        const fileInput = document.getElementById('invoice-file');
        const filePreview = document.getElementById('file-preview');

        // *** NEW: Initialize Flatpickr for the date input ***
        flatpickr("#financial-report-date", {
            altInput: true, // Show a user-friendly date format
            altFormat: "d-m-Y", // Format for the user (e.g., 17-07-2025)
            dateFormat: "Y-m-d", // Format sent to the server (e.g., 2025-07-17)
            placeholder: "DD-MM-YYYY"
        });

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
            }, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('highlight'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('highlight'), false);
        });

        dropArea.addEventListener('drop', (e) => {
            fileInput.files = e.dataTransfer.files;
            handleFiles(fileInput.files);
        }, false);
        
        fileInput.addEventListener('change', () => {
            handleFiles(fileInput.files);
        });

        function handleFiles(files) {
            filePreview.textContent = files.length > 0 ? `File selected: ${files[0].name}` : '';
        }

        financialReportForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Submitting...';

            const formData = new FormData(e.target);

            console.log("Isi field 'division' yang dikirim:", formData.get('division'));
            
            const result = await fetchData('api/handler_purchasing.php?action=save_financial_report', {
                method: 'POST',
                body: formData
            });

            if (result && result.success) {
                alert(result.message);
                e.target.reset();
                filePreview.textContent = '';
                // Also reset flatpickr
                const fp = document.querySelector("#financial-report-date")._flatpickr;
                if (fp) {
                    fp.clear();
                }
            }

            btn.disabled = false;
            btn.textContent = 'Submit';
        });
    }

    // Listener untuk tombol "Buat Rencana Baru"
    document.getElementById('create-new-plan-btn')?.addEventListener('click', async () => {
        if (allRawMaterials.length === 0) {
            allRawMaterials = await fetchData('api/handler_purchasing.php?action=get_raw_materials');
        }
        populateMaterialDropdown();
        showPage('page-purchase-plan-form');
    });

    // Listener untuk form rencana pembelian
    const purchasePlanForm = document.getElementById('purchase-plan-form');
    if (purchasePlanForm) {
        document.getElementById('material-name')?.addEventListener('change', (e) => {
            updatePlanForm(e.target.value);
        });

        purchasePlanForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const data = {
                raw_material_id: e.target.material_id.value,
                quantity: e.target.quantity.value
            };
            const result = await fetchData('api/handler_purchasing.php?action=save_purchase_plan', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            if (result && result.success) {
                alert(result.message);
                e.target.reset();
                document.getElementById('material-image-preview').src = 'https://placehold.co/400x400/e1e1e1/909090?text=Pilih+Bahan';
                document.getElementById('nav-purchase-plan').click();
            }
        });
    }

    // --- Inisialisasi Halaman ---
    const initialNav = document.getElementById('nav-order-to-supplier');
    if(initialNav) initialNav.click();
});