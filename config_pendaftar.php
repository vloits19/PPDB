<?php
// File config_pendaftar.php - Konfigurasi pendaftar

// Fungsi untuk mendapatkan semua pendaftar
function getAllPendaftar($conn) {
    $sql = "SELECT p.*, t.tahun as tahun_ajaran FROM pendaftar p LEFT JOIN tahun_ajaran t ON p.tahun_ajaran_id = t.id ORDER BY p.created_at DESC";
    $result = $conn->query($sql);
    $pendaftar = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pendaftar[] = $row;
        }
    }
    return $pendaftar;
}

// Fungsi untuk mendapatkan pendaftar berdasarkan ID
function getPendaftarById($conn, $id) {
    $sql = "SELECT p.*, t.tahun as tahun_ajaran FROM pendaftar p LEFT JOIN tahun_ajaran t ON p.tahun_ajaran_id = t.id WHERE p.id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pendaftar = $result->fetch_assoc();
        $stmt->close();
        return $pendaftar;
    }
    return null;
}

// Fungsi untuk mendapatkan pendaftar berdasarkan no_pendaftaran
function getPendaftarByNoPendaftaran($conn, $no_pendaftaran) {
    $sql = "SELECT p.*, t.tahun as tahun_ajaran FROM pendaftar p LEFT JOIN tahun_ajaran t ON p.tahun_ajaran_id = t.id WHERE p.no_pendaftaran=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $no_pendaftaran);
        $stmt->execute();
        $result = $stmt->get_result();
        $pendaftar = $result->fetch_assoc();
        $stmt->close();
        return $pendaftar;
    }
    return null;
}

