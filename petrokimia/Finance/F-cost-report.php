<?php
session_start();

// 1. Konfigurasi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_petro';

// Aktifkan pelaporan error untuk debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Logika ini hanya berjalan ketika form di-submit (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    $conn->begin_transaction();

    try {
        // Ambil dan sanitasi data dari form
        $division = $conn->real_escape_string($_POST['division']);
        $email_administrator = $conn->real_escape_string($_POST['email_administrator']);
        $id_akun_beban = (int)$_POST['id_akun'];
        $nominal = (float)$_POST['nominal'];
        $tanggal_jurnal = $conn->real_escape_string($_POST['tanggal_jurnal']);
        $file_path = null;

        // Handle file upload
        if (isset($_FILES['cost_proof']) && $_FILES['cost_proof']['error'] == 0) {
            $upload_dir = 'uploads/cost_reports/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $file_name = uniqid('COST_') . '_' . basename($_FILES['cost_proof']['name']);
            $target_file = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['cost_proof']['tmp_name'], $target_file)) {
                $file_path = $conn->real_escape_string($target_file);
            } else {
                throw new Exception("Gagal mengupload file bukti.");
            }
        }

        // LANGKAH 1: Insert data ke tabel 'cost_report'
        $sql_cost_report = "INSERT INTO cost_report (division, email_administrator, id_akun_beban, nominal, tanggal_laporan, bukti_path) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_cost = $conn->prepare($sql_cost_report);
        $stmt_cost->bind_param('ssisss', $division, $email_administrator, $id_akun_beban, $nominal, $tanggal_jurnal, $file_path);
        $stmt_cost->execute();
        
        // Dapatkan ID dari cost report yang baru saja dibuat
        $id_cost_report = $conn->insert_id;
        $stmt_cost->close();

        // LANGKAH 2: Buat entri di 'jurnal_umum' yang merujuk ke cost report
        
        // Dapatkan nama akun beban untuk keterangan
        $akun_beban_info_stmt = $conn->prepare("SELECT nama_akun FROM akun WHERE id_akun = ?");
        $akun_beban_info_stmt->bind_param('i', $id_akun_beban);
        $akun_beban_info_stmt->execute();
        $akun_beban_result = $akun_beban_info_stmt->get_result();
        $nama_akun_beban = $akun_beban_result->fetch_assoc()['nama_akun'];
        $akun_beban_info_stmt->close();

        // Siapkan statement untuk insert ke jurnal_umum
        $sql_jurnal = "INSERT INTO jurnal_umum (tanggal_jurnal, keterangan, id_akun, debit, kredit) VALUES (?, ?, ?, ?, ?)";
        $stmt_jurnal = $conn->prepare($sql_jurnal);

        // Entri Debit: Akun Beban
        $keterangan_debit = "Beban dari Laporan Biaya #{$id_cost_report}: {$nama_akun_beban} ({$division})";
        $debit = $nominal;
        $kredit = 0;
        $stmt_jurnal->bind_param('ssidd', $tanggal_jurnal, $keterangan_debit, $id_akun_beban, $debit, $kredit);
        $stmt_jurnal->execute();

        // Entri Kredit: Akun Kas (Asumsi kode '1101')
        $id_akun_kas_stmt = $conn->prepare("SELECT id_akun FROM akun WHERE kode_akun = '1101' LIMIT 1");
        $id_akun_kas_stmt->execute();
        $id_akun_kas_result = $id_akun_kas_stmt->get_result();
        if($id_akun_kas_result->num_rows === 0) {
            throw new Exception("Akun Kas (1101) tidak ditemukan. Jurnal tidak dapat diseimbangkan.");
        }
        $id_akun_kas = $id_akun_kas_result->fetch_assoc()['id_akun'];
        $id_akun_kas_stmt->close();

        // PERBAIKAN: Buat keterangan spesifik untuk sisi kredit (kas keluar)
        $keterangan_kredit = "Keluar Kas untuk Laporan Biaya #{$id_cost_report}";
        $debit = 0;
        $kredit = $nominal;
        $stmt_jurnal->bind_param('ssidd', $tanggal_jurnal, $keterangan_kredit, $id_akun_kas, $debit, $kredit);
        $stmt_jurnal->execute();
        $stmt_jurnal->close();

        // Commit transaksi jika semua berhasil
        $conn->commit();
        $_SESSION['pesan_sukses'] = "Laporan biaya #{$id_cost_report} dan entri jurnal terkait berhasil disimpan.";

    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['pesan_error'] = "Gagal menyimpan laporan biaya: " . $e->getMessage();

    } finally {
        if (isset($conn)) $conn->close();
        
        // Redirect kembali ke halaman form
        header('Location: ' . htmlspecialchars($_SERVER["PHP_SELF"]));
        exit();
    }
}

