<?php
// petro-inventory/api/handler.php

// Menampilkan semua error PHP untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Mengatur header response sebagai JSON
header('Content-Type: application/json');

// Memanggil file konfigurasi database
require_once '../config/database.php';

// Menentukan aksi yang diminta
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

// Mengarahkan permintaan ke fungsi yang sesuai
switch ($action) {
    case 'get_products':
        getProducts($conn);
        break;
    case 'update_product':
        updateProduct($conn);
        break;
    case 'get_raw_materials':
        getRawMaterials($conn);
        break;
    case 'update_raw_material':
        updateRawMaterial($conn);
        break;
    case 'submit_invoice':
        // This case remains for existing invoice functionality if needed,
        // or can be removed if cost report completely replaces it.
        // For this task, I will keep it but assume 'submit_cost_report' is the new target.
        submitInvoice($conn);
        break;
    case 'submit_cost_report': // NEW CASE FOR COST REPORT
        submitCostReport($conn);
        break;
    default:
        http_response_code(400); // Bad Request
        echo json_encode(['success' => false, 'message' => 'Aksi tidak valid atau tidak ditentukan.']);
        break;
}

/**
 * Mengambil data produk dari database.
 */
function getProducts($conn) {
    $category = isset($_GET['category']) ? $_GET['category'] : '';
    if (empty($category)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Kategori produk harus ditentukan.']);
        return;
    }

    try {
        $stmt = $conn->prepare("SELECT id, name, category, stock, unit, price, img, date_added FROM products WHERE category = :category");
        $stmt->execute(['category' => $category]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($products);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Query Gagal: ' . $e->getMessage()]);
    }
}

/**
 * Mengambil semua data bahan baku dari database.
 */
function getRawMaterials($conn) {
    try {
        $stmt = $conn->prepare("SELECT id, name, code, stock, unit, price, img FROM raw_materials");
        $stmt->execute();
        $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($materials);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Query Gagal: ' . $e->getMessage()]);
    }
}

/**
 * Memperbarui detail produk di database.
 */
function updateProduct($conn) {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
        return;
    }

    try {
        $sql = "UPDATE products SET name = :name, stock = :stock, unit = :unit, date_added = :date WHERE id = :id";
        $stmt = $conn->prepare($sql);
        
        $stmt->execute([
            ':name' => $data['name'],
            ':stock' => $data['stock'],
            ':unit' => $data['unit'],
            ':date' => $data['date'],
            ':id' => $data['id']
        ]);

        echo json_encode(['success' => true, 'message' => 'Produk berhasil diperbarui.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui produk: ' . $e->getMessage()]);
    }
}

/**
 * Memperbarui detail bahan baku di database.
 */
function updateRawMaterial($conn) {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
        return;
    }

    try {
        $sql = "UPDATE raw_materials SET name = :name, stock = :stock, unit = :unit, price = :price WHERE id = :id";
        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':name' => $data['name'],
            ':stock' => $data['stock'],
            ':unit' => $data['unit'],
            ':price' => $data['price'],
            ':id' => $data['id']
        ]);

        echo json_encode(['success' => true, 'message' => 'Bahan baku berhasil diperbarui.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui bahan baku: ' . $e->getMessage()]);
    }
}

/**
 * Menangani pengiriman form invoice, termasuk upload file.
 * (Original function, kept as per instruction to only change functionality, not remove)
 */
