<?php
// File config_pengumuman.php - Konfigurasi pengumuman

// Fungsi untuk mendapatkan semua pengumuman
function getAllPengumuman($conn) {
    $sql = "SELECT p.*, a.nama_lengkap as admin_nama FROM pengumuman p JOIN admin a ON p.admin_id = a.id ORDER BY p.tanggal DESC";
    $result = $conn->query($sql);
    $pengumuman = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pengumuman[] = $row;
        }
    }
    return $pengumuman;
}

// Fungsi untuk mendapatkan pengumuman berdasarkan ID
function getPengumumanById($conn, $id) {
    $sql = "SELECT p.*, a.nama_lengkap as admin_nama FROM pengumuman p JOIN admin a ON p.admin_id = a.id WHERE p.id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pengumuman = $result->fetch_assoc();
        $stmt->close();
        return $pengumuman;
    }
    return null;
}

// Fungsi untuk menambah pengumuman baru
function tambahPengumuman($conn, $judul, $isi, $admin_id) {
    $tanggal = date('Y-m-d');
    $sql = "INSERT INTO pengumuman (judul, isi, tanggal, admin_id) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssi", $judul, $isi, $tanggal, $admin_id);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Pengumuman berhasil ditambahkan'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal menambahkan pengumuman: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk mengedit pengumuman
function editPengumuman($conn, $id, $judul, $isi) {
    $sql = "UPDATE pengumuman SET judul=?, isi=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssi", $judul, $isi, $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Pengumuman berhasil diperbarui'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal memperbarui pengumuman: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk menghapus pengumuman
function hapusPengumuman($conn, $id) {
    $sql = "DELETE FROM pengumuman WHERE id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Pengumuman berhasil dihapus'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal menghapus pengumuman: ' . $conn->error];
        }
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}
?>