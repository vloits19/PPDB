<?php
// File config_tahun_ajaran.php - Konfigurasi tahun ajaran

// Fungsi untuk mendapatkan tahun ajaran aktif
function getTahunAjaranAktif($conn) {
    $sql = "SELECT * FROM tahun_ajaran WHERE status='aktif' LIMIT 1";
    $result = $conn->query($sql);
    return $result && $result->num_rows > 0 ? $result->fetch_assoc() : null;
}

// Fungsi untuk mendapatkan semua tahun ajaran
function getAllTahunAjaran($conn) {
    $sql = "SELECT * FROM tahun_ajaran ORDER BY tahun DESC";
    $result = $conn->query($sql);
    $tahun_ajaran = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $tahun_ajaran[] = $row;
        }
    }
    return $tahun_ajaran;
}

// Fungsi untuk menambah tahun ajaran baru
function tambahTahunAjaran($conn, $tahun, $status = 'nonaktif') {
    // Validasi format tahun ajaran (cth: 2025/2026)
    if (!preg_match('/^\d{4}\/\d{4}$/', $tahun)) {
        return ['success' => false, 'message' => 'Format tahun ajaran tidak valid. Harap gunakan format cth: 2025/2026'];
    }
    
    // Jika setting a tahun ajaran to 'aktif', set all others to 'nonaktif'
    if ($status == 'aktif') {
        $conn->query("UPDATE tahun_ajaran SET status = 'nonaktif'");
    }
    
    $sql = "INSERT INTO tahun_ajaran (tahun, status) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ss", $tahun, $status);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Tahun ajaran berhasil ditambahkan'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal menambahkan tahun ajaran: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk mengedit tahun ajaran
function editTahunAjaran($conn, $id, $tahun, $status) {
    // Validasi format tahun ajaran (cth: 2025/2026)
    if (!preg_match('/^\d{4}\/\d{4}$/', $tahun)) {
        return ['success' => false, 'message' => 'Format tahun ajaran tidak valid. Harap gunakan format cth: 2025/2026'];
    }
    
    // Jika setting a tahun ajaran to 'aktif', set all others to 'nonaktif'
    if ($status == 'aktif') {
        $conn->query("UPDATE tahun_ajaran SET status = 'nonaktif'");
    }
    
    $sql = "UPDATE tahun_ajaran SET tahun=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssi", $tahun, $status, $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Tahun ajaran berhasil diperbarui'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal memperbarui tahun ajaran: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk menghapus tahun ajaran
function hapusTahunAjaran($conn, $id) {
    $sql = "DELETE FROM tahun_ajaran WHERE id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Tahun ajaran berhasil dihapus'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal menghapus tahun ajaran: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}
?>