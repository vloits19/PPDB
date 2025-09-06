<?php
// File functions.php - Fungsi-fungsi umum untuk aplikasi PPDB

// Fungsi untuk menghasilkan nomor pendaftaran otomatis
function generateNoPendaftaran($conn, $tahun_ajaran_id) {
    // Dapatkan tahun dari tahun_ajaran_id
    $stmt = $conn->prepare("SELECT tahun FROM tahun_ajaran WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $tahun_ajaran_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $tahun_ajaran = $result->fetch_assoc();
        $stmt->close();
        
        if ($tahun_ajaran) {
            // Ambil 4 digit pertama dari tahun ajaran (misal: 2025 dari 2025/2026)
            $tahun = substr($tahun_ajaran['tahun'], 0, 4);
            
            // Dapatkan ID maksimum saat ini
            $last_id_result = $conn->query("SELECT MAX(id) as max_id FROM pendaftar");
            $next_id = ($last_id_result->fetch_assoc()['max_id'] ?? 0) + 1;
            
            // Format nomor pendaftaran: PPDB + TAHUN + ID (5 digit)
            return 'PPDB' . $tahun . str_pad($next_id, 5, '0', STR_PAD_LEFT);
        }
    }
    return null;
}

// Fungsi untuk mengupload file
function uploadFile($file, $target_dir, $prefix = '') {
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $filename = $prefix . time() . '_' . basename($file['name']);
    $target_file = $target_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $target_file;
    }
    return null;
}

// Fungsi untuk menghapus file
function deleteFile($filepath) {
    if (!empty($filepath) && file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

// Fungsi untuk memvalidasi tipe file gambar
function validateImageFile($file) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    $max_size = 2 * 1024 * 1024; // 2MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['valid' => false, 'error' => 'Tipe file gambar tidak didukung.'];
    }
    
    if ($file['size'] > $max_size) {
        return ['valid' => false, 'error' => 'Ukuran gambar maksimal 2MB.'];
    }
    
    return ['valid' => true];
}

// Fungsi untuk memvalidasi tipe file dokumen
function validateDocumentFile($file) {
    $allowed_types = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['valid' => false, 'error' => 'Tipe file dokumen tidak didukung.'];
    }
    
    if ($file['size'] > $max_size) {
        return ['valid' => false, 'error' => 'Ukuran dokumen maksimal 5MB.'];
    }
    
    return ['valid' => true];
}

// Fungsi untuk memformat tanggal
function formatDate($date, $format = 'd F Y') {
    return date($format, strtotime($date));
}

// Fungsi untuk memformat nomor telepon
function formatPhoneNumber($phone) {
    // Hilangkan karakter non-digit
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // Format nomor telepon Indonesia
    if (substr($phone, 0, 2) == '62') {
        $phone = '0' . substr($phone, 2);
    } elseif (substr($phone, 0, 3) == '+62') {
        $phone = '0' . substr($phone, 3);
    }
    
    return $phone;
}

// Fungsi untuk menghasilkan QR Code URL
function generateQRCodeURL($data, $size = '150x150') {
    return "https://api.qrserver.com/v1/create-qr-code/?size=" . $size . "&data=" . urlencode($data);
}

// Fungsi untuk membersihkan input
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk memvalidasi email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Fungsi untuk memvalidasi NISN (10 digit angka)
function validateNISN($nisn) {
    return preg_match('/^\d{10}$/', $nisn);
}

// Fungsi untuk memvalidasi NIK (16 digit angka)
function validateNIK($nik) {
    return preg_match('/^\d{16}$/', $nik);
}

// Fungsi untuk memvalidasi password
function validatePassword($password) {
    // Minimal 8 karakter dengan kombinasi huruf dan angka
    return strlen($password) >= 8 && preg_match('/[a-zA-Z]/', $password) && preg_match('/[0-9]/', $password);
}

// Fungsi untuk menghitung usia berdasarkan tanggal lahir
function calculateAge($birth_date) {
    $birth_date = new DateTime($birth_date);
    $today = new DateTime();
    $age = $today->diff($birth_date);
    return $age->y;
}

// Fungsi untuk memeriksa apakah user adalah admin
function isAdmin($conn, $user_id) {
    $stmt = $conn->prepare("SELECT level FROM admin WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        return $admin ? $admin['level'] : false;
    }
    return false;
}

// Fungsi untuk memeriksa apakah user adalah pendaftar
function isPendaftar($conn, $user_id) {
    $stmt = $conn->prepare("SELECT id FROM pendaftar WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pendaftar = $result->fetch_assoc();
        $stmt->close();
        return $pendaftar ? true : false;
    }
    return false;
}

// Fungsi untuk redirect dengan pesan
function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: " . $url);
    exit();
}

// Fungsi untuk menampilkan pesan
function showMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        
        $bootstrap_class = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info'
        ];
        
        $icon = [
            'success' => 'bi-check-circle-fill',
            'error' => 'bi-exclamation-triangle-fill',
            'warning' => 'bi-exclamation-circle-fill',
            'info' => 'bi-info-circle-fill'
        ];
        
        echo "<div class='alert " . ($bootstrap_class[$type] ?? 'alert-info') . " alert-dismissible fade show' role='alert'>";
        echo "<i class='bi " . ($icon[$type] ?? 'bi-info-circle-fill') . "'></i> " . htmlspecialchars($message);
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
        echo "</div>";
    }
}

// Fungsi untuk memeriksa apakah tahun ajaran aktif
function isActiveTahunAjaran($conn) {
    $stmt = $conn->prepare("SELECT id FROM tahun_ajaran WHERE status='aktif' LIMIT 1");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        $tahun_ajaran = $result->fetch_assoc();
        $stmt->close();
        return $tahun_ajaran ? $tahun_ajaran['id'] : false;
    }
    return false;
}

// Fungsi untuk mendapatkan statistik pendaftar
function getPendaftarStats($conn) {
    $stats = [
        'total' => getTotalPendaftar($conn),
        'pending' => getPendaftarByStatus($conn, 'pending'),
        'diverifikasi' => getPendaftarByStatus($conn, 'diverifikasi'),
        'diterima' => getPendaftarByStatus($conn, 'diterima'),
        'ditolak' => getPendaftarByStatus($conn, 'ditolak')
    ];
    return $stats;
}

// Fungsi untuk mendapatkan pendaftar terbaru
function getLatestPendaftar($conn, $limit = 5) {
    $stmt = $conn->prepare("SELECT id, nama_lengkap, created_at, status FROM pendaftar ORDER BY created_at DESC LIMIT ?");
    if ($stmt) {
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $pendaftar = [];
        while ($row = $result->fetch_assoc()) {
            $pendaftar[] = $row;
        }
        $stmt->close();
        return $pendaftar;
    }
    return [];
}
?>