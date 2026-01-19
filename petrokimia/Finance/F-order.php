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

// 2. Query utama untuk mengambil data pesanan pembelian
// Menggabungkan pesanan pembelian, detail, produk, supplier, dan status invoice
$sql = "
    SELECT 
        pp.id_pesanan_pembelian,
        pp.tanggal_pesanan,
        pp.total_biaya,
        s.nama_supplier,
        inv.invoice_id IS NOT NULL AS invoice_sent,
        inv.status_pembayaran,
        GROUP_CONCAT(DISTINCT CONCAT_WS(':', p.nama_produk, dpp.kuantitas, dpp.subtotal) SEPARATOR '|') AS items_data
    FROM 
        pesanan_pembelian pp
    LEFT JOIN 
        supplier s ON pp.id_supplier = s.id_supplier
    LEFT JOIN 
        detail_pesanan_pembelian dpp ON pp.id_pesanan_pembelian = dpp.id_pesanan_pembelian
    LEFT JOIN 
        produk p ON dpp.id_produk = p.id_produk
    LEFT JOIN 
        Data_Invoice inv ON pp.id_pesanan_pembelian = inv.id_pesanan AND inv.tipe_invoice = 'PEMBELIAN'
    GROUP BY 
        pp.id_pesanan_pembelian
    ORDER BY 
        pp.tanggal_pesanan DESC, pp.id_pesanan_pembelian DESC
";

$result = $conn->query($sql);
$orders = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Proses data item yang digabungkan oleh GROUP_CONCAT
        $items_raw = $row['items_data'] ? explode('|', $row['items_data']) : [];
        $items_formatted = [];
        if(!empty($items_raw[0])){
            foreach($items_raw as $item_str) {
                $parts = explode(':', $item_str);
                $items_formatted[] = [
                    'name' => $parts[0] ?? 'N/A',
                    'qty' => $parts[1] ?? 0,
                    'subtotal' => $parts[2] ?? 0
                ];
            }
        }
        $row['items'] = $items_formatted;
        unset($row['items_data']); // Hapus data mentah
        $orders[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Order Pembelian</title>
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
                    <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Order Pembelian</h1>
                    <div class="w-24 h-1 bg-blue-500 mx-auto mb-8"></div>
                    
                    <div id="order-list" class="space-y-2">
                        <?php if (count($orders) > 0): ?>
                            <?php foreach ($orders as $order): ?>
                                <?php
                                    $is_verified = ($order['status_pembayaran'] == 'Lunas');
                                    $status_dot_class = $is_verified ? 'text-green-500' : 'text-red-500';
                                    $status_text_class = $is_verified ? 'text-green-600' : 'text-red-600';
                                    $status_text = $is_verified ? 'Verified' : 'Waiting';
                                    $formatted_date = date("d M Y", strtotime($order['tanggal_pesanan']));
                                ?>
                                <div class="border-b border-gray-200 last:border-b-0 py-4 text-sm">
                                    <!-- Tampilan Ringkas (Default) -->
                                    <div id="collapsed-<?= htmlspecialchars($order['id_pesanan_pembelian']) ?>" class="grid grid-cols-[1fr_auto_auto_auto] gap-x-6 items-center">
                                        <div class="font-medium text-gray-800 truncate">
                                            <span class="text-blue-500 mr-2">•</span>
                                            <?= htmlspecialchars($order['nama_supplier']) ?> - <?= htmlspecialchars(count($order['items']) > 0 ? $order['items'][0]['name'] : 'Item tidak tersedia') ?>, ...
                                        </div>
                                        <div class="font-semibold px-3 py-1 rounded-md <?= $status_text_class ?> bg-opacity-20 <?= $is_verified ? 'bg-green-100' : 'bg-red-100' ?>">
                                            <span class="<?= $status_dot_class ?>">•</span> <?= $status_text ?>
                                        </div>
                                        <div class="text-gray-500 whitespace-nowrap">Filed on: <?= $formatted_date ?></div>
                                        <div class="text-right"><button onclick="toggleDetails('<?= htmlspecialchars($order['id_pesanan_pembelian']) ?>')" class="font-medium text-blue-600 hover:underline">View More</button></div>
                                    </div>

                                    <!-- Tampilan Detail (Expanded) -->
                                    <div id="expanded-<?= htmlspecialchars($order['id_pesanan_pembelian']) ?>" class="hidden pt-4">
                                        <div class="flex justify-between items-start">
                                            <!-- Daftar Item -->
                                            <div class="w-1/2 pr-8">
                                                <ul class="space-y-2 text-gray-700">
                                                    <?php if(count($order['items']) > 0): ?>
                                                        <?php foreach($order['items'] as $item): ?>
                                                            <li class="grid grid-cols-[1fr_auto_auto] gap-4 items-center">
                                                                <span><span class="text-blue-500 mr-2">•</span><?= htmlspecialchars($item['name']) ?></span>
                                                                <span class="text-center text-gray-500"><?= htmlspecialchars($item['qty']) ?> pcs</span>
                                                                <span class="text-right font-medium"><?= 'Rp ' . number_format($item['subtotal'], 0, ',', '.') ?></span>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <li>Item tidak tersedia</li>
                                                    <?php endif; ?>
                                                </ul>
                                                <div class="border-t border-gray-300 mt-3 pt-3 flex justify-between items-center">
                                                    <span class="font-semibold text-gray-800">TOTAL</span>
                                                    <span class="font-bold text-lg text-gray-900"><?= 'Rp ' . number_format($order['total_biaya'], 0, ',', '.') ?></span>
                                                </div>
                                            </div>
                                            
                                            <!-- Info Status -->
                                            <div class="text-right space-y-2">
                                                <?php if ($order['invoice_sent']): ?>
                                                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">Invoice sent</span>
                                                <?php else: ?>
                                                    <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-3 py-1 rounded-full">No Invoice</span>
                                                <?php endif; ?>
                                                <div class="flex items-center justify-end font-semibold <?= $status_text_class ?>">
                                                    <i class="fas <?= $is_verified ? 'fa-check-circle' : 'fa-clock' ?> mr-1.5"></i>
                                                    <span><?= $status_text ?></span>
                                                </div>
                                                <p class="text-xs text-gray-500">Filed on: <?= $formatted_date ?></p>
                                                <button onclick="toggleDetails('<?= htmlspecialchars($order['id_pesanan_pembelian']) ?>')" class="text-gray-400 hover:text-blue-500 text-xs mt-2">Hide</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-16">
                                <img src="https://storage.googleapis.com/pkg-portal-bucket/images/template/char-thinking.png" alt="Karakter berpikir" class="mx-auto mb-4 h-40 w-40 object-contain">
                                <p class="text-gray-500 font-semibold">Belum ada order pembelian yang tercatat.</p>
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
        });
    </script>
</body>
</html>
