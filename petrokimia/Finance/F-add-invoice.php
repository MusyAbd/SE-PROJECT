<?php
session_start();

// 1. Konfigurasi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_petro';

// 2. Fungsi untuk Generate Nomor Invoice Otomatis
function generateInvoiceId($conn, $partner_id, $tipe_invoice, $tanggal_invoice) {
    $tanggal_obj = new DateTime($tanggal_invoice);
    $tanggal_sql_format = $tanggal_obj->format('Y-m-d');
    $tanggal_invoice_format = $tanggal_obj->format('dmy');

    // Bagian AA: ID Partner (Supplier/Pelanggan)
    $part_AA = str_pad($partner_id, 2, '0', STR_PAD_LEFT);

    // Bagian BB: Urutan Invoice Harian berdasarkan Tipe
    $stmt_inv_count = $conn->prepare(
        "SELECT COUNT(*) as total_hari_ini FROM Data_Invoice WHERE tanggal_invoice = ? AND tipe_invoice = ?"
    );
    $stmt_inv_count->bind_param("ss", $tanggal_sql_format, $tipe_invoice);
    $stmt_inv_count->execute();
    $result = $stmt_inv_count->get_result();
    $urutan_invoice_hari_ini = $result->fetch_assoc()['total_hari_ini'] + 1;
    $part_BB = str_pad($urutan_invoice_hari_ini, 2, '0', STR_PAD_LEFT);
    $stmt_inv_count->close();

    // Bagian CC: Urutan Pembayaran Harian (Asumsi sama dengan urutan invoice)
    $part_CC = str_pad($urutan_invoice_hari_ini, 2, '0', STR_PAD_LEFT);

    // Bagian DDMMYY: Tanggal
    $part_DDMMYY = $tanggal_invoice_format;

    return $part_AA . $part_BB . $part_CC . $part_DDMMYY;
}

