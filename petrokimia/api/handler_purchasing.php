<?php
// NAMA FILE: api/handler_purchasing.php

// Pengaturan untuk menampilkan semua error (berguna saat development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Mengatur header respons sebagai JSON
header('Content-Type: application/json');

// Memulai sesi untuk mengakses variabel seperti $_SESSION['user_id']
session_start();

// Memuat file konfigurasi database (diasumsikan berisi $koneksi sebagai objek MySQLi)

require_once '../config/koneksi.php';

if (!isset($koneksi) || $koneksi->connect_error) {
    http_response_code(500); // Internal Server Error
    // Kirim pesan error dalam format JSON yang benar
    echo json_encode([
        'success' => false,
        'message' => 'FATAL ERROR: Koneksi ke database GAGAL. Periksa file config/koneksi.php. Pesan error: ' . (isset($koneksi) ? $koneksi->connect_error : 'Variabel $koneksi tidak ada atau null.')
    ]);
    exit; // Hentikan eksekusi skrip selanjutnya
}

// Mendapatkan aksi yang diminta dari request (GET atau POST)
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

// Switch case untuk menjalankan fungsi berdasarkan aksi yang diminta
switch ($action) {
    case 'get_raw_materials': getRawMaterials($koneksi); break;
    case 'save_purchase_plan': savePurchasePlan($koneksi); break;
    case 'get_purchase_plans': getPurchasePlans($koneksi); break;
    case 'get_suppliers_by_material': getSuppliersByMaterial($koneksi); break;
    case 'create_purchase_order': createPurchaseOrder($koneksi); break;
    case 'get_discrepancy_list': getDiscrepancyList($koneksi); break;
    case 'save_discrepancy_report': saveDiscrepancyReport($koneksi); break;
    case 'save_financial_report': saveFinancialReport($koneksi); break;
    default:
        // Jika aksi tidak valid, kirim respons error
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Aksi tidak valid atau tidak ditentukan.']);
        break;
}

/**
 * Menyimpan data laporan keuangan (cost report) ke database.
 */
/**
 * Menyimpan data laporan keuangan (cost report) ke database.
 */
function saveFinancialReport($koneksi) {
    // Tentukan direktori upload
    $uploadDir = '../uploads/financials/';
    // Buat direktori jika belum ada
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Validasi data POST
    $required_fields = ['division', 'email', 'period', 'expense_type', 'expense_amount'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Data tidak lengkap. Field '$field' harus diisi."]);
            return;
        }
    }

    $file_name = null;
    // Proses file upload jika ada
    if (isset($_FILES['invoice_file']) && $_FILES['invoice_file']['error'] == 0) {
        $fileName = time() . '-' . basename($_FILES['invoice_file']['name']);
        $targetFilePath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['invoice_file']['tmp_name'], $targetFilePath)) {
            $file_name = $fileName;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal mengupload file.']);
            return;
        }
    }

    // Variabel untuk bind parameter
    $division = $_POST['division'];
    $email = $_POST['email'];
    $period = $_POST['period'];
    $expense_type = (int)$_POST['expense_type']; // DIUBAH: Pastikan tipe data adalah integer
    $expense_amount = (float)$_POST['expense_amount']; // DIUBAH: Pastikan tipe data adalah float/double

    $sql_insert_cost = "INSERT INTO cost_report (id_cost_report, division, email_administrator, id_akun_beban, nominal, tanggal_laporan, bukti_path) VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    // Menggunakan prepared statement MySQLi
    $stmt = $koneksi->prepare($sql_insert_cost);
    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'MySQLi prepare failed: ' . $koneksi->error]);
        return;
    }

    // DIUBAH: Tipe data untuk expense_type diubah dari 's' (string) menjadi 'i' (integer)
    // Signature: s=string, i=integer, d=double
    $stmt->bind_param('sssiis', $division, $email, $period, $expense_type, $expense_amount, $file_name);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Laporan keuangan berhasil disubmit!']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'MySQLi execute failed: ' . $stmt->error]);
    }
    $stmt->close();
}

/**
 * Menyimpan laporan ketidaksesuaian baru ke database.
 */
