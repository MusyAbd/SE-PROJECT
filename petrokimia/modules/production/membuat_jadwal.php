<?php
// 1. Set variabel untuk halaman ini
$pageTitle = "Membuat Jadwal Produksi";
$currentPage = "membuat_jadwal";

// 2. Panggil file koneksi database
require_once 'C:/xampp/htdocs/petrokimia/config/koneksi.php';

// 3. Panggil template header
include 'C:/xampp/htdocs/petrokimia/templates/header_production.php';

// 4. Logika untuk memproses dan MENYIMPAN form
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $durasi_produksi = $_POST['durasi_produksi'];
    $data_pekerja = $_POST['data_pekerja'];
    $shift_pekerja = $_POST['shift_pekerja'];
    $penanggung_jawab = $_POST['penanggung_jawab'];
    $target_produksi = $_POST['target_produksi'];

    // Siapkan query SQL untuk menyimpan ke tabel 'jadwal_produksi'
    $sql = "INSERT INTO jadwal_produksi (tanggal_mulai, tanggal_selesai, durasi_produksi, data_pekerja, shift_pekerja, penanggung_jawab, target_produksi) VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $koneksi->prepare($sql);
    if ($stmt) {
        // Bind parameter: 'sssssss' berarti 7 variabel adalah string
        $stmt->bind_param("sssssss", $tanggal_mulai, $tanggal_selesai, $durasi_produksi, $data_pekerja, $shift_pekerja, $penanggung_jawab, $target_produksi);
        
        if ($stmt->execute()) {
            $pesan = "Jadwal produksi baru berhasil disimpan ke database!";
        } else {
            $pesan = "Error: Gagal menyimpan data. " . $stmt->error;
        }
        $stmt->close();
    } else {
        $pesan = "Error: Gagal mempersiapkan statement. " . $koneksi->error;
    }
    $koneksi->close();
}
?>

<div class="flex h-screen bg-white overflow-hidden">
    <?php include 'C:/xampp/htdocs/petrokimia/templates/sidebar_production.php'; ?>
    <main class="flex-1 flex flex-col relative">
        <header class="absolute top-0 left-0 right-0 bg-transparent text-gray-800 p-6 z-10">
            <div class="flex justify-end items-center">
                <div class="flex items-center space-x-4">
                    <span class="font-semibold text-lg text-white">Hi, Ananta</span>
                    <img src="https://placehold.co/40x40/E2E8F0/333333?text=A" alt="[Avatar Pengguna]" class="h-10 w-10 rounded-full object-cover border-2 border-white">
                </div>
            </div>
        </header>
        <div class="flex-1 flex items-center justify-center text-center text-white relative bg-black">
            <img src="https://storage.googleapis.com/pkg-portal-bucket/images/news/2023-10/petrokimia-gresik-komitmen-dukung-pengembangan-energi-bersih-tanah-air-lewat-green-hydrogen-green-ammonia/Area-Pabrik-1A-Petrokimia-Gresik.jpeg" alt="[Gambar latar pabrik industri]" class="absolute h-full w-full object-cover opacity-40">
            <div class="relative z-10 bg-white/95 backdrop-blur-sm text-gray-800 rounded-2xl shadow-2xl p-8 md:p-12 w-full max-w-4xl">
                <h1 class="text-3xl font-bold text-center">Membuat Jadwal Produksi</h1>
                <div class="w-full h-1 bg-teal-400 mx-auto mt-2 mb-8 rounded-full"></div>
                <?php
                if (!empty($pesan)) {
                    $isError = strpos(strtolower($pesan), 'error') !== false;
                    $bgColor = $isError ? 'bg-red-100 border-red-400 text-red-700' : 'bg-green-100 border-green-400 text-green-700';
                    echo "<div class='border {$bgColor} px-4 py-3 rounded-lg relative mb-6' role='alert'><span class='block sm:inline'>{$pesan}</span></div>";
                }
                ?>
                <form id="create-schedule-form" class="text-left" method="POST" action="membuat_jadwal.php">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        <!-- Kolom Kiri -->
                        <div class="space-y-6">
                            <div>
                                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai Produksi</label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required class="w-full bg-white border border-gray-300 rounded-md py-2 px-3">
                            </div>
                            <div>
                                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai Produksi</label>
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai" required class="w-full bg-white border border-gray-300 rounded-md py-2 px-3">
                            </div>
                            <div>
                                <label for="durasi_produksi" class="block text-sm font-medium text-gray-700 mb-1">Durasi Produksi</label>
                                <input type="text" id="durasi_produksi" name="durasi_produksi" placeholder="Contoh: 30 Hari" required class="w-full bg-white border border-gray-300 rounded-md py-2 px-3">
                            </div>
                            <div>
                                <label for="data_pekerja" class="block text-sm font-medium text-gray-700 mb-1">Data Pekerja</label>
                                <input type="text" id="data_pekerja" name="data_pekerja" placeholder="Contoh: 50 Orang" required class="w-full bg-white border border-gray-300 rounded-md py-2 px-3">
                            </div>
                            <div>
                                <label for="shift_pekerja" class="block text-sm font-medium text-gray-700 mb-1">Shift Pekerja</label>
                                <input type="text" id="shift_pekerja" name="shift_pekerja" placeholder="Contoh: Pagi & Malam" required class="w-full bg-white border border-gray-300 rounded-md py-2 px-3">
                            </div>
                        </div>
                        <!-- Kolom Kanan -->
                        <div class="space-y-6">
                            <div>
                                <label for="penanggung_jawab" class="block text-sm font-medium text-gray-700 mb-1">Penanggung Jawab</label>
                                <input type="text" id="penanggung_jawab" name="penanggung_jawab" placeholder="Contoh: Budi Gunawan" required class="w-full bg-white border border-gray-300 rounded-md py-2 px-3">
                            </div>
                            <div>
                                <label for="target_produksi" class="block text-sm font-medium text-gray-700 mb-1">Target Produksi</label>
                                <input type="text" id="target_produksi" name="target_produksi" placeholder="Contoh: 1500 Ton Pupuk Urea" required class="w-full bg-white border border-gray-300 rounded-md py-2 px-3">
                            </div>
                        </div>
                    </div>
                    <div class="text-right pt-8">
                         <button type="submit" class="bg-teal-400/80 text-white font-bold py-2 px-8 rounded-lg hover:bg-teal-500">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<?php include 'C:/xampp/htdocs/petrokimia/templates/footer_production.php'; ?>
