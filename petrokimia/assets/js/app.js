// petro-inventory/assets/js/app.js

document.addEventListener('DOMContentLoaded', () => {

    // Variabel global untuk menyimpan data yang diambil dari server
    // Ini berfungsi sebagai cache di sisi klien untuk mengurangi permintaan ke server
    let allProducts = {
        fertilizer: [],
        'non-fertilizer': []
    };
    let allRawMaterials = [];

    // --- Elemen Halaman ---
    const pages = document.querySelectorAll('.page');
    const navItems = document.querySelectorAll('.nav-item');

    // --- State Navigasi ---
    let currentPageId = 'page-product-stock-categories';
    let navigationHistory = [];
    let currentlyEditingProductId = null;
    let currentlyEditingRawMaterialId = null;

    /**
     * Menampilkan halaman yang dipilih dan menyembunyikan yang lain.
     * @param {string} pageId - ID dari elemen halaman yang akan ditampilkan.
     * @param {boolean} isBack - True jika navigasi adalah hasil dari tombol kembali.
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
            // Fallback jika halaman tidak ditemukan
            document.getElementById('page-product-stock-categories').classList.remove('hidden');
            currentPageId = 'page-product-stock-categories';
        }
    };

    /**
     * Memperbarui item navigasi yang aktif di sidebar.
     * @param {string} navId - ID dari item navigasi yang akan diaktifkan.
     */
    const updateActiveNav = (navId) => {
        navItems.forEach(item => item.classList.remove('active'));
        const activeItem = document.getElementById(navId);
        if(activeItem) activeItem.classList.add('active');
    };

    // --- Fungsi Render ---

    /**
     * Fungsi pembantu untuk mengambil data dari API backend.
     * @param {string} url - URL endpoint API.
     * @returns {Promise<Array>} - Promise yang akan resolve dengan data array.
     */
    async function fetchData(url) {
        try {
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const data = await response.json();
            if (data.success === false) { // Cek jika API mengembalikan error
                throw new Error(data.message);
            }
            return data;
        } catch (error) {
            console.error("Fetch error:", error);
            alert("Gagal memuat data dari server. Silakan cek konsol untuk detail.");
            return []; // Kembalikan array kosong jika terjadi error
        }
    }

    const renderProducts = (category) => {
        const grid = document.getElementById(`${category}-grid`);
        grid.innerHTML = ''; // Kosongkan grid sebelum render
        const productsToShow = allProducts[category];

        productsToShow.forEach(p => {
            grid.innerHTML += `
                <div class="card product-card" data-id="${p.id}" data-type="${p.category}">
                    <img src="${p.img}" alt="${p.name}" onerror="this.onerror=null;this.src='https://placehold.co/300x300?text=Gambar+Tidak+Tersedia';">
                    <h3>${p.name}</h3>
                    <p>${p.stock} ${p.unit}</p>
                    <p class="price">${p.price}</p>
                </div>
            `;
        });
    };

    const renderRawMaterials = () => {
        const grid = document.getElementById('raw-material-grid');
        grid.innerHTML = '';
        allRawMaterials.forEach(rm => {
            grid.innerHTML += `
                <div class="card raw-material-card" data-id="${rm.id}">
                    <img src="${rm.img}" alt="${rm.name}" onerror="this.onerror=null;this.src='https://placehold.co/400x400?text=Gambar+Tidak+Tersedia';">
                    <h3>${rm.name}</h3>
                </div>
            `;
        });
    };

    // --- Event Listeners ---

    document.getElementById('nav-product-stock').addEventListener('click', () => {
        updateActiveNav('nav-product-stock');
        showPage('page-product-stock-categories');
        navigationHistory = [];
    });

    document.getElementById('nav-raw-material-stock').addEventListener('click', async () => {
        updateActiveNav('nav-raw-material-stock');
        allRawMaterials = await fetchData('api/handler.php?action=get_raw_materials');
        renderRawMaterials();
        showPage('page-raw-material-list');
        navigationHistory = [];
    });

    document.getElementById('nav-report').addEventListener('click', () => {
        updateActiveNav('nav-report');
        showPage('page-invoice'); // This ID remains 'page-invoice' as per original HTML structure.
        navigationHistory = [];
    });

    document.getElementById('nav-dashboard').addEventListener('click', () => {
        updateActiveNav('nav-dashboard');
        showPage('page-dashboard');
        navigationHistory = [];
    });

    document.getElementById('back-btn').addEventListener('click', () => {
        if (navigationHistory.length > 0) {
            const lastPageId = navigationHistory.pop();
            showPage(lastPageId, true);
            // Logika untuk update nav aktif saat kembali
            if (['page-product-stock-categories', 'page-non-fertilizer-list', 'page-fertilizer-list', 'page-product-details'].includes(lastPageId)) {
                updateActiveNav('nav-product-stock');
            } else if (['page-raw-material-list', 'page-raw-material-details'].includes(lastPageId)) {
                updateActiveNav('nav-raw-material-stock');
            } else if (lastPageId === 'page-invoice') {
                updateActiveNav('nav-report');
            } else if (lastPageId === 'page-dashboard') {
                updateActiveNav('nav-dashboard');
            }
        }
    });

    document.getElementById('category-non-fertilizer').addEventListener('click', async () => {
        allProducts['non-fertilizer'] = await fetchData('api/handler.php?action=get_products&category=non-fertilizer');
        renderProducts('non-fertilizer');
        showPage('page-non-fertilizer-list');
    });

    document.getElementById('category-fertilizer').addEventListener('click', async () => {
        allProducts.fertilizer = await fetchData('api/handler.php?action=get_products&category=fertilizer');
        renderProducts('fertilizer');
        showPage('page-fertilizer-list');
    });

    const showProductDetails = (productId, type) => {
        const product = allProducts[type].find(p => p.id == productId);
        if (product) {
            currentlyEditingProductId = product.id;
            document.getElementById('product-name').value = product.name;
            document.getElementById('product-stock').value = product.stock;
            document.getElementById('product-unit').value = product.unit;
            document.getElementById('product-date').value = product.date_added;
            document.getElementById('product-detail-img').src = product.img;
            showPage('page-product-details');
        }
    };

    document.getElementById('fertilizer-grid').addEventListener('click', (e) => {
        const card = e.target.closest('.product-card');
        if (card) showProductDetails(card.dataset.id, 'fertilizer');
    });

    document.getElementById('non-fertilizer-grid').addEventListener('click', (e) => {
        const card = e.target.closest('.product-card');
        if (card) showProductDetails(card.dataset.id, 'non-fertilizer');
    });

    document.getElementById('save-product-btn').addEventListener('click', async () => {
        if (currentlyEditingProductId) {
            const updatedProduct = {
                id: currentlyEditingProductId,
                name: document.getElementById('product-name').value,
                stock: document.getElementById('product-stock').value,
                unit: document.getElementById('product-unit').value,
                date: document.getElementById('product-date').value
            };

            const response = await fetch('api/handler.php?action=update_product', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(updatedProduct)
            });
            const result = await response.json();

            if (result.success) {
                alert('Detail produk berhasil disimpan!');
                document.getElementById('back-btn').click(); // Kembali ke halaman list
            } else {
                alert('Gagal menyimpan: ' + result.message);
            }
        }
    });

    document.getElementById('raw-material-grid').addEventListener('click', (e) => {
        const card = e.target.closest('.raw-material-card');
        if (card) {
            const rawMaterialId = card.dataset.id;
            const rm = allRawMaterials.find(r => r.id == rawMaterialId);
            currentlyEditingRawMaterialId = rawMaterialId;

            document.getElementById('raw-material-detail-name-view').textContent = rm.name;
            document.getElementById('raw-material-id-view').textContent = rm.code;
            document.getElementById('raw-material-stock-view').textContent = rm.stock;
            document.getElementById('raw-material-unit-view').textContent = rm.unit;
            document.getElementById('raw-material-price-view').textContent = rm.price;
            document.getElementById('raw-material-detail-img').src = rm.img;

            document.getElementById('raw-material-name').value = rm.name;
            document.getElementById('raw-material-stock').value = rm.stock;
            document.getElementById('raw-material-unit').value = rm.unit;
            document.getElementById('raw-material-price').value = rm.price;

            document.getElementById('raw-material-view').classList.remove('hidden');
            document.getElementById('raw-material-edit').classList.add('hidden');
            showPage('page-raw-material-details');
        }
    });

    document.getElementById('edit-raw-material-btn').addEventListener('click', () => {
        document.getElementById('raw-material-view').classList.add('hidden');
        document.getElementById('raw-material-edit').classList.remove('hidden');
    });

    document.getElementById('save-raw-material-btn').addEventListener('click', async () => {
         if (currentlyEditingRawMaterialId) {
            const updatedMaterial = {
                id: currentlyEditingRawMaterialId,
                name: document.getElementById('raw-material-name').value,
                stock: document.getElementById('raw-material-stock').value,
                unit: document.getElementById('raw-material-unit').value,
                price: document.getElementById('raw-material-price').value
            };

            const response = await fetch('api/handler.php?action=update_raw_material', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(updatedMaterial)
            });
            const result = await response.json();

             if(result.success) {
                alert('Detail bahan baku berhasil disimpan!');
                const rm = allRawMaterials.find(r => r.id == currentlyEditingRawMaterialId);
                Object.assign(rm, updatedMaterial);

                document.getElementById('raw-material-detail-name-view').textContent = rm.name;
                document.getElementById('raw-material-stock-view').textContent = rm.stock;
                document.getElementById('raw-material-unit-view').textContent = rm.unit;
                document.getElementById('raw-material-price-view').textContent = rm.price;

                document.getElementById('raw-material-view').classList.remove('hidden');
                document.getElementById('raw-material-edit').classList.add('hidden');
             } else {
                 alert('Gagal menyimpan: ' + result.message);
             }
         }
    });

    // --- Logika Form Laporan Biaya (sebelumnya Invoice) ---
    const costReportForm = document.getElementById('costReportForm');
    const fileUploadInput = document.getElementById('fileElemCost');
    const fileNameDisplay = document.getElementById('file-name-display');
    const dropZone = document.getElementById('drop-area'); // Changed from dropArea to dropZone
    const browseLink = document.getElementById('browse-link-cost'); // New ID for browse link

    if (costReportForm && fileUploadInput && fileNameDisplay && dropZone && browseLink) { // Check if all elements exist
        browseLink.addEventListener('click', (e) => { e.preventDefault(); fileUploadInput.click(); });
        dropZone.addEventListener('click', () => fileUploadInput.click()); // Click dropzone to open file input
        fileUploadInput.addEventListener('change', () => {
            if (fileUploadInput.files.length > 0) {
                fileNameDisplay.textContent = `File: ${fileUploadInput.files[0].name}`;
            } else {
                fileNameDisplay.textContent = ''; // Clear if no file selected
            }
        });
        dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('dragover'); });
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            if (e.dataTransfer.files.length > 0) {
                fileUploadInput.files = e.dataTransfer.files;
                fileNameDisplay.textContent = `File: ${fileUploadInput.files[0].name}`;
            }
        });

        costReportForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(costReportForm);
            const submitButton = costReportForm.querySelector('button[type="submit"]');
            submitButton.textContent = 'Mengirim...';
            submitButton.disabled = true;

            try {
                const response = await fetch('api/handler.php?action=submit_cost_report', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    alert('Sukses! ' + result.message);
                    costReportForm.reset();
                    fileNameDisplay.textContent = ''; // Clear file name display after successful submission
                } else {
                    alert('Gagal! ' + result.message);
                }
            } catch (error) {
                console.error("Submit error:", error);
                alert("Terjadi kesalahan saat mengirim form.");
            } finally {
                submitButton.textContent = 'Kirim Laporan Biaya';
                submitButton.disabled = false;
            }
        });
    }


    // --- Render Awal ---
    showPage('page-product-stock-categories');
    updateActiveNav('nav-product-stock');
});