function saveDiscrepancyReport($koneksi) {
    $uploadDir = '../uploads/evidence/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (!isset($_POST['purchase_order_id']) || !isset($_POST['reporter_name']) || !isset($_POST['inspection_date']) || !isset($_POST['description'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Data form tidak lengkap.']);
        return;
    }

    $purchase_order_id = $_POST['purchase_order_id'];
    $reporter_name = $_POST['reporter_name'];
    $inspection_date = $_POST['inspection_date'];
    $description = $_POST['description'];
    $evidence_filename = null;

    if (isset($_FILES['evidence_file']) && $_FILES['evidence_file']['error'] == 0) {
        $fileName = time() . '_' . basename($_FILES['evidence_file']['name']);
        $targetFilePath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['evidence_file']['tmp_name'], $targetFilePath)) {
            $evidence_filename = $fileName;
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal mengupload file bukti.']);
            return;
        }
    }

    $sql = "INSERT INTO discrepancy_reports (purchase_order_id, reporter_name, inspection_date, description, evidence_file, status) 
            VALUES (?, ?, ?, ?, ?, 'Terkirim ke Supplier')";
    
    $stmt = $koneksi->prepare($sql);
    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'MySQLi prepare failed: ' . $koneksi->error]);
        return;
    }

    // Bind parameter: issss = integer, string, string, string, string
    $stmt->bind_param('issss', $purchase_order_id, $reporter_name, $inspection_date, $description, $evidence_filename);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Laporan berhasil dikirim!']);
    } else {
        http_response_code(500);
        // Error code 1062 for duplicate entry
        if ($stmt->errno == 1062) {
            echo json_encode(['success' => false, 'message' => 'Laporan untuk pesanan ini sudah pernah dibuat.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'MySQLi execute failed: ' . $stmt->error]);
        }
    }
    $stmt->close();
}

/**
 * Mengambil daftar semua pesanan untuk ditampilkan di halaman Laporan Ketidaksesuaian.
 */
function getDiscrepancyList($koneksi) {
    $sql = "SELECT 
                po.id as purchase_order_id,
                rm.name as material_name,
                rm.img as material_image,
                s.nama_supplier as supplier_name,
                dr.status as report_status,
                dr.id as report_id
            FROM 
                purchase_orders po
            JOIN 
                raw_materials rm ON po.raw_material_id = rm.id
            JOIN 
                suppliers s ON po.supplier_id = s.IDsupplier
            LEFT JOIN 
                discrepancy_reports dr ON po.id = dr.purchase_order_id
            ORDER BY 
                po.order_date DESC";
    
    $result = $koneksi->query($sql);

    if ($result) {
        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        echo json_encode($list);
        $result->free(); // Bebaskan hasil
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Query Gagal: ' . $koneksi->error]);
    }
}

/**
 * Membuat pesanan baru dan memperbarui status rencana pembelian.
 */
function createPurchaseOrder($koneksi) {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['plan_id']) || !isset($data['supplier_id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Data pesanan tidak lengkap (plan_id atau supplier_id hilang).']);
        return;
    }

    $plan_id = $data['plan_id'];
    $supplier_id = $data['supplier_id'];
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; // Default ke 1 jika tidak ada sesi

    // Memulai transaksi MySQLi
    $koneksi->begin_transaction();

    try {
        $stmt_plan = $koneksi->prepare("SELECT * FROM purchase_plans WHERE id = ? AND status = 'Menunggu Pemesanan'");
        if ($stmt_plan === false) {
            throw new Exception('MySQLi prepare failed for plan: ' . $koneksi->error);
        }
        $stmt_plan->bind_param('i', $plan_id);
        $stmt_plan->execute();
        $result_plan = $stmt_plan->get_result();
        $plan = $result_plan->fetch_assoc();
        $stmt_plan->close();

        if (!$plan) {
            throw new Exception("Rencana pembelian tidak ditemukan atau sudah dipesan.");
        }

        $sql_insert_order = "INSERT INTO purchase_orders (plan_id, raw_material_id, supplier_id, quantity, unit, price_per_unit, total_price, user_id, status)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Dipesan')";
        $stmt_insert = $koneksi->prepare($sql_insert_order);
        if ($stmt_insert === false) {
            throw new Exception('MySQLi prepare failed for order: ' . $koneksi->error);
        }
        // Pastikan tipe data sesuai dengan kolom database
        $stmt_insert->bind_param('iisiddssi', $plan_id, $plan['raw_material_id'], $supplier_id, $plan['quantity'], $plan['unit'], $plan['price_per_unit'], $plan['total_price'], $user_id);
        
        if (!$stmt_insert->execute()) {
            throw new Exception('MySQLi execute failed for order: ' . $stmt_insert->error);
        }
        $stmt_insert->close();
        
        $sql_update_plan = "UPDATE purchase_plans SET status = 'Telah Dipesan' WHERE id = ?";
        $stmt_update = $koneksi->prepare($sql_update_plan);
        if ($stmt_update === false) {
            throw new Exception('MySQLi prepare failed for update plan: ' . $koneksi->error);
        }
        $stmt_update->bind_param('i', $plan_id);
        if (!$stmt_update->execute()) {
            throw new Exception('MySQLi execute failed for update plan: ' . $stmt_update->error);
        }
        $stmt_update->close();

        $koneksi->commit(); // Komit transaksi
        echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dibuat!']);

    } catch (Exception $e) {
        $koneksi->rollback(); // Rollback transaksi jika terjadi kesalahan
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal memproses pesanan: ' . $e->getMessage()]);
    }
}

