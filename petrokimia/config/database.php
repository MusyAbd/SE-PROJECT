<?php
// petro-inventory/config/database.php

// Pengaturan untuk koneksi database
// Sesuaikan nilai-nilai ini dengan konfigurasi server Anda.
$host = 'localhost';        // Biasanya 'localhost' atau 127.0.0.1
$db_name = 'db_petro'; // Nama database yang telah Anda buat
$username = 'root';         // Username database Anda (default XAMPP adalah 'root')
$password = '';             // Password database Anda (default XAMPP kosong)

// Membuat koneksi ke database menggunakan PDO
try {
    // Membuat instance PDO baru
    $conn = new PDO("mysql:host={$host};dbname={$db_name}", $username, $password);
    
    // Mengatur mode error PDO ke exception untuk penanganan error yang lebih baik
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Mengatur fetch mode default ke associative array untuk hasil yang lebih mudah dibaca
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // Jika koneksi gagal, hentikan eksekusi dan kirim response error dalam format JSON
    header('Content-Type: application/json');
    http_response_code(500); // Server error
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi Database Gagal: ' . $e->getMessage()
    ]);
    exit(); // Hentikan script
}
?>