// Logika ini berjalan untuk menampilkan halaman (method GET)
$conn_get = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn_get->connect_error) {
    die("Koneksi Gagal: " . $conn_get->connect_error);
}
$sql_beban = "SELECT id_akun, kode_akun, nama_akun FROM akun WHERE kode_akun LIKE '6%' ORDER BY kode_akun ASC";
$result_beban = $conn_get->query($sql_beban);
$conn_get->close();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cost Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .submenu { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; }
        .submenu.open { max-height: 500px; }
        .file-drop-area { border: 2px dashed #cbd5e1; }
        .file-drop-area.dragover { border-color: #3b82f6; background-color: #eff6ff; }
    </style>
</head>
<body class="bg-black">
    <div class="relative min-h-screen">
        <img src="https://storage.googleapis.com/pkg-portal-bucket/images/news/2023-10/petrokimia-gresik-komitmen-dukung-pengembangan-energi-bersih-tanah-air-lewat-green-hydrogen-green-ammonia/Area-Pabrik-1A-Petrokimia-Gresik.jpeg" alt="Latar belakang pabrik" class="absolute h-full w-full object-cover opacity-40">
        <div class="relative z-10 flex flex-col min-h-screen p-6">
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
                <main class="flex-1">
                    <div class="w-full max-w-4xl bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-2xl mx-auto">
                        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Cost Report</h1>
                        <div class="w-24 h-1 bg-teal-400 mx-auto mb-8"></div>

                        <?php if(isset($_SESSION['pesan_sukses'])): ?>
                            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert">
                                <p class="font-bold">Sukses!</p>
                                <p><?= htmlspecialchars($_SESSION['pesan_sukses']); ?></p>
                            </div>
                            <?php unset($_SESSION['pesan_sukses']); ?>
                        <?php endif; ?>
                        <?php if(isset($_SESSION['pesan_error'])): ?>
                            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                                <p class="font-bold">Error!</p>
                                <p><?= htmlspecialchars($_SESSION['pesan_error']); ?></p>
                            </div>
                            <?php unset($_SESSION['pesan_error']); ?>
                        <?php endif; ?>

                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="division" class="block text-sm font-medium text-gray-700 mb-1">Division</label>
                                    <select id="division" name="division" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 bg-white">
                                        <option value="Production">Production</option>
                                        <option value="Purchasing">Purchasing</option>
                                        <option value="Sales Marketing">Sales Marketing</option>
                                        <option value="Inventory Management">Inventory Management</option>
                                        <option value="Finance">Finance</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="email_administrator" class="block text-sm font-medium text-gray-700 mb-1">Email Administrator</label>
                                    <input type="email" id="email_administrator" name="email_administrator" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" placeholder="contoh@petro.com">
                                </div>
                            </div>
                            <div>
                                <label for="id_akun" class="block text-sm font-medium text-gray-700 mb-1">Tipe Pengeluaran</label>
                                <select id="id_akun" name="id_akun" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 bg-white">
                                    <option value="" disabled selected>Pilih jenis beban...</option>
                                    <?php while($row = $result_beban->fetch_assoc()): ?>
                                        <option value="<?= $row['id_akun'] ?>"><?= htmlspecialchars($row['kode_akun'] . ' - ' . $row['nama_akun']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="nominal" class="block text-sm font-medium text-gray-700 mb-1">Nominal</label>
                                    <input type="number" id="nominal" name="nominal" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" placeholder="Masukkan jumlah biaya" min="0" step="any">
                                </div>
                                <div>
                                    <label for="tanggal_jurnal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                                    <input type="date" id="tanggal_jurnal" name="tanggal_jurnal" value="<?= date('Y-m-d') ?>" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500">
                                </div>
                            </div>
                            <div>
                                <label for="cost_proof" class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti (Opsional)</label>
                                <div id="file-drop-area" class="file-drop-area w-full p-8 text-center rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                                    <input type="file" id="cost_proof" name="cost_proof" class="hidden">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                                    <p class="text-gray-600">Drag and Drop your file here, or <span class="text-teal-500 font-semibold">browse to upload</span>.</p>
                                    <p id="file-name" class="text-sm text-gray-500 mt-2"></p>
                                </div>
                            </div>
                            <div class="flex justify-center pt-4">
                                <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-12 rounded-lg shadow-lg transition-transform transform hover:scale-105">
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </main>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Sidebar Toggles
            function setupSubmenuToggle(toggleId, submenuId, iconId) {
                const toggleButton = document.getElementById(toggleId);
                const submenu = document.getElementById(submenuId);
                const icon = toggleButton.querySelector('i:first-child');
                if(toggleButton && submenu) {
                    toggleButton.addEventListener('click', (e) => {
                        e.preventDefault();
                        const isOpen = submenu.classList.toggle('open');
                        icon.classList.toggle('fa-plus', !isOpen);
                        icon.classList.toggle('fa-minus', isOpen);
                    });
                }
            }
            setupSubmenuToggle('toggle-invoice', 'submenu-invoice');
            setupSubmenuToggle('toggle-cost-report', 'submenu-cost-report');

            // File Drop Area
            const dropArea = document.getElementById('file-drop-area');
            const fileInput = document.getElementById('cost_proof');
            const fileNameDisplay = document.getElementById('file-name');

            dropArea.addEventListener('click', () => fileInput.click());

            fileInput.addEventListener('change', () => {
                if (fileInput.files.length > 0) {
                    fileNameDisplay.textContent = fileInput.files[0].name;
                }
            });

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                dropArea.addEventListener(eventName, () => dropArea.classList.add('dragover'), false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, () => dropArea.classList.remove('dragover'), false);
            });

            dropArea.addEventListener('drop', (e) => {
                fileInput.files = e.dataTransfer.files;
                fileNameDisplay.textContent = fileInput.files[0].name;
            }, false);
        });
    </script>
</body>
</html>