/**
 * Mengambil semua bahan baku.
 */
function getRawMaterials($koneksi) {
    $sql = "SELECT id, name, code, stock, unit, price, img FROM raw_materials";
    $result = $koneksi->query($sql);

    if ($result) {
        $materials = [];
        while ($row = $result->fetch_assoc()) {
            $materials[] = $row;
        }
        echo json_encode($materials);
        $result->free();
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Query Gagal: ' . $koneksi->error]);
    }
}

/**
 * Menyimpan rencana pembelian baru.
 */
function savePurchasePlan($koneksi) {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['raw_material_id']) || !isset($data['quantity'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
        return;
    }

    try {
        $raw_material_id = $data['raw_material_id'];

        $stmt_price = $koneksi->prepare("SELECT price, unit FROM raw_materials WHERE id = ?");
        if ($stmt_price === false) {
            throw new Exception('MySQLi prepare failed for material price: ' . $koneksi->error);
        }
        $stmt_price->bind_param('i', $raw_material_id);
        $stmt_price->execute();
        $result_price = $stmt_price->get_result();
        $material = $result_price->fetch_assoc();
        $stmt_price->close();

        if (!$material) {
            throw new Exception("Bahan baku tidak ditemukan.");
        }

        $price_per_unit = floatval(preg_replace("/[^0-9]/", "", $material['price']));
        $quantity = floatval($data['quantity']);
        $total_price = $price_per_unit * $quantity;
        $unit = $material['unit'];

        $sql = "INSERT INTO purchase_plans (raw_material_id, quantity, unit, price_per_unit, total_price, status) VALUES (?, ?, ?, ?, ?, 'Menunggu Pemesanan')";
        $stmt = $koneksi->prepare($sql);
        if ($stmt === false) {
            throw new Exception('MySQLi prepare failed for purchase plan: ' . $koneksi->error);
        }
        // Bind parameter: idssd = integer, double, string, double, double
        $stmt->bind_param('idsds', $raw_material_id, $quantity, $unit, $price_per_unit, $total_price);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Rencana pembelian berhasil disimpan.']);
        } else {
            throw new Exception('MySQLi execute failed for purchase plan: ' . $stmt->error);
        }
        $stmt->close();

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan rencana: ' . $e->getMessage()]);
    }
}

/**
 * Mengambil semua rencana pembelian.
 */
function getPurchasePlans($koneksi) {
    $sql = "SELECT 
                pp.id, rm.name, rm.img, pp.quantity, pp.unit, pp.price_per_unit, pp.total_price, pp.status,
                s.nama_supplier 
            FROM purchase_plans pp
            JOIN raw_materials rm ON pp.raw_material_id = rm.id
            LEFT JOIN purchase_orders po ON pp.id = po.plan_id
            LEFT JOIN suppliers s ON po.supplier_id = s.IDsupplier
            ORDER BY pp.created_at DESC";
    
    $result = $koneksi->query($sql);

    if ($result) {
        $plans = [];
        while ($row = $result->fetch_assoc()) {
            $plans[] = $row;
        }
        echo json_encode($plans);
        $result->free();
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Query Gagal: ' . $koneksi->error]);
    }
}

/**
 * Mengambil daftar supplier berdasarkan jenis bahan baku.
 */
function getSuppliersByMaterial($koneksi) {
    $materialName = isset($_GET['material_name']) ? $_GET['material_name'] : '';

    if (empty($materialName)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nama bahan baku harus ditentukan.']);
        return;
    }

    $sql = "SELECT IDsupplier, nama_supplier, alamat, email, biaya_kirim
            FROM suppliers
            WHERE jenis_bahan_baku = ?
            ORDER BY nama_supplier ASC";
    
    $stmt = $koneksi->prepare($sql);
    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'MySQLi prepare failed: ' . $koneksi->error]);
        return;
    }
    $stmt->bind_param('s', $materialName);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $suppliers = [];
        while ($row = $result->fetch_assoc()) {
            $suppliers[] = $row;
        }
        echo json_encode($suppliers);
        $result->free();
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'MySQLi execute failed: ' . $stmt->error]);
    }
    $stmt->close();
}
?>