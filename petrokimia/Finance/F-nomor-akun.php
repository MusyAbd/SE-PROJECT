<?php
session_start();

// 1. Konfigurasi Database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_petro';

// Aktifkan pelaporan error untuk debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// 2. Logika untuk memproses form (Tambah, Edit, atau Hapus)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $action = $_POST['action'] ?? '';

    try {
        // Aksi untuk MENAMBAHKAN akun baru
        if ($action === 'add') {
            $kode_akun = $conn->real_escape_string($_POST['kode_akun']);
            $nama_akun = $conn->real_escape_string($_POST['nama_akun']);
            $kategori_akun = $conn->real_escape_string($_POST['kategori_akun']);

            $stmt = $conn->prepare("INSERT INTO akun (kode_akun, nama_akun, kategori_akun) VALUES (?, ?, ?)");
            $stmt->bind_param('sss', $kode_akun, $nama_akun, $kategori_akun);
            $stmt->execute();
            $_SESSION['pesan_sukses'] = "Akun '{$nama_akun}' berhasil ditambahkan.";
        }

        // Aksi untuk MENGEDIT akun
        if ($action === 'edit') {
            $id_akun = (int)$_POST['id_akun'];
            $kode_akun = $conn->real_escape_string($_POST['kode_akun']);
            $nama_akun = $conn->real_escape_string($_POST['nama_akun']);
            $kategori_akun = $conn->real_escape_string($_POST['kategori_akun']);

            $stmt = $conn->prepare("UPDATE akun SET kode_akun = ?, nama_akun = ?, kategori_akun = ? WHERE id_akun = ?");
            $stmt->bind_param('sssi', $kode_akun, $nama_akun, $kategori_akun, $id_akun);
            $stmt->execute();
            $_SESSION['pesan_sukses'] = "Akun '{$nama_akun}' berhasil diperbarui.";
        }

        // Aksi untuk MENGHAPUS akun yang dipilih
        if ($action === 'delete') {
            $ids_to_delete = $_POST['ids_to_delete'] ?? [];
            if (!empty($ids_to_delete)) {
                $ids = array_map('intval', $ids_to_delete);
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $types = str_repeat('i', count($ids));
                
                $stmt = $conn->prepare("DELETE FROM akun WHERE id_akun IN ($placeholders)");
                $stmt->bind_param($types, ...$ids);
                $stmt->execute();
                $_SESSION['pesan_sukses'] = count($ids) . " akun berhasil dihapus.";
            } else {
                $_SESSION['pesan_error'] = "Tidak ada akun yang dipilih untuk dihapus.";
            }
        }
    } catch (Exception $e) {
        if ($e->getCode() == 1451) {
            $_SESSION['pesan_error'] = "Gagal menghapus/mengedit. Akun sedang digunakan di tabel lain.";
        } else {
            $_SESSION['pesan_error'] = "Terjadi kesalahan: " . $e->getMessage();
        }
    } finally {
        if(isset($stmt)) $stmt->close();
        $conn->close();
        header('Location: ' . htmlspecialchars($_SERVER['PHP_SELF']));
        exit();
    }
}

