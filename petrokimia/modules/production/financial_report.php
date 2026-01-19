<?php
// 1. Set variabel untuk halaman ini
$pageTitle = "Laporan Biaya Produksi";
$currentPage = "financial_report";

// 2. Panggil file koneksi database
require_once 'C:/xampp/htdocs/petrokimia/config/koneksi.php';

// 3. Panggil template header
include 'C:/xampp/htdocs/petrokimia/templates/header_production.php';

// 4. Logika untuk memproses dan MENYIMPAN form beserta file
$pesan = ""; // Variabel untuk pesan notifikasi
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data teks dari form
    $divisi = $_POST['division'];
    $email_admin = $_POST['admin_email'];
    $periode_laporan = $_POST['report_period'];
    $file_path_for_db = ""; // Variabel untuk menyimpan path file di DB

    // --- LOGIKA UPLOAD FILE DIMULAI DI SINI ---
    
    // Cek apakah ada file yang diupload dan tidak ada error
    if (isset($_FILES["report_file"]) && $_FILES["report_file"]["error"] == 0) {
        $target_dir = "C:/xampp/htdocs/petrokimia/uploads/"; // Direktori penyimpanan file
        
        // Buat nama file yang unik untuk menghindari tumpang tindih
        $file_extension = pathinfo($_FILES["report_file"]["name"], PATHINFO_EXTENSION);
        $unique_filename = uniqid('report_', true) . '.' . $file_extension;
        $target_file = $target_dir . $unique_filename;

        // Validasi tipe file (hanya izinkan PDF)
        if (strtolower($file_extension) != "pdf") {
            $pesan = "Error: Maaf, hanya file PDF yang diizinkan.";
        } else {
            // Pindahkan file dari temporary location ke direktori target
            if (move_uploaded_file($_FILES["report_file"]["tmp_name"], $target_file)) {
                // Jika upload berhasil, simpan path relatif ke database
                $file_path_for_db = 'uploads/' . $unique_filename;
            } else {
                $pesan = "Error: Terjadi kesalahan saat mengupload file.";
            }
        }
    } else {
        $pesan = "Error: Anda harus memilih file laporan untuk diupload.";
    }

    // --- PROSES PENYIMPANAN KE DATABASE ---
    
    // Lanjutkan ke database HANYA JIKA file berhasil diupload dan path-nya ada
    if (!empty($file_path_for_db)) {
        // Siapkan query SQL untuk menyimpan ke tabel 'laporan_keuangan'
        $sql = "INSERT INTO laporan_keuangan (divisi, email_admin, periode_laporan, link_laporan) VALUES (?, ?, ?, ?)";
        
        $stmt = $koneksi->prepare($sql);
        if ($stmt) {
            // Bind parameter: 'ssss' berarti 4 variabel adalah string
            $stmt->bind_param("ssss", $divisi, $email_admin, $periode_laporan, $file_path_for_db);
            
            // PERUBAHAN DI SINI
            if ($stmt->execute()) {
                // Jika berhasil, set pesan sukses untuk ditampilkan di halaman yang sama
                $pesan = "Laporan keuangan berhasil diupload dan disimpan ke database!";
            } else {
                $pesan = "Error: Gagal menyimpan data ke database. " . $stmt->error;
            }
            $stmt->close();
        } else {
            $pesan = "Error: Gagal mempersiapkan statement database. " . $koneksi->error;
        }
    }
    // Tutup koneksi jika masih terbuka
    if ($koneksi) {
        $koneksi->close();
    }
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
            <div class="relative z-10 bg-white/95 backdrop-blur-sm text-gray-800 rounded-2xl shadow-2xl p-8 md:p-12 w-full max-w-2xl">
                <h1 class="text-3xl font-bold text-center">Financial Report</h1>
                <div class="w-full h-1 bg-teal-400 mx-auto mt-2 mb-8 rounded-full"></div>

                <?php
                // Tampilkan pesan sukses atau error jika ada
                if (!empty($pesan)) {
                    $isError = strpos(strtolower($pesan), 'error') !== false;
                    $bgColor = $isError ? 'bg-red-100 border-red-400 text-red-700' : 'bg-green-100 border-green-400 text-green-700';
                    echo "<div class='border {$bgColor} px-4 py-3 rounded relative mb-6' role='alert'><span class='block sm:inline'>{$pesan}</span></div>";
                }
                ?>

                <!-- Form tetap sama -->
                <form id="report-form" class="space-y-6 text-left" method="POST" action="financial_report.php" enctype="multipart/form-data">
                    <div>
                        <input type="text" name="division" placeholder="Division" required class="w-full bg-gray-100/80 border border-gray-300 rounded-xl py-3 px-4">
                    </div>
                    <div>
                        <input type="email" name="admin_email" placeholder="Administrator (Email)" required class="w-full bg-gray-100/80 border border-gray-300 rounded-xl py-3 px-4">
                    </div>
                    <div>
                        <input type="text" name="report_period" placeholder="Periode Laporan Keuangan (MM-YYYY)" required class="w-full bg-gray-100/80 border border-gray-300 rounded-xl py-3 px-4" pattern="(0[1-9]|1[0-2])-[0-9]{4}" title="Format harus MM-YYYY">
                    </div>
                    <div>
                        <input type="text" name="tipe_pengeluaran" placeholder="Tipe Pengeluaran" required class="w-full bg-gray-100/80 border border-gray-300 rounded-xl py-3 px-4">
                    </div>
                    <div>
                        <input type="text" name="nominal" placeholder="Nominal" required class="w-full bg-gray-100/80 border border-gray-300 rounded-xl py-3 px-4">
                    </div>
                    <div>
                        <label for="report_file" class="block text-sm font-medium text-gray-700 mb-1">Upload Laporan Keuangan (PDF)</label>
                        <input type="file" name="report_file" id="report_file" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                    </div>
                    
                    <div class="text-right pt-4">
                        <button type="submit" class="bg-teal-400/80 text-white font-bold py-2 px-8 rounded-lg hover:bg-teal-500">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<!-- Modal tidak lagi digunakan untuk notifikasi sukses, tapi bisa dipertahankan untuk konfirmasi lain -->
<div id="confirmation-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center modal-backdrop">
    <!-- ... kode modal ... -->
</div>
<div id="success-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center modal-backdrop">
    <!-- ... kode modal ... --s>
</div>

<script>
    // Script tidak lagi diperlukan untuk menangani notifikasi sukses,
    // tapi bisa dipertahankan untuk validasi atau konfirmasi di masa depan.
</script>

<?php include 'C:/xampp/htdocs/petrokimia/templates/footer_production.php'; ?>
