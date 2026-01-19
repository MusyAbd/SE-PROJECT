<?php
session_start();

// 1. Konfigurasi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_petro';

// Aktifkan pelaporan error untuk debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 2. Logika untuk memproses form (Tambah, Edit, Hapus)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $action = $_POST['action'] ?? '';

    try {
        $conn->begin_transaction();

        // Aksi untuk MENAMBAHKAN entri jurnal penyesuaian baru
        if ($action === 'add') {
            $tanggal_penyesuaian = $conn->real_escape_string($_POST['tanggal_penyesuaian']);
            $keterangan = $conn->real_escape_string($_POST['keterangan']);
            $id_akun_debit = (int)$_POST['id_akun_debit'];
            $id_akun_kredit = (int)$_POST['id_akun_kredit'];
            $nominal = (float)$_POST['nominal'];

            if ($id_akun_debit === $id_akun_kredit) throw new Exception("Akun Debit dan Kredit tidak boleh sama.");
            if ($nominal <= 0) throw new Exception("Nominal harus lebih besar dari nol.");

            $stmt = $conn->prepare("INSERT INTO jurnal_penyesuaian (tanggal_penyesuaian, keterangan, id_akun, debit, kredit) VALUES (?, ?, ?, ?, ?)");
            
            // PERBAIKAN: Definisikan variabel untuk nilai nol sebelum bind_param
            $zero = 0.00;

            // Entri Debit
            $stmt->bind_param('ssidd', $tanggal_penyesuaian, $keterangan, $id_akun_debit, $nominal, $zero);
            $stmt->execute();
            
            // Entri Kredit
            $stmt->bind_param('ssidd', $tanggal_penyesuaian, $keterangan, $id_akun_kredit, $zero, $nominal);
            $stmt->execute();

            $_SESSION['pesan_sukses'] = "Jurnal penyesuaian berhasil ditambahkan.";
        }

        // Aksi untuk MENGEDIT entri jurnal penyesuaian
        if ($action === 'edit') {
            $id_jurnal = (int)$_POST['id_jurnal_penyesuaian'];
            $tanggal_penyesuaian = $conn->real_escape_string($_POST['tanggal_penyesuaian']);
            $keterangan = $conn->real_escape_string($_POST['keterangan']);
            $id_akun = (int)$_POST['id_akun'];
            $debit = (float)$_POST['debit'];
            $kredit = (float)$_POST['kredit'];

            if ($debit > 0 && $kredit > 0) throw new Exception("Satu entri hanya bisa memiliki nilai Debit atau Kredit, tidak keduanya.");
            
            $stmt = $conn->prepare("UPDATE jurnal_penyesuaian SET tanggal_penyesuaian = ?, keterangan = ?, id_akun = ?, debit = ?, kredit = ? WHERE id_jurnal_penyesuaian = ?");
            $stmt->bind_param('ssiddi', $tanggal_penyesuaian, $keterangan, $id_akun, $debit, $kredit, $id_jurnal);
            $stmt->execute();
            $_SESSION['pesan_sukses'] = "Entri jurnal penyesuaian berhasil diperbarui.";
        }
        
        // Aksi untuk MENGHAPUS entri jurnal penyesuaian
        if ($action === 'delete') {
            $ids_to_delete = $_POST['ids_to_delete'] ?? [];
            if (!empty($ids_to_delete)) {
                $ids = array_map('intval', $ids_to_delete);
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $types = str_repeat('i', count($ids));
                
                $stmt = $conn->prepare("DELETE FROM jurnal_penyesuaian WHERE id_jurnal_penyesuaian IN ($placeholders)");
                $stmt->bind_param($types, ...$ids);
                $stmt->execute();
                $_SESSION['pesan_sukses'] = count($ids) . " entri berhasil dihapus.";
            } else {
                $_SESSION['pesan_error'] = "Tidak ada entri yang dipilih untuk dihapus.";
            }
        }

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['pesan_error'] = "Terjadi kesalahan: " . $e->getMessage();
    } finally {
        if(isset($stmt)) $stmt->close();
        $conn->close();
    }
    // PERBAIKAN: Menggunakan metode redirect yang paling andal
    header('Location: ' . htmlspecialchars($_SERVER['PHP_SELF']));
    exit();
}

// 3. Logika untuk menampilkan data (method GET)
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
$sql_jurnal = "
    SELECT jp.id_jurnal_penyesuaian, jp.tanggal_penyesuaian, jp.keterangan, a.nama_akun, a.kode_akun, jp.debit, jp.kredit, jp.id_akun
    FROM jurnal_penyesuaian jp
    JOIN akun a ON jp.id_akun = a.id_akun
    ORDER BY jp.tanggal_penyesuaian DESC, jp.id_jurnal_penyesuaian DESC
";
$result_jurnal = $conn->query($sql_jurnal);
$journals = $result_jurnal->fetch_all(MYSQLI_ASSOC);

