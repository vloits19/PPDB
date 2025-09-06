<?php
// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ppdb2";

// Buat koneksi
$conn = new mysqli($host, $user, $pass);

// Cek koneksi
if ($conn->connect_error) {
    // Di lingkungan produksi, catat error ke file log, jangan tampilkan ke user
    // error_log("Koneksi gagal: " . $conn->connect_error);
    die("Terjadi masalah dengan koneksi ke database. Silakan coba lagi nanti.");
}

// Buat database jika belum ada
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

// Pilih database
$conn->select_db($dbname);

// Set charset
$conn->set_charset("utf8mb4");
?>