// 3. Logika Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'submit_invoice') {

    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($conn->connect_error) {
        die("Koneksi Gagal: " . $conn->connect_error);
    }
    $conn->begin_transaction();

    try {
        // Ambil data umum dari form
        $tipe_invoice = $_POST['tipe_invoice'];
        $id_partner = ($tipe_invoice == 'PEMBELIAN') ? $_POST['supplier_id'] : $_POST['pelanggan_id'];
        $tanggal_invoice = $_POST['tanggal_invoice'];
        $status_pembayaran = $_POST['status_pembayaran'];
        $nomor_pembayaran = ($status_pembayaran == 'Lunas' && !empty($_POST['nomor_pembayaran'])) ? $_POST['nomor_pembayaran'] : NULL;

        // Generate Nomor Invoice Otomatis
        $invoice_id = generateInvoiceId($conn, $id_partner, $tipe_invoice, $tanggal_invoice);

        // Proses item-item
        $item_names = $_POST['item_name'] ?? [];
        $total_tagihan = 0;
        $items_to_insert = [];
        for ($i = 0; $i < count($item_names); $i++) {
            $name = trim($_POST['item_name'][$i]);
            $qty = intval($_POST['item_qty'][$i]);
            $price = floatval($_POST['item_price'][$i]);
            if (!empty($name) && $qty > 0) {
                $subtotal = $qty * $price;
                $total_tagihan += $subtotal;
                $items_to_insert[] = ['name' => $name, 'qty' => $qty, 'price' => $price, 'subtotal' => $subtotal];
            }
        }

        // Proses Upload File
        $bukti_invoice_path = null;
        if (isset($_FILES['bukti_invoice']) && $_FILES['bukti_invoice']['error'] == 0) {
            $upload_dir = 'uploads/bukti_invoice/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $file_extension = pathinfo($_FILES["bukti_invoice"]["name"], PATHINFO_EXTENSION);
            $file_name = $tipe_invoice . '-' . $invoice_id . '.' . $file_extension;
            $target_file = $upload_dir . $file_name;
            if (!move_uploaded_file($_FILES["bukti_invoice"]["tmp_name"], $target_file)) {
                throw new Exception('Gagal mengupload file bukti invoice.');
            }
            $bukti_invoice_path = $target_file;
        }

        // Logika spesifik berdasarkan Tipe Invoice
        $id_pesanan = null;
        if ($tipe_invoice == 'PEMBELIAN') {
            // Insert ke Pesanan_Pembelian
            $stmt_pesanan = $conn->prepare("INSERT INTO Pesanan_Pembelian (id_supplier, tanggal_pesanan, total_biaya, status_pesanan) VALUES (?, ?, ?, 'Selesai')");
            $stmt_pesanan->bind_param("isd", $id_partner, $tanggal_invoice, $total_tagihan);
            $stmt_pesanan->execute();
            $id_pesanan = $conn->insert_id;
            $stmt_pesanan->close();
            // Siapkan statement untuk Detail_Pesanan_Pembelian
            $stmt_detail = $conn->prepare("INSERT INTO Detail_Pesanan_Pembelian (id_pesanan_pembelian, id_produk, kuantitas, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
        } else { // PENJUALAN
            // Insert ke Pesanan_Penjualan
            $stmt_pesanan = $conn->prepare("INSERT INTO Pesanan_Penjualan (id_pelanggan, tanggal_pesanan, total_harga, status_pesanan) VALUES (?, ?, ?, 'Selesai')");
            $stmt_pesanan->bind_param("isd", $id_partner, $tanggal_invoice, $total_tagihan);
            $stmt_pesanan->execute();
            $id_pesanan = $conn->insert_id;
            $stmt_pesanan->close();
            // Siapkan statement untuk Detail_Pesanan_Penjualan
            $stmt_detail = $conn->prepare("INSERT INTO Detail_Pesanan_Penjualan (id_pesanan_penjualan, id_produk, kuantitas, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
        }
        
        // PERBAIKAN: Logika Cerdas untuk Penanganan Produk
        foreach ($items_to_insert as $item) {
            $stmt_produk = $conn->prepare("SELECT id_produk FROM Produk WHERE nama_produk = ?");
            $stmt_produk->bind_param("s", $item['name']);
            $stmt_produk->execute();
            $result_produk = $stmt_produk->get_result();
            $id_produk = null;

            if ($result_produk->num_rows > 0) {
                // Produk sudah ada, ambil ID-nya
                $id_produk = $result_produk->fetch_assoc()['id_produk'];
            } else {
                // Produk tidak ada, cek tipe invoice
                if ($tipe_invoice == 'PEMBELIAN') {
                    // Jika PEMBELIAN, buat produk baru secara otomatis
                    $stmt_new_produk = $conn->prepare("INSERT INTO Produk (nama_produk, harga_beli, harga_jual, kuantitas_stok) VALUES (?, ?, ?, ?)");
                    // Asumsi harga jual sama dengan harga beli untuk produk baru non-inventaris
                    $stmt_new_produk->bind_param("sddi", $item['name'], $item['price'], $item['price'], $item['qty']);
                    $stmt_new_produk->execute();
                    $id_produk = $conn->insert_id;
                    $stmt_new_produk->close();
                } else {
                    // Jika PENJUALAN, produk harus ada. Lempar error.
                    $stmt_produk->close();
                    throw new Exception("Produk '{$item['name']}' tidak ditemukan. Anda tidak bisa menjual barang yang tidak ada di stok.");
                }
            }
            $stmt_produk->close();

            // Lanjutkan insert ke tabel detail pesanan dengan id_produk yang sudah didapat/dibuat
            $stmt_detail->bind_param("iiidd", $id_pesanan, $id_produk, $item['qty'], $item['price'], $item['subtotal']);
            $stmt_detail->execute();
        }
        $stmt_detail->close();

        // Insert ke Data_Invoice
        $stmt_invoice = $conn->prepare(
            "INSERT INTO Data_Invoice (invoice_id, tipe_invoice, id_pesanan, id_partner, tanggal_invoice, total_tagihan, status_pembayaran, bukti_invoice_path, nomor_pembayaran) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt_invoice->bind_param("ssiisdssi", $invoice_id, $tipe_invoice, $id_pesanan, $id_partner, $tanggal_invoice, $total_tagihan, $status_pembayaran, $bukti_invoice_path, $nomor_pembayaran);
        $stmt_invoice->execute();
        $stmt_invoice->close();
        
        $conn->commit();
        $_SESSION['message'] = ['type' => 'success', 'text' => "Invoice $tipe_invoice berhasil disimpan dengan nomor: $invoice_id"];
    } catch (Exception $e) {
        if ($conn) $conn->rollback();
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Terjadi kesalahan: ' . $e->getMessage()];
    }
    
    if ($conn) $conn->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// 4. Ambil data untuk dropdowns
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
$suppliers = [];
$pelanggan = [];
$products = [];
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}
$result_supplier = $conn->query("SELECT id_supplier, nama_supplier FROM Supplier ORDER BY nama_supplier ASC");
if ($result_supplier) while($row = $result_supplier->fetch_assoc()) $suppliers[] = $row;
$result_pelanggan = $conn->query("SELECT id_pelanggan, nama_pelanggan FROM Pelanggan ORDER BY nama_pelanggan ASC");
if ($result_pelanggan) while($row = $result_pelanggan->fetch_assoc()) $pelanggan[] = $row;
$result_product = $conn->query("SELECT nama_produk FROM Produk ORDER BY nama_produk ASC");
if ($result_product) while($row = $result_product->fetch_assoc()) $products[] = $row['nama_produk'];
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Invoice Terpadu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Inter', sans-serif; } .submenu { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; } .submenu.open { max-height: 500px; } </style>
</head>
<body class="bg-black">
    <div class="relative min-h-screen">
        <img src="https://storage.googleapis.com/pkg-portal-bucket/images/news/2023-10/petrokimia-gresik-komitmen-dukung-pengembangan-energi-bersih-tanah-air-lewat-green-hydrogen-green-ammonia/Area-Pabrik-1A-Petrokimia-Gresik.jpeg" alt="Latar belakang pabrik" class="absolute h-full w-full object-cover opacity-40">
        <div class="relative z-10 flex flex-col h-screen p-6">
            <header class="flex-shrink-0 flex justify-between items-center text-white">
                <img src="https://storage.googleapis.com/pkg-portal-bucket/images/template/logo-PG-agro-trans-small.png" alt="Logo Petrokimia Gresik" class="h-10">
                <div class="flex items-center space-x-4">
                    <span class="font-semibold text-lg">Hi, I am Azka</span>
                    <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fDE?q=80&w=2080&auto=format&fit=crop" alt="Avatar" class="h-10 w-10 rounded-full object-cover">
                </div>
            </header>
            <div class="flex flex-1 gap-6 pt-6 items- stretch">
                <!-- Sidebar Konsisten dengan Link Lengkap -->
                <aside class="w-72 flex-shrink-0 bg-white/90 backdrop-blur-sm rounded-2xl shadow-2xl p-4 flex flex-col justify-between">
                    <nav class="flex flex-col space-y-1">
                        <!-- Invoice -->
                        <div>
                            <button id="toggle-invoice" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100 font-medium">
                                <i class="fas fa-plus w-5 text-center"></i>
                                <i class="fas fa-file-invoice w-6 text-center text-gray-500 ml-2"></i>
                                <span class="ml-3">Invoice</span>
                            </button>
                            <div id="submenu-invoice" class="submenu pl-12 pr-4 py-1">
                                <a href="./F-add-invoice.php" class="block py-2 text-sm text-gray-500 hover:text-blue-600">Input Invoice</a>
                                <a href="./F-detail-invoice.php" class="block py-2 text-sm text-gray-500 hover:text-blue-600">Detail Invoice</a>
                            </div>
                        </div>
                        <!-- Order -->
                        <a href="./F-order.php" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100"><i class="fas fa-box-open w-6 text-center ml-7"></i><span class="ml-3">Order</span></a>
                        <!-- Cost Report -->
                        <div>
                            <button id="toggle-cost-report" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100 font-medium">
                                <i class="fas fa-plus w-5 text-center"></i>
                                <i class="fas fa-chart-pie w-6 text-center ml-2"></i><span class="ml-3">Cost Report</span>
                            </button>
                            <div id="submenu-cost-report" class="submenu pl-12 pr-4 py-1">
                                <a href="./F-cost-report.php" class="block py-2 text-sm text-gray-500 hover:text-blue-600">Input Cost Report</a>
                                <a href="./F-cost-division.php" class="block py-2 text-sm text-gray-500 hover:text-blue-600">Production</a>
                                <a href="./F-cost-division.php" class="block py-2 text-sm text-gray-500 hover:text-blue-600">Purchasing</a>
                                <a href="./F-cost-division.php" class="block py-2 text-sm text-gray-500 hover:text-blue-600">Sales Marketing</a>
                                <a href="./F-cost-division.php" class="block py-2 text-sm text-gray-500 hover:text-blue-600">Inventory Management</a>
                                <a href="./F-cost-division.php" class="block py-2 text-sm text-gray-500 hover:text-blue-600">Finance</a>
                            </div>
                        </div>
                        <!-- Nomor Akun -->
                        <a href="./F-nomor-akun.php" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100"><i class="fas fa-user-circle w-6 text-center ml-7"></i><span class="ml-3">Nomor Akun</span></a>
                        <!-- Buku Besar -->
                        <a href="./F-buku-besar.php" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100"><i class="fas fa-book w-6 text-center ml-7"></i><span class="ml-3">Buku Besar</span></a>
                        <!-- Jurnal Umum -->
                        <a href="./F-jurnal-umum.php" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100"><i class="fas fa-edit w-6 text-center ml-7"></i><span class="ml-3">Jurnal Umum</span></a>
                        <!-- Jurnal Penyesuaian -->
                        <a href="./F-jurnal-penyesuaian.php" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100"><i class="fas fa-file-signature w-6 text-center ml-7"></i><span class="ml-3">Jurnal Penyesuaian</span></a>
                        <!-- Neraca Saldo -->
                        <a href="./F-neraca-saldo.php" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100"><i class="fas fa-balance-scale w-6 text-center ml-7"></i><span class="ml-3">Neraca Saldo</span></a>
                        <!-- Dashboard -->
                        <a href="../dashboard.php" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100"><i class="fas fa-tachometer-alt w-6 text-center ml-7"></i><span class="ml-3">Dashboard</span></a>
                    </nav>
                    <div class="mt-auto">
                        <a href="../dashboard.php" class="w-full flex items-center px-4 py-3 text-gray-500 rounded-lg hover:bg-gray-100"><i class="fas fa-arrow-left w-6 text-center ml-7"></i><span class="ml-3">Back</span></a>
                    </div>
                </aside>
                <!-- Main Content -->
                <main class="flex-1 bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-2xl overflow-y-auto">
                    <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Input Invoice</h1>
                    <div class="w-24 h-1 bg-teal-400 mx-auto mb-8"></div>
                    <?php if (isset($_SESSION['message'])): ?>
                        <div class="p-4 mb-4 text-sm rounded-lg <?= $_SESSION['message']['type'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                            <?= htmlspecialchars($_SESSION['message']['text']) ?>
                        </div>
                        <?php unset($_SESSION['message']); ?>
                    <?php endif; ?>

                    <form id="invoice-form" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                        <input type="hidden" name="action" value="submit_invoice">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="tipe_invoice" class="block text-sm font-medium text-gray-700 mb-1">Tipe Invoice</label>
                                <select id="tipe_invoice" name="tipe_invoice" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-3 focus:ring-teal-500 focus:border-teal-500" required>
                                    <option value="" disabled selected>Pilih Tipe</option>
                                    <option value="PEMBELIAN">Pembelian</option>
                                    <option value="PENJUALAN">Penjualan</option>
                                </select>
                            </div>
                            <div id="partner-container">
                                <!-- Konten dinamis dari JS -->
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="tanggal_invoice" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Invoice</label>
                                <input type="date" name="tanggal_invoice" id="tanggal_invoice" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-3" required>
                            </div>
                            <div>
                                <label for="status_pembayaran" class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                                <select id="status_pembayaran" name="status_pembayaran" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-3" required>
                                    <option value="Belum Lunas" selected>Belum Lunas</option>
                                    <option value="Lunas">Lunas</option>
                                </select>
                            </div>
                        </div>

                        <div id="nomor-pembayaran-container" class="hidden">
                             <label for="nomor_pembayaran" class="block text-sm font-medium text-gray-700 mb-1">Nomor Pembayaran</label>
                             <input type="text" name="nomor_pembayaran" id="nomor_pembayaran" placeholder="Masukkan nomor pembayaran jika lunas" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-3">
                        </div>
                        
                        <div>
                            <label for="bukti_invoice" class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti Invoice (Opsional)</label>
                            <input type="file" name="bukti_invoice" id="bukti_invoice" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                        </div>

                        <div class="space-y-4 border-t border-b border-gray-200 py-4">
                            <label class="block text-sm font-medium text-gray-700">Detail Pesanan</label>
                            <div id="item-list" class="space-y-2">
                                <div class="grid grid-cols-[1fr_auto_auto_auto] gap-2 items-center">
                                    <input type="text" list="product-list" name="item_name[]" placeholder="Nama Barang" class="bg-gray-50 border border-gray-300 rounded-lg p-2" required>
                                    <input type="number" name="item_qty[]" placeholder="Qty" class="w-20 bg-gray-50 border border-gray-300 rounded-lg p-2 text-center" required>
                                    <input type="number" step="0.01" name="item_price[]" placeholder="Harga" class="w-32 bg-gray-50 border border-gray-300 rounded-lg p-2 text-right" required>
                                    <div class="w-8"></div>
                                </div>
                            </div>
                            <datalist id="product-list">
                                <?php foreach($products as $product): ?>
                                    <option value="<?= htmlspecialchars($product) ?>">
                                <?php endforeach; ?>
                            </datalist>
                            <button type="button" id="add-item-btn" class="text-sm font-medium text-blue-600 hover:text-blue-800">+ Tambah Barang</button>
                        </div>
                        
                        <div class="text-right"><button type="submit" class="bg-teal-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-teal-600 transition-colors">Simpan Invoice</button></div>
                    </form>
                </main>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tipeInvoiceSelect = document.getElementById('tipe_invoice');
            const partnerContainer = document.getElementById('partner-container');
            const statusPembayaranSelect = document.getElementById('status_pembayaran');
            const nomorPembayaranContainer = document.getElementById('nomor-pembayaran-container');
            const itemList = document.getElementById('item-list');
            const addItemBtn = document.getElementById('add-item-btn');

            const supplierDropdown = `
                <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                <select id="supplier_id" name="supplier_id" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-3" required>
                    <option value="" disabled selected>Pilih Supplier</option>
                    <?php foreach($suppliers as $s): ?>
                        <option value="<?= $s['id_supplier'] ?>"><?= htmlspecialchars($s['nama_supplier']) ?></option>
                    <?php endforeach; ?>
                </select>`;
            
            const pelangganDropdown = `
                <label for="pelanggan_id" class="block text-sm font-medium text-gray-700 mb-1">Pelanggan</label>
                <select id="pelanggan_id" name="pelanggan_id" class="w-full bg-gray-50 border border-gray-300 rounded-lg p-3" required>
                    <option value="" disabled selected>Pilih Pelanggan</option>
                    <?php foreach($pelanggan as $p): ?>
                        <option value="<?= $p['id_pelanggan'] ?>"><?= htmlspecialchars($p['nama_pelanggan']) ?></option>
                    <?php endforeach; ?>
                </select>`;

            tipeInvoiceSelect.addEventListener('change', (e) => {
                if (e.target.value === 'PEMBELIAN') {
                    partnerContainer.innerHTML = supplierDropdown;
                } else if (e.target.value === 'PENJUALAN') {
                    partnerContainer.innerHTML = pelangganDropdown;
                } else {
                    partnerContainer.innerHTML = '';
                }
            });

            statusPembayaranSelect.addEventListener('change', (e) => {
                if (e.target.value === 'Lunas') {
                    nomorPembayaranContainer.classList.remove('hidden');
                } else {
                    nomorPembayaranContainer.classList.add('hidden');
                }
            });

            addItemBtn.addEventListener('click', () => {
                const newItemRow = document.createElement('div');
                newItemRow.className = 'grid grid-cols-[1fr_auto_auto_auto] gap-2 items-center mt-2';
                newItemRow.innerHTML = `
                    <input type="text" list="product-list" name="item_name[]" placeholder="Nama Barang" class="bg-gray-50 border border-gray-300 rounded-lg p-2" required>
                    <input type="number" name="item_qty[]" placeholder="Qty" class="w-20 bg-gray-50 border border-gray-300 rounded-lg p-2 text-center" required>
                    <input type="number" step="0.01" name="item_price[]" placeholder="Harga" class="w-32 bg-gray-50 border border-gray-300 rounded-lg p-2 text-right" required>
                    <button type="button" class="remove-item-btn text-red-500 hover:text-red-700 w-8 h-8 flex justify-center items-center"><i class="fas fa-trash"></i></button>
                `;
                itemList.appendChild(newItemRow);
            });

            itemList.addEventListener('click', (e) => {
                if (e.target.closest('.remove-item-btn')) {
                    e.target.closest('.grid').remove();
                }
            });

            // Sidebar Toggle
            function setupSubmenuToggle(toggleId, submenuId) {
                const toggleButton = document.getElementById(toggleId);
                const submenu = document.getElementById(submenuId);
                if(toggleButton && submenu) {
                    toggleButton.addEventListener('click', (e) => {
                        e.preventDefault();
                        submenu.classList.toggle('open');
                    });
                }
            }
            setupSubmenuToggle('toggle-invoice', 'submenu-invoice');
            setupSubmenuToggle('toggle-cost-report', 'submenu-cost-report');
        });
    </script>
</body>
</html>
