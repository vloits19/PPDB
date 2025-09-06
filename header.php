<?php
// Mulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include config
include_once 'config.php';

// Cek status login
$is_pendaftar_logged_in = isset($_SESSION['user_id']) && !isset($_SESSION['admin_id']);
$is_admin_logged_in = isset($_SESSION['admin_id']) && !isset($_SESSION['user_id']);

// Jika ada session ganda (kedua jenis login), logout otomatis
if (isset($_SESSION['user_id']) && isset($_SESSION['admin_id'])) {
    session_unset();
    session_destroy();
    session_start();
}
?>