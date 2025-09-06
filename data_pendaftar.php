<?php 
include 'header.php'; 

// Cek login
if(!$is_admin_logged_in) { 
    header("Location: login.php"); 
    exit(); 
}

// Handle status update
if (isset($_POST['update_status'])) {
    $pendaftar_id = $_POST['pendaftar_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE pendaftar SET status=? WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("si", $status, $pendaftar_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: data_pendaftar.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $pendaftar_id = $_GET['delete'];
    
    // Hapus file terkait
    $stmt = $conn->prepare("SELECT foto, ijazah FROM pendaftar WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $pendaftar_id);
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
        $stmt->bind_param("i", $pendaftar_id);
        $stmt->execute();
        $stmt->close();
    }
    
    header("Location: data_pendaftar.php");
    exit();
}

// Query data pendaftar
$sql = "SELECT p.*, t.tahun FROM pendaftar p LEFT JOIN tahun_ajaran t ON p.tahun_ajaran_id = t.id ORDER BY p.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar - PPDB SMK Negeri 1 Bawang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #7c3aed;
            --accent-color: #10b981;
            --light-color: #f8fafc;
            --dark-color: #0f172a;
        }
        
        body { 
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: white;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 5px 10px;
            transition: all 0.3s ease;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .sidebar a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            padding: 20px;
        }
        
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
        }
        
        .table th {
            font-weight: 600;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(37, 99, 235, 0.05);
        }
        
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .btn-action {
            padding: 5px 10px;
            border-radius: 8px;
            margin: 2px;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        
        footer {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        }
        
        .modal-content {
            border-radius: 15px;
        }
        
        .photo-preview {
            width: 100px;
            height: 130px;
            object-fit: cover;
            border: 2px solid var(--primary-color);
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="dashboard_admin.php">
                <img src="logo smk.png" alt="Logo SMK Negeri 1 Bawang" style="height: 40px; margin-right: 10px;">
                Data Pendaftar
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Admin');?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3 border-bottom">
                    <h4 class="text-center">PPDB Admin</h4>
                </div>
                <div class="p-2">
                    <a href="dashboard_admin.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a href="data_pendaftar.php" class="active"><i class="bi bi-people-fill"></i> Data Pendaftar</a>
                    <a href="pengumuman.php"><i class="bi bi-megaphone-fill"></i> Pengumuman</a>
                    <a href="tahun_ajaran.php"><i class="bi bi-calendar-event"></i> Tahun Ajaran</a>
                    <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 'superadmin'): ?>
                        <a href="kelola_admin.php"><i class="bi bi-person-gear"></i> Kelola Admin</a>
                    <?php endif; ?>
                    <a href="index.php"><i class="bi bi-house-fill"></i> Home</a>
                </div>
            </div>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <div class="p-3 bg-light mb-4 rounded">
                    <h2>Data Pendaftar</h2>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th>No. Pendaftaran</th>
                                    <th>Nama</th>
                                    <th>Asal Sekolah</th>
                                    <th>Jurusan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if ($result && $result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                        <td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                                        <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
                                        <td>
                                            <?php
                                            $badge_class = [
                                                'pending' => 'warning',
                                                'diverifikasi' => 'info',
                                                'diterima' => 'success',
                                                'ditolak' => 'danger'
                                            ];
                                            ?>
                                            <span class="badge bg-<?php echo $badge_class[$row['status']] ?? 'secondary'; ?> badge-status">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info btn-action" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id']; ?>">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $row['id']; ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a href="data_pendaftar.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Detail Modal -->
                                    <div class="modal fade" id="detailModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">Detail Pendaftar: <?php echo htmlspecialchars($row['nama_lengkap']); ?></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-4 text-center">
                                                            <img src="<?php echo !empty($row['foto']) ? htmlspecialchars($row['foto']) : 'https://via.placeholder.com/150'; ?>" 
                                                                class="img-fluid photo-preview mb-3" alt="Foto">
                                                            <div class="d-grid gap-2">
                                                                <a href="<?php echo !empty($row['foto']) ? htmlspecialchars($row['foto']) : '#'; ?>" 
                                                                target="_blank" class="btn btn-sm btn-outline-primary <?php echo empty($row['foto']) ? 'disabled' : ''; ?>">
                                                                    <i class="bi bi-eye"></i> Lihat Foto
                                                                </a>
                                                                <a href="<?php echo !empty($row['ijazah']) ? htmlspecialchars($row['ijazah']) : '#'; ?>" 
                                                                target="_blank" class="btn btn-sm btn-outline-secondary <?php echo empty($row['ijazah']) ? 'disabled' : ''; ?>">
                                                                    <i class="bi bi-file-text"></i> Lihat Ijazah
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <table class="table table-striped table-sm">
                                                                <tr><th>No. Pendaftaran</th><td><?php echo htmlspecialchars($row['no_pendaftaran']); ?></td></tr>
                                                                <tr><th>Tahun Ajaran</th><td><?php echo htmlspecialchars($row['tahun'] ?? '-'); ?></td></tr>
                                                                <tr><th>Nama Lengkap</th><td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td></tr>
                                                                <tr><th>NISN</th><td><?php echo htmlspecialchars($row['nisn']); ?></td></tr>
                                                                <tr><th>NIK</th><td><?php echo htmlspecialchars($row['nik']); ?></td></tr>
                                                                <tr><th>Jenis Kelamin</th><td><?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td></tr>
                                                                <tr><th>TTL</th><td><?php echo htmlspecialchars($row['tempat_lahir']) . ', ' . date('d M Y', strtotime($row['tanggal_lahir'])); ?></td></tr>
                                                                <tr><th>Alamat</th><td><?php echo htmlspecialchars($row['alamat']); ?></td></tr>
                                                                <tr><th>Asal Sekolah</th><td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td></tr>
                                                                <tr><th>Pilihan Jurusan</th><td><?php echo htmlspecialchars($row['jurusan']); ?></td></tr>
                                                                <tr><th>Nilai Rata-rata</th><td><?php echo htmlspecialchars($row['nilai_rata']); ?></td></tr>
                                                                <tr><th>Email</th><td><?php echo htmlspecialchars($row['email']); ?></td></tr>
                                                                <tr><th>No. HP Siswa</th><td><?php echo htmlspecialchars($row['no_hp_siswa']); ?></td></tr>
                                                                <tr><th>Nama Ayah</th><td><?php echo htmlspecialchars($row['nama_ayah']); ?></td></tr>
                                                                <tr><th>Nama Ibu</th><td><?php echo htmlspecialchars($row['nama_ibu']); ?></td></tr>
                                                                <tr><th>No. HP Ortu</th><td><?php echo htmlspecialchars($row['no_hp_ortu']); ?></td></tr>
                                                                <tr><th>Tanggal Daftar</th><td><?php echo date('d M Y H:i', strtotime($row['created_at'])); ?></td></tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status Modal -->
                                    <div class="modal fade" id="statusModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">Update Status: <?php echo htmlspecialchars($row['nama_lengkap']); ?></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="pendaftar_id" value="<?php echo $row['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select name="status" class="form-select">
                                                                <option value="pending" <?php if ($row['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                                                                <option value="diverifikasi" <?php if ($row['status'] == 'diverifikasi') echo 'selected'; ?>>Diverifikasi</option>
                                                                <option value="diterima" <?php if ($row['status'] == 'diterima') echo 'selected'; ?>>Diterima</option>
                                                                <option value="ditolak" <?php if ($row['status'] == 'ditolak') echo 'selected'; ?>>Ditolak</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data pendaftar.</td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p>&copy; 2025 PPDB SMK Negeri 1 Bawang. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>