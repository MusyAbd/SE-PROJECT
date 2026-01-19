<?php
/*
File: config/koneksi.php
Versi ini sudah diperbaiki.
*/

$host = "localhost"; // DIUBAH: Jangan sertakan port di sini
$db_user = "root";
$db_pass = "";
$db_name = "db_petro";

// Menonaktifkan laporan error internal mysqli agar bisa ditangani di file utama
mysqli_report(MYSQLI_REPORT_OFF);

// Membuat koneksi
$koneksi = mysqli_connect($host, $db_user, $db_pass, $db_name);

// Penanganan error koneksi (seperti die()) sudah tidak diperlukan di sini,
// karena sudah ditangani dengan baik di file handler_purchasing.php.

?>