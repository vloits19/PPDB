<?php 
include 'header.php'; 
include_once 'functions.php';
include 'jurusan.php';

// Pastikan variabel login sudah didefinisikan
$is_pendaftar_logged_in = isset($is_pendaftar_logged_in) ? $is_pendaftar_logged_in : (isset($_SESSION['user_id']) && !isset($_SESSION['admin_id']));

if(!$is_pendaftar_logged_in) { header("Location: login.php"); exit(); }

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
if (!$user_id) {
    die("Data user tidak ditemukan.");
}

$error = '';
$success = '';

// Ambil data pendaftar yang sedang login
$stmt_get = $conn->prepare("SELECT * FROM pendaftar WHERE id=?");
$stmt_get->bind_param("i", $user_id);
$stmt_get->execute();
$pendaftar = $stmt_get->get_result()->fetch_assoc();
$stmt_get->close();

if (!$pendaftar) {
    die("Data pendaftar tidak ditemukan.");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Handle upload file jika ada file baru
    $foto_path = $pendaftar['foto'];
    if(!empty($_FILES['foto']['name'])){
        $target_dir_foto = "uploads/foto/";
        if(!file_exists($target_dir_foto)){mkdir($target_dir_foto,0777,true);}
        $foto_path = $target_dir_foto . time() . '_' . basename($_FILES['foto']['name']);
        // Validasi tipe file gambar
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($_FILES['foto']['type'], $allowed_types)) {
            $error = "Tipe file foto tidak didukung.";
        } elseif ($_FILES['foto']['size'] > 2*1024*1024) {
            $error = "Ukuran foto maksimal 2MB.";
        } elseif(!move_uploaded_file($_FILES['foto']['tmp_name'], $foto_path)) {
            $error = "Gagal upload foto.";
        }
    }

    $ijazah_path = $pendaftar['ijazah'];
    if(!empty($_FILES['ijazah']['name'])){
        $target_dir_ijazah = "uploads/ijazah/";
        if(!file_exists($target_dir_ijazah)){mkdir($target_dir_ijazah,0777,true);}
        $ijazah_path = $target_dir_ijazah . time() . '_' . basename($_FILES['ijazah']['name']);
        // Validasi tipe file ijazah
        $allowed_types_ijazah = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($_FILES['ijazah']['type'], $allowed_types_ijazah)) {
            $error = "Tipe file ijazah/SKL tidak didukung.";
        } elseif ($_FILES['ijazah']['size'] > 5*1024*1024) {
            $error = "Ukuran ijazah maksimal 5MB.";
        } elseif(!move_uploaded_file($_FILES['ijazah']['tmp_name'], $ijazah_path)) {
            $error = "Gagal upload ijazah.";
        }
    }

    // Validasi data sebelum update
    if (empty($error)) {
        if (!validateNISN($_POST['nisn'])) {
            $error = "NISN harus terdiri dari 10 digit angka.";
        } elseif (!validateNIK($_POST['nik'])) {
            $error = "NIK harus terdiri dari 16 digit angka.";
        } elseif (!validateEmail($_POST['email'])) {
            $error = "Format email tidak valid.";
        }
    }
    
    // Proses update hanya jika tidak ada error
    if (empty($error)) {
        $sql_update = "UPDATE pendaftar SET 
            nama_lengkap=?, jenis_kelamin=?, nisn=?, nik=?, tempat_lahir=?, tanggal_lahir=?, alamat=?, 
            asal_sekolah=?, no_hp_siswa=?, jurusan=?, nilai_rata=?, nama_ayah=?, nama_ibu=?, no_hp_ortu=?, 
            foto=?, ijazah=? 
            WHERE id=?";
        
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ssssssssssdsssssi", 
            $_POST['nama_lengkap'], $_POST['jenis_kelamin'], $_POST['nisn'], $_POST['nik'], $_POST['tempat_lahir'], 
            $_POST['tanggal_lahir'], $_POST['alamat'], $_POST['asal_sekolah'], $_POST['no_hp_siswa'], $_POST['jurusan'], 
            $_POST['nilai_rata'], $_POST['nama_ayah'], $_POST['nama_ibu'], $_POST['no_hp_ortu'], 
            $foto_path, $ijazah_path, $user_id
        );
        
        if($stmt_update->execute()){
            $success = "Data berhasil diperbarui.";
            // Refresh data pendaftar
            $stmt_get = $conn->prepare("SELECT * FROM pendaftar WHERE id=?");
            $stmt_get->bind_param("i", $user_id);
            $stmt_get->execute();
            $pendaftar = $stmt_get->get_result()->fetch_assoc();
            $stmt_get->close();
        } else {
            $error = "Terjadi kesalahan saat memperbarui data: " . $stmt_update->error;
        }
        $stmt_update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pendaftaran - PPDB SMK Negeri 1 Bawang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* CSS Kustom untuk Halaman Edit Data */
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
            padding-bottom: 50px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin: 30px 0;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .form-header {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 25px;
            margin: -30px -30px 30px -30px;
            text-align: center;
        }
        
        .section-title {
            color: #0f172a;
            border-bottom: 3px solid var(--primary-color);
            padding-bottom: 10px;
            margin: 30px 0 20px 0;
            font-weight: 700;
        }
        
        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
            outline: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(37, 99, 235, 0.4);
        }
        
        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-wrapper input[type=file] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload-text {
            background: #f1f5f9;
            border: 2px dashed #94a3b8;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .file-upload-wrapper:hover .file-upload-text {
            background: #e2e8f0;
            border-color: var(--primary-color);
        }
        
        .file-upload-text i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .card-preview {
            background: #f1f5f9;
            border-radius: 10px;
            padding: 15px;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
        }
        
        .preview-image {
            max-width: 100%;
            max-height: 150px;
            border-radius: 8px;
            border: 1px solid #ddd;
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
        
        .floating-label {
            position: relative;
            margin-bottom: 1rem;
        }
        
        .form-label {
            position: absolute;
            top: 15px;
            left: 15px;
            transition: all 0.2s ease;
            pointer-events: none;
            color: #64748b;
            background: white;
            padding: 0 5px;
            font-weight: 500;
            z-index: 1;
        }
        
        .form-control {
            position: relative;
            z-index: 0;
        }
        
        .form-control:focus + .form-label,
        .form-control:not(:placeholder-shown) + .form-label {
            top: -10px;
            left: 15px;
            font-size: 12px;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
                margin: 15px 0;
            }
            
            .form-header {
                padding: 20px;
                margin: -20px -20px 20px -20px;
            }
        }
        
        /* Animation for form load */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(0, 30px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }
        
        .animated-form {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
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
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard_pendaftar.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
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

    <div class="container">
        <div class="form-container animated-form">
            <div class="form-header">
                <h1><i class="bi bi-pencil-square"></i> Edit Data Pendaftaran</h1>
                <p class="mb-0">Lengkapi atau perbarui data pendaftaran Anda</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger alert-dismissible fade show pulse-animation" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success alert-dismissible fade show pulse-animation" role="alert">
                    <i class="bi bi-check-circle-fill"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <h3 class="section-title"><i class="bi bi-person-badge"></i> Data Pribadi Siswa</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4 floating-label">
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                   value="<?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?>" required>
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        </div>
                        
                        <div class="mb-4 floating-label">
                            <input type="text" class="form-control" id="nisn" name="nisn" 
                                   value="<?php echo htmlspecialchars($pendaftar['nisn']); ?>" required>
                            <label for="nisn" class="form-label">Nomor Induk Siswa Nasional (NISN)</label>
                        </div>
                        
                        <div class="mb-4 floating-label">
                            <input type="text" class="form-control" id="nik" name="nik" 
                                   value="<?php echo htmlspecialchars($pendaftar['nik']); ?>" required>
                            <label for="nik" class="form-label">Nomor Induk Kependudukan (NIK)</label>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Jenis Kelamin</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin_l" value="L" 
                                       <?php if($pendaftar['jenis_kelamin'] == 'L') echo 'checked'; ?> required>
                                <label class="form-check-label" for="jenis_kelamin_l">
                                    <i class="bi bi-gender-male text-primary"></i> Laki-laki
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin_p" value="P" 
                                       <?php if($pendaftar['jenis_kelamin'] == 'P') echo 'checked'; ?> required>
                                <label class="form-check-label" for="jenis_kelamin_p">
                                    <i class="bi bi-gender-female text-danger"></i> Perempuan
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-4 floating-label">
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" 
                                   value="<?php echo htmlspecialchars($pendaftar['tempat_lahir']); ?>" required>
                            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        </div>
                        
                        <div class="mb-4 floating-label">
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" 
                                   value="<?php echo htmlspecialchars($pendaftar['tanggal_lahir']); ?>" required>
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        </div>
                        
                        <div class="mb-4 floating-label">
                            <textarea class="form-control" id="alamat" name="alamat" rows="4" required><?php echo htmlspecialchars($pendaftar['alamat']); ?></textarea>
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                        </div>
                    </div>
                </div>

                <h3 class="section-title"><i class="bi bi-mortarboard"></i> Data Akademik & Pilihan</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4 floating-label">
                            <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" 
                                   value="<?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?>" required>
                            <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Pilihan Jurusan</label>
                            <select class="form-select" name="jurusan" required>
                                <option value="">Pilih Jurusan</option>
                                <?php 
                                $jurusan_list = getJurusanList();
                                foreach ($jurusan_list as $kode => $nama): 
                                ?>
                                    <option value="<?php echo htmlspecialchars($kode); ?>" <?php if($pendaftar['jurusan'] == $kode) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($nama); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-4 floating-label">
                            <input type="number" step="0.01" class="form-control" id="nilai_rata" name="nilai_rata" 
                                   value="<?php echo htmlspecialchars($pendaftar['nilai_rata']); ?>" placeholder=" " required>
                            <label for="nilai_rata" class="form-label">Nilai Rata-rata Rapor</label>
                            <div class="form-text">Contoh: 85.75</div>
                        </div>
                        <div class="mb-4 floating-label">
                            <input type="tel" class="form-control" id="no_hp_siswa" name="no_hp_siswa" 
                                   value="<?php echo htmlspecialchars($pendaftar['no_hp_siswa']); ?>" required>
                            <label for="no_hp_siswa" class="form-label">No. HP Siswa</label>
                        </div>
                    </div>
                </div>

                <h3 class="section-title"><i class="bi bi-people"></i> Data Orang Tua</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4 floating-label">
                            <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" 
                                   value="<?php echo htmlspecialchars($pendaftar['nama_ayah']); ?>" required>
                            <label for="nama_ayah" class="form-label">Nama Ayah</label>
                        </div>
                        
                        <div class="mb-4 floating-label">
                            <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" 
                                   value="<?php echo htmlspecialchars($pendaftar['nama_ibu']); ?>" required>
                            <label for="nama_ibu" class="form-label">Nama Ibu</label>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-4 floating-label">
                            <input type="tel" class="form-control" id="no_hp_ortu" name="no_hp_ortu" 
                                   value="<?php echo htmlspecialchars($pendaftar['no_hp_ortu']); ?>" required>
                            <label for="no_hp_ortu" class="form-label">No. HP Orang Tua (WhatsApp)</label>
                        </div>
                    </div>
                </div>

                <h3 class="section-title"><i class="bi bi-cloud-upload"></i> Upload Berkas</h3>
                <p class="text-muted">Kosongkan jika tidak ingin mengganti file yang sudah ada</p>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">Foto (3x4)</label>
                            <div class="file-upload-wrapper">
                                <div class="file-upload-text">
                                    <i class="bi bi-image"></i>
                                    <p class="mb-0">Klik untuk upload foto</p>
                                    <p class="small mb-0">Format: JPG, JPEG, PNG | Max: 2MB</p>
                                </div>
                                <input type="file" class="form-control" name="foto" accept="image/*">
                            </div>
                            <?php if(!empty($pendaftar['foto'])): ?>
                                <div class="card-preview">
                                    <p class="small mb-1"><i class="bi bi-file-image"></i> File saat ini:</p>
                                    <a href="<?php echo htmlspecialchars($pendaftar['foto']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Lihat Foto
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">Scan Ijazah/SKL (Opsional)</label>
                            <div class="file-upload-wrapper">
                                <div class="file-upload-text">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    <p class="mb-0">Klik untuk upload ijazah/SKL</p>
                                    <p class="small mb-0">Format: PDF, JPG, JPEG, PNG | Max: 5MB</p>
                                </div>
                                <input type="file" class="form-control" name="ijazah" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <?php if(!empty($pendaftar['ijazah'])): ?>
                                <div class="card-preview">
                                    <p class="small mb-1"><i class="bi bi-file-text"></i> File saat ini:</p>
                                    <a href="<?php echo htmlspecialchars($pendaftar['ijazah']); ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye"></i> Lihat Ijazah/SKL
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid mt-5">
                    <button type="submit" class="btn btn-primary btn-lg pulse-animation">
                        <i class="bi bi-save"></i> Simpan Perubahan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p>&copy; 2025 PPDB SMK Negeri 1 Bawang. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })()
        
        // File upload preview
        document.addEventListener('DOMContentLoaded', function() {
            // Floating label enhancement
            const floatingLabels = document.querySelectorAll('.floating-label input, .floating-label textarea, .floating-label select');
            floatingLabels.forEach(function(element) {
                // Set initial state
                if (element.value) {
                    element.classList.add('not-empty');
                }
                
                // Add focus and blur events
                element.addEventListener('focus', function() {
                    this.classList.add('focused');
                });
                
                element.addEventListener('blur', function() {
                    this.classList.remove('focused');
                    if (this.value) {
                        this.classList.add('not-empty');
                    } else {
                        this.classList.remove('not-empty');
                    }
                });
                
                // Add input event for dynamic updates
                element.addEventListener('input', function() {
                    if (this.value) {
                        this.classList.add('not-empty');
                    } else {
                        this.classList.remove('not-empty');
                    }
                });
            });
            
            // Add hover effect to file upload areas
            const fileWrappers = document.querySelectorAll('.file-upload-wrapper');
            fileWrappers.forEach(wrapper => {
                const fileInput = wrapper.querySelector('input[type="file"]');
                const textDiv = wrapper.querySelector('.file-upload-text');
                
                fileInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        textDiv.innerHTML = `
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <p class="mb-0">${this.files[0].name}</p>
                            <p class="small mb-0">File siap diupload</p>
                        `;
                    }
                });
            });
        });
    </script>
</body>
</html>