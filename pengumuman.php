<?php 
include 'header.php'; 

// Cek login
if(!$is_admin_logged_in) { 
    header("Location: login.php"); 
    exit(); 
}

$admin_id = $_SESSION['admin_id'];

// Handle Add/Edit
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date('Y-m-d');
    $id = $_POST['id'];

    if (empty($id)) {
        // Add
        $sql = "INSERT INTO pengumuman (judul, isi, tanggal, admin_id) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $judul, $isi, $tanggal, $admin_id);
        $stmt->execute();
        $stmt->close();
    } else {
        // Edit
        $sql = "UPDATE pengumuman SET judul=?, isi=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $judul, $isi, $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: pengumuman.php");
    exit();
}

// Handle Delete
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM pengumuman WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: pengumuman.php");
    exit();
}

// Fetch all announcements
$sql = "SELECT p.*, a.nama_lengkap as admin_nama FROM pengumuman p JOIN admin a ON p.admin_id = a.id ORDER BY p.tanggal DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman - PPDB SMK Negeri 1 Bawang</title>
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
        
        .stat-card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            font-size: 2.5rem;
        }
        
        .card-header {
            font-weight: 600;
        }
        
        .table th {
            font-weight: 600;
        }
        
        .badge-status {
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 500;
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
                Kelola Pengumuman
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
                    <a href="data_pendaftar.php"><i class="bi bi-people-fill"></i> Data Pendaftar</a>
                    <a href="pengumuman.php" class="active"><i class="bi bi-megaphone-fill"></i> Pengumuman</a>
                    <a href="tahun_ajaran.php"><i class="bi bi-calendar-event"></i> Tahun Ajaran</a>
                    <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 'superadmin'): ?>
                        <a href="kelola_admin.php"><i class="bi bi-person-gear"></i> Kelola Admin</a>
                    <?php endif; ?>
                    <a href="index.php"><i class="bi bi-house-fill"></i> Home</a>
                </div>
            </div>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <div class="p-3 bg-light mb-4 rounded">
                    <h2><i class="bi bi-megaphone-fill"></i> Kelola Pengumuman</h2>
                </div>

                <?php if ($result && $result->num_rows > 0): ?>
                    <div class="row">
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card stat-card mb-4">
                                <div class="card-header bg-primary text-white">
                                    <h5><?php echo htmlspecialchars($row['judul']); ?></h5>
                                </div>
                                <div class="card-body">
                                    <p class="card-text text-muted">
                                        <small>
                                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($row['admin_nama']); ?><br>
                                            <i class="bi bi-calendar"></i> <?php echo date('d M Y', strtotime($row['tanggal'])); ?>
                                        </small>
                                    </p>
                                    <p class="card-text">
                                        <?php 
                                        $isi_preview = substr(strip_tags($row['isi']), 0, 100);
                                        echo htmlspecialchars($isi_preview) . (strlen(strip_tags($row['isi'])) > 100 ? '...' : '');
                                        ?>
                                    </p>
                                </div>
                                <div class="card-footer bg-white">
                                    <div class="btn-group w-100" role="group">
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id']; ?>">
                                            <i class="bi bi-eye"></i> Lihat
                                        </button>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#formModalEdit<?php echo $row['id']; ?>">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <a href="pengumuman.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Modal -->
                        <div class="modal fade" id="detailModal<?php echo $row['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title"><?php echo htmlspecialchars($row['judul']); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <span class="badge bg-info">
                                                <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($row['admin_nama']); ?>
                                            </span>
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-calendar"></i> <?php echo date('d M Y', strtotime($row['tanggal'])); ?>
                                            </span>
                                        </div>
                                        <hr>
                                        <div class="announcement-content">
                                            <?php echo nl2br(htmlspecialchars($row['isi'])); ?>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Modal (Edit) -->
                        <div class="modal fade" id="formModalEdit<?php echo $row['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-warning text-white">
                                        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Pengumuman</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Judul</label>
                                                <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($row['judul']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Isi</label>
                                                <textarea name="isi" class="form-control" rows="5" required><?php echo htmlspecialchars($row['isi']); ?></textarea>
                                            </div>
                                            <div class="d-grid">
                                                <button type="submit" name="simpan" class="btn btn-warning">
                                                    <i class="bi bi-save"></i> Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="card stat-card">
                        <div class="card-body text-center">
                            <i class="bi bi-megaphone fs-1 text-muted mb-3"></i>
                            <h3 class="mt-3">Belum Ada Pengumuman</h3>
                            <p class="text-muted">Buat pengumuman pertama Anda dengan menekan tombol "Tambah Pengumuman"</p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Form Modal (Add) -->
                <div class="modal fade" id="formModalAdd" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Pengumuman</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST">
                                    <input type="hidden" name="id" value="">
                                    <div class="mb-3">
                                        <label class="form-label">Judul</label>
                                        <input type="text" name="judul" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Isi</label>
                                        <textarea name="isi" class="form-control" rows="5" required></textarea>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" name="simpan" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Simpan Pengumuman
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#formModalAdd">
                        <i class="bi bi-plus-circle"></i> Tambah Pengumuman
                    </button>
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