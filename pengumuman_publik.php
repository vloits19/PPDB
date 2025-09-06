<?php 
include 'header.php'; 

$sql = "SELECT p.*, a.nama_lengkap as admin_nama FROM pengumuman p JOIN admin a ON p.admin_id = a.id ORDER BY p.tanggal DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - PPDB SMK Negeri 1 Bawang</title>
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
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .announcement-hero {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        
        .announcement-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 1.5rem;
            background: white;
        }
        
        .announcement-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .announcement-header {
            background: linear-gradient(120deg, var(--dark-color), var(--primary-color));
            color: white;
            border-radius: 12px 12px 0 0 !important;
        }
        
        .announcement-footer {
            background-color: #f8f9fa;
            border-radius: 0 0 12px 12px !important;
            border-top: 1px solid #e9ecef;
        }
        
        .no-announcements {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 3rem;
        }
        
        .announcement-content {
            line-height: 1.7;
            color: #333;
        }
        
        .admin-badge {
            background: linear-gradient(120deg, #9b59b6, #8e44ad);
        }
        
        .date-badge {
            background: linear-gradient(120deg, var(--primary-color), #2980b9);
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
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pendaftaran.php"><i class="bi bi-person-plus"></i> Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pengumuman_publik.php"><i class="bi bi-megaphone"></i> Pengumuman</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="announcement-hero p-4 p-md-5">
            <div class="text-center mb-5">
                <div class="mb-4">
                    <i class="bi bi-megaphone-fill text-primary" style="font-size: 4rem;"></i>
                </div>
                <h1 class="display-4 fw-bold text-primary">Pengumuman PPDB</h1>
                <p class="lead text-muted">Informasi terbaru seputar Penerimaan Peserta Didik Baru SMK Negeri 1 Bawang</p>
            </div>

            <?php if($result && $result->num_rows > 0): ?>
                <div class="row">
                    <?php while($row = $result->fetch_assoc()): ?>
                    <div class="col-12" id="pengumuman<?php echo $row['id']; ?>">
                        <div class="announcement-card">
                            <div class="announcement-header p-4">
                                <h3 class="card-title mb-0"><?php echo htmlspecialchars($row['judul']); ?></h3>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <span class="badge admin-badge me-2">
                                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($row['admin_nama']); ?>
                                    </span>
                                    <span class="badge date-badge">
                                        <i class="bi bi-calendar"></i> <?php echo date('d M Y', strtotime($row['tanggal'])); ?>
                                    </span>
                                </div>
                                <div class="announcement-content">
                                    <?php echo nl2br(htmlspecialchars($row['isi'])); ?>
                                </div>
                            </div>
                            <div class="announcement-footer p-3 text-muted">
                                <small>
                                    <i class="bi bi-info-circle"></i> Diposting pada <?php echo date('d F Y', strtotime($row['tanggal'])); ?> 
                                    oleh <?php echo htmlspecialchars($row['admin_nama']); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php elseif($result): ?>
                <div class="no-announcements text-center">
                    <i class="bi bi-megaphone fs-1 text-muted mb-3"></i>
                    <h3 class="text-muted">Belum Ada Pengumuman</h3>
                    <p class="text-muted">Saat ini belum ada pengumuman yang dipublikasikan. Silakan kunjungi kembali nanti.</p>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i> 
                    Terjadi kesalahan saat mengambil data pengumuman: <?php echo htmlspecialchars($conn->error); ?>
                </div>
            <?php endif; ?>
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