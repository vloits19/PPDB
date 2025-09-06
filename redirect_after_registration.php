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
$sql = "SELECT p.*, t.tahun as tahun_ajaran FROM pendaftar p LEFT JOIN tahun_ajaran t ON p.tahun_ajaran_id = t.id WHERE p.id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$pendaftar = $result->fetch_assoc();
$stmt->close();

// Jika tidak ada data pendaftar
if (!$pendaftar || empty($pendaftar['no_pendaftaran'])) {
    echo "<div class='alert alert-danger'>Data pendaftaran tidak lengkap atau tidak ditemukan. Silakan lengkapi formulir terlebih dahulu.</div>";
    include 'footer.php';
    exit();
}

// Cek apakah ada pesan sukses dari proses pendaftaran
$registration_success = isset($_SESSION['registration_success']) ? $_SESSION['registration_success'] : '';
$no_pendaftaran = isset($_SESSION['no_pendaftaran']) ? $_SESSION['no_pendaftaran'] : '';

// Hapus pesan sukses dari session agar tidak muncul lagi
unset($_SESSION['registration_success']);
unset($_SESSION['no_pendaftaran']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat! Pendaftaran Berhasil - <?php echo htmlspecialchars($pendaftar['no_pendaftaran']); ?></title>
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
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .success-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin: 30px 0;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
        }
        
        .success-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin: -30px -30px 30px -30px;
        }
        
        .check-icon {
            font-size: 5rem;
            color: #10b981;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        .registration-number {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.5rem;
            display: inline-block;
            margin: 20px 0;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }
        
        .info-card {
            background: #f1f5f9;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }
        
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(37, 99, 235, 0.4);
        }
        
        .btn-outline-custom {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            background: var(--primary-color);
            color: white;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-20px);
            }
            60% {
                transform: translateY(-10px);
            }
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
            <a class="navbar-brand" href="index.php">
                <img src="logo smk.png" alt="Logo SMK Negeri 1 Bawang" style="height: 40px; margin-right: 10px;">
                PPDB SMK Negeri 1 Bawang
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-fill"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pendaftaran.php"><i class="bi bi-person-plus-fill"></i> Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pengumuman_publik.php"><i class="bi bi-megaphone-fill"></i> Pengumuman</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['nama'] ?? 'Pendaftar'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="dashboard_pendaftar.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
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

    <div class="container">
        <div class="success-container">
            <div class="success-header">
                <h1><i class="bi bi-check-circle-fill"></i> Pendaftaran Berhasil!</h1>
                <p class="mb-0">Selamat, <?php echo htmlspecialchars($pendaftar['nama_lengkap'] ?? 'Siswa'); ?>! Pendaftaran Anda telah kami terima.</p>
            </div>

            <?php if ($registration_success): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($registration_success); ?>
                </div>
            <?php endif; ?>

            <div class="check-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <h2>Pendaftaran Anda Telah Berhasil!</h2>
            <p class="lead">Terima kasih telah mendaftar di PPDB SMK Negeri 1 Bawang.</p>

            <div class="registration-number">
                <i class="bi bi-hash"></i> <?php echo htmlspecialchars($no_pendaftaran ?? $pendaftar['no_pendaftaran']); ?>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="info-card">
                        <h4><i class="bi bi-info-circle-fill"></i> Informasi Selanjutnya</h4>
                        <ul class="text-start">
                            <li>Data Anda akan segera diverifikasi oleh panitia.</li>
                            <li>Anda dapat memantau status pendaftaran di dashboard Anda.</li>
                            <li>Jangan lupa mencetak kartu pendaftaran sebagai bukti pendaftaran.</li>
                            <li>Pengumuman hasil seleksi akan diumumkan di halaman pengumuman.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-3 d-md-flex justify-content-md-center mt-4">
                <a href="dashboard_pendaftar.php" class="btn btn-custom btn-lg">
                    <i class="bi bi-speedometer2"></i> Ke Dashboard Saya
                </a>
                <a href="cetak_kartu.php" target="_blank" class="btn btn-outline-custom btn-lg">
                    <i class="bi bi-printer-fill"></i> Cetak Kartu Pendaftaran
                </a>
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