<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin/dashboard.php');
        exit;
    } else if ($_SESSION['role'] == 'siswa') {
        header('Location: siswa/dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Aspirasi | Portal Pengaduan Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --accent: #06b6d4;
            --text-dark: #0f172a;
            --text-light: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* --- NAVBAR --- */
        .navbar {
            padding: 20px 0;
            transition: all 0.3s ease;
            background: transparent;
        }
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 12px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary) !important;
            letter-spacing: -1px;
        }

        /* --- HERO SECTION --- */
        .hero {
            padding: 140px 0 80px;
            position: relative;
            background: radial-gradient(circle at 90% 10%, rgba(79, 70, 229, 0.08) 0%, transparent 40%),
                        radial-gradient(circle at 10% 90%, rgba(6, 182, 212, 0.08) 0%, transparent 40%);
        }
        .hero-title {
            font-size: clamp(2.5rem, 5vw, 3.8rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -2px;
        }
        .hero-title span {
            color: var(--primary);
            position: relative;
        }
        .hero-title span::after {
            content: "";
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background: rgba(79, 70, 229, 0.1);
            z-index: -1;
        }

        /* --- BUTTONS --- */
        .btn-main {
            padding: 14px 32px;
            border-radius: 16px;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .btn-primary-custom {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        }
        .btn-primary-custom:hover {
            background-color: var(--primary-hover);
            transform: translateY(-3px);
            color: white;
            box-shadow: 0 15px 30px rgba(79, 70, 229, 0.4);
        }

        /* --- IMAGE EFFECTS --- */
        .hero-img-container {
            position: relative;
        }
        .hero-img {
            width: 100%;
            border-radius: 40px;
            box-shadow: 30px 30px 80px rgba(0,0,0,0.1);
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* --- CARDS --- */
        .card-feature {
            border: 1px solid #f1f5f9;
            background: white;
            padding: 40px;
            border-radius: 32px;
            transition: all 0.3s ease;
            height: 100%;
        }
        .card-feature:hover {
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            transform: translateY(-10px);
        }
        .icon-box {
            width: 64px;
            height: 64px;
            background: #f5f3ff;
            color: var(--primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 24px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fa-solid fa-paper-plane me-2"></i>E-ASPIRASI</a>
            <div class="ms-auto d-flex gap-2">
                <a href="login_admin.php" class="btn btn-light rounded-pill px-4 fw-bold text-muted border-0">Admin</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="badge bg-indigo-soft text-primary mb-3 px-3 py-2 rounded-pill fw-bold" style="background: #eef2ff;">Suara Siswa, Masa Depan Sekolah</div>
                    <h1 class="hero-title">Sampaikan <span>Aspirasi</span> Untuk Sekolah Kita.</h1>
                    <p class="text-light fs-5 mb-5">Platform resmi untuk siswa berkontribusi memberikan saran, pengaduan, dan ide demi kemajuan lingkungan belajar yang lebih baik.</p>
                    
                    <div class="d-flex flex-wrap gap-3">
                        <a href="index.php" class="btn btn-main btn-primary-custom">Mulai Melapor Sekarang <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-img-container">
                        <img src="foto1.jpeg" onerror="this.src='https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80'" class="hero-img" alt="Siswa">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-feature">
                        <div class="icon-box"><i class="fa-solid fa-user-shield"></i></div>
                        <h4 class="fw-bold">Privasi Aman</h4>
                        <p class="text-light">Laporan Anda akan diproses secara profesional tanpa perlu khawatir data bocor.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-feature">
                        <div class="icon-box" style="background: #ecfeff; color: #0891b2;"><i class="fa-solid fa-bolt"></i></div>
                        <h4 class="fw-bold">Respon Cepat</h4>
                        <p class="text-light">Setiap aspirasi akan langsung masuk ke sistem admin untuk segera ditindaklanjuti.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-feature">
                        <div class="icon-box" style="background: #f0fdf4; color: #16a34a;"><i class="fa-solid fa-check-double"></i></div>
                        <h4 class="fw-bold">Hasil Terukur</h4>
                        <p class="text-light">Pantau status laporan Anda dari mulai diproses hingga selesai dilakukan perbaikan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 text-center border-top bg-light">
        <p class="text-muted small">© 2026 RAMA. Dibuat untuk Proyek UKK RPL.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.onscroll = function() {
            var nav = document.getElementById('navbar');
            if (window.pageYOffset > 50) {
                nav.classList.add("scrolled");
            } else {
                nav.classList.remove("scrolled");
            }
        };
    </script>
</body>
</html>