<?php 
include 'header.php'; 

// Cek login
if(!$is_admin_logged_in) { 
    header("Location: login.php"); 
    exit(); 
}

// Query statistik
$stmt_total = $conn->prepare("SELECT COUNT(*) as total FROM pendaftar");
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_pendaftar = $result_total->fetch_assoc()['total'] ?? 0;
$stmt_total->close();

$stmt_pending = $conn->prepare("SELECT COUNT(*) as total FROM pendaftar WHERE status='pending'");
$stmt_pending->execute();
$result_pending = $stmt_pending->get_result();
$pending = $result_pending->fetch_assoc()['total'] ?? 0;
$stmt_pending->close();

$stmt_diverifikasi = $conn->prepare("SELECT COUNT(*) as total FROM pendaftar WHERE status='diverifikasi'");
$stmt_diverifikasi->execute();
$result_diverifikasi = $stmt_diverifikasi->get_result();
$diverifikasi = $result_diverifikasi->fetch_assoc()['total'] ?? 0;
$stmt_diverifikasi->close();

$stmt_diterima = $conn->prepare("SELECT COUNT(*) as total FROM pendaftar WHERE status='diterima'");
$stmt_diterima->execute();
$result_diterima = $stmt_diterima->get_result();
$diterima = $result_diterima->fetch_assoc()['total'] ?? 0;
$stmt_diterima->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPDB SMK Negeri 1 Bawang</title>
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
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="dashboard_admin.php">
                <img src="logo smk.png" alt="Logo SMK Negeri 1 Bawang" style="height: 40px; margin-right: 10px;">
                Dashboard Admin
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
                    <a href="dashboard_admin.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a href="data_pendaftar.php"><i class="bi bi-people-fill"></i> Data Pendaftar</a>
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
                    <h2>Dashboard Admin</h2>
                    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Admin');?></p>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-people stat-icon"></i>
                                <h5>Total Pendaftar</h5>
                                <h2><?php echo $total_pendaftar;?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-warning text-dark">
                            <div class="card-body text-center">
                                <i class="bi bi-clock-history stat-icon"></i>
                                <h5>Pending</h5>
                                <h2><?php echo $pending;?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-check-circle stat-icon"></i>
                                <h5>Terverifikasi</h5>
                                <h2><?php echo $diverifikasi;?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-check-all stat-icon"></i>
                                <h5>Diterima</h5>
                                <h2><?php echo $diterima;?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="bi bi-people-fill"></i> Pendaftar Terbaru</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Tanggal Daftar</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $sql = "SELECT id, nama_lengkap, created_at, status FROM pendaftar ORDER BY created_at DESC LIMIT 5";
                                        $result = $conn->query($sql);
                                        if ($result && $result->num_rows > 0) {
                                            while($row = $result->fetch_assoc()):
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['nama_lengkap']);?></td>
                                            <td><?php echo date('d M Y', strtotime($row['created_at']));?></td>
                                            <td>
                                                <?php
                                                $badge_class = [
                                                    'pending' => 'warning',
                                                    'diverifikasi' => 'info',
                                                    'diterima' => 'success',
                                                    'ditolak' => 'danger'
                                                ];
                                                ?>
                                                <span class="badge bg-<?php echo $badge_class[$row['status']] ?? 'secondary';?> badge-status">
                                                    <?php echo ucfirst($row['status']);?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php 
                                            endwhile;
                                        } else {
                                            echo '<tr><td colspan="3" class="text-center">Belum ada pendaftar.</td></tr>';
                                        }
                                        ?>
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

    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p>&copy; 2025 PPDB SMK Negeri 1 Bawang. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>