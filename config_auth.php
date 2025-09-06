<?php
// File config_auth.php - Konfigurasi autentikasi

// Fungsi untuk memeriksa apakah user sudah login sebagai pendaftar
function isPendaftarLoggedIn() {
    return isset($_SESSION['user_id']) && !isset($_SESSION['admin_id']);
}

// Fungsi untuk memeriksa apakah user sudah login sebagai admin
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !isset($_SESSION['user_id']);
}

// Fungsi untuk memeriksa apakah admin adalah superadmin
function isSuperAdmin() {
    return isset($_SESSION['level']) && $_SESSION['level'] == 'superadmin';
}

// Fungsi untuk memeriksa apakah ada sesi ganda (kedua jenis login)
function hasDoubleSession() {
    return isset($_SESSION['user_id']) && isset($_SESSION['admin_id']);
}

// Fungsi untuk membersihkan sesi ganda
function clearDoubleSession() {
    if (hasDoubleSession()) {
        session_unset();
        session_destroy();
        session_start();
        return true;
    }
    return false;
}

// Fungsi untuk logout
function logout() {
    session_unset();
    session_destroy();
    session_start();
    return true;
}

// Fungsi untuk mendapatkan informasi user yang sedang login
function getCurrentUser($conn) {
    if (isPendaftarLoggedIn()) {
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT * FROM pendaftar WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            return $user;
        }
    } elseif (isAdminLoggedIn()) {
        $admin_id = $_SESSION['admin_id'];
        $stmt = $conn->prepare("SELECT * FROM admin WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("i", $admin_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            $stmt->close();
            return $admin;
        }
    }
    return null;
}

// Fungsi untuk memperbarui informasi sesi setelah perubahan data user
function updateSessionInfo($conn) {
    if (isPendaftarLoggedIn()) {
        $user = getCurrentUser($conn);
        if ($user) {
            $_SESSION['nama'] = $user['nama_lengkap'];
        }
    } elseif (isAdminLoggedIn()) {
        $admin = getCurrentUser($conn);
        if ($admin) {
            $_SESSION['nama'] = $admin['nama_lengkap'];
            $_SESSION['level'] = $admin['level'];
        }
    }
}

// Fungsi untuk memeriksa hak akses berdasarkan level
function checkPermission($required_level) {
    if (!isset($_SESSION['level'])) {
        return false;
    }
    
    $user_level = $_SESSION['level'];
    
    // Definisikan hierarki level
    $level_hierarchy = [
        'admin' => 1,
        'superadmin' => 2
    ];
    
    $required_level_value = isset($level_hierarchy[$required_level]) ? $level_hierarchy[$required_level] : 0;
    $user_level_value = isset($level_hierarchy[$user_level]) ? $level_hierarchy[$user_level] : 0;
    
    return $user_level_value >= $required_level_value;
}

// Fungsi untuk membatasi akses berdasarkan level
function restrictAccess($required_level) {
    if (!checkPermission($required_level)) {
        header("Location: dashboard_" . (isAdminLoggedIn() ? "admin" : "pendaftar") . ".php");
        exit();
    }
}

// Fungsi untuk memeriksa apakah sesi masih valid
function isValidSession($conn) {
    if (isPendaftarLoggedIn()) {
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT id FROM pendaftar WHERE id=? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->store_result();
            $valid = $stmt->num_rows > 0;
            $stmt->close();
            return $valid;
        }
    } elseif (isAdminLoggedIn()) {
        $admin_id = $_SESSION['admin_id'];
        $stmt = $conn->prepare("SELECT id FROM admin WHERE id=? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $admin_id);
            $stmt->execute();
            $stmt->store_result();
            $valid = $stmt->num_rows > 0;
            $stmt->close();
            return $valid;
        }
    }
    return false;
}

// Fungsi untuk meregenerasi sesi untuk keamanan
function regenerateSession() {
    session_regenerate_id(true);
    return true;
}
?>