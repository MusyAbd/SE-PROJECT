<?php
// FILE: api/submit_invoice.php (VERSI FINAL & DIPERBAIKI)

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

// Ambil data dari $_POST
$division = $_POST['division'] ?? null;
$admin_email = $_POST['email'] ?? null; // Terima 'email' dari form
$report_period = $_POST['period'] ?? null; // Terima 'period' dari form
$expense_type = $_POST['expense_type'] ?? null;
$expense_amount = $_POST['expense_amount'] ?? null;

if (!$division || !$admin_email || !$report_period || !$expense_type || !$expense_amount) {
    echo json_encode(['success' => false, 'message' => 'Mohon lengkapi semua field yang wajib diisi.']);
    exit;
}

// Proses unggahan file
$filePathForDb = ''; // Path default
if (isset($_FILES['invoiceFile']) && $_FILES['invoiceFile']['error'] == UPLOAD_ERR_OK) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $fileName = basename($_FILES['invoiceFile']['name']);
    $safeFileName = time() . '-' . preg_replace("/[^a-zA-Z0-9-_\.]/", "", $fileName);
    $targetFilePath = $uploadDir . $safeFileName;

    if (move_uploaded_file($_FILES['invoiceFile']['tmp_name'], $targetFilePath)) {
        $filePathForDb = $targetFilePath; // Simpan path relatif untuk database
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memindahkan file yang diunggah.']);
        exit;
    }
}

// Masukkan data ke database sesuai struktur tabel Anda
// KODE PERBAIKAN (YANG BENAR)
$sql = "INSERT INTO cost_report (division, email_administrator, id_akun_beban, expense_type, nominal, bukti_path) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssds", $division, $admin_email, $report_period, $expense_type, $expense_amount, $filePathForDb);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_commit($koneksi);
        echo json_encode(['success' => true, 'message' => 'Invoice berhasil dikirim dan disimpan.']);
    } else {
        if (!empty($targetFilePath) && file_exists($targetFilePath)) {
            unlink($targetFilePath);
        }
        echo json_encode(['success' => false, 'message' => 'Eksekusi database gagal: ' . mysqli_stmt_error($stmt)]);
    }
    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['success' => false, 'message' => 'Persiapan statement database gagal: ' . mysqli_error($koneksi)]);
}

mysqli_close($koneksi);
?>