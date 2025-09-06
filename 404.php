<?php 
include 'header.php'; 
http_response_code(404);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Halaman tidak ditemukan - Sistem Penerimaan Peserta Didik Baru Online SMK Negeri 1 Bawang">
    <meta name="theme-color" content="#2563eb">
    <title>404 - Halaman Tidak Ditemukan | PPDB SMK Negeri 1 Bawang</title>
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
        
        .error-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            text-align: center;
            max-width: 600px;
            margin: 2rem auto;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .error-code {
            font-size: 8rem;
            font-weight: 800;
            color: var(--primary-color);
            margin: 0;
            text-shadow: 3px 3px 0 rgba(0, 0, 0, 0.1);
        }
        
        .error-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin: 1rem 0;
        }
        
        .error-message {
            font-size: 1.2rem;
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .error-icon {
            font-size: 5rem;
            color: var(--secondary-color);
            margin-bottom: 1rem;
            animation: bounce 2s infinite;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }
        
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.6);
        }
        
        .btn-custom:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3);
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
        
        .stars {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle var(--duration, 3s) infinite ease-in-out;
        }
        
        @keyframes twinkle {
            0%, 100% {
                opacity: 0.2;
            }
            50% {
                opacity: 1;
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
<body class="d-flex flex-column">
    <!-- Animated Stars Background -->
    <div class="stars" id="stars"></div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="logo smk.png" alt="Logo SMK Negeri 1 Bawang" style="height: 40px; margin-right: 10px;">
                PPDB SMK Negeri 1 Bawang
            </a>
        </div>
    </nav>

    <div class="container flex-grow-1 d-flex flex-column justify-content-center">
        <div class="error-container">
            <div class="error-icon">
                <i class="bi bi-emoji-frown"></i>
            </div>
            <h1 class="error-code">404</h1>
            <h2 class="error-title">Halaman Tidak Ditemukan</h2>
            <p class="error-message">
                Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.<br>
                Jangan khawatir, kami akan bawa Anda kembali ke jalan yang benar!
            </p>
            
            <div class="d-grid gap-3">
                <a href="index.php" class="btn btn-custom btn-lg">
                    <i class="bi bi-house-door-fill me-2"></i>
                    Kembali ke Beranda
                </a>
                <div class="row">
                    <div class="col-6">
                        <a href="pendaftaran.php" class="btn btn-outline-primary w-100">
                            <i class="bi bi-person-plus"></i> Daftar
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="login.php" class="btn btn-outline-success w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <small class="text-muted">
                    Butuh bantuan? <a href="mailto:info@smkn1bawang.sch.id" class="text-decoration-none">Hubungi Support</a>
                </small>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-auto">
        <div class="container">
            <p>&copy; 2025 PPDB SMK Negeri 1 Bawang. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create animated stars
        document.addEventListener('DOMContentLoaded', function() {
            const starsContainer = document.getElementById('stars');
            const starCount = 100;
            
            for (let i = 0; i < starCount; i++) {
                const star = document.createElement('div');
                star.classList.add('star');
                
                // Random properties
                const size = Math.random() * 3 + 1;
                const left = Math.random() * 100;
                const top = Math.random() * 100;
                const duration = Math.random() * 5 + 2;
                const delay = Math.random() * 5;
                
                star.style.width = `${size}px`;
                star.style.height = `${size}px`;
                star.style.left = `${left}%`;
                star.style.top = `${top}%`;
                star.style.setProperty('--duration', `${duration}s`);
                star.style.animationDelay = `${delay}s`;
                
                starsContainer.appendChild(star);
            }
        });
    </script>
</body>
</html>