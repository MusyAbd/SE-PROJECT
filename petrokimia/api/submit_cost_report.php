<?php
// FILE: api/submit_cost_report.php (VERSI DEBUGGING TANGGAL)

ini_set('display_errors', 1);
error_reporting(E_ALL);

require '../config/koneksi.php';
require '../auth_check.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode request tidak valid.']);
    exit;
}

mysqli_begin_transaction($koneksi);

try {
    $division = $_POST['division'] ?? null;
    $email_administrator = $_POST['email_administrator'] ?? null;
    $id_akun_beban = $_POST['id_akun'] ?? null;
    $nominal = (float)($_POST['nominal'] ?? 0);
    $tanggal_laporan = $_POST['tanggal_jurnal'] ?? null;

    if (!$division || !$email_administrator || !$id_akun_beban || !$nominal || !$tanggal_laporan) {
        throw new Exception("Mohon lengkapi semua field yang wajib diisi.");
    }
    
    // LOGIKA ID OTOMATIS
    $sql_get_id = "SELECT MAX(id_cost_report) as max_id FROM cost_report"; // UBAH DI SINI
    $stmt_get_id = mysqli_prepare($koneksi, $sql_get_id);
    // Hapus baris berikut karena tidak ada lagi parameter 's' untuk division
    // mysqli_stmt_bind_param($stmt_get_id, "s", $division);
    mysqli_stmt_execute($stmt_get_id);
    $result_id = mysqli_stmt_get_result($stmt_get_id);
    $row_id = mysqli_fetch_assoc($result_id);
    $next_id_cost_report = ($row_id['max_id'] ?? 0) + 1;
    mysqli_stmt_close($stmt_get_id);

    // Proses unggahan file
    $bukti_path = null;
    if (isset($_FILES['cost_proof']) && $_FILES['cost_proof']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/cost_reports/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = basename($_FILES['cost_proof']['name']);
        $safeFileName = 'COST_' . time() . '-' . preg_replace("/[^a-zA-Z0-9-_\.]/", "", $fileName);
        $targetFilePath = $uploadDir . $safeFileName;
        if (move_uploaded_file($_FILES['cost_proof']['tmp_name'], $targetFilePath)) {
            $bukti_path = $targetFilePath;
        } else {
            throw new Exception("Gagal mengunggah file bukti.");
        }
    }

    // --- PERUBAHAN UNTUK DEBUGGING TANGGAL ---
    
    // 1. Sanitasi tanggal secara manual untuk keamanan
    $safe_tanggal_laporan = mysqli_real_escape_string($koneksi, $tanggal_laporan);

    // 2. Masukkan tanggal langsung ke string SQL, diapit oleh tanda kutip tunggal
    $sql_insert_cost = "INSERT INTO cost_report (id_cost_report, division, email_administrator, id_akun_beban, nominal, tanggal_laporan, bukti_path) VALUES (?, ?, ?, ?, ?, '{$safe_tanggal_laporan}', ?)";
    
    $stmt_insert_cost = mysqli_prepare($koneksi, $sql_insert_cost);

    // 3. Sesuaikan bind_param: hapus satu 's' untuk tanggal dan variabel $tanggal_laporan
    mysqli_stmt_bind_param($stmt_insert_cost, "issids", $next_id_cost_report, $division, $email_administrator, $id_akun_beban, $nominal, $bukti_path);
    
    // --- AKHIR PERUBAHAN ---

    if (!mysqli_stmt_execute($stmt_insert_cost)) {
        throw new Exception("Gagal menyimpan ke tabel cost_report: " . mysqli_stmt_error($stmt_insert_cost));
    }
    mysqli_stmt_close($stmt_insert_cost);
    
    // ... (Logika jurnal umum tetap sama) ...
    $stmt_get_akun = mysqli_prepare($koneksi, "SELECT nama_akun FROM akun WHERE id_akun = ?");
    mysqli_stmt_bind_param($stmt_get_akun, 'i', $id_akun_beban);
    mysqli_stmt_execute($stmt_get_akun);
    $result_akun = mysqli_stmt_get_result($stmt_get_akun);
    $nama_akun_beban = mysqli_fetch_assoc($result_akun)['nama_akun'] ?? 'Beban';
    mysqli_stmt_close($stmt_get_akun);
    $stmt_get_kas = mysqli_prepare($koneksi, "SELECT id_akun FROM akun WHERE kode_akun = '1101' LIMIT 1");
    mysqli_stmt_execute($stmt_get_kas);
    $result_kas = mysqli_stmt_get_result($stmt_get_kas);
    if (mysqli_num_rows($result_kas) === 0) { throw new Exception("Akun Kas (kode: 1101) tidak ditemukan."); }
    $id_akun_kas = mysqli_fetch_assoc($result_kas)['id_akun'];
    mysqli_stmt_close($stmt_get_kas);
    $sql_jurnal = "INSERT INTO jurnal_umum (tanggal_jurnal, keterangan, id_akun, debit, kredit) VALUES (?, ?, ?, ?, ?)";
    $stmt_jurnal = mysqli_prepare($koneksi, $sql_jurnal);
    $keterangan_debit = "Beban {$nama_akun_beban} dari Laporan Biaya #{$next_id_cost_report} ({$division})";
    $zero_kredit = 0.00;
    mysqli_stmt_bind_param($stmt_jurnal, 'ssidd', $tanggal_laporan, $keterangan_debit, $id_akun_beban, $nominal, $zero_kredit);
    mysqli_stmt_execute($stmt_jurnal);
    $keterangan_kredit = "Pembayaran untuk Laporan Biaya #{$next_id_cost_report}";
    $zero_debit = 0.00;
    mysqli_stmt_bind_param($stmt_jurnal, 'ssidd', $tanggal_laporan, $keterangan_kredit, $id_akun_kas, $zero_debit, $nominal);
    mysqli_stmt_execute($stmt_jurnal);
    mysqli_stmt_close($stmt_jurnal);

    mysqli_commit($koneksi);
    echo json_encode(['success' => true, 'message' => "Laporan biaya #{$next_id_cost_report} dan entri jurnal berhasil disimpan."]);

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['success' => false, 'message' => "Terjadi Kesalahan: " . $e->getMessage()]);
} finally {
    if (isset($koneksi)) mysqli_close($koneksi);
}
?>