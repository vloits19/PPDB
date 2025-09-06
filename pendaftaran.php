<?php 
include 'header.php';
include_once 'functions.php';
include 'jurusan.php';

// Jangan redirect otomatis - biarkan user memilih
// Hanya tampilkan pesan jika sudah login
/*
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard_pendaftar.php");
    exit();
} elseif (isset($_SESSION['admin_id'])) {
    header("Location: dashboard_admin.php");
    exit();
}
*/

$error = '';
$success = '';

// Cek tahun ajaran aktif
$stmt = $conn->prepare("SELECT id, tahun FROM tahun_ajaran WHERE status='aktif' LIMIT 1");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    $tahun_ajaran_aktif = $result->fetch_assoc();
    $stmt->close();
    if (!$tahun_ajaran_aktif) {
        $error = "Pendaftaran saat ini belum dibuka atau sudah ditutup.";
    }
} else {
    $error = "Gagal memeriksa tahun ajaran aktif.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $tahun_ajaran_aktif) {
    // Validasi
    if ($_POST['password'] !== $_POST['password_konfirmasi']) {
        $error = "Konfirmasi password tidak cocok.";
    } elseif (!validatePassword($_POST['password'])) {
        $error = "Password minimal 8 karakter dengan kombinasi huruf dan angka.";
    } elseif (empty($_FILES['foto']['name'])) {
        $error = "File Foto wajib diupload.";
    } elseif (!validateNISN($_POST['nisn'])) {
        $error = "NISN harus terdiri dari 10 digit angka.";
    } elseif (!validateNIK($_POST['nik'])) {
        $error = "NIK harus terdiri dari 16 digit angka.";
    } else {
        // Validasi email
        if (!validateEmail($_POST['email'])) {
            $error = "Format email tidak valid.";
        } else {
            // Cek email
            $stmt = $conn->prepare("SELECT id FROM pendaftar WHERE email=?");
            $stmt->bind_param("s", $_POST['email']);
            $stmt->execute();
            $stmt->store_result();
            
            if ($stmt->num_rows > 0) {
                $error = "Email sudah terdaftar. Silakan gunakan email lain atau login.";
            } else {
                // Handle upload
                $target_dir_foto = "uploads/foto/";
                $target_dir_ijazah = "uploads/ijazah/";
                
                if(!file_exists($target_dir_foto)) {
                    mkdir($target_dir_foto, 0777, true);
                }
                if(!file_exists($target_dir_ijazah)) {
                    mkdir($target_dir_ijazah, 0777, true);
                }
                
                $foto_name = time().'_'.basename($_FILES['foto']['name']);
                $foto_path = $target_dir_foto . $foto_name;
                
                // Upload foto
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], $foto_path)) {
                    $error = "Gagal upload foto.";
                } else {
                    // Upload ijazah jika ada
                    $ijazah_path = "";
                    if (!empty($_FILES['ijazah']['name'])) {
                        $ijazah_name = time().'_'.basename($_FILES['ijazah']['name']);
                        $ijazah_path = $target_dir_ijazah . $ijazah_name;
                        if (!move_uploaded_file($_FILES['ijazah']['tmp_name'], $ijazah_path)) {
                            $error = "Gagal upload ijazah.";
                        }
                    }
                    
                    // Jika tidak ada error upload, lanjutkan proses
                    if (empty($error)) {
                        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                        $tahun_ajaran_id = $tahun_ajaran_aktif['id'];
                        
                        // Generate no pendaftaran menggunakan fungsi yang sudah ada
                        $no_pendaftaran = generateNoPendaftaran($conn, $tahun_ajaran_id);
                        if (!$no_pendaftaran) {
                            $error = "Gagal menghasilkan nomor pendaftaran.";
                        }
                        
                        // Insert data
                        $stmt_insert = $conn->prepare("INSERT INTO pendaftar (tahun_ajaran_id, no_pendaftaran, nama_lengkap, email, password, jenis_kelamin, nisn, nik, tempat_lahir, tanggal_lahir, alamat, asal_sekolah, no_hp_siswa, jurusan, nilai_rata, nama_ayah, nama_ibu, no_hp_ortu, foto, ijazah) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        
                        $stmt_insert->bind_param("isssssssssssssdsssss", 
                            $tahun_ajaran_id, $no_pendaftaran, $_POST['nama_lengkap'], $_POST['email'], $hashed_password, 
                            $_POST['jenis_kelamin'], $_POST['nisn'], $_POST['nik'], $_POST['tempat_lahir'], $_POST['tanggal_lahir'], 
                            $_POST['alamat'], $_POST['asal_sekolah'], $_POST['no_hp_siswa'], $_POST['jurusan'], $_POST['nilai_rata'], 
                            $_POST['nama_ayah'], $_POST['nama_ibu'], $_POST['no_hp_ortu'], $foto_path, $ijazah_path
                        );
                        
                        if ($stmt_insert->execute()) {
                            // Dapatkan ID user yang baru saja terdaftar
                            $new_user_id = $stmt_insert->insert_id;
                            
                            // Auto-login user yang baru saja mendaftar
                            session_regenerate_id(true); // Regenerasi session untuk keamanan
                            $_SESSION['user_id'] = $new_user_id;
                            $_SESSION['user_type'] = 'pendaftar';
                            $_SESSION['nama'] = $_POST['nama_lengkap'];
                            
                            // Simpan pesan sukses di session
                            $_SESSION['registration_success'] = "Pendaftaran berhasil! Anda telah berhasil mendaftar sebagai peserta PPDB.";
                            $_SESSION['no_pendaftaran'] = $no_pendaftaran;
                            
                            // Redirect ke halaman sukses
                            header("Location: redirect_after_registration.php");
                            exit();
                        } else {
                            $error = "Terjadi kesalahan saat menyimpan data: " . $stmt_insert->error;
                        }
                        $stmt_insert->close();
                    }
                }
            }
        }
        $stmt->close();
    }
}
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru - PPDB SMK Negeri 1 Bawang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* CSS Kustom untuk Halaman Pendaftaran */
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
        
        .registration-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 30px;
            margin: 30px 0;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .registration-header {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 25px;
            margin: -30px -30px 30px -30px;
            text-align: center;
        }
        
        .section-title {
            color: #0f172a;
            border-bottom: 3px solid #2563eb;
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
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
            outline: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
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
        
        .btn-lg {
            padding: 15px 30px;
            font-size: 1.1rem;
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
            border-color: #2563eb;
        }
        
        .file-upload-text i {
            font-size: 2rem;
            color: #2563eb;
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
        
        .alert-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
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
            .registration-container {
                padding: 20px;
                margin: 15px 0;
            }
            
            .registration-header {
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
        
        .password-strength {
            height: 5px;
            background: #e2e8f0;
            border-radius: 3px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            background: #ef4444;
            transition: width 0.3s ease, background 0.3s ease;
        }
        
        .password-strength.weak .password-strength-bar {
            width: 33%;
            background: #ef4444;
        }
        
        .password-strength.medium .password-strength-bar {
            width: 66%;
            background: #f59e0b;
        }
        
        .password-strength.strong .password-strength-bar {
            width: 100%;
            background: #10b981;
        }
        
        .password-hint {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 5px;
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
            background-color: #2563eb;
            border-color: #2563eb;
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
                        <a class="nav-link active" href="pendaftaran.php"><i class="bi bi-person-plus-fill"></i> Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pengumuman_publik.php"><i class="bi bi-megaphone-fill"></i> Pengumuman</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="registration-container animated-form">
            <div class="registration-header">
                <h1><i class="bi bi-person-plus-fill"></i> Formulir Pendaftaran Siswa Baru</h1>
                <p class="mb-0">SMK Negeri 1 Bawang - Tahun Ajaran <?php echo $tahun_ajaran_aktif ? htmlspecialchars($tahun_ajaran_aktif['tahun']) : '2025/2026'; ?></p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show pulse-animation" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($tahun_ajaran_aktif && !$success): ?>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" id="registrationForm" novalidate>
                <h3 class="section-title"><i class="bi bi-key"></i> Data Akun</h3>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="form-floating">
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                            <label for="email">Email</label>
                            <div class="invalid-feedback">
                                Harap masukkan format email yang valid.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" required>
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <div class="invalid-feedback">
                                Nama lengkap wajib diisi.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="form-floating">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                            <label for="password">Password</label>
                        </div>
                        <div class="password-strength" id="passwordStrength">
                            <div class="password-strength-bar"></div>
                        </div>
                        <div class="password-hint" id="password-hint">Password minimal 8 karakter dengan kombinasi huruf dan angka.</div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="form-floating">
                            <input type="password" class="form-control" id="password_konfirmasi" name="password_konfirmasi" placeholder="Konfirmasi Password" required>
                            <label for="password_konfirmasi">Konfirmasi Password</label>
                            <div class="invalid-feedback">
                                Konfirmasi password tidak cocok.
                            </div>
                        </div>
                    </div>
                </div>

                <h3 class="section-title"><i class="bi bi-person-vcard"></i> Data Pribadi Siswa</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="nisn" name="nisn" placeholder="NISN" required>
                                <label for="nisn">Nomor Induk Siswa Nasional (NISN)</label>
                                <div class="invalid-feedback">
                                    NISN harus terdiri dari 10 digit angka.
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="nik" name="nik" placeholder="NIK" required>
                                <label for="nik">Nomor Induk Kependudukan (NIK)</label>
                                <div class="invalid-feedback">
                                    NIK harus terdiri dari 16 digit angka.
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4 form-floating">
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Tempat Lahir" required>
                            <label for="tempat_lahir">Tempat Lahir</label>
                            <div class="invalid-feedback">Tempat lahir wajib diisi.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4 form-floating">
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" placeholder="Tanggal Lahir" required>
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Jenis Kelamin</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin_l" value="L" required>
                                <label class="form-check-label" for="jenis_kelamin_l">
                                    <i class="bi bi-gender-male text-primary"></i> Laki-laki
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jenis_kelamin_p" value="P" required>
                                <label class="form-check-label" for="jenis_kelamin_p">
                                    <i class="bi bi-gender-female text-danger"></i> Perempuan
                                </label>
                            </div>
                        </div>
                        
                        <div class="mb-4 form-floating">
                            <textarea class="form-control" id="alamat" name="alamat" placeholder="Alamat" rows="3" required></textarea>
                            <label for="alamat">Alamat Lengkap</label>
                            <div class="invalid-feedback">Alamat wajib diisi.</div>
                        </div>
                    </div>
                </div>

                <h3 class="section-title"><i class="bi bi-mortarboard-fill"></i> Data Akademik & Pilihan</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4 form-floating">
                            <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" placeholder="Asal Sekolah" required>
                            <label for="asal_sekolah">Asal Sekolah</label>
                            <div class="invalid-feedback">Asal sekolah wajib diisi.</div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Pilihan Jurusan</label>
                            <select class="form-select" id="jurusan" name="jurusan" required>
                                <option value="" selected disabled>Pilih Jurusan</option>
                                <?php 
                                $jurusan_list = getJurusanList();
                                foreach ($jurusan_list as $kode => $nama): 
                                ?>
                                    <option value="<?php echo htmlspecialchars($kode); ?>"><?php echo htmlspecialchars($nama); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Harap pilih jurusan.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4 form-floating">
                            <input type="number" step="0.01" class="form-control" id="nilai_rata" name="nilai_rata" placeholder="Nilai Rata-rata" required>
                            <label for="nilai_rata">Nilai Rata-rata Rapor</label>
                            <div class="form-text">Contoh: 85.75</div>
                            <div class="invalid-feedback">Nilai rata-rata wajib diisi.</div>
                        </div>
                        
                        <div class="mb-4 form-floating">
                            <input type="tel" class="form-control" id="no_hp_siswa" name="no_hp_siswa" placeholder="No. HP Siswa" required>
                            <label for="no_hp_siswa">No. HP Siswa</label>
                            <div class="invalid-feedback">No. HP Siswa wajib diisi.</div>
                        </div>
                    </div>
                </div>

                <h3 class="section-title"><i class="bi bi-people-fill"></i> Data Orang Tua</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4 form-floating">
                            <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" placeholder="Nama Ayah" required>
                            <label for="nama_ayah">Nama Ayah</label>
                            <div class="invalid-feedback">Nama Ayah wajib diisi.</div>
                        </div>
                        
                        <div class="mb-4 form-floating">
                            <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" placeholder="Nama Ibu" required>
                            <label for="nama_ibu">Nama Ibu</label>
                            <div class="invalid-feedback">Nama Ibu wajib diisi.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4 form-floating">
                            <input type="tel" class="form-control" id="no_hp_ortu" name="no_hp_ortu" placeholder="No. HP Ortu" required>
                            <label for="no_hp_ortu">No. HP Orang Tua (WhatsApp)</label>
                            <div class="invalid-feedback">No. HP Orang Tua wajib diisi.</div>
                        </div>
                    </div>
                </div>

                <h3 class="section-title"><i class="bi bi-cloud-upload"></i> Upload Berkas (Wajib)</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">Foto (3x4)</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                            <div class="invalid-feedback">Foto wajib diupload.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label class="form-label">Scan Ijazah/SKL (Opsional)</label>
                            <input type="file" class="form-control" name="ijazah" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                </div>
                
                <div class="d-grid mt-5">
                    <button type="submit" id="submitButton" class="btn btn-primary btn-lg pulse-animation">
                        <i class="bi bi-person-plus-fill"></i> Daftar Sekarang
                    </button>
                </div>
            </form>
            <?php elseif(!$success): ?>
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle-fill"></i> 
                    Pendaftaran belum dibuka atau sudah ditutup.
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registrationForm');
            const submitButton = document.getElementById('submitButton');

            const fields = {
                email: {
                    validate: (val) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val),
                    message: 'Harap masukkan format email yang valid.'
                },
                password: {
                    validate: (val) => val.length >= 8 && /[a-zA-Z]/.test(val) && /[0-9]/.test(val),
                    message: 'Password minimal 8 karakter dengan huruf dan angka.'
                },
                password_konfirmasi: {
                    validate: (val) => val === document.getElementById('password').value,
                    message: 'Konfirmasi password tidak cocok.'
                },
                nisn: {
                    validate: (val) => /^\d{10}$/.test(val),
                    message: 'NISN harus terdiri dari 10 digit angka.'
                },
                nik: {
                    validate: (val) => /^\d{16}$/.test(val),
                    message: 'NIK harus terdiri dari 16 digit angka.'
                }
            };

            // Add other required fields for simple 'not empty' validation
            ['nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'asal_sekolah', 'jurusan', 'nilai_rata', 'no_hp_siswa', 'nama_ayah', 'nama_ibu', 'no_hp_ortu', 'foto'].forEach(id => {
                if (!fields[id]) {
                    fields[id] = {
                        validate: (val) => val.trim() !== '',
                        message: 'Kolom ini wajib diisi.'
                    };
                }
            });

            const validateField = (input) => {
                const fieldName = input.id;
                const rule = fields[fieldName];
                if (!rule) return true;

                const isValid = rule.validate(input.value);
                const feedback = input.parentElement.querySelector('.invalid-feedback');

                if (!isValid) {
                    input.classList.add('is-invalid');
                    if(feedback) feedback.textContent = rule.message;
                } else {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                }
                return isValid;
            };

            const checkFormValidity = () => {
                let isFormValid = form.checkValidity(); // Use browser's built-in check for required fields

                // Perform custom validation and override if necessary
                Object.keys(fields).forEach(id => {
                    const input = document.getElementById(id);
                    if (input) {
                        // Only run custom validation if the field has a value or has been touched
                        if (input.value.trim() !== '' || input.classList.contains('is-invalid')) {
                             if (!validateField(input)) {
                                isFormValid = false;
                            }
                        }
                    }
                });

                if (isFormValid) {
                    submitButton.disabled = false;
                    submitButton.classList.remove('disabled');
                } else {
                    submitButton.disabled = true;
                    submitButton.classList.add('disabled');
                }
            };

            Object.keys(fields).forEach(id => {
                const input = document.getElementById(id);
                if (input) {
                    input.addEventListener('input', () => {
                        validateField(input);
                        checkFormValidity();
                    });
                }
            });
            
            document.querySelectorAll('input[name="jenis_kelamin"]').forEach(radio => {
                radio.addEventListener('change', checkFormValidity);
            });

            form.addEventListener('submit', function(event) {
                // Re-validate all fields on submit
                let isFormValid = true;
                Object.keys(fields).forEach(id => {
                    const input = document.getElementById(id);
                    if (input && !validateField(input)) {
                        isFormValid = false;
                    }
                });
                
                const genderRadio = document.querySelector('input[name="jenis_kelamin"]:checked');
                if (!genderRadio) {
                    isFormValid = false;
                }

                if (!isFormValid) {
                    event.preventDefault();
                    event.stopPropagation();
                    alert('Masih ada data yang salah atau belum diisi. Harap periksa kembali isian yang ditandai merah.');
                }
            }, false);

            // Initial state
            checkFormValidity();
        });
    </script>
</body>
</html>