<?php
session_start();

// 1. Konfigurasi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_petro';

// Aktifkan pelaporan error untuk debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// 2. Query semua data yang dibutuhkan
// Ambil semua akun terlebih dahulu
$sql_akun = "SELECT id_akun, kode_akun, nama_akun, kategori_akun FROM akun ORDER BY kode_akun ASC";
$result_akun = $conn->query($sql_akun);
$accounts = [];
while ($row = $result_akun->fetch_assoc()) {
    $accounts[$row['id_akun']] = $row;
}

// Ambil semua entri jurnal umum, diurutkan berdasarkan tanggal untuk kalkulasi saldo
$sql_jurnal = "SELECT id_jurnal, tanggal_jurnal, keterangan, id_akun, debit, kredit FROM jurnal_umum ORDER BY tanggal_jurnal, id_jurnal ASC";
$result_jurnal = $conn->query($sql_jurnal);

// 3. Kelompokkan entri jurnal berdasarkan akun
$grouped_journals = [];
while ($row = $result_jurnal->fetch_assoc()) {
    $grouped_journals[$row['id_akun']][] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Besar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .submenu { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; }
        .submenu.open { max-height: 500px; }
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
                    <div class="w-full max-w-6xl bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-2xl mx-auto">
                        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Buku Besar</h1>
                        <div class="w-24 h-1 bg-teal-400 mx-auto mb-8"></div>

                        <div class="space-y-10">
                            <?php if (empty($grouped_journals)): ?>
                                <div class="text-center py-16">
                                    <p class="text-gray-500 font-semibold">Belum ada data jurnal untuk ditampilkan di Buku Besar.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($accounts as $id_akun => $account): ?>
                                    <?php if (isset($grouped_journals[$id_akun])): ?>
                                        <div class="bg-white p-6 rounded-xl shadow-md">
                                            <!-- Header Akun -->
                                            <div class="flex justify-between items-center mb-4 pb-2 border-b">
                                                <h3 class="text-lg font-bold text-gray-800">Nama Akun: <?= htmlspecialchars($account['nama_akun']) ?></h3>
                                                <span class="text-sm font-mono text-gray-500">No Akun: <?= htmlspecialchars($account['kode_akun']) ?></span>
                                            </div>
                                            <!-- Tabel Transaksi -->
                                            <table class="w-full text-sm text-left text-gray-500">
                                                <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                                    <tr>
                                                        <th scope="col" class="px-4 py-3">Tanggal</th>
                                                        <th scope="col" class="px-4 py-3">Keterangan</th>
                                                        <th scope="col" class="px-4 py-3 text-right">Debit</th>
                                                        <th scope="col" class="px-4 py-3 text-right">Kredit</th>
                                                        <th scope="col" class="px-4 py-3 text-right">Saldo</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $saldo_berjalan = 0;
                                                    $kategori_akun = $account['kategori_akun'];
                                                    ?>
                                                    <?php foreach ($grouped_journals[$id_akun] as $jurnal): ?>
                                                        <?php
                                                        // Kalkulasi Saldo Berjalan
                                                        if ($kategori_akun == 'Aset' || $kategori_akun == 'Beban') {
                                                            $saldo_berjalan += $jurnal['debit'] - $jurnal['kredit'];
                                                        } else { // Liabilitas, Ekuitas, Pendapatan
                                                            $saldo_berjalan += $jurnal['kredit'] - $jurnal['debit'];
                                                        }
                                                        ?>
                                                        <tr class="bg-white border-b hover:bg-gray-50">
                                                            <td class="px-4 py-2 whitespace-nowrap"><?= date('d M Y', strtotime($jurnal['tanggal_jurnal'])) ?></td>
                                                            <td class="px-4 py-2"><?= htmlspecialchars($jurnal['keterangan']) ?></td>
                                                            <td class="px-4 py-2 text-right font-mono"><?= $jurnal['debit'] > 0 ? 'Rp ' . number_format($jurnal['debit'], 2, ',', '.') : '-' ?></td>
                                                            <td class="px-4 py-2 text-right font-mono"><?= $jurnal['kredit'] > 0 ? 'Rp ' . number_format($jurnal['kredit'], 2, ',', '.') : '-' ?></td>
                                                            <td class="px-4 py-2 text-right font-mono font-semibold text-gray-800"><?= 'Rp ' . number_format($saldo_berjalan, 2, ',', '.') ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Sidebar Toggles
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