// Fungsi untuk menambah pendaftar baru
function tambahPendaftar($conn, $data) {
    // Validasi data
    if (empty($data['email']) || empty($data['nama_lengkap']) || empty($data['password'])) {
        return ['success' => false, 'message' => 'Email, nama lengkap, dan password wajib diisi!'];
    }
    
    // Validasi email unik
    $sql_check = "SELECT id FROM pendaftar WHERE email=? LIMIT 1";
    $stmt_check = $conn->prepare($sql_check);
    if ($stmt_check) {
        $stmt_check->bind_param("s", $data['email']);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $stmt_check->close();
            return ['success' => false, 'message' => 'Email sudah terdaftar!'];
        }
        $stmt_check->close();
    }
    
    // Validasi no_pendaftaran unik
    $sql_check_no = "SELECT id FROM pendaftar WHERE no_pendaftaran=? LIMIT 1";
    $stmt_check_no = $conn->prepare($sql_check_no);
    if ($stmt_check_no) {
        $stmt_check_no->bind_param("s", $data['no_pendaftaran']);
        $stmt_check_no->execute();
        $stmt_check_no->store_result();
        if ($stmt_check_no->num_rows > 0) {
            $stmt_check_no->close();
            return ['success' => false, 'message' => 'No. pendaftaran sudah terdaftar!'];
        }
        $stmt_check_no->close();
    }
    
    // Hash password
    $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
    
    // Generate no pendaftaran jika belum ada
    if (empty($data['no_pendaftaran'])) {
        $last_id_result = $conn->query("SELECT MAX(id) as max_id FROM pendaftar");
        $next_id = ($last_id_result->fetch_assoc()['max_id'] ?? 0) + 1;
        $data['no_pendaftaran'] = 'PPDB'.date('Y').str_pad($next_id, 5, '0', STR_PAD_LEFT);
    }
    
    // Insert pendaftar
    $sql = "INSERT INTO pendaftar (tahun_ajaran_id, no_pendaftaran, nama_lengkap, email, password, jenis_kelamin, nisn, nik, tempat_lahir, tanggal_lahir, alamat, asal_sekolah, no_hp_siswa, jurusan, nilai_rata, nama_ayah, nama_ibu, no_hp_ortu, foto, ijazah) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("isssssssssssssdsssss", 
            $data['tahun_ajaran_id'], $data['no_pendaftaran'], $data['nama_lengkap'], $data['email'], $hashed_password, 
            $data['jenis_kelamin'], $data['nisn'], $data['nik'], $data['tempat_lahir'], $data['tanggal_lahir'], 
            $data['alamat'], $data['asal_sekolah'], $data['no_hp_siswa'], $data['jurusan'], $data['nilai_rata'], 
            $data['nama_ayah'], $data['nama_ibu'], $data['no_hp_ortu'], $data['foto'], $data['ijazah']
        );
        if ($stmt->execute()) {
            $new_id = $stmt->insert_id;
            $stmt->close();
            return ['success' => true, 'message' => 'Pendaftar berhasil ditambahkan', 'id' => $new_id, 'no_pendaftaran' => $data['no_pendaftaran']];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal menambahkan pendaftar: ' . $stmt->error];
        }
        $stmt->close();
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk mengedit pendaftar
function editPendaftar($conn, $id, $data) {
    // Validasi data
    if (empty($data['email']) || empty($data['nama_lengkap'])) {
        return ['success' => false, 'message' => 'Email dan nama lengkap wajib diisi!'];
    }
    
    // Validasi email unik (untuk pendaftar lain)
    $sql_check = "SELECT id FROM pendaftar WHERE email=? AND id!=? LIMIT 1";
    $stmt_check = $conn->prepare($sql_check);
    if ($stmt_check) {
        $stmt_check->bind_param("si", $data['email'], $id);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $stmt_check->close();
            return ['success' => false, 'message' => 'Email sudah digunakan oleh pendaftar lain!'];
        }
        $stmt_check->close();
    }
    
    // Update pendaftar
    if (!empty($data['password'])) {
        // Jika password diisi, hash dan update dengan password
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE pendaftar SET tahun_ajaran_id=?, no_pendaftaran=?, nama_lengkap=?, email=?, password=?, jenis_kelamin=?, nisn=?, nik=?, tempat_lahir=?, tanggal_lahir=?, alamat=?, asal_sekolah=?, no_hp_siswa=?, jurusan=?, nilai_rata=?, nama_ayah=?, nama_ibu=?, no_hp_ortu=?, foto=?, ijazah=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("isssssssssssssdsssssi", 
                $data['tahun_ajaran_id'], $data['no_pendaftaran'], $data['nama_lengkap'], $data['email'], $hashed_password, 
                $data['jenis_kelamin'], $data['nisn'], $data['nik'], $data['tempat_lahir'], $data['tanggal_lahir'], 
                $data['alamat'], $data['asal_sekolah'], $data['no_hp_siswa'], $data['jurusan'], $data['nilai_rata'], 
                $data['nama_ayah'], $data['nama_ibu'], $data['no_hp_ortu'], $data['foto'], $data['ijazah'], $id
            );
        }
    } else {
        // Jika password kosong, update tanpa password
        $sql = "UPDATE pendaftar SET tahun_ajaran_id=?, no_pendaftaran=?, nama_lengkap=?, email=?, jenis_kelamin=?, nisn=?, nik=?, tempat_lahir=?, tanggal_lahir=?, alamat=?, asal_sekolah=?, no_hp_siswa=?, jurusan=?, nilai_rata=?, nama_ayah=?, nama_ibu=?, no_hp_ortu=?, foto=?, ijazah=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("isssssssssssssdssssi", 
                $data['tahun_ajaran_id'], $data['no_pendaftaran'], $data['nama_lengkap'], $data['email'], 
                $data['jenis_kelamin'], $data['nisn'], $data['nik'], $data['tempat_lahir'], $data['tanggal_lahir'], 
                $data['alamat'], $data['asal_sekolah'], $data['no_hp_siswa'], $data['jurusan'], $data['nilai_rata'], 
                $data['nama_ayah'], $data['nama_ibu'], $data['no_hp_ortu'], $data['foto'], $data['ijazah'], $id
            );
        }
    }
    
    if ($stmt) {
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Pendaftar berhasil diperbarui'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal memperbarui pendaftar: ' . $stmt->error];
        }
        $stmt->close();
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk menghapus pendaftar
function hapusPendaftar($conn, $id) {
    // Hapus file terkait
    $stmt = $conn->prepare("SELECT foto, ijazah FROM pendaftar WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (!empty($row['foto']) && file_exists($row['foto'])) {
                unlink($row['foto']);
            }
            if (!empty($row['ijazah']) && file_exists($row['ijazah'])) {
                unlink($row['ijazah']);
            }
        }
        $stmt->close();
    }
    
    // Hapus record
    $stmt = $conn->prepare("DELETE FROM pendaftar WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Pendaftar berhasil dihapus'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal menghapus pendaftar: ' . $stmt->error];
        }
        $stmt->close();
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk mengupdate status pendaftar
function updateStatusPendaftar($conn, $id, $status) {
    $sql = "UPDATE pendaftar SET status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Status pendaftar berhasil diperbarui'];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Gagal memperbarui status pendaftar: ' . $stmt->error];
        }
        $stmt->close();
    }
    return ['success' => false, 'message' => 'Gagal menyiapkan statement: ' . $conn->error];
}

// Fungsi untuk verifikasi login pendaftar
function verifyPendaftarLogin($conn, $login_input, $password) {
    $stmt = $conn->prepare("SELECT * FROM pendaftar WHERE email=? OR no_pendaftaran=? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("ss", $login_input, $login_input);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($pendaftar = $result->fetch_assoc()) {
            if (password_verify($password, $pendaftar['password'])) {
                $stmt->close();
                return $pendaftar;
            }
        }
        $stmt->close();
    }
    return null;
}
?>