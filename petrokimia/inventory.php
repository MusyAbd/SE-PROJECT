<?php
// FILE: inventory.php

// Pastikan file konfigurasi database dan otentikasi di-include
require_once 'config/database.php'; // Ganti koneksi.php jika nama file di folder config Anda berbeda
// require_once 'auth_check.php'; // Aktifkan jika ada otentikasi

// --- AMBIL DATA UNTUK DROPDOWN DAN SIMPAN KE ARRAY ---
$akun_beban_options = []; // Buat array kosong
try {
    // Pastikan $conn adalah objek PDO yang valid dari database.php
    $stmt_beban = $conn->prepare("SELECT DISTINCT id_akun, kode_akun, nama_akun FROM akun WHERE kode_akun LIKE '6%' ORDER BY kode_akun ASC");
    $stmt_beban->execute();
    // Isi array dengan data dari database
    while($row = $stmt_beban->fetch()) {
        $akun_beban_options[] = $row;
    }
} catch (PDOException $e) {
    // Tangani error jika query gagal
    error_log("Error fetching expense accounts: " . $e->getMessage());
    // Anda bisa juga mengirimkan pesan error ke frontend jika perlu
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - Petrokimia Gresik</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<div class="app-wrapper">
    <header class="top-bar">
        <div class="logo-container">
            <img src="https://storage.googleapis.com/pkg-portal-bucket/images/template/logo-PG-agro-trans-small.png" alt="Logo Petrokimia Gresik">
        </div>
        <div class="user-profile">
            <span>Hi, Ananta</span>
            <img src="https://assets.jabarekspres.com/main/2023/05/windah-2273767905.webp" alt="Foto Profil Pengguna">
        </div>
    </header>

    <div class="main-container">
        <aside class="sidebar">
            <nav>
                <div class="nav-item active" id="nav-product-stock">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    <span>Stok Produk</span>
                </div>
                <div class="nav-item" id="nav-raw-material-stock">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L8.6 3.3a2 2 0 0 0-1.7-.9H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16z"></path></svg>
                    <span>Stok Bahan Baku</span>
                </div>
                <div class="nav-item" id="nav-report">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    <span>Laporan</span>
                </div>
                <div class="nav-item" id="nav-dashboard">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    <span>Dashboard</span>
                </div>
            </nav>
            <div class="back-button" id="back-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                <span>Kembali</span>
            </div>
        </aside>

        <main class="content-area">
            <div id="page-product-stock-categories" class="page">
                <h1 class="page-title">Stok Produk</h1>
                <div class="grid-container">
                    <div class="card category-card" id="category-fertilizer">
                        <h3>PUPUK (FERTILIZER)</h3>
                        <img src="https://siarindomedia.com/wp-content/uploads/2024/04/2018-Pupuk-Bersubsidi-Petrokimia-Gresik.jpg" alt="Pupuk">
                    </div>
                    <div class="card category-card" id="category-non-fertilizer">
                        <h3>NON-PUPUK</h3>
                        <img src="https://storage.googleapis.com/pkg-portal-bucket/_productThumb/pg_petroponic.png" alt="Non Pupuk">
                    </div>
                </div>
            </div>

            <div id="page-non-fertilizer-list" class="page hidden">
                <h1 class="page-title">NON-PUPUK</h1>
                <div class="grid-container" id="non-fertilizer-grid"></div>
            </div>

            <div id="page-fertilizer-list" class="page hidden">
                <h1 class="page-title">PUPUK</h1>
                <div class="grid-container" id="fertilizer-grid"></div>
            </div>

            <div id="page-product-details" class="page hidden">
                <h1 class="page-title">Detail Produk</h1>
                <div class="details-container">
                    <div class="details-form">
                        <div class="input-group">
                            <label for="product-name">Nama Produk</label>
                            <input type="text" id="product-name" placeholder="Nama Produk">
                        </div>
                        <div class="input-group">
                            <label for="product-stock">Stok Produk</label>
                            <input type="number" id="product-stock" placeholder="Stok Produk">
                        </div>
                        <div class="input-group">
                            <label for="product-unit">Satuan</label>
                            <input type="text" id="product-unit" placeholder="Satuan (e.g., Kg, Liter)">
                        </div>
                        <div class="input-group">
                            <label for="product-date">Tanggal Ditambahkan</label>
                            <input type="text" id="product-date" placeholder="DD-MM-YYYY">
                        </div>
                        <button class="save-button" id="save-product-btn">Simpan Perubahan</button>
                    </div>
                    <div class="details-image-section">
                        <img id="product-detail-img" src="https://placehold.co/300x300?text=Gambar+Produk" alt="Gambar Detail Produk">
                    </div>
                </div>
            </div>

            <div id="page-raw-material-list" class="page hidden">
                <h1 class="page-title">Stok Bahan Baku</h1>
                <div class="grid-container" id="raw-material-grid"></div>
            </div>

            <div id="page-raw-material-details" class="page hidden">
                <h1 class="page-title">Detail Bahan Baku</h1>
                <div class="details-container">
                    <div id="raw-material-view" class="details-view">
                        <h2 id="raw-material-detail-name-view" style="font-weight: 700; color: #333;"></h2>
                        <p style="font-size: 1.5rem; color: #555; margin-top: -10px; margin-bottom: 20px;">DETAIL</p>
                        <div class="info-group"><span class="label">Kode Bahan:</span> <span id="raw-material-id-view" class="value"></span></div>
                        <div class="info-group"><span class="label">Stok Terkini:</span> <span id="raw-material-stock-view" class="value"></span></div>
                        <div class="info-group"><span class="label">Satuan:</span> <span id="raw-material-unit-view" class="value"></span></div>
                        <div class="info-group"><span class="label">Harga Satuan:</span> <span id="raw-material-price-view" class="value"></span></div>
                        <button class="edit-button" id="edit-raw-material-btn">EDIT BAHAN BAKU</button>
                    </div>
                    <div id="raw-material-edit" class="details-form hidden">
                        <div class="input-group"><label for="raw-material-name">Nama Bahan</label><input type="text" id="raw-material-name"></div>
                        <div class="input-group"><label for="raw-material-stock">Stok Terkini</label><input type="number" id="raw-material-stock"></div>
                        <div class="input-group"><label for="raw-material-unit">Satuan</label><input type="text" id="raw-material-unit"></div>
                        <div class="input-group"><label for="raw-material-price">Harga Satuan</label><input type="text" id="raw-material-price" placeholder="Rp."></div>
                        <button class="save-button" id="save-raw-material-btn">Simpan Perubahan</button>
                    </div>
                    <div class="details-image-section">
                        <img id="raw-material-detail-img" src="https://placehold.co/400x400?text=Gambar+Bahan+Baku" alt="Gambar Detail Bahan Baku">
                    </div>
                </div>
            </div>

            <div id="page-invoice" class="page hidden">
                <h1 class="page-title">Laporan Biaya</h1> <div class="invoice-form-container"> <form id="costReportForm" enctype="multipart/form-data">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="invoice-division">Divisi</label>
                                <select id="invoice-division" name="division" required>
                                    <option value="Production">Production</option>
                                    <option value="Purchasing">Purchasing</option>
                                    <option value="Sales Marketing">Sales Marketing</option>
                                    <option value="Inventory Management">Inventory Management</option>
                                    <option value="Finance">Finance</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="invoice-email">Email Administrator</label>
                                <input type="email" id="invoice-email" name="emailAdministrator" required placeholder="contoh@petro.com">
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="id_akun">Tipe Pengeluaran</label>
                            <select id="id_akun" name="jenisBeban" required>
                                <option value="" disabled selected>Pilih jenis beban...</option>
                                <?php
                                // Loop melalui array akun beban dari PHP
                                foreach ($akun_beban_options as $row) {
                                    // Pastikan value dan display text sesuai dengan yang dibutuhkan oleh backend (jenisBeban)
                                    // Jika backend memerlukan 'id_akun' sebagai jenisBeban, gunakan id_akun
                                    // Jika backend memerlukan 'nama_akun', gunakan nama_akun
                                    $option_value = htmlspecialchars($row['id_akun']); // Sesuaikan jika 'jenisBeban' di backend mengharapkan nama_akun atau kode_akun
                                    $display_text = htmlspecialchars($row['kode_akun'] . ' - ' . $row['nama_akun']);
                                    echo "<option value='{$option_value}'>{$display_text}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="invoice-nominal">Nominal (Rp)</label>
                                <input type="number" id="invoice-nominal" name="nominal" required placeholder="Masukkan jumlah biaya" min="0" step="any">
                            </div>
                            <div class="form-group">
                                <label for="invoice-date">Tanggal</label>
                                <input type="date" id="invoice-date" name="tanggalLaporan" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label>Upload Bukti (Wajib)</label> <div class="drop-zone" id="drop-area"> <input type="file" id="fileElemCost" name="costProofFile" accept=".jpg,.png,.pdf" class="hidden">
                             <p class="drop-zone-text">Drag and Drop file, or <a href="#" class="browse-link" id="browse-link-cost">browse</a>.</p>
                             <p id="file-name-display" style="text-align: center; margin-top: 1rem;"></p>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: center; padding-top: 1rem;">
                            <button type="submit" class="invoice-submit-btn">Kirim Laporan Biaya</button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="page-dashboard" class="page hidden">
                <a href="dashboard.php"></a>
                <a href="dashboard.php" class="back-button" style="text-decoration: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-external-link"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                <span>Back to Dashboard</span>
            </a>
            </div>
        </main>
    </div>
</div>

<script src="assets/js/app.js"></script>

</body>
</html>