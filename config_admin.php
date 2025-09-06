<?php
// File config_admin.php - Konfigurasi admin

// Fungsi untuk mendapatkan semua admin
function getAllAdmin($conn) {
    $sql = "SELECT * FROM admin ORDER BY level DESC, nama_lengkap ASC";
    $result = $conn->query($sql);
    $admins = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $admins[] = $row;
        }
    }
    return $admins;
}

// Fungsi untuk mendapatkan admin berdasarkan ID
function getAdminById($conn, $id) {
    $sql = "SELECT * FROM admin WHERE id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        return $admin;
    }
    return null;
}

// Fungsi untuk menambah admin baru
function tambahAdmin($conn, $username, $nama_lengkap, $password, $level) {
    // Validasi username unik
    $sql_check = "SELECT id FROM admin WHERE username=? LIMIT 1";
    $stmt_check = $conn->prepare($sql_check);
    if ($stmt_check) {
        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $stmt_check->close();
            return ['success' => false, 'message' => 'Username sudah digunakan!'];
        }
        $stmt_check->close();
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert admin
    $sql = "INSERT INTO admin (username, nama_lengkap, password, level) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssss", $username, $nama_lengkap, $hashed_password, $level);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Admin berhasil ditambahkan'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal menambahkan admin: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk mengedit admin
function editAdmin($conn, $id, $username, $nama_lengkap, $password, $level) {
    // Validasi username unik (untuk admin lain)
    $sql_check = "SELECT id FROM admin WHERE username=? AND id!=? LIMIT 1";
    $stmt_check = $conn->prepare($sql_check);
    if ($stmt_check) {
        $stmt_check->bind_param("si", $username, $id);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $stmt_check->close();
            return ['success' => false, 'message' => 'Username sudah digunakan oleh admin lain!'];
        }
        $stmt_check->close();
    }
    
    // Update admin
    if (!empty($password)) {
        // Jika password diisi, hash dan update dengan password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE admin SET username=?, nama_lengkap=?, password=?, level=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssssi", $username, $nama_lengkap, $hashed_password, $level, $id);
        }
    } else {
        // Jika password kosong, update tanpa password
        $sql = "UPDATE admin SET username=?, nama_lengkap=?, level=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sssi", $username, $nama_lengkap, $level, $id);
        }
    }
    
    if ($stmt) {
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Admin berhasil diperbarui'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal memperbarui admin: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk menghapus admin
function hapusAdmin($conn, $id, $current_admin_id) {
    // Cegah penghapusan diri sendiri
    if ($id == $current_admin_id) {
        return ['success' => false, 'message' => 'Anda tidak dapat menghapus akun sendiri!'];
    }
    
    $sql = "DELETE FROM admin WHERE id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Admin berhasil dihapus'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal menghapus admin: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk verifikasi login admin
function verifyAdminLogin($conn, $username, $password) {
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($admin = $result->fetch_assoc()) {
            if (password_verify($password, $admin['password'])) {
                $stmt->close();
                return $admin;
            }
        }
        $stmt->close();
    }
    return null;
}
?>