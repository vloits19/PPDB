<?php 
include 'header.php'; 

// Cek login dan level
if(!$is_admin_logged_in || $_SESSION['level'] != 'superadmin') { 
    header("Location: dashboard_admin.php"); 
    exit();
}

// Handle Add/Edit
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $level = $_POST['level'];
    $password = $_POST['password'];
    $id = $_POST['id'];

    // Validasi username unik (untuk tambah dan edit)
    $sql_check = "SELECT id FROM admin WHERE username=? AND id!=?";
    $stmt_check = $conn->prepare($sql_check);
    $edit_id = empty($id) ? 0 : $id;
    $stmt_check->bind_param("si", $username, $edit_id);
    $stmt_check->execute();
    $stmt_check->store_result();
    if ($stmt_check->num_rows > 0) {
        $stmt_check->close();
        $error_message = "Username sudah digunakan!";
    } else {
        $stmt_check->close();

        if (empty($id)) {
            // Add
            if (empty($password)) {
                $error_message = "Password harus diisi untuk admin baru!";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO admin (username, nama_lengkap, password, level) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssss", $username, $nama_lengkap, $hashed_password, $level);
                $stmt->execute();
                $stmt->close();
                header("Location: kelola_admin.php");
                exit();
            }
        } else {
            // Edit
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE admin SET username=?, nama_lengkap=?, password=?, level=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssi", $username, $nama_lengkap, $hashed_password, $level, $id);
                $stmt->execute();
                $stmt->close();
            } else {
                $sql = "UPDATE admin SET username=?, nama_lengkap=?, level=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssi", $username, $nama_lengkap, $level, $id);
                $stmt->execute();
                $stmt->close();
            }
            header("Location: kelola_admin.php");
            exit();
        }
    }
}

// Handle Delete
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Prevent deleting the current admin
    if ($id != $_SESSION['admin_id']) {
        $sql = "DELETE FROM admin WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: kelola_admin.php");
    exit();
}

// Fetch all admins
$result = $conn->query("SELECT * FROM admin");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin - PPDB SMK Negeri 1 Bawang</title>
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
            margin-bottom: 20px;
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
                Kelola Admin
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
                    <a href="pengumuman.php"><i class="bi bi-megaphone-fill"></i> Pengumuman</a>
                    <a href="tahun_ajaran.php"><i class="bi bi-calendar-event"></i> Tahun Ajaran</a>
                    <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 'superadmin'): ?>
                        <a href="kelola_admin.php" class="active"><i class="bi bi-person-gear"></i> Kelola Admin</a>
                    <?php endif; ?>
                    <a href="index.php"><i class="bi bi-house-fill"></i> Home</a>
                </div>
            </div>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 main-content">
                <div class="p-3 bg-light mb-4 rounded">
                    <h2><i class="bi bi-person-gear"></i> Kelola Admin</h2>
                </div>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($result && $result->num_rows > 0): ?>
                    <div class="row">
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-person-circle" style="font-size: 3rem; color: #6c757d;"></i>
                                    </div>
                                    <h5 class="card-title"><?php echo htmlspecialchars($row['nama_lengkap']); ?></h5>
                                    <p class="card-text">
                                        <strong><?php echo htmlspecialchars($row['username']); ?></strong>
                                    </p>
                                    <?php if ($row['level'] == 'superadmin'): ?>
                                        <span class="badge bg-danger badge-status">
                                            <i class="bi bi-shield-lock"></i> Superadmin
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-primary badge-status">
                                            <i class="bi bi-person"></i> Admin
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($row['id'] == $_SESSION['admin_id']): ?>
                                        <div class="mt-2">
                                            <span class="badge bg-success">
                                                <i class="bi bi-person-badge"></i> Anda
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer bg-white">
                                    <div class="btn-group w-100" role="group">
                                        <button class="btn btn-sm btn-warning btn-action" data-bs-toggle="modal" data-bs-target="#formModalEdit<?php echo $row['id']; ?>">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <?php if ($row['id'] != $_SESSION['admin_id']): ?>
                                        <a href="kelola_admin.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Yakin ingin menghapus admin ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                        <?php else: ?>
                                        <button class="btn btn-sm btn-secondary btn-action" disabled>
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Modal (Edit) -->
                        <div class="modal fade" id="formModalEdit<?php echo $row['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-warning text-white">
                                        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Admin</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Username</label>
                                                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($row['username']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nama Lengkap</label>
                                                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($row['nama_lengkap']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Password (kosongkan jika tidak ingin diubah)</label>
                                                <input type="password" name="password" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Level</label>
                                                <select name="level" class="form-select">
                                                    <option value="admin" <?php if ($row['level'] == 'admin') echo 'selected'; ?>>Admin</option>
                                                    <option value="superadmin" <?php if ($row['level'] == 'superadmin') echo 'selected'; ?>>Superadmin</option>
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
                    </div>
                <?php else: ?>
                    <div class="card stat-card">
                        <div class="card-body text-center">
                            <i class="bi bi-person fs-1 text-muted"></i>
                            <h3 class="mt-3">Belum Ada Admin</h3>
                            <p class="text-muted">Buat admin pertama Anda dengan menekan tombol "Tambah Admin"</p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModalAdd">
                        <i class="bi bi-plus-circle"></i> Tambah Admin
                    </button>
                </div>
            </main>
        </div>
    </div>

    <!-- Form Modal (Add) -->
    <div class="modal fade" id="formModalAdd" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Admin</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="id" value="">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <select name="level" class="form-select">
                                <option value="admin" selected>Admin</option>
                                <option value="superadmin">Superadmin</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Admin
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