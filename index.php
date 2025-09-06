<?php 
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Penerimaan Peserta Didik Baru Online SMK Negeri 1 Bawang">
    <meta name="theme-color" content="#2563eb">
    <title>PPDB SMK Negeri 1 Bawang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="manifest" href="manifest.json">
    <link rel="apple-touch-icon" href="logo smk.png">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #7c3aed;
            --accent-color: #10b981;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: white;
            padding: 100px 0;
        }
        
        .hero-section h1 {
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .hero-section .lead {
            font-size: 1.25rem;
            font-weight: 500;
        }
        
        .btn-hero {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            transition: all 0.3s ease;
        }
        
        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(16, 185, 129, 0.6);
        }
        
        .step-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .step-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .announcement-card {
            border-left: 4px solid var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .announcement-card:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: white;
            font-size: 1.5rem;
            margin-bottom: 20px;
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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="pendaftaran.php">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link" href="pengumuman_publik.php">Pengumuman</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="login.php"><i class="bi bi-person me-2"></i> Login Pendaftar</a></li>
                            <li><a class="dropdown-item" href="login_admin.php"><i class="bi bi-shield-lock me-2"></i> Login Admin</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-4">Selamat Datang di PPDB Online</h1>
            <h1 class="display-4">SMK Negeri 1 Bawang</h1>
            <p class="lead">Penerimaan Peserta Didik Baru Tahun Ajaran <?php 
            $stmt = $conn->prepare("SELECT tahun FROM tahun_ajaran WHERE status='aktif' LIMIT 1");
            if ($stmt) {
                $stmt->execute();
                $result = $stmt->get_result();
                $tahun_ajaran = $result->fetch_assoc();
                $stmt->close();
                echo $tahun_ajaran ? htmlspecialchars($tahun_ajaran['tahun']) : '[Belum Ditetapkan]';
            } else {
                echo '[Belum Ditetapkan]';
            }
            ?></p>
            <a href="pendaftaran.php" class="btn btn-hero">Daftar Sekarang!</a>
        </div>
    </div>

    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="mb-4">Mengapa Memilih SMK Negeri 1 Bawang?</h2>
                <p class="lead text-muted">Kami menawarkan pendidikan berkualitas dengan fasilitas modern dan tenaga pengajar profesional</p>
            </div>
        </div>
        
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mx-auto">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <h4>Jurusan Terbaik</h4>
                    <p class="text-muted">Berbagai jurusan unggulan yang sesuai dengan kebutuhan industri saat ini</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mx-auto">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4>Tenaga Ahli</h4>
                    <p class="text-muted">Guru dan instruktur profesional dengan pengalaman industri</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon mx-auto">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>Fasilitas Modern</h4>
                    <p class="text-muted">Laboratorium dan fasilitas pendukung yang lengkap untuk pembelajaran</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <h2>Alur Pendaftaran</h2>
                <hr>
                <a href="pendaftaran.php" class="text-decoration-none text-dark">
                    <div class="d-flex align-items-start p-4 mb-3 bg-light rounded step-card">
                        <div class="flex-shrink-0 step-icon text-primary">
                            <i class="bi bi-1-circle-fill"></i>
                        </div>
                        <div class="ms-4">
                            <h5>Daftar & Lengkapi Formulir</h5>
                            <p class="mb-0">Klik di sini untuk membuat akun dan langsung mengisi formulir pendaftaran dengan data yang lengkap dan benar.</p>
                        </div>
                    </div>
                </a>
                <a href="login.php" class="text-decoration-none text-dark">
                    <div class="d-flex align-items-start p-4 mb-3 bg-light rounded step-card">
                        <div class="flex-shrink-0 step-icon text-primary">
                            <i class="bi bi-2-circle-fill"></i>
                        </div>
                        <div class="ms-4">
                            <h5>Login & Pantau Status</h5>
                            <p class="mb-0">Setelah mendaftar, masuk ke dashboard Anda untuk memantau status verifikasi berkas Anda.</p>
                        </div>
                    </div>
                </a>
                <div class="d-flex align-items-start p-4 mb-3 bg-white rounded step-card">
                    <div class="flex-shrink-0 step-icon text-secondary">
                        <i class="bi bi-3-circle-fill"></i>
                    </div>
                    <div class="ms-4">
                        <h5>Verifikasi Data oleh Panitia</h5>
                        <p class="mb-0">Panitia akan memeriksa dan memverifikasi data serta berkas yang telah Anda kirimkan. (Langkah ini tidak perlu diklik).</p>
                    </div>
                </div>
                 <a href="pengumuman_publik.php" class="text-decoration-none text-dark">
                    <div class="d-flex align-items-start p-4 bg-light rounded step-card">
                        <div class="flex-shrink-0 step-icon text-primary">
                            <i class="bi bi-4-circle-fill"></i>
                        </div>
                        <div class="ms-4">
                            <h5>Lihat Pengumuman Hasil</h5>
                            <p class="mb-0">Hasil akhir seleksi akan diumumkan di halaman pengumuman. Klik di sini untuk melihatnya.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <h2><i class="bi bi-megaphone-fill"></i> Pengumuman Terbaru</h2>
                <hr>
                <div class="list-group">
                    <?php 
                    $stmt = $conn->prepare("SELECT id, judul, tanggal, isi FROM pengumuman ORDER BY tanggal DESC LIMIT 5");
                    if ($stmt) {
                        $stmt->execute();
                        $pengumuman_result = $stmt->get_result();
                        if ($pengumuman_result && $pengumuman_result->num_rows > 0):
                            while($row = $pengumuman_result->fetch_assoc()):
                        ?>
                        <a href="pengumuman_publik.php#pengumuman<?php echo (int)$row['id']; ?>" class="list-group-item list-group-item-action announcement-card">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?php echo htmlspecialchars($row['judul']); ?></h6>
                                <small><?php echo date('d M Y', strtotime($row['tanggal'])); ?></small>
                            </div>
                            <p class="mb-1"><?php echo htmlspecialchars(substr(strip_tags($row['isi']), 0, 100)); ?>...</p>
                        </a>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <div class="list-group-item">Belum ada pengumuman.</div>
                        <?php 
                        endif;
                        $stmt->close();
                    } else {
                        echo '<div class="list-group-item">Gagal memuat pengumuman.</div>';
                    }
                    ?>
                     <a href="pengumuman_publik.php" class="list-group-item list-group-item-action text-center">Lihat Semua Pengumuman</a>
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