<?php
// Memeriksa apakah pengguna sudah login, jika tidak, arahkan ke halaman login
require_once 'auth_check.php';
require_once 'config/koneksi.php'; // Ini memuat variabel $koneksi

$akun_beban_options = []; // Buat array kosong

try {
    $sql_beban = "SELECT DISTINCT id_akun, kode_akun, nama_akun FROM akun WHERE kode_akun LIKE '6%' ORDER BY kode_akun ASC";
    
    // UBAH DARI $pdo MENJADI $koneksi DAN GUNAKAN SINTAKS MySQLi UNTUK PREPARED STATEMENT
    $stmt_beban = $koneksi->prepare($sql_beban); // <-- PERBAIKAN DI SINI
    if ($stmt_beban === false) {
        throw new Exception("MySQLi prepare failed: " . $koneksi->error);
    }
    $stmt_beban->execute(); // Eksekusi statement
    
    // UBAH UNTUK MENGAMBIL HASIL DARI MySQLi PREPARED STATEMENT
    $result_beban = $stmt_beban->get_result(); // <-- PERBAIKAN DI SINI

    // Ambil semua hasil sebagai array asosiatif
    while($row = $result_beban->fetch_assoc()) { // <-- PERBAIKAN DI SINI
        $akun_beban_options[] = $row;
    }
    $stmt_beban->close(); // Tutup statement

} catch (Exception $e) { // Ubah PDOException menjadi Exception karena kita menggunakan MySQLi
    // Tangani error jika terjadi masalah dengan query database
    echo "Query Gagal: " . $e->getMessage();
    // Anda bisa menambahkan penanganan error yang lebih canggih di sini,
    // misalnya logging error atau menampilkan pesan yang lebih user-friendly.
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchasing - Petrokimia Gresik</title>
    <link rel="stylesheet" href="assets/css/purchasing.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <style>
        /* Optional: Sesuaikan tampilan Flatpickr agar lebih sesuai dengan tema Anda */
        .flatpickr-calendar {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            font-family: inherit; /* Gunakan font yang sama dengan aplikasi Anda */
        }
        .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange, .flatpickr-day.today.selected {
            background: #00CED1; /* Warna biru khas Petrokimia */
            border-color: #00CED1;
        }
        .flatpickr-day.selected.startRange + .endRange:not(:nth-child(7n+1)),
        .flatpickr-day.selected.startRange:nth-child(7n+1),
        .flatpickr-day.selected.endRange:nth-child(7n+1) {
            box-shadow: -1px 0 0 #00CED1;
        }
    </style>
</head>
<body>
<div class="app-wrapper">
    <header class="top-bar">
        <div class="logo-container">
            <img src="https://storage.googleapis.com/pkg-portal-bucket/images/template/logo-PG-agro-trans-small.png" alt="Logo Petrokimia Gresik">
        </div>
        <div class="user-profile">
            <span>Hi, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
            <img src="https://assets.jabarekspres.com/main/2023/05/windah-2273767905.webp" alt="Foto Profil Pengguna">
        </div>
    </header>

    <div class="main-container">
        <aside class="sidebar">
            <nav>
                <div class="nav-item" id="nav-notification-stock">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    <span>Notifikasi Stok</span>
                </div>
                <div class="nav-item" id="nav-purchase-plan">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                    <span>Rencana Pembelian</span>
                </div>
                <div class="nav-item" id="nav-order-to-supplier">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15.05 5A5 5 0 0 1 19 8.95M15.05 1A9 9 0 0 1 23 8.95m-1 7.98v3.07a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7"></path><path d="M18 8.01v.01"></path></svg>
                    <span>Pesan ke Supplier</span>
                </div>
                <div class="nav-item" id="nav-discrepancy-report">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    <span>Laporan Ketidaksesuaian</span>
                </div>
                
                <div class="nav-item" id="nav-financial-report">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    <span>Laporan Keuangan</span>
                </div>
                
                <div class="nav-item" id="nav-dashboard">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-layout"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                    <span>Dashboard</span>
                </div>
            </nav>
            <div class="back-button" id="back-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                <span>Kembali</span>
            </div>
        </aside>

        <main class="content-area">
            <div id="page-notification-list" class="page hidden">
                <h1 class="page-title">Notifikasi Stok</h1>
                <div class="grid-container" id="notification-stock-grid"></div>
            </div>
            <div id="page-purchase-plan-form" class="page hidden">
                <h1 class="page-title">Rencana Pembelian</h1>
                <div class="purchase-plan-container">
                    <form id="purchase-plan-form" class="plan-form">
                        <div class="form-group"><label for="material-name">Nama Bahan Baku</label><select id="material-name" name="material_id" required><option value="" disabled selected>Pilih bahan baku...</option></select></div>
                        <div class="form-group"><label for="material-quantity">Jumlah</label><input type="number" id="material-quantity" name="quantity" required></div>
                        <div class="form-group"><label for="material-unit">Satuan</label><input type="text" id="material-unit" disabled></div>
                        <div class="form-group"><label for="material-price">Harga(Rp)/Satuan</label><input type="text" id="material-price" disabled></div>
                        <button type="submit" class="plan-save-btn">Simpan Rencana</button>
                    </form>
                    <div class="plan-image-preview"><img id="material-image-preview" src="https://placehold.co/400x400/e1e1e1/909090?text=Pilih+Bahan" alt="Pratinjau Gambar Bahan"></div>
                </div>
            </div>
            <div id="page-purchase-plan-list" class="page hidden">
                 <h1 class="page-title">Rencana Pembelian</h1>
                 <div id="purchase-plan-list-container"></div>
                 <button id="create-new-plan-btn" class="create-new-btn">Buat Rencana Baru</button>
            </div>
            <div id="page-order-to-supplier" class="page active">
                 <h1 class="page-title">Pesan ke Supplier</h1>
                 <div class="order-list-header">
                     <div class="header-label product-col">Product</div>
                     <div class="header-label quantity-col">Quantity</div>
                     <div class="header-label price-col">Price</div>
                     <div class="header-label subtotal-col">Subtotal</div>
                     <div class="header-label supplier-col">Supplier</div>
                 </div>
                 <div id="order-to-supplier-list-container"></div>
                 <button id="order-now-btn" class="create-new-btn hidden">Pesan</button>
            </div>
            <div id="page-supplier-list" class="page hidden">
                 <h1 class="page-title">Daftar Suppliers</h1>
                 <h2 class="page-subtitle" id="supplier-list-subtitle"></h2>
                 <div id="supplier-list-container"></div>
            </div>
            <div id="page-order-confirmation" class="page hidden">
                <h1 class="page-title">Konfirmasi Pesanan</h1>
                <div class="confirmation-container">
                    <div class="confirmation-details">
                        <div class="info-grid">
                            <div class="info-item"><label>Nama Bahan Baku</label><span id="confirm-material-name"></span></div>
                            <div class="info-item"><label>Jumlah</label><span id="confirm-quantity"></span></div>
                            <div class="info-item"><label>Satuan</label><span id="confirm-unit"></span></div>
                            <div class="info-item"><label>Harga / Satuan</label><span id="confirm-price"></span></div>
                        </div>
                        <div class="total-section">
                            <div class="total-item"><span>Biaya Kirim</span><span id="confirm-shipping-cost"></span></div>
                            <div class="total-item grand-total"><span>Total</span><span id="confirm-total-price"></span></div>
                        </div>
                        <button id="confirm-order-btn" class="confirm-order-btn">Pesan Sekarang</button>
                    </div>
                    <div class="confirmation-image"><img id="confirm-material-image" src="https://placehold.co/400x400/e1e1e1/909090?text=Gambar+Bahan" alt="Gambar Bahan Baku"></div>
                </div>
            </div>
            <div id="page-discrepancy-report" class="page hidden">
                <h1 class="page-title">Laporan Ketidaksesuaian Bahan Baku</h1>
                <h2 class="page-subtitle">Daftar Laporan</h2>
                <div class="discrepancy-list-header">
                    <div class="discrepancy-header-item product">Bahan Baku</div>
                    <div class="discrepancy-header-item supplier">Supplier</div>
                    <div class="discrepancy-header-item detail">Detail</div>
                </div>
                <div id="discrepancy-report-container"></div>
            </div>
            <div id="page-create-discrepancy-report" class="page hidden">
                <h1 class="page-title">Laporan Ketidaksesuaian Bahan Baku</h1>
                <h2 class="page-subtitle">Form Laporan</h2>
                <form id="discrepancy-form" class="discrepancy-form-container">
                    <input type="hidden" id="report-po-id" name="purchase_order_id">
                    <div class="form-row"><label for="reporter-name">Pelapor</label><input type="text" id="reporter-name" name="reporter_name" required></div>
                    <div class="form-row"><label for="inspection-date">Tanggal Pemeriksaan</label><input type="date" id="inspection-date" name="inspection_date" required></div>
                    <div class="form-row"><label for="description">Deskripsi</label><textarea id="description" name="description" rows="4" required></textarea></div>
                    <div class="form-row"><label for="evidence-file">Bukti</label><div class="file-upload-wrapper"><input type="text" id="file-name-display" placeholder="Upload supported file" readonly><input type="file" id="evidence-file" name="evidence_file" class="file-input" accept="image/*,.pdf,.doc,.docx"><label for="evidence-file" class="file-upload-btn">Add file</label></div></div>
                    <div class="form-row form-submit-row"><button type="submit" class="confirm-order-btn">Kirim Komplain</button></div>
                </form>
            </div>

            <div id="page-financial-report-form" class="page hidden">
                <h1 class="page-title">Cost Report</h1>
                <form id="financial-report-form" class="cost-report-form">
                    <div class="form-grid">
                        <select name="division" required="">
                            <option value="" disabled selected>Pilih Departemen...</option>
                            <option value="Production">Production</option>
                            <option value="Purchasing">Purchasing</option>
                            <option value="Sales Marketing">Sales Marketing</option>
                            <option value="Inventory Management">Inventory Management</option>
                            <option value="Finance">Finance</option>
                        </select>
                        <input type="email" name="email" placeholder="Email Administrator" required>
                        <select name="expense_type" required="">
                            <option value="" disabled selected>Tipe Pengeluaran</option>
                            <?php
                            foreach ($akun_beban_options as $row) {
                                $option_value = htmlspecialchars($row['id_akun']);
                                $display_text = htmlspecialchars($row['kode_akun'] . ' - ' . $row['nama_akun']);
                                echo "<option value='{$option_value}'>{$display_text}</option>";
                            }
                            ?>
                        </select>
                        <input type="number" name="expense_amount" placeholder="Nominal" step="0.01" required>
                        
                        <div class="form-group">
                            <label for="financial-report-date">Tanggal</label>
                            <input type="text" id="financial-report-date" name="period" placeholder="Pilih Tanggal..." required>
                        </div>
                    </div>
                    
                    <div id="drop-area">
                        <input type="file" id="invoice-file" name="invoice_file" accept=".xlsx,.xls,.csv" hidden>
                        <label for="invoice-file" class="drop-area-label">
                            Drag and Drop your file here, or <span class="browse-link">browse to upload</span>.
                            <br>
                            <span class="file-info">File must be xlsx, xsl, csv. (Opsional)</span>
                        </label>
                        <div id="file-preview"></div>
                    </div>

                    <button type="submit" class="submit-btn">Submit</button>
                </form>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="assets/js/purchasing.js"></script>

</body>
</html>