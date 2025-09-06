<?php 
include 'header.php'; 

// Pastikan user sudah login
if (!isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
if (!$user_id) {
    die("Data user tidak ditemukan.");
}

// Query data pendaftar
$stmt = $conn->prepare("SELECT p.*, t.tahun as tahun_ajaran FROM pendaftar p LEFT JOIN tahun_ajaran t ON p.tahun_ajaran_id = t.id WHERE p.id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$pendaftar = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pendaftar - PPDB SMK Negeri 1 Bawang</title>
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
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
        }
        
        .status-card {
            text-align: center;
            padding: 20px;
        }
        
        .status-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .status-pending {
            color: #f59e0b;
        }
        
        .status-diverifikasi {
            color: #3b82f6;
        }
        
        .status-diterima {
            color: #10b981;
        }
        
        .status-ditolak {
            color: #ef4444;
        }
        
        .btn-action {
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-action:hover {
            transform: translateY(-3px);
        }
        
        .table th {
            font-weight: 600;
        }
        
        .alert-dashboard {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .info-icon {
            font-size: 1.5rem;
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
            <a class="navbar-brand" href="dashboard_pendaftar.php">
                <img src="logo smk.png" alt="Logo SMK Negeri 1 Bawang" style="height: 40px; margin-right: 10px;">
                Dasbor Pendaftar
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-fill"></i> Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Pendaftar'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="form_pendaftaran.php"><i class="bi bi-pencil-square me-2"></i> Edit Data</a></li>
                            <li><a class="dropdown-item" href="cetak_kartu.php" target="_blank"><i class="bi bi-printer-fill me-2"></i> Cetak Kartu</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Dashboard Pendaftar</h1>
        </div>

        <?php if ($pendaftar): ?>
        <div class="alert alert-success alert-dashboard">
            <i class="bi bi-check-circle-fill"></i> Selamat datang, <strong><?php echo htmlspecialchars($pendaftar['nama_lengkap'] ?? 'Siswa'); ?></strong>. Pendaftaran Anda telah kami terima. Silakan pantau status pendaftaran Anda di halaman ini.
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header"><h5><i class="bi bi-person-vcard-fill"></i> Informasi Pendaftaran Anda</h5></div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <tr>
                                <th style="width: 30%;"><i class="bi bi-hash info-icon"></i> No. Pendaftaran</th>
                                <td>: <?php echo htmlspecialchars($pendaftar['no_pendaftaran'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-person info-icon"></i> Nama Lengkap</th>
                                <td>: <?php echo htmlspecialchars($pendaftar['nama_lengkap'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-123 info-icon"></i> NISN</th>
                                <td>: <?php echo htmlspecialchars($pendaftar['nisn'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-mortarboard info-icon"></i> Jurusan Pilihan</th>
                                <td>: <?php echo htmlspecialchars($pendaftar['jurusan'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-building info-icon"></i> Asal Sekolah</th>
                                <td>: <?php echo htmlspecialchars($pendaftar['asal_sekolah'] ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-calendar-event info-icon"></i> Tahun Ajaran</th>
                                <td>: <?php echo htmlspecialchars($pendaftar['tahun_ajaran'] ?? '-'); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header"><h5><i class="bi bi-flag-fill"></i> Status Pendaftaran</h5></div>
                    <div class="card-body status-card">
                        <?php
                            $status = $pendaftar['status'] ?? 'pending';
                            $status_text = [
                                'pending' => 'Pending',
                                'diverifikasi' => 'Data Diverifikasi',
                                'diterima' => 'Selamat! Diterima',
                                'ditolak' => 'Ditolak'
                            ];
                            $status_icon = [
                                'pending' => 'bi-hourglass-split',
                                'diverifikasi' => 'bi-person-check-fill',
                                'diterima' => 'bi-check-circle-fill',
                                'ditolak' => 'bi-x-circle-fill'
                            ];
                            $status_class = [
                                'pending' => 'status-pending',
                                'diverifikasi' => 'status-diverifikasi',
                                'diterima' => 'status-diterima',
                                'ditolak' => 'status-ditolak'
                            ];
                        ?>
                        <div class="<?php echo $status_class[$status] ?? 'status-pending'; ?>">
                            <i class="bi <?php echo $status_icon[$status] ?? 'bi-question-circle-fill'; ?> status-icon"></i>
                        </div>
                        <h4><?php echo $status_text[$status] ?? ucfirst($status); ?></h4>
                        <p class="card-text">
                            <?php 
                            if ($status == 'pending') echo 'Data Anda sedang menunggu verifikasi oleh panitia.';
                            elseif ($status == 'diverifikasi') echo 'Data Anda telah berhasil diverifikasi. Silakan tunggu pengumuman hasil akhir.';
                            elseif ($status == 'diterima') echo 'Silakan cetak kartu pendaftaran Anda dan ikuti instruksi selanjutnya.';
                            elseif ($status == 'ditolak') echo 'Tetap semangat dan jangan berkecil hati. Coba lagi di kesempatan berikutnya.';
                            else echo 'Status tidak dikenali.';
                            ?>
                        </p>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <?php if (isset($pendaftar['status']) && $pendaftar['status'] == 'pending'): ?>
                        <a href="form_pendaftaran.php" class="btn btn-success btn-action"><i class="bi bi-pencil-square"></i> Lengkapi / Edit Data</a>
                    <?php else: ?>
                        <a href="#" class="btn btn-secondary btn-action disabled" aria-disabled="true" title="Data sudah dikunci dan tidak bisa diubah lagi."><i class="bi bi-lock-fill"></i> Data Terkunci</a>
                    <?php endif; ?>
                    <a href="cetak_kartu.php" class="btn btn-primary btn-action" target="_blank"><i class="bi bi-printer-fill"></i> Cetak Kartu Pendaftaran</a>
                </div>
            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-danger">
                <h4><i class="bi bi-exclamation-triangle-fill"></i> Data Tidak Ditemukan</h4>
                <p>Data pendaftaran untuk akun Anda tidak dapat ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>

    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p>&copy; 2025 PPDB SMK Negeri 1 Bawang. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>