$sql_akun = "SELECT id_akun, kode_akun, nama_akun FROM akun ORDER BY kode_akun ASC";
$result_akun = $conn->query($sql_akun);
$accounts = $result_akun->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Penyesuaian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .submenu { max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out; }
        .submenu.open { max-height: 500px; }
        .modal-overlay { background-color: rgba(0,0,0,0.5); }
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
                    <div class="w-full max-w-7xl bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-2xl mx-auto">
                        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Jurnal Penyesuaian</h1>
                        <div class="w-24 h-1 bg-teal-400 mx-auto mb-8"></div>

                        <!-- Notifikasi -->
                        <?php if(isset($_SESSION['pesan_sukses'])): ?>
                            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert"><?= htmlspecialchars($_SESSION['pesan_sukses']); ?></div>
                            <?php unset($_SESSION['pesan_sukses']); ?>
                        <?php endif; ?>
                        <?php if(isset($_SESSION['pesan_error'])): ?>
                            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert"><?= htmlspecialchars($_SESSION['pesan_error']); ?></div>
                            <?php unset($_SESSION['pesan_error']); ?>
                        <?php endif; ?>

                        <form id="delete-form" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                            <input type="hidden" name="action" value="delete">
                            <div class="flex justify-between items-center mb-6">
                                <button type="submit" id="delete-btn" class="bg-red-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 opacity-50 cursor-not-allowed" disabled>
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                                <button type="button" id="add-entry-btn" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2">
                                    <i class="fas fa-plus"></i> Input Jurnal Penyesuaian
                                </button>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                        <tr>
                                            <th class="p-4"><input type="checkbox" id="select-all-checkbox"></th>
                                            <th class="px-6 py-3">Tanggal</th>
                                            <th class="px-6 py-3">Akun</th>
                                            <th class="px-6 py-3">Keterangan</th>
                                            <th class="px-6 py-3 text-right">Debit</th>
                                            <th class="px-6 py-3 text-right">Kredit</th>
                                            <th class="px-6 py-3 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($journals)): ?>
                                            <tr><td colspan="7" class="text-center py-16"><p>Tidak ada data.</p></td></tr>
                                        <?php else: ?>
                                            <?php foreach ($journals as $journal): ?>
                                                <tr class="bg-white border-b hover:bg-gray-50">
                                                    <td class="w-4 p-4"><input type="checkbox" name="ids_to_delete[]" value="<?= $journal['id_jurnal_penyesuaian'] ?>" class="entry-checkbox"></td>
                                                    <td class="px-6 py-4"><?= date('d M Y', strtotime($journal['tanggal_penyesuaian'])) ?></td>
                                                    <td class="px-6 py-4 font-medium"><?= htmlspecialchars($journal['kode_akun']) . ' - ' . htmlspecialchars($journal['nama_akun']) ?></td>
                                                    <td class="px-6 py-4"><?= htmlspecialchars($journal['keterangan']) ?></td>
                                                    <td class="px-6 py-4 text-right font-mono"><?= $journal['debit'] > 0 ? 'Rp ' . number_format($journal['debit'], 2, ',', '.') : '-' ?></td>
                                                    <td class="px-6 py-4 text-right font-mono"><?= $journal['kredit'] > 0 ? 'Rp ' . number_format($journal['kredit'], 2, ',', '.') : '-' ?></td>
                                                    <td class="px-6 py-4 text-center">
                                                        <button type="button" class="edit-btn text-blue-600 hover:text-blue-800"
                                                            data-id="<?= $journal['id_jurnal_penyesuaian'] ?>"
                                                            data-tanggal="<?= $journal['tanggal_penyesuaian'] ?>"
                                                            data-keterangan="<?= htmlspecialchars($journal['keterangan']) ?>"
                                                            data-id_akun="<?= $journal['id_akun'] ?>"
                                                            data-debit="<?= $journal['debit'] ?>"
                                                            data-kredit="<?= $journal['kredit'] ?>">
                                                            <i class="fas fa-pencil-alt"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Jurnal Penyesuaian -->
    <div id="add-entry-modal" class="fixed inset-0 modal-overlay flex items-center justify-center hidden z-30">
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-2xl">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Input Jurnal Penyesuaian Baru</h2>
            <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="space-y-4">
                    <div>
                        <label for="tanggal_penyesuaian" class="block text-sm font-medium">Tanggal</label>
                        <input type="date" name="tanggal_penyesuaian" value="<?= date('Y-m-d') ?>" required class="mt-1 w-full p-3 border rounded-lg">
                    </div>
                    <div>
                        <label for="keterangan" class="block text-sm font-medium">Keterangan</label>
                        <input type="text" name="keterangan" required class="mt-1 w-full p-3 border rounded-lg" placeholder="Contoh: Beban sewa bulan Juli">
                    </div>
                    <div>
                        <label for="nominal" class="block text-sm font-medium">Nominal</label>
                        <input type="number" name="nominal" required class="mt-1 w-full p-3 border rounded-lg" placeholder="Rp 0.00" step="any">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="id_akun_debit" class="block text-sm font-medium">Akun di Sisi Debit</label>
                            <select name="id_akun_debit" required class="mt-1 w-full p-3 border rounded-lg bg-white">
                                <option value="" disabled selected>Pilih akun...</option>
                                <?php foreach($accounts as $acc) echo "<option value='{$acc['id_akun']}'>{$acc['kode_akun']} - {$acc['nama_akun']}</option>"; ?>
                            </select>
                        </div>
                        <div>
                            <label for="id_akun_kredit" class="block text-sm font-medium">Akun di Sisi Kredit</label>
                            <select name="id_akun_kredit" required class="mt-1 w-full p-3 border rounded-lg bg-white">
                                <option value="" disabled selected>Pilih akun...</option>
                                <?php foreach($accounts as $acc) echo "<option value='{$acc['id_akun']}'>{$acc['kode_akun']} - {$acc['nama_akun']}</option>"; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="cancel-btn bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg">Batal</button>
                    <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-6 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Jurnal Penyesuaian -->
    <div id="edit-entry-modal" class="fixed inset-0 modal-overlay flex items-center justify-center hidden z-30">
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Entri Jurnal Penyesuaian</h2>
            <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id_jurnal_penyesuaian" id="edit_id_jurnal">
                <div class="space-y-4">
                    <div>
                        <label for="edit_tanggal" class="block text-sm font-medium">Tanggal</label>
                        <input type="date" name="tanggal_penyesuaian" id="edit_tanggal" required class="mt-1 w-full p-3 border rounded-lg">
                    </div>
                    <div>
                        <label for="edit_keterangan" class="block text-sm font-medium">Keterangan</label>
                        <input type="text" name="keterangan" id="edit_keterangan" required class="mt-1 w-full p-3 border rounded-lg">
                    </div>
                    <div>
                        <label for="edit_id_akun" class="block text-sm font-medium">Akun</label>
                        <select name="id_akun" id="edit_id_akun" required class="mt-1 w-full p-3 border rounded-lg bg-white">
                            <?php foreach($accounts as $acc) echo "<option value='{$acc['id_akun']}'>{$acc['kode_akun']} - {$acc['nama_akun']}</option>"; ?>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="edit_debit" class="block text-sm font-medium">Debit</label>
                            <input type="number" name="debit" id="edit_debit" class="mt-1 w-full p-3 border rounded-lg" step="any">
                        </div>
                        <div>
                            <label for="edit_kredit" class="block text-sm font-medium">Kredit</label>
                            <input type="number" name="kredit" id="edit_kredit" class="mt-1 w-full p-3 border rounded-lg" step="any">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="cancel-btn bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg">Batal</button>
                    <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-6 rounded-lg">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Modal logic
        const addModal = document.getElementById('add-entry-modal');
        const editModal = document.getElementById('edit-entry-modal');
        const addBtn = document.getElementById('add-entry-btn');
        const editBtns = document.querySelectorAll('.edit-btn');
        const cancelBtns = document.querySelectorAll('.cancel-btn');

        addBtn.addEventListener('click', () => addModal.classList.remove('hidden'));
        
        editBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const data = e.currentTarget.dataset;
                document.getElementById('edit_id_jurnal').value = data.id;
                document.getElementById('edit_tanggal').value = data.tanggal;
                document.getElementById('edit_keterangan').value = data.keterangan;
                document.getElementById('edit_id_akun').value = data.id_akun;
                document.getElementById('edit_debit').value = data.debit;
                document.getElementById('edit_kredit').value = data.kredit;
                editModal.classList.remove('hidden');
            });
        });

        cancelBtns.forEach(btn => btn.addEventListener('click', (e) => {
            e.currentTarget.closest('.modal-overlay').classList.add('hidden');
        }));

        document.querySelectorAll('.modal-overlay').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) modal.classList.add('hidden');
            });
        });

        // Checkbox logic
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        const entryCheckboxes = document.querySelectorAll('.entry-checkbox');
        const deleteBtn = document.getElementById('delete-btn');

        function updateDeleteButtonState() {
            const anyChecked = Array.from(entryCheckboxes).some(cb => cb.checked);
            if (anyChecked) {
                deleteBtn.disabled = false;
                deleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                deleteBtn.disabled = true;
                deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        selectAllCheckbox.addEventListener('change', (e) => {
            entryCheckboxes.forEach(checkbox => checkbox.checked = e.target.checked);
            updateDeleteButtonState();
        });

        entryCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                selectAllCheckbox.checked = Array.from(entryCheckboxes).every(cb => cb.checked);
                updateDeleteButtonState();
            });
        });

        // Notification timeout
        setTimeout(() => {
            document.querySelectorAll('[role="alert"]').forEach(notif => notif.style.display = 'none');
        }, 4000);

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
