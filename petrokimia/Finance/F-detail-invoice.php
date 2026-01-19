<?php
session_start();

// 1. Konfigurasi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_petro';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

// 2. Query untuk mengambil semua data invoice (Pembelian & Penjualan)
// Query ini menggabungkan data dari beberapa tabel untuk mendapatkan informasi lengkap
$sql = "
    SELECT 
        inv.invoice_id,
        inv.tipe_invoice,
        inv.tanggal_invoice,
        inv.total_tagihan,
        inv.status_pembayaran,
        inv.bukti_invoice_path,
        COALESCE(s.nama_supplier, p.nama_pelanggan) AS nama_partner,
        GROUP_CONCAT(DISTINCT CONCAT_WS(':', prod.nama_produk, COALESCE(dp.kuantitas, dpj.kuantitas)) SEPARATOR '|') AS items
    FROM 
        Data_Invoice inv
    LEFT JOIN 
        Supplier s ON inv.id_partner = s.id_supplier AND inv.tipe_invoice = 'PEMBELIAN'
    LEFT JOIN 
        Pelanggan p ON inv.id_partner = p.id_pelanggan AND inv.tipe_invoice = 'PENJUALAN'
    LEFT JOIN 
        Pesanan_Pembelian pp ON inv.id_pesanan = pp.id_pesanan_pembelian AND inv.tipe_invoice = 'PEMBELIAN'
    LEFT JOIN 
        Detail_Pesanan_Pembelian dp ON pp.id_pesanan_pembelian = dp.id_pesanan_pembelian
    LEFT JOIN 
        Pesanan_Penjualan ppj ON inv.id_pesanan = ppj.id_pesanan_penjualan AND inv.tipe_invoice = 'PENJUALAN'
    LEFT JOIN 
        Detail_Pesanan_Penjualan dpj ON ppj.id_pesanan_penjualan = dpj.id_pesanan_penjualan
    LEFT JOIN 
        Produk prod ON prod.id_produk = COALESCE(dp.id_produk, dpj.id_produk)
    GROUP BY 
        inv.invoice_id
    ORDER BY 
        inv.tanggal_invoice DESC, inv.invoice_id DESC
";

$result = $conn->query($sql);
$invoices = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $items_raw = $row['items'] ? explode('|', $row['items']) : [];
        $items_formatted = [];
        if(!empty($items_raw[0])){
            foreach($items_raw as $item_str) {
                $parts = explode(':', $item_str);
                $items_formatted[] = [
                    'name' => $parts[0] ?? 'N/A',
                    'qty' => $parts[1] ?? 0
                ];
            }
        }
        $row['items'] = $items_formatted;
        $invoices[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Invoice</title>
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
                    <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Invoice</h1>
                    <div class="w-24 h-1 bg-teal-400 mx-auto mb-8"></div>
                    
                    <div id="invoice-list" class="space-y-2">
                        <?php if (count($invoices) > 0): ?>
                            <?php foreach ($invoices as $invoice): ?>
                                <?php
                                    $is_paid = ($invoice['status_pembayaran'] == 'Lunas');
                                    $status_dot_class = $is_paid ? 'text-green-500' : 'text-red-500';
                                    $status_text_class = $is_paid ? 'text-green-600' : 'text-red-600';
                                    $status_text = $is_paid ? 'Paid' : 'Not Paid';
                                    $formatted_date = date("d/m/Y", strtotime($invoice['tanggal_invoice']));
                                ?>
                                <div class="border-b border-gray-200 last:border-b-0 py-4 text-sm">
                                    <!-- Tampilan Ringkas (Collapsed) -->
                                    <div id="collapsed-<?= htmlspecialchars($invoice['invoice_id']) ?>" class="grid grid-cols-[1fr_auto_auto_auto] gap-x-6 items-center">
                                        <div class="font-medium text-gray-800 truncate">
                                            <span class="<?= $status_dot_class ?> mr-2">•</span>
                                            <?= htmlspecialchars($invoice['nama_partner']) ?> - <?= htmlspecialchars(count($invoice['items']) > 0 ? $invoice['items'][0]['name'] : 'Item tidak tersedia') ?>, ...
                                        </div>
                                        <div class="font-semibold px-3 py-1 rounded-md <?= $status_text_class ?> bg-opacity-20 <?= $is_paid ? 'bg-green-100' : 'bg-red-100' ?>"><?= $status_text ?></div>
                                        <div class="text-gray-500 whitespace-nowrap">Filed on: <?= $formatted_date ?></div>
                                        <div class="text-right"><button onclick="toggleDetails('<?= htmlspecialchars($invoice['invoice_id']) ?>')" class="font-medium text-blue-600 hover:underline">View More</button></div>
                                    </div>
                                    
                                    <!-- Tampilan Detail (Expanded) - PERBAIKAN LAYOUT DENGAN GRID PRESISI -->
                                    <div id="expanded-<?= htmlspecialchars($invoice['invoice_id']) ?>" class="hidden pt-4">
                                        <div class="grid grid-cols-12 gap-x-4 items-start">
                                            <!-- Kolom 1-4: Detail Item -->
                                            <div class="col-span-4 font-medium text-gray-800">
                                                <ul class="space-y-1">
                                                    <?php if(count($invoice['items']) > 0): ?>
                                                        <?php foreach($invoice['items'] as $item): ?>
                                                            <li><span class="text-blue-500 mr-2">•</span><?= htmlspecialchars($item['name']) ?></li>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <li>Item tidak tersedia</li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>

                                            <!-- Kolom 5-12: Info dan Aksi -->
                                            <div class="col-span-8 grid grid-cols-5 gap-x-4 items-center">
                                                <!-- Kolom Aksi -->
                                                <div class="col-span-2 text-gray-500">
                                                    <?= htmlspecialchars($invoice['invoice_id']) ?>
                                                </div>
                                                <div class="text-center">
                                                     <a href="<?= htmlspecialchars($invoice['bukti_invoice_path'] ?? '#') ?>" target="_blank" class="bg-green-100 text-green-800 font-semibold px-4 py-2 rounded-lg hover:bg-green-200 text-center text-xs <?= empty($invoice['bukti_invoice_path']) ? 'opacity-50 cursor-not-allowed' : '' ?>">see invoice</a>
                                                </div>
                                                <div class="col-span-2 flex flex-col items-end text-right">
                                                    <div class="text-gray-500 whitespace-nowrap">Filed on: <?= $formatted_date ?></div>
                                                    <div class="font-semibold <?= $status_text_class ?> whitespace-nowrap mt-1">
                                                        <span class="<?= $status_dot_class ?>">•</span> <?= $status_text ?>
                                                    </div>
                                                </div>
                                            </div>
                                             <div class="col-span-12 text-right mt-2">
                                                <button onclick="toggleDetails('<?= htmlspecialchars($invoice['invoice_id']) ?>')" class="text-gray-400 hover:text-blue-500 text-xs">Hide</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-16">
                                <img src="https://storage.googleapis.com/pkg-portal-bucket/images/template/char-thinking.png" alt="Karakter berpikir" class="mx-auto mb-4 h-40 w-40 object-contain">
                                <p class="text-gray-500 font-semibold">Belum ada invoice yang diinput.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <script>
        function toggleDetails(id) {
            document.getElementById(`collapsed-${id}`).classList.toggle('hidden');
            document.getElementById(`expanded-${id}`).classList.toggle('hidden');
        }
        
        document.addEventListener('DOMContentLoaded', () => {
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
            // Buka submenu invoice secara default karena ini halaman detail invoice
            document.getElementById('submenu-invoice').classList.add('open');
        });
    </script>
</body>
</html>