function submitInvoice($conn) {
    // Validasi input dasar
    if (empty($_POST['division']) || empty($_POST['emailAdministrator']) || empty($_POST['tanggalLaporan']) || empty($_POST['jenisBeban']) || empty($_POST['nominal'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Semua field laporan biaya, kecuali file bukti, harus diisi.']);
        return;
    }

    $uploadDir = '../uploads/';
    // Pastikan direktori uploads ada, jika tidak, coba buat
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal membuat direktori uploads.']);
            return;
        }
    }

    $fileName = basename($_FILES['invoiceFile']['name']);
    $safeFileName = time() . '-' . preg_replace("/[^a-zA-Z0-9-_\.]/", "", $fileName);
    $targetFilePath = $uploadDir . $safeFileName;

    // Pindahkan file yang di-upload ke direktori tujuan
    if (move_uploaded_file($_FILES['invoiceFile']['tmp_name'], $targetFilePath)) {
        try {
            // MENYESUAIKAN NAMA KOLOM DENGAN DATABASE ANDA
            $sql = "INSERT INTO invoices (division, email, period, expense_type, expense_amount, file_name) 
                    VALUES (:division, :email, :period, :expense_type, :expense_amount, :file_name)";
            
            $stmt = $conn->prepare($sql);
            
            // MENYESUAIKAN DATA DENGAN PLACEHOLDER
            $stmt->execute([
                ':division' => $_POST['division'],
                ':email' => $_POST['emailAdministrator'],
                ':period' => $_POST['periodeLaporan'],
                ':expense_type' => $_POST['tipeP'],
                ':expense_amount' => $_POST['nomus'],
                ':file_name' => $targetFilePath
            ]);

            echo json_encode(['success' => true, 'message' => 'Invoice berhasil dikirim dan disimpan.']);

        } catch (PDOException $e) {
            http_response_code(500);
            if (file_exists($targetFilePath)) {
                unlink($targetFilePath);
            }
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data ke database: ' . $e->getMessage()]);
        }
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal mengunggah file. Periksa izin folder.']);
    }
}

/**
 * Menangani pengiriman form laporan biaya, termasuk upload file bukti.
 * This is the new function replacing the "invoice" concept.
 */
function submitCostReport($conn) {
    // Validasi input dasar - removed the file validation
    if (empty($_POST['division']) || empty($_POST['emailAdministrator']) || empty($_POST['tanggalLaporan']) || empty($_POST['jenisBeban']) || empty($_POST['nominal'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Semua field laporan biaya, kecuali file bukti, harus diisi.']);
        return;
    }

    $targetFilePath = null; // Initialize targetFilePath as null

    // Check if a file was uploaded
    if (isset($_FILES['costProofFile']) && $_FILES['costProofFile']['error'] === UPLOAD_ERR_OK && !empty($_FILES['costProofFile']['name'])) {
        $uploadDir = '../uploads/cost_proofs/'; // Dedicated folder for cost proofs
        // Pastikan direktori uploads ada, jika tidak, coba buat
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Gagal membuat direktori uploads untuk bukti biaya.']);
                return;
            }
        }

        $fileName = basename($_FILES['costProofFile']['name']);
        $safeFileName = 'cost_report_' . time() . '-' . preg_replace("/[^a-zA-Z0-9-_\.]/", "", $fileName);
        $targetFilePath = $uploadDir . $safeFileName;

        // Pindahkan file yang di-upload ke direktori tujuan
        if (!move_uploaded_file($_FILES['costProofFile']['tmp_name'], $targetFilePath)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal mengunggah file bukti biaya. Periksa izin folder.']);
            return; // Exit if file upload fails
        }
    }

    try {
        // Adjust column names according to your 'cost_reports' table
        // Example: id_cost_report (auto-increment), division, email_administrator, report_date, expense_type, nominal, proof_file_path
        $sql = "INSERT INTO cost_report (division, email_administrator, id_akun_beban, nominal, tanggal_laporan, bukti_path)
                VALUES (:division, :email_administrator, :id_akun_beban, :nominal, :tanggal_laporan, :bukti_path)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':division' => $_POST['division'],
            ':email_administrator' => $_POST['emailAdministrator'],
            ':id_akun_beban' => $_POST['jenisBeban'],
            ':nominal' => $_POST['nominal'],
            ':tanggal_laporan' => $_POST['tanggalLaporan'],
            ':bukti_path' => $targetFilePath // Will be null if no file was uploaded
        ]);

        echo json_encode(['success' => true, 'message' => 'Laporan biaya berhasil dikirim dan disimpan.']);

    } catch (PDOException $e) {
        http_response_code(500);
        // If database insertion fails AND a file was uploaded, delete the uploaded file
        if ($targetFilePath && file_exists($targetFilePath)) {
            unlink($targetFilePath);
        }
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data laporan biaya ke database: ' . $e->getMessage()]);
    }
}

?>