// 3. Logika untuk menampilkan data akun (method GET)
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
$result = $conn->query("SELECT * FROM akun ORDER BY kode_akun ASC");
$accounts = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Nomor Akun</title>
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
                        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Nomor Akun</h1>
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
                            
                            <!-- Tombol Aksi -->
                            <div class="flex justify-between items-center mb-6">
                                <div class="flex items-center gap-4">
                                    <button type="submit" id="delete-btn" class="bg-red-500 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 opacity-50 cursor-not-allowed" disabled>
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                    <span id="selection-counter" class="text-sm text-gray-500"></span>
                                </div>
                                <button type="button" id="add-account-btn" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2">
                                    <i class="fas fa-plus"></i> Tambah Akun
                                </button>
                            </div>

                            <!-- Daftar Akun -->
                            <div class="space-y-2">
                                <!-- Header Tabel -->
                                <div class="grid grid-cols-[auto_1fr_1fr_1fr_auto] gap-x-6 items-center p-3 text-sm font-semibold text-gray-500 border-b-2 border-gray-200">
                                    <input type="checkbox" id="select-all-checkbox" class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span>KODE</span>
                                    <span>NAMA AKUN</span>
                                    <span>KATEGORI</span>
                                    <span></span> <!-- Kolom kosong untuk alignment -->
                                </div>
                                <!-- Isi Tabel -->
                                <?php foreach ($accounts as $account): ?>
                                    <div class="grid grid-cols-[auto_1fr_1fr_1fr_auto] gap-x-6 items-center p-3 rounded-lg hover:bg-gray-50 text-sm">
                                        <input type="checkbox" name="ids_to_delete[]" value="<?= $account['id_akun'] ?>" class="account-checkbox h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="font-mono text-gray-600"><?= htmlspecialchars($account['kode_akun']) ?></span>
                                        <span class="font-medium text-gray-800"><?= htmlspecialchars($account['nama_akun']) ?></span>
                                        <span class="text-gray-500"><?= htmlspecialchars($account['kategori_akun']) ?></span>
                                        <button type="button" class="edit-btn text-gray-400 hover:text-blue-600" 
                                            data-id="<?= $account['id_akun'] ?>"
                                            data-kode="<?= htmlspecialchars($account['kode_akun']) ?>"
                                            data-nama="<?= htmlspecialchars($account['nama_akun']) ?>"
                                            data-kategori="<?= htmlspecialchars($account['kategori_akun']) ?>">
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </form>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Akun -->
    <div id="add-account-modal" class="fixed inset-0 modal-overlay flex items-center justify-center hidden z-30">
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Akun Baru</h2>
            <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="space-y-4">
                    <div>
                        <label for="add_kode_akun" class="block text-sm font-medium text-gray-700">Kode Akun</label>
                        <input type="text" name="kode_akun" id="add_kode_akun" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg" placeholder="Contoh: 1110">
                    </div>
                    <div>
                        <label for="add_nama_akun" class="block text-sm font-medium text-gray-700">Nama Akun</label>
                        <input type="text" name="nama_akun" id="add_nama_akun" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg" placeholder="Contoh: Kas Kecil">
                    </div>
                    <div>
                        <label for="add_kategori_akun" class="block text-sm font-medium text-gray-700">Kategori Akun</label>
                        <select name="kategori_akun" id="add_kategori_akun" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg bg-white">
                            <option>Aset</option>
                            <option>Liabilitas</option>
                            <option>Ekuitas</option>
                            <option>Pendapatan</option>
                            <option>Beban</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-4 mt-8">
                    <button type="button" class="cancel-btn bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg">Batal</button>
                    <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-6 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Akun -->
    <div id="edit-account-modal" class="fixed inset-0 modal-overlay flex items-center justify-center hidden z-30">
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Akun</h2>
            <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id_akun" id="edit_id_akun">
                <div class="space-y-4">
                    <div>
                        <label for="edit_kode_akun" class="block text-sm font-medium text-gray-700">Kode Akun</label>
                        <input type="text" name="kode_akun" id="edit_kode_akun" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label for="edit_nama_akun" class="block text-sm font-medium text-gray-700">Nama Akun</label>
                        <input type="text" name="nama_akun" id="edit_nama_akun" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label for="edit_kategori_akun" class="block text-sm font-medium text-gray-700">Kategori Akun</label>
                        <select name="kategori_akun" id="edit_kategori_akun" required class="mt-1 w-full p-3 border border-gray-300 rounded-lg bg-white">
                            <option>Aset</option>
                            <option>Liabilitas</option>
                            <option>Ekuitas</option>
                            <option>Pendapatan</option>
                            <option>Beban</option>
                        </select>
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
        // Logika untuk Modal Tambah
        const addModal = document.getElementById('add-account-modal');
        const addBtn = document.getElementById('add-account-btn');
        addBtn.addEventListener('click', () => addModal.classList.remove('hidden'));

        // Logika untuk Modal Edit
        const editModal = document.getElementById('edit-account-modal');
        const editBtns = document.querySelectorAll('.edit-btn');
        
        editBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const button = e.currentTarget;
                // Mengisi form di dalam modal edit
                document.getElementById('edit_id_akun').value = button.dataset.id;
                document.getElementById('edit_kode_akun').value = button.dataset.kode;
                document.getElementById('edit_nama_akun').value = button.dataset.nama;
                
                const kategoriSelect = document.getElementById('edit_kategori_akun');
                // Mencari dan memilih opsi yang sesuai
                for(let i=0; i < kategoriSelect.options.length; i++){
                    if(kategoriSelect.options[i].value === button.dataset.kategori){
                        kategoriSelect.selectedIndex = i;
                        break;
                    }
                }
                
                editModal.classList.remove('hidden');
            });
        });

        // Logika untuk Tombol Batal & Klik di luar modal
        const cancelBtns = document.querySelectorAll('.cancel-btn');
        const modals = document.querySelectorAll('.modal-overlay');
        
        cancelBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                btn.closest('.modal-overlay').classList.add('hidden');
            });
        });

        modals.forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        });

        // Logika untuk Checkbox dan Tombol Hapus
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        const accountCheckboxes = document.querySelectorAll('.account-checkbox');
        const deleteBtn = document.getElementById('delete-btn');
        const selectionCounter = document.getElementById('selection-counter');

        function updateDeleteButtonState() {
            const checkedCount = document.querySelectorAll('.account-checkbox:checked').length;
            if (checkedCount > 0) {
                deleteBtn.disabled = false;
                deleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                selectionCounter.textContent = `${checkedCount} akun dipilih`;
            } else {
                deleteBtn.disabled = true;
                deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
                selectionCounter.textContent = '';
            }
        }

        selectAllCheckbox.addEventListener('change', (e) => {
            accountCheckboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
            updateDeleteButtonState();
        });

        accountCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                if (!checkbox.checked) {
                    selectAllCheckbox.checked = false;
                }
                updateDeleteButtonState();
            });
        });

        // Hapus notifikasi setelah beberapa detik
        setTimeout(() => {
            const notifications = document.querySelectorAll('[role="alert"]');
            notifications.forEach(notif => notif.style.display = 'none');
        }, 4000);
    });
    </script>
</body>
</html>
