<?php 
include 'header.php'; 

// Cek login
if(!$is_admin_logged_in) { 
    header("Location: login.php"); 
    exit(); 
}

// Handle Add/Edit
if (isset($_POST['simpan'])) {
    $tahun = $_POST['tahun'];
    $status = $_POST['status'];
    $id = $_POST['id'];

    // Validasi format tahun ajaran (cth: 2025/2026)
    if (!preg_match('/^\d{4}\/\d{4}$/', $tahun)) {
        $error_message = "Format tahun ajaran tidak valid. Harap gunakan format cth: 2025/2026";
    } else {
        // If setting a tahun ajaran to 'aktif', set all others to 'nonaktif'
        if ($status == 'aktif') {
            $conn->query("UPDATE tahun_ajaran SET status = 'nonaktif'");
        }

        if (empty($id)) {
            // Add
            $sql = "INSERT INTO tahun_ajaran (tahun, status) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $tahun, $status);
        } else {
            // Edit
            $sql = "UPDATE tahun_ajaran SET tahun=?, status=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $tahun, $status, $id);
        }
        $stmt->execute();
        $stmt->close();
        header("Location: tahun_ajaran.php");
        exit();
    }
}

// Handle Delete
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM tahun_ajaran WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: tahun_ajaran.php");
    exit();
}

// Fetch all
$result = $conn->query("SELECT * FROM tahun_ajaran ORDER BY tahun DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tahun Ajaran - PPDB SMK Negeri 1 Bawang</title>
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
        
        .card-custom {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
            margin-bottom: 20px;
        }
        
        .year-card {
            transition: transform 0.2s;
        }
        
        .year-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .status-badge {
            font-size: 0.8rem;
        }
        
        .page-title {
            color: #495057;
            font-weight: 600;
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
                PPDB SMK Negeri 1 Bawang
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
                <h3 class="text-center py-3">PPDB Admin</h3>
                <div class="p-2">
                    <a href="dashboard_admin.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a href="data_pendaftar.php"><i class="bi bi-people-fill"></i> Data Pendaftar</a>
                    <a href="pengumuman.php"><i class="bi bi-megaphone-fill"></i> Pengumuman</a>
                    <a href="tahun_ajaran.php" class="active"><i class="bi bi-calendar-event"></i> Tahun Ajaran</a>
                    <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 'superadmin'): ?>
                        <a href="kelola_admin.php"><i class="bi bi-person-gear"></i> Kelola Admin</a>
                    <?php endif; ?>
                    <a href="index.php"><i class="bi bi-house-fill"></i> Home</a>
                </div>
            </div>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <div class="p-3 bg-light mb-4 rounded">
                    <h2 class="page-title"><i class="bi bi-calendar-event"></i> Kelola Tahun Ajaran</h2>
                    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Admin');?></p>
                </div>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-custom">
                            <div class="card-header bg-primary text-white">
                                <h5><i class="bi bi-calendar-event"></i> Daftar Tahun Ajaran</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#formModalAdd">
                                        <i class="bi bi-plus-circle"></i> Tambah Tahun Ajaran
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                        <tr>
                                            <th>Tahun Ajaran</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php if ($result && $result->num_rows > 0): ?>
                                            <?php while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['tahun']); ?></td>
                                                <td>
                                                    <?php
                                                    $badge_class = [
                                                        'aktif' => 'success',
                                                        'nonaktif' => 'secondary'
                                                    ];
                                                    ?>
                                                    <span class="badge bg-<?php echo $badge_class[$row['status']] ?? 'secondary'; ?> status-badge">
                                                        <?php echo ucfirst($row['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#formModalEdit<?php echo $row['id']; ?>">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </button>
                                                    <?php if ($row['status'] != 'aktif'): ?>
                                                    <a href="tahun_ajaran.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus tahun ajaran ini?')">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>

                                            <!-- Form Modal (Edit) -->
                                            <div class="modal fade" id="formModalEdit<?php echo $row['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-warning text-white">
                                                            <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Tahun Ajaran</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form method="POST">
                                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Tahun Ajaran (cth: 2025/2026)</label>
                                                                    <input type="text" name="tahun" class="form-control" value="<?php echo htmlspecialchars($row['tahun']); ?>" required placeholder="2025/2026">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Status</label>
                                                                    <select name="status" class="form-select">
                                                                        <option value="nonaktif" <?php if ($row['status'] == 'nonaktif') echo 'selected'; ?>>Nonaktif</option>
                                                                        <option value="aktif" <?php if ($row['status'] == 'aktif') echo 'selected'; ?>>Aktif</option>
                                                                    </select>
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
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3" class="text-center">Belum ada tahun ajaran.</td>
                                            </tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Form Modal (Add) -->
    <div class="modal fade" id="formModalAdd" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Tahun Ajaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="id" value="">
                        <div class="mb-3">
                            <label class="form-label">Tahun Ajaran (cth: 2025/2026)</label>
                            <input type="text" name="tahun" class="form-control" required placeholder="2025/2026">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="nonaktif" selected>Nonaktif</option>
                                <option value="aktif">Aktif</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="simpan" class="btn btn-success">
                                <i class="bi bi-save"></i> Simpan Tahun Ajaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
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