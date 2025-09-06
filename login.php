<?php 
include 'header.php';

// Session sudah dimulai di header.php, jadi tidak perlu dipanggil lagi
// session_start(); // DIHAPUS karena sudah ada di header.php

// Jangan redirect otomatis, biarkan user memilih
// Hanya redirect jika user secara eksplisit mengakses halaman ini setelah login
/*
if (isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) == 'login.php') {
    header("Location: dashboard_pendaftar.php");
    exit();
} elseif (isset($_SESSION['admin_id']) && basename($_SERVER['PHP_SELF']) == 'login.php') {
    header("Location: dashboard_admin.php");
    exit();
}
*/

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_input = trim($_POST['email']); // Bisa email atau username
    $password = $_POST['password'];

    // Cek sebagai pendaftar (dengan email atau no_pendaftaran)
    $stmt = $conn->prepare("SELECT * FROM pendaftar WHERE email=? OR no_pendaftaran=? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("ss", $login_input, $login_input);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                // Clear session dulu
                session_unset();
                session_destroy();
                session_start();
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = 'pendaftar';
                $_SESSION['nama'] = $user['nama_lengkap'];
                header("Location: dashboard_pendaftar.php");
                exit();
            }
        }
        $stmt->close();
    }

    // Cek sebagai admin (dengan username)
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $login_input);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($admin = $result->fetch_assoc()) {
            if (password_verify($password, $admin['password'])) {
                // Clear session dulu
                session_unset();
                session_destroy();
                session_start();
                
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['user_type'] = 'admin';
                $_SESSION['nama'] = $admin['nama_lengkap'];
                $_SESSION['level'] = $admin['level'];
                header("Location: dashboard_admin.php");
                exit();
            }
        }
        $stmt->close();
    }

    // Jika tidak ada yang cocok
    $error = "Login gagal. Periksa kembali email/username dan password Anda.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Sistem Penerimaan Peserta Didik Baru Online SMK Negeri 1 Bawang">
    <meta name="theme-color" content="#2563eb">
    <title>Login PPDB SMK Negeri 1 Bawang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="manifest" href="manifest.json">
    <link rel="apple-touch-icon" href="logo smk.png">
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
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-content {
            flex-grow: 1;
            padding-top: 80px; /* Push content down from fixed navbar */
            padding-bottom: 2rem;
        }

        .login-card {
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            border: none;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            text-align: center;
            padding: 25px;
        }
        
        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }
        
        .floating-label {
            position: relative;
            margin-bottom: 1rem;
        }
        
        .form-label {
            position: absolute;
            top: 15px;
            left: 50px;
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
        
        .input-group-text {
            width: 48px; /* Fixed width for the icon container */
            justify-content: center;
        }

        .floating-label.label-up .form-label {
            top: -10px;
            left: 15px; /* Adjusted to align with the input field now */
            font-size: 12px;
            color: var(--primary-color);
            font-weight: 600;
        }

        .form-control:focus ~ .input-group-text {
            border-color: var(--primary-color);
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(37, 99, 235, 0.4);
        }
        
        .alert-danger {
            border-radius: 10px;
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
<body class="d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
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
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-content">
        <div class="row justify-content-center my-5">
            <div class="col-md-6">
                <div class="card login-card">
                    <div class="card-header login-header">
                        <h3><i class="bi bi-box-arrow-in-right"></i> Login PPDB</h3>
                        <p class="mb-0">SMK Negeri 1 Bawang</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <p class="text-muted text-center">Login untuk Pendaftar atau Admin</p>
                        <form method="POST">
                            <div class="mb-3 floating-label">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="email" name="email" placeholder="Email, No. Pendaftaran atau Username" required>
                                        <label for="email">Email, No. Pendaftaran atau Username</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 floating-label">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                                    <div class="form-floating">
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                        <label for="password">Password</label>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-login">Login</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <div class="d-flex justify-content-between">
                            <a href="index.php">Kembali ke Beranda</a>
                            <a href="pendaftaran.php">Buat Akun Baru</a>
                        </div>
                        <hr>
                        <a href="login_admin.php" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-shield-lock"></i> Login Admin
                        </a>
                    </div>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const floatingInputs = document.querySelectorAll('.floating-label input');

            floatingInputs.forEach(input => {
                const parent = input.closest('.floating-label');

                const checkValue = () => {
                    if (input.value) {
                        parent.classList.add('label-up');
                    } else {
                        parent.classList.remove('label-up');
                    }
                };

                input.addEventListener('focus', () => {
                    parent.classList.add('label-up');
                });

                input.addEventListener('blur', () => {
                    checkValue();
                });

                checkValue(); // Initial check in case of autofill
            });
        });
    </script>
</body>
</html>