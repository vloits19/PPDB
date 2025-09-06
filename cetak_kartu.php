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

// Data untuk QR Code
$qr_data = "No: " . $pendaftar['no_pendaftaran'] . "\nNama: " . $pendaftar['nama_lengkap'] . "\nNISN: " . $pendaftar['nisn'] . "\nJurusan: " . $pendaftar['jurusan'];
$qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr_data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Pendaftaran - <?php echo htmlspecialchars($pendaftar['no_pendaftaran']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Desain kartu cetak yang keren */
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
        
        .printable-card {
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: 2px solid var(--dark-color);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .card-header-ppdb {
            text-align: center;
            border-bottom: 3px double var(--dark-color);
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        
        .school-logo {
            height: 80px;
            float: left;
            margin-right: 20px;
            border: 2px solid var(--primary-color);
            border-radius: 10px;
            padding: 5px;
            background: white;
        }
        
        .school-name {
            color: var(--dark-color);
            margin: 0;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .card-title-main {
            color: #ef4444;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 10px 0;
            text-decoration: underline;
        }
        
        .info-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .student-photo {
            width: 3cm;
            height: 4cm;
            border: 3px solid var(--primary-color);
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 15px 0;
        }
        
        .data-table th {
            background: linear-gradient(135deg, var(--dark-color) 0%, #334155 100%);
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .data-table tr:nth-child(even) {
            background-color: #f1f5f9;
        }
        
        .data-table tr:hover {
            background-color: #e2e8f0;
        }
        
        .highlight-field {
            background: linear-gradient(135deg, #fffde7 0%, #fff9c4 100%);
            font-weight: 600;
            color: #ef4444;
        }
        
        .qr-section {
            text-align: center;
            padding: 20px;
            background: white;
            border: 2px dashed var(--primary-color);
            border-radius: 15px;
            margin: 20px 0;
        }
        
        .qr-code {
            border: 2px solid var(--dark-color);
            border-radius: 10px;
            padding: 10px;
            background: white;
        }
        
        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
            color: white;
        }
        
        .status-diverifikasi {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }
        
        .status-diterima {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .status-ditolak {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .footer-section {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px dashed var(--dark-color);
            color: #64748b;
        }
        
        /* Print styles */
        @media print {
            body * {
                visibility: visible;
            }
            .printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 0;
            }
            .printable-card {
                box-shadow: none;
                border: 1px solid black;
                margin: 0;
                padding: 20px;
            }
            .no-print {
                display: none !important;
            }
            .btn-print {
                display: none !important;
            }
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .printable-card {
                padding: 15px;
                margin: 10px;
            }
            .school-logo {
                height: 60px;
            }
            .student-photo {
                width: 2.5cm;
                height: 3.5cm;
            }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(37, 99, 235, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0);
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
            <a class="navbar-brand" href="dashboard_pendaftar.php">
                <img src="logo smk.png" alt="Logo SMK Negeri 1 Bawang" style="height: 40px; margin-right: 10px;">
                Cetak Kartu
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
                        <a class="nav-link" href="dashboard_pendaftar.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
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
    
    <div class="container-fluid printable-area">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom no-print">
            <h1 class="h2"><i class="bi bi-printer-fill"></i> Cetak Kartu Pendaftaran</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button onclick="window.print()" class="btn btn-success btn-lg pulse-animation">
                    <i class="bi bi-printer-fill"></i> Cetak Kartu Sekarang
                </button>
            </div>
        </div>

        <div class="printable-card" id="printableCard">
            <div class="card-header-ppdb">
                <img src="logo smk.png" alt="Logo Sekolah" class="school-logo">
                <h2 class="school-name">PENERIMAAN PESERTA DIDIK BARU</h2>
                <h3 class="school-name">SMK NEGERI 1 BAWANG</h3>
                <h4 class="text-muted">Tahun Ajaran <?php echo htmlspecialchars($pendaftar['tahun_ajaran']); ?></h4>
                <small class="text-muted">Jl. Raya Bawang No. 123, Bawang, Kabupaten Banjarnegara 12345 | Telp: (021) 123456 | Email: info@smkn1bawang.sch.id</small>
            </div>

            <h2 class="text-center card-title-main">Kartu Tanda Bukti Pendaftaran</h2>

            <div class="row">
                <div class="col-md-8">
                    <div class="info-section">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <h4 class="mb-0"><i class="bi bi-person-badge"></i> Informasi Pendaftaran</h4>
                            </div>
                            <div>
                                <span class="status-badge status-<?php echo $pendaftar['status']; ?> p-2 m-1">
                                    <i class="bi bi-flag-fill"></i> <?php 
                                        $status_text = [
                                            'pending' => 'Pending',
                                            'diverifikasi' => 'Data Diverifikasi',
                                            'diterima' => 'Selamat! Diterima',
                                            'ditolak' => 'Ditolak'
                                        ];
                                        echo $status_text[$pendaftar['status']] ?? ucfirst($pendaftar['status']);
                                    ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <table class="data-table">
                        <tr>
                            <th style="width: 35%;"><i class="bi bi-hash"></i> Nomor Pendaftaran</th>
                            <td class="highlight-field"><?php echo htmlspecialchars($pendaftar['no_pendaftaran']); ?></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-person"></i> Nama Lengkap</th>
                            <td><?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-123"></i> NISN</th>
                            <td><?php echo htmlspecialchars($pendaftar['nisn']); ?></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-mortarboard"></i> Pilihan Jurusan</th>
                            <td><?php echo htmlspecialchars($pendaftar['jurusan']); ?></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-building"></i> Asal Sekolah</th>
                            <td><?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?></td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-calendar-event"></i> Tahun Ajaran</th>
                            <td><?php echo htmlspecialchars($pendaftar['tahun_ajaran']); ?></td>
                        </tr>
                    </table>

                    <div class="alert alert-info">
                        <h5><i class="bi bi-info-circle-fill"></i> Perhatian!</h5>
                        <ul class="mb-0">
                            <li>Kartu ini adalah bukti sah pendaftaran Anda.</li>
                            <li>Simpan kartu ini dengan baik dan bawa saat verifikasi berkas.</li>
                            <li>Semua informasi yang tertera adalah berdasarkan data yang Anda isikan.</li>
                            <li>Pengumuman kelulusan dapat dilihat di website pada tanggal yang ditentukan.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4 text-center">
                    <img src="<?php echo !empty($pendaftar['foto']) ? htmlspecialchars($pendaftar['foto']) : 'https://via.placeholder.com/113x151'; ?>" 
                         alt="Pas Foto" class="student-photo mb-3">
                    <p class="text-muted"><i class="bi bi-camera-fill"></i> Pas Foto 3x4</p>
                    
                    <div class="qr-section">
                        <h5><i class="bi bi-qr-code"></i> Scan QR Code</h5>
                        <img src="<?php echo $qr_code_url; ?>" alt="QR Code" class="qr-code mb-2">
                        <p class="small text-muted">Scan untuk verifikasi data</p>
                    </div>
                </div>
            </div>

            <div class="row footer-section">
                <div class="col-md-7">
                    <p><i class="bi bi-calendar-check"></i> Tanggal Cetak: <?php echo date('d F Y'); ?></p>
                    <p><i class="bi bi-clock"></i> Jam Cetak: <?php echo date('H:i:s'); ?></p>
                </div>
                <div class="col-md-5 text-end">
                    <p>Panitia PPDB SMK Negeri 1 Bawang,</p>
                    <br><br>
                    <p><strong>(___________________________)</strong></p>
                    <p class="small">Tanda Tangan & Cap Sekolah</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-4 no-print">
            <div class="d-grid gap-2 col-md-6 mx-auto">
                <button onclick="window.print()" class="btn btn-success btn-lg pulse-animation">
                    <i class="bi bi-printer-fill"></i> Cetak Kartu Pendaftaran
                </button>
                <a href="dashboard_pendaftar.php" class="btn btn-primary">
                    <i class="bi bi-speedometer2"></i> Kembali ke Dashboard
                </a>
            </div>
            
            <div class="mt-4">
                <div class="alert alert-warning">
                    <h5><i class="bi bi-exclamation-triangle-fill"></i> Tips Cetak</h5>
                    <ul class="text-start">
                        <li>Gunakan kertas HVS ukuran A4 untuk hasil terbaik</li>
                        <li>Atur margin cetak menjadi minimal atau nol</li>
                        <li>Gunakan orientasi potret (portrait)</li>
                        <li>Pastikan printer memiliki tinta yang cukup</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4 no-print">
        <div class="container">
            <p>&copy; 2025 PPDB SMK Negeri 1 Bawang. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Efek visual saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            const card = document.getElementById('printableCard');
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(function() {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        });
        
        // Shortcut keyboard untuk cetak (Ctrl+P)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>